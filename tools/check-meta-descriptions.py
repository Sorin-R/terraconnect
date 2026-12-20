"""Check rendered meta descriptions with Python 3, using only the standard library."""

import argparse
import json
from html.parser import HTMLParser
from pathlib import Path
from urllib.request import urlopen
from xml.etree import ElementTree


class DescriptionParser(HTMLParser):
    def __init__(self):
        super().__init__()
        self.descriptions = []

    def handle_starttag(self, tag, attrs):
        attributes = dict(attrs)
        if tag == "meta" and (attributes.get("name") or "").lower() == "description":
            self.descriptions.append(attributes.get("content") or "")


def page_urls(local):
    if local:
        catalog = Path(__file__).resolve().parents[1] / "content" / "catalog.json"
        pages = json.loads(catalog.read_text(encoding="utf-8"))["pages"]
        return [local.rstrip("/") + page["path"] for page in pages.values()]

    with urlopen("https://terraconnect.co.uk/sitemap.xml", timeout=20) as response:
        sitemap = ElementTree.parse(response)
    return [loc.text for loc in sitemap.findall("{*}url/{*}loc")]


def check(url):
    with urlopen(url, timeout=20) as response:
        if response.url != url:
            return f"redirected to {response.url}"
        parser = DescriptionParser()
        parser.feed(response.read().decode("utf-8"))
        parser.close()
    if len(parser.descriptions) != 1:
        return f"found {len(parser.descriptions)} description tags"
    description = parser.descriptions[0]
    if not 70 <= len(description) <= 160:
        return f"{len(description)} characters"


def main():
    args = argparse.ArgumentParser(description=__doc__)
    args.add_argument("--local", metavar="ORIGIN", help="Check CMS pages on a local PHP server instead of the live sitemap")
    urls = page_urls(args.parse_args().local)
    if not urls:
        raise SystemExit("No pages found")
    failures = 0
    for url in urls:
        try:
            issue = check(url)
        except (OSError, UnicodeError) as error:
            issue = str(error)
        if issue:
            failures += 1
            print(f"{url}  {issue}")
    print(f"Checked {len(urls)} pages, {failures} failures (expected one description of 70-160 characters per page)")
    return int(failures > 0)


if __name__ == "__main__":
    raise SystemExit(main())
