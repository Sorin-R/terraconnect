import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { parse } from 'parse5';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const config = JSON.parse(fs.readFileSync(path.join(root, 'build-tools/assets.json')));
const registryPath = path.join(root, 'content/fields.json');
const registry = fs.existsSync(registryPath)
    ? JSON.parse(fs.readFileSync(registryPath, 'utf8'))
    : { version: 1, pages: {}, fields: {} };
const publicPages = config.pages.filter(p => !p.startsWith('admin/') && (p.endsWith('/index.php') || p === 'index.php'));
const files = [...publicPages, 'includes/header.php', 'includes/footer.php', 'includes/technologies.php'];
const updates = [];
const inline = new Set(['br', 'strong', 'em', 'b', 'i', 'u', 's', 'a', 'code']);
const semantic = new Set(['h1','h2','h3','h4','h5','h6','p','li','a','button','label','summary','dt','dd','figcaption','span','strong','em','small','address','legend','td','th','time','title','option']);
const ignore = new Set(['script','style','noscript','svg','math','canvas','template','textarea']);
const attr = (node, name) => node.attrs?.find(a => a.name === name)?.value || '';
const children = node => node.childNodes || [];
const text = node => node.nodeName === '#text' ? node.value : children(node).map(text).join('');
const normalize = value => value.replace(/\s+/g, ' ').trim();
const phpQuote = value => "'" + value.replaceAll('\\', '\\\\').replaceAll("'", "\\'") + "'";
const esc = value => value.replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;');
const parentWith = (node, predicate) => {
    for (let current = node.parentNode; current; current = current.parentNode) if (predicate(current)) return current;
    return null;
};
function numberFor(node) {
    const tile = parentWith(node, n => /\bhome3d-tile\b/.test(attr(n, 'class')));
    if (!tile) return null;
    const find = n => n.tagName === 'h3' ? normalize(text(n)) : children(n).map(find).find(Boolean);
    return find(tile);
}
function safeInline(node) {
    return children(node).every(child => child.nodeName === '#text' ||
        (inline.has(child.tagName) && !attr(child, 'class') && safeInline(child)));
}
function nextId(scope) {
    let n = 1;
    while (registry.fields[scope + '.f' + String(n).padStart(4, '0')]) n++;
    return scope + '.f' + String(n).padStart(4, '0');
}
function register(scope, tag, seed, raw, kind, label, alias, attribute = '') {
    const id = alias || nextId(scope);
    let field = registry.fields[id];
    if (!field) {
        field = registry.fields[id] = {
            scope, tag, kind, seed, label, max: kind === 'url' ? 2048 : /^h[1-6]/.test(tag) ? 1500 : 20000,
            attribute, variants: {},
        };
    }
    const variant = 'v' + (Object.keys(field.variants).length + 1);
    field.variants[variant] = raw;
    return { id, variant };
}

for (const file of files) {
    let source = fs.readFileSync(path.join(root, file), 'utf8');
    const isPage = publicPages.includes(file);
    const scope = isPage ? (file === 'index.php' ? 'home' : path.dirname(file).replaceAll('/', '.'))
        : 'global.' + path.basename(file, '.php');
    const masked = source.replace(/<\?(?:php|=)[\s\S]*?\?>/g, block => block.replace(/[^\r\n]/g, ' '));
    const tree = parse(masked, { sourceCodeLocationInfo: true, scriptingEnabled: true });
    if (isPage) {
        const find = (node, tag) => node.tagName === tag ? node : children(node).map(n => find(n, tag)).find(Boolean);
        const title = find(tree, 'title');
        registry.pages[scope] ??= {
            id: scope, path: file === 'index.php' ? '/' : '/' + path.dirname(file) + '/',
            title: title ? normalize(text(title)) : scope,
        };
    }
    const edits = [];
    function insert(position, value) { edits.push({ start: position, end: position, value }); }
    function startEnd(node) {
        const end = node.sourceCodeLocation.startTag.endOffset;
        return source[end - 2] === '/' ? end - 2 : end - 1;
    }
    function bindings(node) {
        const loc = node.sourceCodeLocation;
        if (!loc?.startTag || source.slice(loc.startTag.startOffset, loc.startTag.endOffset).includes('tc_cms_')) return;
        const bound = {};
        for (const name of ['alt', 'placeholder', 'href']) {
            const value = attr(node, name), a = loc.attrs?.[name];
            if (!value || !a || (name === 'href' && node.tagName !== 'a')) continue;
            const raw = source.slice(a.startOffset, a.endOffset);
            if (raw.includes('<?')) continue;
            const registered = register(scope, node.tagName, value, value, name === 'href' ? 'url' : 'text',
                (name === 'href' ? 'Link URL: ' : name === 'alt' ? 'Image description: ' : 'Placeholder: ') + value.slice(0, 70), null, name);
            bound[name] = registered.id;
            edits.push({ start: a.startOffset, end: a.endOffset, value: name + '="<?= tc_cms_attribute(' + phpQuote(registered.id) + ') ?>"' });
        }
        if (node.tagName === 'meta' && ['description','og:title','og:description','twitter:title','twitter:description'].includes(attr(node,'name') || attr(node,'property'))) {
            const a = loc.attrs?.content, value = attr(node, 'content');
            if (a && value && !source.slice(a.startOffset,a.endOffset).includes('<?')) {
                const registered = register(scope, 'meta', value, value, 'text', attr(node,'name') || attr(node,'property'), null, 'content');
                bound.content = registered.id;
                edits.push({ start: a.startOffset, end: a.endOffset, value: 'content="<?= tc_cms_attribute(' + phpQuote(registered.id) + ') ?>"' });
            }
        }
        if (Object.keys(bound).length) insert(startEnd(node), '<?= tc_cms_bindings(' + '[' + Object.entries(bound).map(([key,id])=>phpQuote(key)+' => '+phpQuote(id)).join(', ') + ']' + ') ?>');
    }
    function walk(node) {
        if (ignore.has(node.tagName) || node.nodeName === '#comment') return;
        const loc = node.sourceCodeLocation;
        if (node.tagName) bindings(node);
        const ownClass = attr(node, 'class');
        if (/home3d-camera-(?:hint|count)|home3d-quote-status|menu-glyph|step-number/.test(ownClass)) return;
        const hasPhp = loc?.startTag && source.slice(loc.startTag.startOffset, loc.endTag?.endOffset || loc.endOffset).includes('tc_cms_');
        const innerStart = loc?.startTag?.endOffset, innerEnd = loc?.endTag?.startOffset;
        if (!hasPhp && semantic.has(node.tagName) && innerStart !== undefined && innerEnd !== undefined && safeInline(node)) {
            const raw = source.slice(innerStart, innerEnd);
            const plain = normalize(text(node));
            // Structural numbering and glyph-only controls are not prose.
            if (plain && /\p{L}/u.test(plain) && !raw.includes('<?')) {
                const rich = ['p','li','dd','dt','figcaption','blockquote','td','th'].includes(node.tagName) || children(node).some(n => n.tagName);
                const tag = node.tagName === 'span' && parentWith(node, n => /^h[1-6]$/.test(n.tagName))
                    ? parentWith(node, n => /^h[1-6]$/.test(n.tagName)).tagName + ' > span' : node.tagName;
                const number = node.tagName === 'p' ? numberFor(node) : null;
                const alias = number ? 'home.process.step-' + number + '.title' : null;
                const registered = register(scope, tag, rich ? raw : plain, raw, rich ? 'rich' : 'text', tag.toUpperCase() + ': ' + plain.slice(0, 80), alias);
                insert(startEnd(node), '<?= tc_cms_attrs(' + phpQuote(registered.id) + ', ' + phpQuote(registered.variant) + ') ?>');
                edits.push({ start: innerStart, end: innerEnd, value: '<?= tc_cms_content(' + phpQuote(registered.id) + ', ' + phpQuote(registered.variant) + ') ?>' });
                return;
            }
        }
        for (const child of children(node)) {
            if (child.nodeName === '#text' && loc && !['html','head','body'].includes(node.tagName)) {
                const plain = normalize(child.value), childLoc = child.sourceCodeLocation;
                if (plain && /\p{L}/u.test(plain) && childLoc) {
                    const raw = source.slice(childLoc.startOffset, childLoc.endOffset);
                    if (raw.includes('<?') || !raw.trim() || raw.includes('tc_cms_')) continue;
                    const registered = register(scope, node.tagName + ' > span', plain, raw, 'text', node.tagName.toUpperCase() + ': ' + plain.slice(0,80));
                    edits.push({ start: childLoc.startOffset, end: childLoc.endOffset, value: '<span<?= tc_cms_attrs(' + phpQuote(registered.id) + ', ' + phpQuote(registered.variant) + ') ?>><?= tc_cms_content(' + phpQuote(registered.id) + ', ' + phpQuote(registered.variant) + ') ?></span>' });
                }
            } else walk(child);
        }
    }
    walk(tree);
    edits.sort((a,b) => b.start - a.start || b.end - a.end);
    let previous = Infinity;
    for (const edit of edits) {
        if (edit.end > previous) throw Error('Overlapping content markers in ' + file);
        source = source.slice(0,edit.start) + edit.value + source.slice(edit.end);
        previous = edit.start;
    }
    if (isPage && !source.includes('tc_cms_boot(')) {
        source = "<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot(" + phpQuote(scope) + "); ?>\n" + source;
    }
    if (file === 'includes/header.php' && !source.includes('tc_cms_toolbar()')) source += '\n<?= tc_cms_toolbar() ?>\n';
    updates.push({ file, source });
}
fs.mkdirSync(path.dirname(registryPath), { recursive: true });
fs.writeFileSync(registryPath, JSON.stringify(registry, null, 2) + '\n');
const catalog = { version: registry.version, pages: registry.pages, scopes: {}, fieldScopes: {} };
const grouped = {};
for (const [id, field] of Object.entries(registry.fields)) {
    (grouped[field.scope] ??= {})[id] = field;
    catalog.fieldScopes[id] = field.scope;
}
fs.mkdirSync(path.join(root, 'content/scopes'), { recursive: true });
for (const [scope, fields] of Object.entries(grouped)) {
    const file = 'scopes/' + scope + '.json';
    catalog.scopes[scope] = file;
    fs.writeFileSync(path.join(root, 'content', file), JSON.stringify(fields) + '\n');
}
fs.writeFileSync(path.join(root,'content/catalog.json'), JSON.stringify(catalog) + '\n');
for (const {file,source} of updates) fs.writeFileSync(path.join(root,file),source);
console.log(JSON.stringify({ pages: Object.keys(registry.pages).length, fields: Object.keys(registry.fields).length, templates: updates.length }));
