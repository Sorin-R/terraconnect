"""Check rendered headings, alt text and Open Graph fields. Report copy metrics separately."""
import argparse
import csv
import re
import sys
from html.parser import HTMLParser
from urllib.request import urlopen
from xml.etree import ElementTree

SITE = 'https://terraconnect.co.uk'
SERVICES = ('backend-systems', 'web-development', 'ai-integration', 'app-development', 'ai-chatbots')


class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.og = {}
        self.images = []
        self.headings = {'h1': [], 'h2': []}
        self.heading = None
        self.body = False
        self.text = []
        self.skip = 0

    def handle_starttag(self, tag, attrs):
        data = dict(attrs)
        if tag in ('style', 'script', 'noscript', 'template', 'svg'):
            self.skip += 1
        if self.skip:
            return
        if tag == 'body':
            self.body = True
        if tag == 'meta' and not self.body:
            key = (data.get('property') or '').lower()
            if key.startswith('og:'):
                self.og.setdefault(key, []).append((data.get('content') or '').strip())
        if tag == 'img':
            self.images.append((data.get('src'), data.get('alt')))
        if tag in self.headings:
            self.heading = tag
            self.headings[tag].append([])
        if self.heading and tag == 'br':
            self.headings[self.heading][-1].append(' ')

    def handle_endtag(self, tag):
        if tag in ('style', 'script', 'noscript', 'template', 'svg'):
            self.skip -= 1
        if tag == self.heading:
            self.heading = None
        if tag == 'body':
            self.body = False

    def handle_data(self, data):
        if self.skip or not self.body:
            return
        self.text.append(data)
        if self.heading:
            self.headings[self.heading][-1].append(data)


def inspect_page(url):
    with urlopen(url, timeout=20) as response:
        if response.status != 200 or response.url != url:
            raise ValueError(f'Unexpected response {response.status} at {response.url}')
        html = response.read().decode('utf-8')
    page = Page()
    page.feed(html)
    page.close()
    problems = []
    if len(page.headings['h1']) != 1 or not page.headings['h2']:
        problems.append('Expected one H1 and at least one H2')
    for tag, groups in page.headings.items():
        for parts in groups:
            heading = ' '.join(''.join(parts).split())
            if not 1 <= len(heading) <= 70:
                problems.append(f'{tag} has {len(heading)} characters')
    for src, alt in page.images:
        # Decorative images may have an intentionally empty alt.
        if alt is None or len(alt) > 100:
            problems.append(f'Check alt for {src}')
    for field in ('title', 'type', 'url', 'description', 'image', 'site_name'):
        values = page.og.get('og:' + field, [])
        if not values or not all(values):
            problems.append(f'Missing og:{field}')
    text = ' '.join(' '.join(page.text).split())
    words = len(re.findall(r"\b\w+(?:[-'’]\w+)*\b", text))
    return len(page.images), words, 100 * len(text) / len(html), problems


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--local', help='Local origin serving the Apache rewrite rules')
    parser.add_argument('--csv', help='Optional per-URL results file')
    args = parser.parse_args()
    origin = (args.local or SITE).rstrip('/')
    with urlopen(origin + '/sitemap.xml', timeout=20) as response:
        urls = [loc.text for loc in ElementTree.parse(response).findall('{*}url/{*}loc')]
    if not urls or any(not url.startswith(SITE + '/') for url in urls):
        raise SystemExit('Unexpected sitemap')
    urls.extend(SITE + '/get-a-quote/?service=' + service for service in SERVICES)
    rows = []
    for url in urls:
        try:
            count, words, ratio, issues = inspect_page(origin + url[len(SITE):])
        except (OSError, ValueError) as error:
            count, words, ratio, issues = 0, 0, 0, [str(error)]
        if issues or words < 400 or ratio < 10:
            print(url, words, f'{ratio:.2f}%', *issues)
        rows.append((url, count, words, round(ratio, 2), ' | '.join(issues)))
    if args.csv:
        with open(args.csv, 'w', encoding='utf-8-sig', newline='') as output:
            writer = csv.writer(output)
            writer.writerow(['URL', 'Images', 'Body words', 'Text to HTML (%)', 'Issues'])
            writer.writerows(rows)
    failures = sum(bool(row[-1]) for row in rows)
    print(f'{len(rows)} URLs, {sum(row[1] for row in rows)} images, {failures} failing URLs')
    print('Estimates include navigation and footer. Review short pages individually.')
    return int(failures > 0)


if __name__ == '__main__':
    sys.exit(main())
