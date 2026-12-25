import { AREAS, CONTACT, FORMS } from './content.js';
import { wireForm } from './forms.js';

const $ = (id) => document.getElementById(id);
const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

export class UI {
  constructor() {
    this.overlay = $('overlay');
    this.body = $('overlay-body');
    this.card = this.overlay.querySelector('.overlay-card');
    this.prompt = $('prompt');
    this.toastEl = $('toast');
    this.areaEl = $('area-label');
    this.link2d = $('hud-2d');
    this.area = 'hub';
    this.onClose = null;
    this.overlay.addEventListener('click', (e) => { if (e.target.closest('[data-close]')) this.close(); });
    addEventListener('keydown', (e) => { if (e.key === 'Escape' && !this.overlay.hidden) this.close(); });
  }

  get isOpen() { return !this.overlay.hidden; }

  open(item) {
    if (!this.isOpen) this.lastFocus = document.activeElement;
    this.body.innerHTML = render(item);
    this.card.classList.toggle('wide', ['page', 'quote', 'contact', 'values'].includes(item.kind));
    this.card.scrollTop = 0;
    this.overlay.hidden = false;
    this.prompt.hidden = true;
    const form = this.body.querySelector('form.contact-form');
    if (form) wireForm(form, item.kind, CONTACT.email);
    this.overlay.querySelector('.overlay-close').focus();
  }

  close() {
    this.overlay.hidden = true;
    this.lastFocus?.focus?.();
    this.onClose?.();
  }

  showPrompt(item) {
    // "View as page" follows whatever the visitor is standing next to.
    this.link2d.href = item?.data?.path ?? AREAS[this.area].page;
    if (!item) { this.prompt.hidden = true; return; }
    const touch = matchMedia('(pointer: coarse)').matches;
    const label = touch ? `Tap: ${item.prompt}` : `Press E: ${item.prompt}`;
    if (this.prompt.textContent !== label) this.prompt.textContent = label;
    this.prompt.hidden = false;
  }

  toast(html, ms = 6000) {
    this.toastEl.innerHTML = html;
    this.toastEl.classList.add('show');
    clearTimeout(this.toastT);
    this.toastT = setTimeout(() => this.toastEl.classList.remove('show'), ms);
  }

  setArea(area, { keepHash = false } = {}) {
    this.area = area;
    const a = AREAS[area];
    // No on-screen banner (each room's title is on its wall); the text is still announced to screen readers
    this.areaEl.textContent = a.label;
    this.link2d.href = a.page;
    document.querySelectorAll('.hud-nav button').forEach((b) => b.classList.toggle('active', b.dataset.goto === area));
    if (!keepHash) history.replaceState(null, '', area === 'hub' ? location.pathname : `#${area}`);
  }
}

/* ---------------- Rendering ---------------- */

function sectionsHtml(page, { allOpen = false, openFirst = 2 } = {}) {
  return page.sections
    .map((s, i) => {
      const open = allOpen || i < openFirst ? ' open' : '';
      const heading = s.heading || 'Overview';
      return `<details class="page-section"${open}><summary>${esc(heading)}</summary><div class="page-html">${s.html}</div></details>`;
    })
    .join('');
}

function pageView(item) {
  const p = item.data;
  return `
    <div class="overlay-eyebrow">${esc(item.eyebrow ?? 'Terra Connect')}</div>
    <h2 id="overlay-title">${esc(p.title)}</h2>
    ${p.description ? `<p class="lead">${esc(p.description)}</p>` : ''}
    <div class="overlay-actions top">
      <a class="btn-primary" href="${esc(p.path)}">Open the full page</a>
      <a class="btn-ghost" href="/metaverse/#/get-a-quote/" data-quote>Get a quote</a>
    </div>
    ${sectionsHtml(p, { allOpen: item.full, openFirst: item.full ? 99 : 1 })}`;
}

function render(item) {
  switch (item.kind) {
    case 'page':
      return pageView(item);
    case 'project': {
      const p = item.data;
      const ext = p.external ? ' target="_blank" rel="noopener noreferrer"' : '';
      return `
        <img src="${esc(p.img)}" alt="${esc(p.title)} preview" />
        <div class="overlay-eyebrow">Portfolio</div>
        <h2 id="overlay-title">${esc(p.title)}</h2>
        <p>${esc(p.text)}</p>
        <ul class="tags">${p.tags.map((t) => `<li>${esc(t)}</li>`).join('')}</ul>
        <div class="overlay-actions">
          <a class="btn-primary" href="${esc(p.href)}"${ext}>${p.external ? 'View live' : 'Details'}</a>
          <a class="btn-ghost" href="/portfolio/">All projects</a>
        </div>`;
    }
    case 'team': {
      const m = item.data;
      return `
        <div class="overlay-eyebrow">Meet the team</div>
        <h2 id="overlay-title">${esc(m.name)}</h2>
        <p class="lead">${esc(m.role)}</p>
        <p>${esc(m.bio)}</p>
        <div class="overlay-actions"><a class="btn-primary" href="/about-us/">About Terra Connect</a></div>`;
    }
    case 'values':
      return `
        <div class="overlay-eyebrow">About us</div>
        <h2 id="overlay-title">Our Values</h2>
        <div class="value-grid">${item.data.map((v) => `<div class="value"><h3>${esc(v.title)}</h3><p>${esc(v.text)}</p></div>`).join('')}</div>
        <div class="overlay-actions"><a class="btn-primary" href="/about-us/">Read our story</a></div>`;
    case 'quote':
      return `
        <div class="overlay-eyebrow">Start a project</div>
        <h2 id="overlay-title">Get a Quote</h2>
        <p class="lead">Tell us about your project and we'll come back with a clear plan, timeline and price.</p>
        ${FORMS.quote ?? ''}
        <p><a href="/get-a-quote/">Open the full quote page</a></p>`;
    case 'contact':
    default:
      return `
        <div class="overlay-eyebrow">Contact</div>
        <h2 id="overlay-title">Talk to Terra Connect</h2>
        <p class="lead">Email <a href="mailto:${esc(CONTACT.email)}">${esc(CONTACT.email)}</a> · Phone <a href="${esc(CONTACT.phoneHref)}">${esc(CONTACT.phone)}</a></p>
        ${FORMS.contact ?? `<p><a class="btn-primary" href="/contacts/">Contact page</a></p>`}`;
  }
}
