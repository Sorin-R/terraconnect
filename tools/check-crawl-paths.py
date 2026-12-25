"""Read-only production regression check for site links, anchors and legacy URLs."""
import argparse
from functools import partial
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
from urllib.error import HTTPError
from urllib.parse import urldefrag, urljoin, unquote
from urllib.request import build_opener, HTTPRedirectHandler
from xml.etree import ElementTree

SITE = "https://terraconnect.co.uk"
# Templates maintained on Hostinger (see stage-terra-templates.py). A local
# repository cannot serve them. Keep the regular production crawl exhaustive.
HOSTED = {SITE + path for path in (
    '/terra-forms/', '/terra-chat/', '/terra-desk/', '/terra-desk/docs/',
    '/blog/how-to-install-terra-desk-with-docker/',
)}
MOVED = {
    "/pages/contacts": "/contacts/",
    "/pages/contacts/": "/contacts/",
    "/favicon.ico": "/icon/favicon.ico",
    "/process/": "/process/initial-consultation/",
    "/services/": "/our-services/",
}
for part in ("intro", "process", "aso", "tech-stack"):
    filename = "mobile-application-development-" + part
    MOVED[f"/images/img-png/{filename}.png"] = f"/images/img-webp/services/{filename}.webp"


class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, *args):
        return None


def fetch_url(url, *, origin):
    if not url.startswith(SITE + "/"):
        raise ValueError("Unexpected host in sitemap")
    try:
        with build_opener(NoRedirect).open(origin + url[len(SITE):], timeout=20) as response:
            kind = response.headers.get_content_type()
            body = response.read() if kind in ("text/html", "application/xml", "text/xml") else b""
            return response.status, kind, body
    except HTTPError as error:
        with error:
            location = error.headers.get("Location", "")
            if location.startswith(origin + "/"):
                location = SITE + location[len(origin):]
            return error.code, location, error.read(8192)


class Links(HTMLParser):
    def __init__(self, page):
        super().__init__()
        self.page = page
        self.ids = set()
        self.links = set()
        self.issues = []
        self.tile = None

    def handle_data(self, data):
        if self.tile is not None:
            self.tile.append(data)

    def handle_endtag(self, tag):
        if tag == 'a' and self.tile is not None:
            if not ''.join(self.tile).strip():
                self.issues.append('empty process tile')
            self.tile = None

    def handle_starttag(self, tag, attrs):
        attrs = dict(attrs)
        if tag == 'a':
            href = attrs.get('href') or ''
            if 'tile-link' in (attrs.get('class') or '').split():
                self.tile = []
            if href.startswith(('http://127.0.0.1:', 'http://localhost:')):
                self.issues.append('local-only URL linked as a public page')
            if href == '/terra-desk/dashboard.png':
                self.issues.append('dashboard image linked as a page')
            if urljoin(self.page, href).startswith(SITE + '/get-a-quote/?service='):
                self.issues.append('service preselection creates a duplicate crawl URL')
        if attrs.get("id"):
            self.ids.add(attrs["id"])
        if tag != "a" or not attrs.get("href"):
            return
        dest, anchor = urldefrag(urljoin(self.page, attrs["href"]))
        if dest == SITE:
            dest += "/"
        if dest.startswith(SITE + "/"):
            self.links.add((dest, unquote(anchor)))


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--local", help="Local origin serving the Apache rewrite rules")
    origin = (parser.parse_args().local or SITE).rstrip("/")
    fetch = partial(fetch_url, origin=origin)
    status, _, raw = fetch(SITE + "/sitemap.xml")
    if status != 200:
        raise SystemExit(f"Sitemap returned {status}")
    pages = {n.text for n in ElementTree.fromstring(raw).findall("{*}url/{*}loc")}
    if SITE + "/" not in pages:
        raise SystemExit("Missing homepage in sitemap")
    problems = []
    parsed = {}
    targets = {SITE + path for path in MOVED.values()}
    with ThreadPoolExecutor(4) as pool:
        for url, (status, kind, raw) in zip(sorted(pages), pool.map(fetch, sorted(pages))):
            if status != 200 or kind != "text/html":
                problems.append(f"{url} returned {status} {kind}")
                continue
            page = Links(url)
            page.feed(raw.decode("utf-8"))
            if url == SITE + "/contacts/":
                expected = (
                    b"Basildon and London, United Kingdom<br>",
                    b"Mon to Fri 9:30 AM to 5:30 PM<br>Sat 9:30 AM to 1 PM",
                    b"Monday to Friday<br>9:30 AM to 5:30 PM<br>Saturday<br>9:30 AM to 1 PM",
                    b"Closed on Sunday (UK time)",
                    b"Saturday from 9:30 AM to 1 PM (UK time)",
                )
                if not all(item in raw for item in expected) or b"5:30 am the next day" in raw.lower():
                    problems.append("Contact location or hours differ from the current public details")
            if url in (SITE + "/blog/how-to-add-a-free-ai-chat-to-your-website/",
                       SITE + "/services/ai-chatbot-development/"):
                if (SITE + "/terra-chat/", "") not in page.links:
                    problems.append(f"{url} has no direct chat product link")
                if "/blog/" in url and (SITE + "/terra-chat/", "get-chat") not in page.links:
                    problems.append(f"{url} is missing the chat signup link")
            problems.extend(f"{url}: {issue}" for issue in page.issues)
            parsed[url] = page
            targets.update(dest for dest, _ in page.links)
        hosted = (targets - pages) & HOSTED if origin != SITE else set()
        if hosted:
            print(f'{len(hosted)} hosting-only destinations require the production crawl')
        extra = sorted(targets - pages - hosted)
        for url, (status, kind, _) in zip(extra, pool.map(fetch, extra)):
            if status != 200:
                problems.append(f"Linked resource {url} returned {status} {kind}")
        for source, page in parsed.items():
            for dest, anchor in page.links:
                if anchor and dest in parsed and anchor not in parsed[dest].ids:
                    problems.append(f"{source} links to missing {dest}#{anchor}")
        for old, new in MOVED.items():
            status, location, _ = fetch(SITE + old)
            if status != 301 or urljoin(SITE + old, location) != SITE + new:
                problems.append(f"{old} expected 301 to {new}, got {status} {location}")
    status, _, raw = fetch(SITE + "/missing-page-crawl-check/")
    if status != 404 or b"Page not found" not in raw or b'href="/contacts/"' not in raw:
        problems.append(f"Missing URL did not serve the site's 404 page ({status})")
    print(f"{len(parsed)} sitemap pages, {len(targets)} destinations, {len(MOVED)} redirects, {len(problems)} failures")
    for problem in sorted(problems):
        print(problem)
    return int(bool(problems))


if __name__ == "__main__":
    raise SystemExit(main())
