"""Audit public HTML as Twitterbot. Report repeated H2s separately across pages."""
import argparse
from collections import Counter, defaultdict
from html.parser import HTMLParser
from urllib.parse import urlsplit
from urllib.request import Request, urlopen
from xml.etree import ElementTree

SITE = "https://terraconnect.co.uk"
SERVICES = ("backend-systems", "web-development", "ai-integration", "app-development", "ai-chatbots")
FIELDS = ("card", "site", "creator", "title", "description", "image", "image:alt")


class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.meta = defaultdict(list)
        self.headings = []
        self.in_head = self.in_h2 = False

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "head":
            self.in_head = True
        if self.in_head and tag == "meta":
            key = (a.get("name") or "").lower()
            if key.startswith("twitter:"):
                self.meta[key[8:]].append((a.get("content") or "").strip())
        if tag == "h2":
            self.in_h2 = True
            self.headings.append("")
        if self.in_h2 and tag == "br":
            self.headings[-1] += " "

    def handle_data(self, data):
        if self.in_h2:
            self.headings[-1] += data

    def handle_endtag(self, tag):
        if tag == "head":
            self.in_head = False
        if tag == "h2":
            self.in_h2 = False


def fetch(url):
    with urlopen(Request(url, headers={"User-Agent": "Twitterbot/1.0"}), timeout=20) as response:
        if response.status != 200 or response.url != url:
            raise ValueError(f"unexpected response {response.status} at {response.url}")
        return response.headers.get_content_type(), response.read(5 * 1024 * 1024)


def check_image(image, origin):
    if not image.startswith(SITE + "/"):
        raise ValueError("expected an absolute HTTPS image on the site")
    mime, body = fetch(origin + image[len(SITE):])
    signatures = {"image/png": b"\x89PNG\r\n\x1a\n", "image/jpeg": b"\xff\xd8\xff",
                  "image/webp": b"RIFF", "image/gif": b"GIF8"}
    if mime not in signatures or not body.startswith(signatures[mime]):
        raise ValueError(f"unsupported image or invalid response ({mime})")
    if mime == "image/webp" and body[8:12] != b"WEBP":
        raise ValueError("invalid WebP")
    if len(body) >= 5 * 1024 * 1024:
        raise ValueError("image must be smaller than 5 MB")


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--local", help="Origin of a local PHP test server")
    origin = (parser.parse_args().local or SITE).rstrip("/")
    _, xml = fetch(origin + ("/sitemap.xml" if origin == SITE else "/sitemap.php"))
    locations = [node.text for node in ElementTree.fromstring(xml).findall("{*}url/{*}loc")]
    if not locations or any(not url.startswith(SITE + "/") for url in locations):
        raise SystemExit("Missing pages or unexpected domain in sitemap")
    paths = [url[len(SITE):] for url in locations]
    paths.extend("/get-a-quote/?service=" + service for service in SERVICES)
    images = set()
    headings = defaultdict(list)
    failures = []
    for path in paths:
        try:
            mime, body = fetch(origin + path)
            if mime != "text/html":
                raise ValueError(f"expected HTML, found {mime}")
            page = Page()
            page.feed(body.decode("utf-8"))
            page.close()
            for key in FIELDS:
                values = page.meta[key]
                if len(values) != 1 or not values[0]:
                    failures.append((path, f"expected one non-empty twitter:{key}"))
            if page.meta["card"] != ["summary_large_image"]:
                failures.append((path, "unexpected card type"))
            for key, limit in (("title", 70), ("description", 200)):
                if any(len(text) > limit for text in page.meta[key]):
                    failures.append((path, f"twitter:{key} exceeds {limit} characters"))
            images.update(page.meta["image"])
            counts = Counter(" ".join(h.split()).casefold() for h in page.headings)
            for text, count in counts.items():
                if not text or count > 1:
                    failures.append((path, f"empty or repeated H2: {text}"))
                if not urlsplit(path).query:
                    headings[text].append(path)
        except (OSError, ValueError) as error:
            failures.append((path, str(error)))
    for image in sorted(images):
        try:
            check_image(image, origin)
        except (OSError, ValueError) as error:
            failures.append((image, str(error)))
    # Repeated labels on different URLs may be appropriate for a shared UI.
    repeated = {h: pages for h, pages in headings.items() if len(pages) > 1}
    for h, pages in repeated.items():
        print(f"Review shared H2 {h!r} on {', '.join(pages)}")
    for path, issue in failures:
        print(path, issue)
    print(f"{len(paths)} URLs, {len(images)} images, {len(repeated)} shared H2 groups, {len(failures)} failures")
    return int(bool(failures))


if __name__ == "__main__":
    raise SystemExit(main())
