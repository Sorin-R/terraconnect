"""Stage the Marketing Desk links for files maintained only on Hostinger.

/free-tools/, /terra-desk/, /terra-forms/ and /terra-chat/, llms.txt and the
CMS catalogue have changes on Hostinger that are not in git, so a git deploy
cannot update them. Run this from public_html with a new output directory
outside the web root:

    python3 tools/stage-marketing-desk-links.py ../marketing-desk-staged

It writes edited copies only and changes nothing on the site. Compare the copies
with the live files, run php -l on the PHP files, and then copy them over by hand.
Running it again on files that already have the links reports them as done.
"""
import json
import sys
from pathlib import Path

PAGE = '/marketing-desk/'

ICON = ('<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" '
        'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11v2a1 1 0 0 0 1 1h3l6 4V6L7 10H4'
        'a1 1 0 0 0-1 1Zm14-3a5 5 0 0 1 0 8M7 14l1 5h3l-1-5"/></svg>')

CARD = '''
                    <article class="tc-product" id="marketing-desk">
                        <div class="tc-product-tag">''' + ICON + '''AI marketing</div>
                        <h2><a href="/marketing-desk/">Marketing Desk</a></h2>
                        <p>Plan your week, write posts for each network and publish them after you approve.</p>
                        <a class="tc-explore focus-ring" href="/marketing-desk/">Explore Marketing Desk <span aria-hidden="true">→</span></a>
                        <div class="tc-choices">
                            <a href="https://github.com/Sorin-R/Marketing-Desk" aria-label="Marketing Desk on GitHub">GitHub <span aria-hidden="true">↗</span></a>
                            <a href="/marketing-desk/#installation" aria-label="How to install Marketing Desk">How to install</a>
                        </div>
                    </article>'''

SEPARATE = ('\n                    <p><a href="/marketing-desk/">Marketing Desk</a> is a separate tool for your marketing. '
            'It plans and writes your social media posts. It does not connect to the three tools above.</p>')

ITEM = ',{"@type":"ListItem","position":4,"url":"https://terraconnect.co.uk/marketing-desk/","name":"Marketing Desk"}'

LLMS = ('- [Marketing Desk](https://terraconnect.co.uk/marketing-desk/): free, open-source AI marketing assistant for your own '
        'computer or server. Plans the week, writes a version of each post for each network, makes pictures and short videos, '
        'and publishes only after you approve. AGPL-3.0, version 0.1.2 (an early release).')

DESCRIPTION = ('Build forms with Terra Forms, manage enquiries in Terra Desk, add Terraconnect Chat or plan posts '
               'with Marketing Desk. Free to use, with optional installation.')
CMS_TEXT = {
    'Title': 'Free Tools for Forms, Chat, Sales and Marketing | Terra Connect',
    'Description, Open Graph and X descriptions': DESCRIPTION,
    'Open Graph title': 'Free Website Tools for Forms, Chat, Sales and Marketing | Terra Connect',
    'X title': 'Free Tools for Forms, Chat, Sales and Marketing | Terra Connect',
    'First paragraph': ('Create forms, talk to visitors, manage enquiries and plan your marketing. '
                        'Choose the free tools you need and run them on your own computer, website or server.'),
}

NAV_LINK ='                    <a href="/marketing-desk/">Explore Marketing Desk →</a>\n'


def replace_once(text, old, new):
    if text.count(old) != 1:
        raise ValueError('Unexpected structure near: ' + old[:60])
    return text.replace(old, new)


def free_tools(text):
    if 'id="marketing-desk"' in text:
        return None
    chat = text.index('<article class="tc-product" id="terra-chat">')
    end = text.index('</article>', chat) + len('</article>')
    text = text[:end] + CARD + text[end:]
    together = text.index('id="together"')
    close = text.index('</section>', together)
    last_p = text.rindex('</p>', together, close) + len('</p>')
    text = text[:last_p] + SEPARATE + text[last_p:]
    marker = '"name":"Terraconnect Chat"}'
    collection = text.index('"@type":"CollectionPage"')
    at = text.index(marker, collection) + len(marker)
    return text[:at] + ITEM + text[at:]


def tool_page(text):
    if 'href="/marketing-desk/"' in text:
        return None
    nav = text.index('<nav class="tc-resources tc-bottom"')
    close = text.index('</nav>', nav)
    line_start = text.rindex('\n', nav, close) + 1
    return text[:line_start] + NAV_LINK + text[line_start:]


def llms(text):
    if '/marketing-desk/' in text:
        return None
    lines = text.splitlines(keepends=True)
    for i, line in enumerate(lines):
        if line.startswith('- [Terraconnect Chat]('):
            newline = '\r\n' if line.endswith('\r\n') else '\n'
            lines.insert(i + 1, LLMS + newline)
            return ''.join(lines)
    raise ValueError('No Terraconnect Chat line in llms.txt')


def catalog(text):
    data = json.loads(text)
    pages = data['pages']
    if 'marketing-desk' in pages:
        return None
    pages['marketing-desk'] = {'id': 'marketing-desk', 'path': PAGE,
                               'title': 'Marketing Desk | Free AI Marketing Tool | Terra Connect'}
    tools = pages.get('free-tools', {})
    if 'Forms, Chat and Sales' in tools.get('title', ''):
        tools['title'] = tools['title'].replace('Forms, Chat and Sales', 'Forms, Chat, Sales and Marketing')
    # Keep the generator's compact, single-line format.
    newline = '\r\n' if text.endswith('\r\n') else '\n' if text.endswith('\n') else ''
    return json.dumps(data, ensure_ascii=False, separators=(',', ':')) + newline


STEPS = {
    'free-tools/index.php': free_tools,
    'terra-desk/index.php': tool_page,
    'terra-forms/index.php': tool_page,
    'terra-chat/index.php': tool_page,
    'llms.txt': llms,
    'content/catalog.json': catalog,
}


def main():
    if len(sys.argv) != 2:
        sys.exit(__doc__)
    root = Path.cwd()
    out = Path(sys.argv[1]).resolve()
    if out.exists() or root.resolve() in out.parents:
        sys.exit('Choose a new output directory outside public_html.')
    for name, change in STEPS.items():
        source = root / name
        if not source.is_file():
            print('missing ', name)
            continue
        with source.open(encoding='utf-8', newline='') as handle:
            text = handle.read()
        staged = change(text)
        if staged is None:
            print('done    ', name)
            continue
        target = out / name
        target.parent.mkdir(parents=True, exist_ok=True)
        # Path.write_text has no newline argument before Python 3.10 (Hostinger).
        with target.open('w', encoding='utf-8', newline='') as handle:
            handle.write(staged)
        print('staged  ', name)
    print('\nThese /free-tools/ texts are CMS fields. Change them in the editor (/free-tools/?edit=1):')
    for field, value in CMS_TEXT.items():
        print(f'- {field}: {value}')


if __name__ == '__main__':
    main()
