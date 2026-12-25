"""Check the public agent surface. --exercise-export uses one temporary client."""
import argparse
import hashlib
import json
import re
from urllib.error import HTTPError
from urllib.parse import urlencode, urlsplit
from urllib.request import Request, build_opener, HTTPRedirectHandler

ORIGIN = 'https://terraconnect.co.uk'
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--local', action='store_true', help='Use the local PHP test router')
parser.add_argument('--port', type=int, default=8174, help='Loopback server port')
parser.add_argument('--apache', action='store_true', help='Test all rewrites on local Apache')
parser.add_argument('--exercise-export', action='store_true')
args = parser.parse_args()
base = f'http://127.0.0.1:{args.port}' if args.local or args.apache else ORIGIN


class NoRedirect(HTTPRedirectHandler):
    def redirect_request(self, *args):
        return None


client = build_opener(NoRedirect)


def request(path, status=200, payload=None, form=None, bearer=None, mime=None):
    if path.startswith(ORIGIN + '/'):
        path = path[len(ORIGIN):]
    assert path.startswith('/') and not path.startswith('//')
    headers = {}
    data = None
    if payload is not None:
        data = json.dumps(payload).encode()
        headers['Content-Type'] = 'application/json'
    if form is not None:
        data = urlencode(form).encode()
        headers['Content-Type'] = 'application/x-www-form-urlencoded'
    if bearer:
        headers['Authorization'] = 'Bearer ' + bearer
    try:
        response = client.open(Request(base + path, data, headers), timeout=18)
    except HTTPError as error:
        response = error
    with response:
        assert response.status == status, (path, response.status, status)
        if mime:
            assert response.headers.get_content_type() == mime, (path, response.headers.get('Content-Type'))
        if path in ['/agent/register.php', '/agent/token.php', '/agent/export.php', '/agent/revoke.php']:
            assert 'no-store' in ','.join(response.headers.get_all('Cache-Control', [])), path
        if (args.apache or not args.local) and path == '/.well-known/ai-catalog.json':
            assert response.headers.get('Access-Control-Allow-Origin') == '*'
        return response.read()


def document(path, **kw):
    return json.loads(request(path, **kw))


def check_representations():
    # Alternate representations on the same URL also catch cache contamination.
    policy = next(line.partition(':')[2].strip() for line in request('/robots.txt').decode().splitlines()
                  if line.startswith('Content-Signal:'))
    for accept in ('text/html', 'text/markdown', '*/*'):
        with client.open(Request(base + '/', headers={'Accept': accept}), timeout=20) as res:
            mime = 'text/markdown' if accept == 'text/markdown' else 'text/html'
            assert res.status == 200 and res.headers.get_content_type() == mime, (accept, res.status, res.headers)
            assert 'accept' in [token.strip().lower() for field in res.headers.get_all('Vary', []) for token in field.split(',')]
            assert res.headers.get('Content-Signal') == policy
            assert any('/.well-known/search>' in line and 'rel="search"' in line
                       for line in res.headers.get_all('Link', []))
            content = res.read().strip()
            if mime == 'text/markdown':
                front, separator, page = content.partition(b'\n---\n\n')
                assert separator and front.startswith(b'---\nagent:\n') and page.startswith(b'# ')
                discovery = {}
                for line in front.decode().splitlines()[2:]:
                    key, value = line.strip().split(': ', 1)
                    discovery[key] = json.loads(value)
                assert discovery['endpoint'] == ORIGIN + '/.well-known/search?q={query}'
                assert discovery['method'] == 'GET' and discovery['instructions']
                assert discovery['documentation'] == ORIGIN + '/agent/guide.md'
                assert int(res.headers.get('X-Markdown-Tokens', 0)) > 0
                assert b'<html' not in content.lower()
            else:
                assert b'<html' in content.lower() and b'<main' in content.lower()
    print('HTML default, Markdown, Vary, search link and content signals OK')


if args.apache or not args.local:  # The PHP development server does not apply .htaccess.
    check_representations()

home = request('/')
assert b'document.modelContext.registerTool(' in home and b'agent:endpoint' in home
search = '/.well-known/search'
# A 200 Markdown page alone is not sufficient to identify search results.
for query in ('about', 'zzzxynonexistenttest'):
    url = base + search + '?' + urlencode({'q': query, 'limit': 1})
    with client.open(Request(url, headers={'Accept': 'text/markdown'}), timeout=18) as res:
        assert res.status == 200 and res.headers.get_content_type() == 'text/markdown'
        results = res.read()
        assert results.startswith(b'# Search results\n\n'), results[:80]
        if query == 'about':
            assert b'/about-us/' in results and results.count(b'## [') == 1
        else:
            assert b'No matching pages.' in results
assert request(search, mime='text/markdown').startswith(b'# Search Terra Connect')
request(search + '?q[]=bad', 400)
request(search + '?q=ai&limit=11', 400)
links = document('/.well-known/api-catalog', mime='application/linkset+json')['linkset']
api = next(row for row in links if row['anchor'] == ORIGIN + search)
assert search in document(api['service-desc'][0]['href'])['paths']
assert request(api['service-doc'][0]['href'])
count = document(api['status'][0]['href'])['pages']
assert count > 0
print('Public search, API catalogue and WebMCP markup OK, indexed pages:', count)
if args.apache or not args.local:  # These routes are served by the production rewrite rules.
    directory = request('/llms.txt', mime='text/plain').decode()
    urls = re.findall(r'\]\((https://terraconnect\.co\.uk/[^)]*index\.md)\)', directory)
    assert len(set(urls)) == len(urls) == count and ORIGIN + '/index.md' in urls
    rpc = {'jsonrpc': '2.0', 'id': 1, 'method': 'resources/read', 'params': {'uri': ORIGIN + '/llms.txt'}}
    assert document('/mcp', payload=rpc)['result']['contents'][0]['text'] == directory
    for url in urls:
        with client.open(Request(base + url[len(ORIGIN):], headers={'Accept': '*/*'}), timeout=18) as res:
            assert res.status == 200 and res.headers.get_content_type() == 'text/markdown', url
            assert 'noindex' in res.headers.get('X-Robots-Tag', '').lower(), url
            canonical = url.removesuffix('index.md')
            assert any(f'<{canonical}>; rel="canonical"' in h for h in res.headers.get_all('Link', [])), url
            data = res.read()
            assert data.startswith(b'---\nagent:\n') and b'\n---\n\n# ' in data, url
            assert ('Source: ' + canonical + '\n').encode() in data, url
            assert int(res.headers.get('X-Markdown-Tokens', 0)) == (len(data) + 3) // 4, url
    assert request('/index.md?path=/about-us/') == request('/index.md')
    request('/missing-markdown-test-page/index.md', 404)
    print('Direct Markdown, canonical links and MCP directory OK:', len(urls))
skills = document('/.well-known/agent-skills/index.json')['skills']
assert skills
for skill in skills:
    digest = hashlib.sha256(request(skill['url'])).hexdigest()
    assert skill['digest'] == 'sha256:' + digest
for entry in document('/.well-known/ai-catalog.json')['entries']:
    assert entry['identifier'].startswith('urn:air:terraconnect.co.uk:')
    assert document(entry['url'])['name']
assert document('/.well-known/poppy.json')['organization']['domain'] == urlsplit(ORIGIN).hostname
card = document('/.well-known/agent-card.json')
endpoint = card['supportedInterfaces'][0]['url']
rpc = {'jsonrpc': '2.0', 'id': 1, 'method': 'SendMessage', 'params': {
    'message': {'messageId': 'test', 'role': 'ROLE_USER', 'parts': [{'text': 'mobile applications'}]}}}
message = document(endpoint, payload=rpc)['result']['message']
assert message['role'] == 'ROLE_AGENT' and '/mobile-applications/' in message['parts'][0]['text']
assert document(endpoint, payload=dict(rpc, method='Unsupported'))['error']['code'] == -32601
print('Skills digest, A2A message, ARD links and Poppy website declaration OK')
resource = document('/.well-known/oauth-protected-resource')
meta = document('/.well-known/oauth-authorization-server')
assert resource['authorization_servers'] == [meta['issuer']] == [ORIGIN]
assert document('/.well-known/oauth-protected-resource/agent/export.php') == resource
assert b'client_credentials' in request('/auth.md')
request(resource['resource'], 401)
if args.exercise_export:
    reg = meta['agent_auth']['register_uri']
    request(reg, 400, payload={'type': 'unknown'})
    account = document(reg, status=201, payload={'type': 'anonymous'})
    credentials = {key: account[key] for key in ['client_id', 'client_secret']}
    params = dict(credentials, grant_type='client_credentials', scope='catalog.read')
    token = meta['token_endpoint']
    request(token, 400, form=dict(params, scope='write'))
    request(token, 400, form=dict(params, client_secret='incorrect'))
    access = document(token, form=params)['access_token']
    try:
        pages = document(resource['resource'], bearer=access)['pages']
        assert len(pages) == count
        assert all(set(row) == {'url','title','description','topics'} for row in pages)
        assert all(row['url'].startswith(ORIGIN + '/') and '/admin/' not in row['url'] for row in pages)
    finally:
        request(meta['revocation_endpoint'], form=dict(credentials, token=access))
    request(resource['resource'], 401, bearer=access)
    print('Temporary registration, scope, export and revocation OK')
print('OAuth discovery and unauthenticated access checks OK')

# Local-only protocol and rendering regressions. Never submit test forms or
# register clients on production as part of this suite.
if args.apache:
    from xml.etree import ElementTree
    import html
    sitemap = ElementTree.fromstring(request('/sitemap.xml'))
    paths = [node.text[len(ORIGIN):] for node in sitemap.findall('{*}url/{*}loc')]
    assert len(set(paths)) == len(paths) == count
    assert set(paths) == {url[len(ORIGIN):].removesuffix('index.md') for url in urls}
    index = ElementTree.fromstring(request('/sitemap_index.xml'))
    assert index.findtext('{*}sitemap/{*}loc') == ORIGIN + '/sitemap.xml'
    assert ElementTree.fromstring(request('/sitemap.xml?index=1')).tag.endswith('urlset')

    def call(method, params):
        return document('/mcp', payload={'jsonrpc': '2.0', 'id': 1, 'method': method, 'params': params})

    pages = call('tools/call', {'name': 'list_pages'})['result']['structuredContent']['pages']
    assert {row['path'] for row in pages} == set(paths)
    for row in pages:
        path = row['path']
        body = request(path).decode()
        title = html.unescape(re.search(r'<title[^>]*>(.*?)</title>', body, re.S).group(1))
        assert title.strip() == row['title'], (path, title, row['title'])
        graph = []
        for script in re.findall(r'<script[^>]*type="application/ld\+json"[^>]*>(.*?)</script>', body, re.S):
            data = json.loads(script)
            graph.extend(data if isinstance(data, list) else data.get('@graph', [data]))
        if path != '/':
            crumbs = [n for n in graph if n.get('@type') == 'BreadcrumbList']
            assert len(crumbs) == 1, (path, len(crumbs))
            items = crumbs[0]['itemListElement']
            assert items[-1]['item'] == ORIGIN + path, path
            assert [i['position'] for i in items] == list(range(1, len(items) + 1))
            if path.startswith('/blog/') and path != '/blog/':
                assert items[-2]['item'] == ORIGIN + '/blog/'
        if path.startswith('/services/'):
            assert any(n.get('@type') == 'Service' and n.get('url') == ORIGIN + path for n in graph), path
        for faq in [n for n in graph if n.get('@type') == 'FAQPage']:
            assert all(q['name'] and q['acceptedAnswer']['text'] for q in faq['mainEntity']), path

    assert request('/icon/site.webmanifest', mime='application/manifest+json')
    for path in ['/build-tools/assets.json', '/includes/header.php', '/tools/cms-test.php', '/content/catalog.json']:
        request(path, 403)
    with client.open(Request(base + '/', headers={'Accept': 'text/html, text/markdown;q=0'}), timeout=15) as res:
        assert res.headers.get_content_type() == 'text/html'
        assert 'object-src' in res.headers.get('Content-Security-Policy', '')
        assert 'X-Powered-By' not in res.headers
    assert document('/mcp', payload=[])['error']['code'] == -32600
    assert document('/mcp', payload={})['error']['code'] == -32600
    assert document('/mcp', payload={'id': 1, 'method': 'ping'})['error']['code'] == -32600
    assert call('tools/call', {'name': 'get_page', 'arguments': {}})['error']['code'] == -32602
    assert call('tools/call', {'name': 'get_page', 'arguments': {'path': []}})['error']['code'] == -32602
    assert call('resources/read', {'uri': 1})['error']['code'] == -32602
    request('/mcp', 415, form={'unknown': 1})
    request('/mcp', 413, payload={'data': 'a' * 65537})
    request('/mcp', 202, payload={'jsonrpc': '2.0', 'method': 'notifications/initialized'})
    batch = [{'jsonrpc': '2.0', 'id': i, 'method': 'tools/call',
              'params': {'name': 'get_page', 'arguments': {'path': path}}}
             for i, path in enumerate(['/mobile-applications/', '/contacts/'])]
    responses = document('/mcp?edit=1', payload=batch)
    for item, path in zip(responses, ['/mobile-applications/', '/contacts/']):
        md = item['result']['content'][0]['text']
        assert 'Source: ' + ORIGIN + path + '\n' in md and 'data-cms-' not in md
        assert '### ' in md, path
    print('Sitemap, JSON-LD, public titles, FAQ Markdown, response headers and RPC validation OK')
