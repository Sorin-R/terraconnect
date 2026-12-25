import test, { before, after } from 'node:test';
import assert from 'node:assert/strict';
import { fileURLToPath } from 'node:url';
import { createServer } from 'vite';
import { parse } from 'node-html-parser';
import { loadSettings } from '../src/settings.js';
import { wireForm } from '../src/forms.js';

// Vite resolves the same font URLs and JSON imports as the deployed app.
let vite, content;
before(async () => {
  vite = await createServer({
    root: fileURLToPath(new URL('..', import.meta.url)),
    configFile: false, appType: 'custom',
    server: { middlewareMode: true, hmr: false, watch: null },
    optimizeDeps: { noDiscovery: true },
    ssr: { noExternal: [/^troika-/] },
  });
  content = await vite.ssrLoadModule('/src/content.js');
});
after(async () => vite?.close());

function globals(t, overrides) {
  for (const [key, value] of Object.entries(overrides)) {
    const original = Object.getOwnPropertyDescriptor(globalThis, key);
    Object.defineProperty(globalThis, key, { configurable: true, value });
    t.after(() => {
      if (original) Object.defineProperty(globalThis, key, original);
      else delete globalThis[key];
    });
  }
}

test('CMS page copy, team and labels survive the static build', () => {
  assert.ok(Object.keys(content.PAGES).length >= 42);
  for (const { path, title, sections } of Object.values(content.PAGES)) {
    assert.ok(title.trim() && sections.some((s) => s.html.trim()), path);
    assert.doesNotMatch(JSON.stringify(sections), /<script|<iframe|tc_cms_/i);
  }
  assert.equal(content.TEAM.length, 4);
  assert.ok(content.TEAM.every((person) => person.name && person.role && person.bio));
  assert.equal(content.VALUES.length, 6);
  assert.ok(content.PROJECTS.every((project) => project.title && project.tex && project.href));
  for (const html of Object.values(content.FORMS)) {
    const form = parse(html);
    assert.ok(form.querySelector('button[type=submit]').text);
    for (const label of form.querySelectorAll('label')) {
      assert.ok(label.text && form.querySelector('#' + label.getAttribute('for')));
    }
  }
});

test('only known areas and valid deep links are resolved', () => {
  for (const hash of ['#%', '#constructor', '#unknown']) {
    assert.deepEqual(content.resolveHash(hash), { area: 'hub' });
  }
  assert.deepEqual(content.resolveHash('#portfolio'), { area: 'portfolio' });
  assert.deepEqual(content.resolveHash('#%2Fcontacts%2F', (path) => ({ path })), { path: '/contacts/' });
});

test('settings validate types and ignore unrelated properties', (t) => {
  globals(t, { localStorage: { getItem: () => '{"sound":"false","name":{},"skin":9,"extra":1}' } });
  const saved = loadSettings();
  assert.equal(saved.name, '');
  assert.equal(saved.sound, true);
  assert.equal(saved.skin, 0);
  assert.equal(Object.hasOwn(saved, 'extra'), false);
});

test('an old socket cannot reset the replacement connection or resend a stale handshake', async (t) => {
  const { Multiplayer } = await vite.ssrLoadModule('/src/multiplayer.js');
  const sockets = [];
  class Socket {
    constructor() { sockets.push(this); this.sent = []; }
    send(raw) { this.sent.push(JSON.parse(raw)); }
    close() {}
  }
  globals(t, { WebSocket: Socket, location: { hostname: 'localhost' }, document: new EventTarget() });
  const profile = { name: 'Ada', figure: 'f', skin: 3, color: '#ffffff' };
  const mp = new Multiplayer({ getProfile: () => profile, getState: () => ({ zone: 'hub' }) });
  mp.start();
  mp.start();
  assert.equal(sockets.length, 1);
  mp.disconnect();
  mp.connect();
  const [old, current] = sockets;
  current.onopen();
  assert.deepEqual(current.sent[0], { t: 'hello', ...profile, zone: 'hub' });
  current.onmessage({ data: JSON.stringify({ t: 'welcome', id: 2, players: [] }) });
  old.onopen();
  old.onmessage({ data: JSON.stringify({ t: 'welcome', id: 1, players: [] }) });
  old.onclose();
  assert.equal(old.sent.length, 0);
  assert.equal(mp.connected, true);
  assert.equal(mp.myId, 2);
  mp.stop();
  globalThis.document.dispatchEvent(new Event('visibilitychange'));
  assert.equal(sockets.length, 2);
});

function mockForm(kind) {
  const source = parse(content.FORMS[kind]).querySelector('form');
  const dataset = {};
  for (const [name, value] of Object.entries(source.attributes)) {
    if (name.startsWith('data-')) dataset[name.slice(5).replace(/-([a-z])/g, (_, c) => c.toUpperCase())] = value;
  }
  const status = { dataset: {} };
  const btn = { textContent: 'Send' };
  const fields = { formType: kind, firstName: ' Ada ', lastName: 'A', email: 'test@example.org', message: 'Hello' };
  const elements = Object.entries(fields).map(([name, value]) => ({ name, value, required: true }));
  if (kind === 'quote') {
    const trap = source.querySelector('input[name=website_check]');
    assert.ok(trap && (trap.hasAttribute('hidden') || trap.getAttribute('type') === 'hidden'));
    elements.push({ name: 'website_check', value: '' });
  }
  elements.push(btn);
  elements.namedItem = (name) => elements.find((el) => el.name === name);
  return {
    elements, btn, dataset, status, resets: 0,
    querySelector: (selector) => selector === '.form-status' ? status : btn,
    reportValidity: () => true,
    reset() { this.resets++; },
    addEventListener(_, submit) { this.submit = () => submit({ preventDefault() {} }); },
  };
}

test('quotes obtain a proof, wait before sending, reject double submits and reuse the ID on uncertain delivery', async (t) => {
  const form = mockForm('quote');
  const requests = [];
  globals(t, { fetch: async (url, options) => {
    requests.push({ url, ...options, time: Date.now() });
    return Response.json({ proof: 'mock-' + requests.length, delay: 0, received: requests.length >= 4 });
  } });
  const ready = wireForm(form, 'quote', 'test@example.org');
  assert.equal(form.btn.disabled, true);
  await ready;
  assert.equal(requests[0].url, '/website-quote/submit.php?start=1');
  assert.equal(requests[0].method, 'POST');
  assert.equal(requests[0].body, '{}');
  assert.equal(requests[0].headers['Content-Type'], 'application/json');
  assert.equal(requests[0].cache, 'no-store');
  await Promise.all([form.submit(), form.submit()]);
  assert.equal(requests.length, 2);
  assert.equal(form.resets, 0);
  assert.equal(form.status.dataset.status, 'error');
  await form.submit();
  assert.equal(requests[2].url, requests[0].url);
  const submission = JSON.parse(requests[1].body);
  const retry = JSON.parse(requests[3].body);
  assert.equal(submission.submissionId, retry.submissionId);
  assert.equal(retry.proof, 'mock-3');
  assert.equal(submission.answers.first_name, 'Ada');
  assert.equal(submission.proof, 'mock-1');
  assert.equal(submission.website_check, '');
  assert.ok(requests[1].time - requests[0].time >= 95);
  assert.equal(requests[3].url, '/website-quote/submit.php');
  assert.equal(form.status.dataset.status, 'success');
  assert.equal(form.resets, 1);
  assert.ok(requests.every((r) => r.redirect === 'error' && r.credentials === 'omit' && r.signal));
});

test('unusable proofs, invalid delays, unsupported challenges and alternate endpoints fail closed', async (t) => {
  let count = 0;
  const invalid = [{ proof: '' }, { available: false }, { delay: -1 }, { delay: 16 }, { delay: 0.5 }, { siteKey: 'required' }];
  globals(t, { fetch: async () => Response.json({ proof: 'mock', delay: 0, ...invalid[count++] }) });
  for (const override of [...invalid, null]) {
    const form = mockForm('quote');
    if (!override) form.dataset.terraForm = 'https://example.org/';
    await wireForm(form, 'quote', 'test@example.org');
    await form.submit();
    assert.equal(form.btn.disabled, true);
    assert.equal(form.resets, 0);
  }
  assert.equal(count, invalid.length);
});

test('a long-open quote refreshes its proof and sends the actual honeypot value', async (t) => {
  const form = mockForm('quote');
  const requests = [];
  globals(t, { fetch: async (url, options) => {
    requests.push({ url, ...options });
    return Response.json({ proof: 'proof-' + requests.length, delay: 0, received: true });
  } });
  await wireForm(form, 'quote', 'test@example.org');
  const realNow = Date.now;
  t.mock.method(Date, 'now', () => realNow() + 91 * 60000);
  form.elements.namedItem('website_check').value = 'sample';
  await form.submit();
  assert.equal(requests.length, 3);
  assert.equal(requests[1].url, requests[0].url);
  const submission = JSON.parse(requests[2].body);
  assert.equal(submission.proof, 'proof-2');
  assert.equal(submission.website_check, 'sample');
});

test('contact uses only EmailJS, validates text and omits private URL parameters', async (t) => {
  const form = mockForm('contact');
  const requests = [];
  globals(t, {
    location: new URL('https://example.org/metaverse/?test=1#about'),
    fetch: async (url, options) => { requests.push({ url, ...options }); return new Response('OK'); },
  });
  wireForm(form, 'contact', 'test@example.org');
  form.elements.namedItem('message').value = '    ';
  await form.submit();
  assert.equal(requests.length, 0);
  form.elements.namedItem('message').value = 'Hello';
  await form.submit();
  assert.equal(requests.length, 1);
  assert.equal(requests[0].url, 'https://api.emailjs.com/api/v1.0/email/send-form');
  assert.equal(requests[0].body.get('pageUrl'), 'https://example.org/metaverse/ (3D hub)');
  assert.equal(requests[0].body.get('name'), 'Ada A');
  assert.equal(form.resets, 1);
});
