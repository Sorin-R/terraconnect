// Builds src/generated/content.json from the site's PHP pages, so the 3D world always shows
// the same text as the 2D site. Runs automatically before `vite build`.
//
//   node scripts/extract-content.mjs
//
// Each page becomes { path, title, description, sections: [{ heading, html }] } with HTML
// reduced to a safe whitelist of tags. Room-specific extras (portfolio cards, team members,
// form markup) are pulled out with targeted selectors.
import { readFileSync, writeFileSync, mkdirSync, existsSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { parse } from 'node-html-parser';

const here = dirname(fileURLToPath(import.meta.url));
const SITE = join(here, '..', '..');
const OUT = join(here, '..', 'src', 'generated', 'content.json');
const { fieldScopes } = JSON.parse(readFileSync(join(SITE, 'content', 'catalog.json'), 'utf8'));
const scopes = new Map();
function cmsField(id) {
  const scope = fieldScopes[id];
  if (!scope || !/^[\w.-]+$/.test(scope)) return undefined;
  if (!scopes.has(scope)) {
    scopes.set(scope, JSON.parse(readFileSync(join(SITE, 'content', 'scopes', scope + '.json'), 'utf8')));
  }
  return scopes.get(scope)[id];
}

const ROOMS = {
  hub: ['/'],
  services: [
    '/services/ai-consulting-strategy/', '/services/ai-workflow-automation/', '/services/marketing-automation-services/',
    '/services/web-app-development/', '/services/ecommerce-development/', '/services/custom-software-development/',
    '/services/ios-app-development/', '/services/android-app-development/', '/services/react-native-app-development/',
    '/services/cross-platform-app-development/',
  ],
  servicesHub: ['/our-services/'],
  solutions: [
    '/frontend-development/', '/backend-development/', '/mobile-applications/',
    '/ai-automation-agency/', '/ai-workflow-automation/', '/marketing-automation-services/',
  ],
  process: [
    '/process/initial-consultation/', '/process/optimal-solutions/', '/process/design-user-interface/',
    '/process/working-prototype/', '/process/agile-development/', '/process/quality-assurance/',
    '/process/launch-product/', '/process/support-updates/',
  ],
  about: ['/about-us/'],
  portfolio: ['/portfolio/'],
  contact: ['/contacts/', '/get-a-quote/'],
  legal: [
    '/privacy-policy/', '/cookie-policy/', '/terms-of-service/', '/accessibility-statement/', '/security-policy/',
    '/data-processing-agreement/', '/subprocessor-list/', '/service-level-agreement/', '/cancellation-policy/',
    '/complaints-policy/', '/anti-spam-policy/', '/intellectual-property-policy/',
  ],
};

/* ---------------- Sanitising ---------------- */
const KEEP = new Set(['h2', 'h3', 'h4', 'p', 'ul', 'ol', 'li', 'a', 'strong', 'b', 'em', 'i', 'br', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'blockquote', 'dl', 'dt', 'dd']);
const DROP = new Set(['script', 'style', 'noscript', 'svg', 'img', 'picture', 'iframe', 'audio', 'video', 'form', 'button', 'input', 'select', 'textarea', 'nav', 'figure', 'object', 'embed', 'math', 'template']);
const esc = (s) => s.replace(/&(?!(#\d+|#x[\da-f]+|[a-z]+);)/gi, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const attr = (s) => s.replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');

function safeHref(href = '') {
  href = href.trim();
  if (/[\s\p{C}\\]/u.test(href) || !/^(https?:\/\/|mailto:|tel:|\/(?!\/)|#)/i.test(href)) return null;
  try {
    const url = new URL(href, 'https://terraconnect.co.uk/');
    return url.username || url.password ? null : href;
  } catch { return null; }
}

function clean(node) {
  if (node.nodeType === 3) return esc(node.rawText.replace(/\s+/g, ' '));
  if (node.nodeType !== 1) return '';
  const tag = node.rawTagName?.toLowerCase();
  if (!tag || DROP.has(tag) || node.getAttribute('aria-hidden') === 'true') return '';
  if (node.classList?.contains('sr-only') || node.classList?.contains('visually-hidden')) return '';
  const inner = node.childNodes.map(clean).join('');
  if (!KEEP.has(tag)) return inner; // unwrap divs, spans, sections...
  if (tag === 'br') return '<br>';
  if (tag === 'a') {
    const href = safeHref(node.getAttribute('href'));
    if (!href || !inner.trim()) return inner;
    const ext = /^https?:/i.test(href) && new URL(href).origin !== 'https://terraconnect.co.uk' ? ' target="_blank" rel="noopener noreferrer"' : '';
    return `<a href="${attr(href)}"${ext}>${inner}</a>`;
  }
  if (!inner.trim() && !['td', 'th'].includes(tag)) return '';
  return `<${tag}>${inner}</${tag}>`;
}

const text = (n) => (n ? n.text.replace(/\s+/g, ' ').trim() : '');

// Follow tc_cms_default_value's ordered, exact matches. Render only repository
// defaults and pass replacement markup through the same allowlist as page text.
const { migrations } = JSON.parse(readFileSync(join(SITE, 'content', 'migrations.json'), 'utf8'));
const defaults = new Map();
for (const { field: id, from, to } of migrations) {
  const field = cmsField(id);
  if (!field || !from.includes(defaults.get(id) ?? field.seed)) continue;
  if (typeof to !== 'string' || to.includes('\0') || Buffer.byteLength(to) > field.max) continue;
  if (field.kind === 'url' && !safeHref(to)) continue;
  defaults.set(id, to);
}

/* ---------------- Page parsing ---------------- */
function load(path) {
  const file = join(SITE, path === '/' ? 'index.php' : join(path, 'index.php'));
  if (!existsSync(file)) throw new Error(`Missing page: ${path}`);
  // Resolve anonymous CMS defaults without executing templates or reading private snapshots.
  const raw = readFileSync(file, 'utf8').replace(/<\?(?:php|=)([\s\S]*?)\?>/g, (_, expression) => {
    const match = expression.trim().match(/^tc_cms_(content|attribute)\('([^']+)'(?:,\s*'([^']+)')?\)$/);
    if (!match) return '';
    const [, kind, id, variant] = match;
    const field = cmsField(id);
    if (!field) throw new Error('Missing CMS field: ' + id);
    const value = defaults.get(id) ?? field.seed;
    if (kind === 'attribute') return attr(field.kind === 'rich' ? text(parse(value)) : value);
    if (value === field.seed && field.variants?.[variant] !== undefined) return field.variants[variant];
    return field.kind === 'rich' ? parse(value).childNodes.map(clean).join('') : attr(value);
  });
  return parse(raw, { comment: false });
}

function sectionsOf(main) {
  // Flatten the main content into a linear stream of block nodes, then split on <h2>.
  const sections = [];
  let current = { heading: '', html: '' };
  const walk = (node) => {
    if (node.nodeType !== 1) return;
    const tag = node.rawTagName?.toLowerCase();
    if (DROP.has(tag) || node.getAttribute?.('aria-hidden') === 'true') return;
    if (tag === 'h1') return;
    if (tag === 'h2') {
      if (current.heading || current.html.trim()) sections.push(current);
      current = { heading: text(node), html: '' };
      return;
    }
    if (KEEP.has(tag)) { current.html += clean(node); return; }
    node.childNodes.forEach(walk);
  };
  main.childNodes.forEach(walk);
  if (current.heading || current.html.trim()) sections.push(current);
  return sections.filter((s) => s.html.replace(/<[^>]+>/g, '').trim().length > 0);
}

function page(path) {
  const doc = load(path);
  const main = doc.querySelector('main') ?? doc.querySelector('body');
  const title = text(main.querySelector('h1')) || text(doc.querySelector('title')).split(/[—|]/)[0].trim();
  const description = doc.querySelector('meta[name="description"]')?.getAttribute('content')?.trim() ?? '';
  return { path, title, description, sections: sectionsOf(main) };
}

/* ---------------- Room extras ---------------- */
function portfolioCards() {
  const doc = load('/portfolio/');
  return doc.querySelectorAll('.portfolio-card').map((card) => {
    const a = card.querySelector('.portfolio-actions a');
    const href = safeHref(a?.getAttribute('href')) ?? '/portfolio/';
    const img = card.querySelector('img')?.getAttribute('src') ?? '';
    if (!/^\/images\/(?:[\w-]+\/)*[\w.-]+\.(?:png|jpe?g|webp)$/i.test(img)) {
      throw new Error('Expected a local portfolio image in /images/');
    }
    return {
      title: text(card.querySelector('h3')),
      img,
      text: text(card.querySelector('.portfolio-content p')),
      tags: card.querySelectorAll('.portfolio-tags li').map(text),
      href,
      external: /^https?:/i.test(href),
    };
  });
}

function teamMembers() {
  const doc = load('/about-us/');
  return doc.querySelectorAll('.ab-founder, .ab-crew__item').map((m) => ({
    name: text(m.querySelector('h3')),
    role: text(m.querySelector('.ab-founder__role, .ab-crew__role')),
    bio: text(m.querySelector('.ab-founder__bio, .ab-crew__bio')),
  }));
}

function aboutValues() {
  const doc = load('/about-us/');
  const values = [];
  doc.querySelectorAll('[aria-labelledby="ab-values-title"] h3.ab-index__title').forEach((h) => {
    let p = h.nextElementSibling;
    while (p && p.rawTagName?.toLowerCase() !== 'p') p = p.nextElementSibling;
    values.push({ title: text(h), text: text(p) });
  });
  return values;
}

const FORM_TAGS = new Set(['form', 'div', 'label', 'input', 'select', 'option', 'textarea', 'button', 'p', 'span']);
const FORM_ATTRS = new Set(['type', 'name', 'value', 'required', 'placeholder', 'for', 'id', 'class', 'rows', 'selected', 'autocomplete', 'role', 'aria-live', 'aria-required', 'checked',
  'data-emailjs-service', 'data-emailjs-template', 'data-emailjs-public-key', 'data-terra-form', 'data-success-message',
  'maxlength', 'minlength', 'pattern', 'inputmode', 'hidden', 'tabindex', 'aria-hidden']);

function cleanForm(node) {
  if (node.nodeType === 3) return esc(node.rawText.replace(/\s+/g, ' '));
  if (node.nodeType !== 1) return '';
  const tag = node.rawTagName?.toLowerCase();
  if (tag === 'a') return clean(node);
  if (!FORM_TAGS.has(tag)) return node.childNodes.map(cleanForm).join('');
  const attrs = Object.entries(node.attributes)
    .filter(([k]) => FORM_ATTRS.has(k.toLowerCase()))
    .map(([k, v]) => {
      // Prefix ids so the overlay copy never clashes with anything else on the page.
      if (k === 'id' || k === 'for') v = `mv-${v}`;
      return v === '' ? ` ${k}` : ` ${k}="${attr(v)}"`;
    })
    .join('');
  const inner = node.childNodes.map(cleanForm).join('');
  if (tag === 'input') return `<input${attrs}>`;
  return `<${tag}${attrs}>${inner}</${tag}>`;
}

function formOf(path) {
  const form = load(path).querySelector('form.contact-form');
  if (form && path === '/get-a-quote/') {
    // Older PHP templates target a different receiver. The hub always uses
    // the same-origin, proof-protected route, even on a fresh build.
    form.setAttribute('data-terra-form', '/website-quote/submit.php');
    if (!form.querySelector('input[name="website_check"]')) {
      form.insertAdjacentHTML('beforeend', '<input type="text" name="website_check" hidden tabindex="-1" autocomplete="off">');
    }
  }
  return form ? cleanForm(form) : null;
}

/* ---------------- Textures ---------------- */
// The portfolio images are laptop mock-ups on a white background: the 3D gallery screens show just
// the website inside the laptop's screen (same template for every image, so the crop is fixed as
// fractions of the image). The overlay still shows the full-size original.
const TEX_DIR = join(here, '..', 'public', 'textures');
const LAPTOP_SCREEN = { left: 221 / 1438, top: 79 / 785, width: 993 / 1438, height: 563 / 785 };
async function makeTexture(src) {
  const file = join(SITE, src);
  if (!src || !existsSync(file)) return null;
  const name = src.split('/').pop().replace(/\.[^.]+$/, '') + '.webp';
  mkdirSync(TEX_DIR, { recursive: true });
  const sharp = (await import('sharp')).default;
  const { width: W, height: H } = await sharp(file).metadata();
  const crop = {
    left: Math.round(W * LAPTOP_SCREEN.left), top: Math.round(H * LAPTOP_SCREEN.top),
    width: Math.round(W * LAPTOP_SCREEN.width), height: Math.round(H * LAPTOP_SCREEN.height),
  };
  await sharp(file).extract(crop).resize(1024, 580, { fit: 'cover', position: 'top' }).webp({ quality: 80 }).toFile(join(TEX_DIR, name));
  return `/metaverse/textures/${name}`;
}

/* ---------------- Write ---------------- */
const out = { pages: {}, rooms: {}, extras: {} };
for (const [room, paths] of Object.entries(ROOMS)) {
  out.rooms[room] = paths;
  for (const p of paths) out.pages[p] = page(p);
}
out.extras.projects = portfolioCards();
for (const p of out.extras.projects) p.tex = (await makeTexture(p.img)) ?? p.img;
out.extras.team = teamMembers();
out.extras.values = aboutValues();
out.extras.forms = { quote: formOf('/get-a-quote/'), contact: formOf('/contacts/') };

mkdirSync(dirname(OUT), { recursive: true });
writeFileSync(OUT, JSON.stringify(out));
const n = Object.keys(out.pages).length;
const kb = (JSON.stringify(out).length / 1024).toFixed(0);
console.log(`content.json: ${n} pages, ${out.extras.projects.length} projects, ${out.extras.team.length} team members, forms: ${Object.entries(out.extras.forms).filter(([, v]) => v).map(([k]) => k).join(', ')} (${kb} KB)`);
