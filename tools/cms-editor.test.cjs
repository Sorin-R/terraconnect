'use strict';

const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { createRequire } = require('node:module');
const { join } = require('node:path');
const { test } = require('node:test');
const { setImmediate: tick } = require('node:timers/promises');
const { runInNewContext } = require('node:vm');
const { JSDOM } = createRequire(join(__dirname, '..', 'build-tools', 'package.json'))('jsdom');

// Exercise the actual editor's event handlers without a real database or network.
const source = readFileSync(join(__dirname, '..', 'scripts', 'cms-editor.js'), 'utf8');

async function editor(onSave) {
    const boot = { mode: 'edit', page: 'home', csrf: 'test' };
    const state = {
        page: { path: '/' }, bases: { home: 2 }, draftVersion: 3,
        values: { link: '/about-us/', heading: 'Title', paragraph: 'Some text' },
        fields: {
            link: { scope: 'home', kind: 'url', tag: 'a', label: 'Link', max: 200 },
            heading: { scope: 'home', kind: 'text', tag: 'h1', label: 'Heading', max: 12 },
            paragraph: { scope: 'home', kind: 'rich', tag: 'p', label: 'Paragraph', max: 1000 },
        },
    };
    const { window } = new JSDOM('<a href="/about-us/" data-cms-bindings=\'{"href":"link"}\'>About</a>' +
        '<h1 data-cms-id="heading">Title</h1><p data-cms-id="paragraph">Some text</p>' +
        '<script id="tc-cms-state" type="application/json"></script><div id="tc-cms-root"></div>');
    const { document, CustomEvent, Node } = window;
    const get = selector => document.querySelector(selector);
    get('#tc-cms-state').textContent = JSON.stringify(boot);
    const link = get('[data-cms-bindings]');
    const location = { href: '/?edit=1' };
    const requests = [];
    const timers = new Map();
    const fetch = async (url, options) => {
        const request = options.body ? JSON.parse(options.body) : { action: 'state' };
        let data = state;
        if (request.action !== 'state') {
            requests.push(request);
            data = request.action === 'draft' ? await onSave(request, options) : {};
        }
        return { ok: true, json: async () => ({ ok: true, data }) };
    };
    runInNewContext(source, {
        document, window, location, fetch, URL, performance, AbortController, TextEncoder, CustomEvent, Node,
        confirm: () => true, requestAnimationFrame: () => 1,
        setTimeout(callback, delay) { timers.set(callback, delay); return callback; },
        clearTimeout(callback) { timers.delete(callback); },
    });
    await tick();
    const input = get('#cms-field-value');
    const picker = get('#cms-field-picker');
    return {
        requests, link, location, input, get, timers,
        type(field, value) {
            picker.value = field;
            picker.dispatchEvent(new window.Event('change'));
            input.value = value;
            input.dispatchEvent(new window.Event('input'));
        },
        click(command) {
            get('[data-command="' + command + '"]').click();
            return tick();
        },
        runTimer(delay) {
            const callback = [...timers.keys()].find(fn => timers.get(fn) === delay);
            assert.ok(callback, 'Expected a pending timer for ' + delay);
            timers.delete(callback);
            return callback();
        },
    };
}

test('links are checked before DOM assignment and draft submission', async () => {
    const page = await editor(async () => ({ draftVersion: 4 }));
    for (const link of ['javascript:void(0)', '//invalid.test', '/\\invalid.test', 'https://', 'https://user@example.test']) {
        page.type('link', link);
        assert.equal(page.link.hasAttribute('href'), false);
        await page.click('preview');
        assert.equal(page.location.href, '/?edit=1');
        assert.equal(page.requests.length, 0);
        assert.equal(page.input.disabled, false);
    }
    page.type('link', '/contacts/');
    assert.equal(page.link.href, '/contacts/');
    await page.click('preview');
    assert.equal(page.location.href, '/?edit=1&preview=1');
    assert.equal(page.requests[0].changes.link, '/contacts/');
});

test('a pending autosave and double click produce one draft and one publication', async () => {
    let finish;
    const page = await editor(() => new Promise(resolve => { finish = resolve; }));
    page.type('heading', 'New title');
    const autosave = page.runTimer(800);
    await tick();
    const publication = page.click('publish');
    await page.click('publish');
    await page.click('cancel');
    assert.equal(page.input.disabled, true);
    page.type('heading', 'Late text');
    finish({ draftVersion: 4 });
    await Promise.all([autosave, publication]);
    await tick();
    assert.deepEqual(page.requests.map(r => [r.action, r.draftVersion, r.changes.heading]),
        [['draft', 3, 'New title'], ['publish', 4, 'New title']]);
    assert.equal(page.location.href, '/');
    assert.equal(page.timers.size, 0);
});

test('time out stalled saves, keep unsaved text, and unlock editing for retry', async () => {
    let retry = false;
    const page = await editor((request, options) => retry ? { draftVersion: 4 } :
        new Promise((_, reject) => {
            options.signal.addEventListener('abort', () => reject(new Error('timeout')));
        }));
    page.type('heading', 'New title');
    const preview = page.click('preview');
    await tick();
    page.runTimer(30000);
    await preview;
    await tick();
    assert.equal(page.location.href, '/?edit=1');
    assert.equal(page.input.disabled, false);
    assert.equal(page.get('.cms-message').hidden, false);
    retry = true;
    await page.click('preview');
    assert.deepEqual(page.requests.map(r => r.changes.heading), ['New title', 'New title']);
    assert.equal(page.location.href, '/?edit=1&preview=1');
    assert.equal(page.timers.size, 0);
});

test('honour UTF-8 byte limits and keep edits to separate fields in separate undo steps', async () => {
    const page = await editor(async () => ({ draftVersion: 4 }));
    page.type('heading', '🔵🔵🔵🔵');
    await page.click('preview');
    assert.equal(page.requests.length, 0);
    page.type('heading', 'Title 2');
    page.type('link', '#anchor');
    await page.click('undo');
    assert.equal(page.link.href, '/about-us/');
    await page.click('preview');
    assert.deepEqual(page.requests[0].changes, { heading: 'Title 2' });
});

test('rich formatting is filtered before preview and before save', async () => {
    const page = await editor(async () => ({ draftVersion: 4 }));
    page.type('paragraph', '<strong onclick="invalid">Safe</strong><script>ignored</script>' +
        '<a href="//invalid.test/">Text</a><a target="_blank" href="/contacts/">Contact</a>');
    const expected = '<strong>Safe</strong>Text<a href="/contacts/" target="_blank" rel="noopener noreferrer">Contact</a>';
    assert.equal(page.get('[data-cms-id="paragraph"]').innerHTML, expected);
    await page.click('preview');
    assert.equal(page.requests[0].changes.paragraph, expected);
});
