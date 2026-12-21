"""Prepare scoped changes for Terra product templates maintained only on Hostinger.

Run from public_html with a new output directory outside the web root. This writes
staged copies only. Compare and lint them before replacing any live template.
"""
import json
import re
import sys
from pathlib import Path


def replace_once(text, old, new):
    if text.count(old) != 1:
        raise ValueError('Unexpected template structure: ' + old[:50])
    return text.replace(old, new)


def product_page(text):
    # No verified reviews yet. Describe the page and its subject instead of
    # claiming eligibility for a software app rich result.
    match = re.search(r'<script type="application/ld\+json">(\{[^\n]*?"@type":"SoftwareApplication"[^\n]*?\})</script>', text)
    if not match:
        raise ValueError('Expected an application on a product page')
    app = json.loads(match.group(1))
    if 'review' in app or 'aggregateRating' in app or str(app['offers']['price']) != '0':
        raise ValueError('Review the product data before changing it')
    page = {k: app[k] for k in ('@context', 'name', 'url', 'description', 'image', 'publisher') if k in app}
    page.update({'@type': 'WebPage', 'isAccessibleForFree': True, 'inLanguage': 'en-GB',
                 'about': {'@type': 'Thing', 'name': app['name'], 'url': app['url']}})
    if 'downloadUrl' in app:
        page['relatedLink'] = app['downloadUrl']
    return replace_once(text, match.group(1), json.dumps(page, ensure_ascii=False, separators=(',', ':')))


def dashboard(text):
    # Native popovers preserve the full-size preview without a separate page link.
    pattern = r'<a href="/terra-desk/dashboard.png">(<img src="/terra-desk/dashboard.png"[^>]+>)</a>'
    images = re.findall(pattern, text)
    if len(images) != 1:
        raise ValueError('Expected one dashboard preview')
    image = images[0]
    preview = (
        '<button type="button" popovertarget="desk-preview" aria-label="Enlarge Terra Desk dashboard" '
        'style="display:block;width:100%;margin:0;padding:0;border:0;background:none;cursor:zoom-in">'
        + image + '</button>'
        '<div id="desk-preview" popover style="max-width:96vw;max-height:94vh;padding:8px">'
        '<button type="button" popovertarget="desk-preview" popovertargetaction="hide">Close preview</button>'
        + image.replace('<img ', '<img style="display:block;width:auto;max-width:93vw;height:auto;max-height:82vh" ')
        + '</div>'
    )
    return re.sub(pattern, lambda _: preview, text)


def update(path, text):
    if path.startswith('blog/'):
        start = text.index('"about": {\n        "@type": "SoftwareApplication"')
        end = text.index('\n      }', start) + len('\n      }')
        subject = json.loads(text[start + len('"about": '):end])
        if subject['name'] != 'Terra Desk':
            raise ValueError('Unexpected article subject')
        # The article is an installation guide, not the software listing.
        return dashboard(text[:start] + '"about": {"@type": "Thing", "name": "Terra Desk", '
                         '"url": "https://terraconnect.co.uk/terra-desk/"}' + text[end:])
    if path == 'terra-desk/docs/index.php':
        link = '<a href="http://127.0.0.1:14320/" target="_blank" rel="noopener noreferrer">'
        text = replace_once(text, link + 'Terra Desk on this computer</a>',
                            '<code>http://127.0.0.1:14320/</code> on this computer')
        text = replace_once(text, link + 'the dashboard through the tunnel</a>',
                            '<code>http://127.0.0.1:14320/</code> through the tunnel')
        return dashboard(text)
    return product_page(text)


if __name__ == '__main__':
    output = Path(sys.argv[1]).resolve()
    if output == Path.cwd() or Path.cwd() in output.parents:
        raise ValueError('Stage outside the web root')
    output.mkdir(mode=0o700)
    for folder in ['terra-forms', 'terra-chat', 'terra-desk', 'terra-desk/docs',
                   'blog/how-to-install-terra-desk-with-docker']:
        relative = folder + '/index.php'
        source = Path(relative).read_bytes().decode('utf8')
        target = output / relative
        target.parent.mkdir(parents=True)
        target.write_bytes(update(relative, source).encode('utf8'))
        print(relative)
