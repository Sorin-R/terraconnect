"""Check rendered descriptions, and optionally search titles and canonical URLs."""

import argparse
import json
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit
from urllib.request import urlopen
from xml.etree import ElementTree

SITE = "https://terraconnect.co.uk"
QUOTE = "/get-a-quote/"
SERVICES = ("backend-systems", "web-development", "ai-integration", "app-development", "ai-chatbots")


class SnippetParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.descriptions = []
        self.titles = []
        self.canonicals = []
        self.in_title = False
        self.in_head = False

    def handle_starttag(self, tag, attrs):
        if tag == "head":
            self.in_head = True
        if not self.in_head:
            return
        attributes = dict(attrs)
        if tag == "meta" and (attributes.get("name") or "").lower() == "description":
            self.descriptions.append(attributes.get("content") or "")
        if tag == "link" and "canonical" in (attributes.get("rel") or "").lower().split():
            self.canonicals.append(attributes.get("href") or "")
        if tag == "title":
            self.titles.append("")
            self.in_title = True

    def handle_data(self, data):
        if self.in_title:
            self.titles[-1] += data

    def handle_endtag(self, tag):
        if tag == "title":
            self.in_title = False
        if tag == "head":
            self.in_head = False


def page_urls(local, snippets):
    if local and not snippets:
        catalog = Path(__file__).resolve().parents[1] / "content" / "catalog.json"
        pages = json.loads(catalog.read_text(encoding="utf-8"))["pages"]
        return [local + page["path"] for page in pages.values()]

    sitemap_url = local + "/sitemap.php" if local else SITE + "/sitemap.xml"
    with urlopen(sitemap_url, timeout=20) as response:
        sitemap = ElementTree.parse(response)
    urls = [loc.text for loc in sitemap.findall("{*}url/{*}loc")]
    if not urls:
        raise SystemExit("No pages found")
    for url in urls:
        if not url.startswith(SITE + "/") or urlsplit(url).query or urlsplit(url).fragment:
            raise SystemExit(f"Unexpected sitemap URL: {url}")
    if snippets:
        if SITE + QUOTE not in urls:
            raise SystemExit("Missing canonical quote page in sitemap")
        urls.extend(SITE + QUOTE + "?service=" + service for service in SERVICES)
    return [local + url[len(SITE):] for url in urls] if local else urls


def check(url, snippets, seen):
    with urlopen(url, timeout=20) as response:
        if response.url != url:
            return f"redirected to {response.url}"
        parser = SnippetParser()
        parser.feed(response.read().decode("utf-8"))
        parser.close()
    if len(parser.descriptions) != 1:
        return f"found {len(parser.descriptions)} description tags"
    description = parser.descriptions[0]
    if not 70 <= len(description) <= 160:
        return f"description has {len(description)} characters"
    if not snippets:
        return
    if len(parser.titles) != 1:
        return f"found {len(parser.titles)} title tags"
    title = " ".join(parser.titles[0].split())
    if not 40 <= len(title) <= 60:
        return f"title has {len(title)} characters"
    page = urlsplit(url)
    if parser.canonicals != [SITE + page.path]:
        return f"unexpected canonical links: {parser.canonicals}"
    # Service links select a form option and share the base page's search result.
    for label, value in (("title", title), ("description", description)):
        key = (label, value.casefold())
        if page.query:
            if seen.get(key) != QUOTE:
                return f"{label} differs from the canonical quote page"
        elif key in seen:
            return f"duplicate {label} from {seen[key]}"
        else:
            seen[key] = page.path


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--local", metavar="ORIGIN", help="Check a local PHP server instead of production")
    parser.add_argument("--snippets", action="store_true", help="Check sitemap titles (40-60), uniqueness, canonical links and quote variants")
    args = parser.parse_args()
    urls = page_urls((args.local or "").rstrip("/"), args.snippets)
    failures = 0
    seen = {}
    for url in urls:
        try:
            issue = check(url, args.snippets, seen)
        except (OSError, UnicodeError) as error:
            issue = str(error)
        if issue:
            failures += 1
            print(f"{url}  {issue}")
    print(f"Checked {len(urls)} URLs, {failures} failures")
    return int(failures > 0)


if __name__ == "__main__":
    raise SystemExit(main())
