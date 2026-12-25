'use strict';

// Offline integration checks for the actual PHP forms and browser scripts.
// Install the devDependencies in build-tools first. No remote scripts run.
const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const { readFileSync } = require('node:fs');
const { createRequire } = require('node:module');
const { join } = require('node:path');
const { test } = require('node:test');
const { setImmediate: flush } = require('node:timers/promises');
const { randomUUID } = require('node:crypto');
const { tmpdir } = require('node:os');

const root = join(__dirname, '..');
const { JSDOM } = createRequire(join(root, 'build-tools/package.json'))('jsdom');
const origin = 'https://terraconnect.co.uk';
const pages = new Map();

function render(path) {
    if (!pages.has(path)) {
        const php = [
            '$_SERVER["DOCUMENT_ROOT"] = getcwd();',
            '$_SERVER["REQUEST_URI"] = $argv[1];',
            '$_SERVER["REQUEST_METHOD"] = "GET";',
            'require getcwd() . $argv[1] . "index.php";',
        ].join('\n');
        const html = execFileSync('php', ['-r', php, path], {
            cwd: root, encoding: 'utf8',
            env: { ...process.env, TC_CMS_PRIVATE_DIR: join(tmpdir(), 'tc-frontend-' + randomUUID()) },
        });
        pages.set(path, html);
    }
    return pages.get(path);
}

function browser(t, path = '/contacts/') {
    const dom = new JSDOM(render(path), {
        url: origin + path + '?service=web-development&tracking=omit-me#private',
        runScripts: 'outside-only',
        pretendToBeVisual: true,
    });
    t.after(() => dom.window.close());
    const { window } = dom;
    const media = new Map();
    window.matchMedia = query => {
        if (!media.has(query)) media.set(query, Object.assign(new window.EventTarget(), { matches: false }));
        return media.get(query);
    };
    window.TextEncoder = TextEncoder;
    const requests = [];
    const replies = [];
    window.fetch = async (url, options) => {
        requests.push({ url: String(url), options });
        const response = replies.shift();
        if (response instanceof Error) throw response;
        return response;
    };
    const { document } = window;
    const form = document.querySelector('.contact-form');
    const button = form?.querySelector('button[type="submit"]');
    const status = form?.querySelector('.form-status');
    function fill() {
        for (const [name, value] of Object.entries({
            firstName: ' Pat ', lastName: 'Jones', email: 'pat@example.test', message: ' Test enquiry ',
        })) form.elements.namedItem(name).value = value;
    }
    function submit() {
        const event = new window.Event('submit', { cancelable: true });
        assert.equal(form.dispatchEvent(event), false, 'must prevent native post');
    }
    function run(file) {
        window.eval(readFileSync(join(root, 'scripts', file + '.js'), 'utf8'));
    }
    return { window, document, requests, replies, form, status, button, fill, submit, run };
}

const directDesk = 'https://desk.terraconnect.co.uk/f/8ce9ffbe-f3ba-41c3-b246-86cbe5a821ec';
const siteReceiver = origin + '/website-quote/submit.php';
function siteQuote(t) {
    const ui = browser(t, '/get-a-quote/');
    const { form, document } = ui;
    form.dataset.terraForm = siteReceiver;
    if (!form.elements.namedItem('website_check')) {
        const field = document.createElement('input');
        field.type = 'hidden';
        field.name = 'website_check';
        form.append(field);
    }
    return ui;
}

const versions = ['', '.min'];
for (const suffix of versions) {
    const file = 'scripts' + suffix;
    test(file + ' submits each EmailJS form exactly once, with limited metadata', async t => {
        for (const path of ['/contacts/', '/mobile-applications/', '/ai-automation-agency/',
            '/free-tools/', '/ai-automation-checklist/']) {
            const { document, requests, replies, form, status, button, fill, submit, run } = browser(t, path);
            assert.equal(button.disabled, true, path);
            assert.ok(status.querySelector('a[href^="mailto:"]'));
            assert.equal(document.querySelector('script[src*="emailjs"]'), null);
            run(file);
            assert.equal(button.disabled, false, path);
            fill();
            const deferred = Promise.withResolvers();
            replies.push(deferred.promise);
            submit();
            submit();
            assert.equal(button.disabled, true);
            assert.equal(requests.length, 1);
            const { url, options } = requests[0];
            assert.equal(url, 'https://api.emailjs.com/api/v1.0/email/send-form');
            assert.equal(options.credentials, 'omit');
            assert.equal(options.redirect, 'error');
            assert.equal(options.body.get('pageUrl'), origin + path);
            assert.equal(options.body.get('service_id'), form.dataset.emailjsService);
            assert.equal(options.body.get('template_id'), form.dataset.emailjsTemplate);
            assert.equal(options.body.get('user_id'), form.dataset.emailjsPublicKey);
            assert.equal(options.body.get('reply_to'), 'pat@example.test');
            assert.equal(options.body.get('name'), 'Pat Jones');
            assert.equal(options.body.get('message'), 'Test enquiry');
            deferred.resolve(new Response('OK'));
            await flush();
            assert.equal(button.disabled, false);
            assert.equal(status.dataset.status, 'success');
            assert.equal(form.elements.namedItem('email').value, '');
            if (form.dataset.reveal) assert.equal(document.querySelector(form.dataset.reveal).hidden, false);
        }
    });

    test(file + ' preserves input on validation, configuration, network and API errors', async t => {
        const { form, requests, replies, button, fill, submit, status, run } = browser(t);
        run(file);
        fill();
        const firstName = form.elements.namedItem('firstName');
        for (const value of ['   ', 'X'.repeat(101)]) {
            firstName.value = value;
            submit();
            assert.equal(status.dataset.status, 'error');
        }
        fill();
        const key = form.dataset.emailjsPublicKey;
        delete form.dataset.emailjsPublicKey;
        submit();
        await flush();
        assert.equal(status.dataset.status, 'error');
        assert.equal(requests.length, 0);
        form.dataset.emailjsPublicKey = key;
        for (const reply of [new Error('Offline'), new Response('Unavailable', { status: 503 })]) {
            replies.push(reply);
            submit();
            await flush();
            assert.equal(button.disabled, false);
            assert.equal(status.dataset.status, 'error');
            assert.equal(form.elements.namedItem('email').value, 'pat@example.test');
        }
        assert.equal(requests.length, 2);
    });

    test(file + ' checks Desk availability and reuses the submission ID after an ambiguous failure', async t => {
        const { window, requests, replies, status, button, fill, form, submit, run } = browser(t, '/get-a-quote/');
        form.dataset.terraForm = directDesk;
        replies.push(Response.json({ available: true }));
        run(file);
        submit();
        assert.equal(requests.length, 1);
        assert.equal(requests[0].url, form.dataset.terraForm + '?status=1');
        assert.equal(requests[0].options.redirect, 'error');
        await flush();
        assert.equal(button.disabled, false);
        assert.equal(form.elements.namedItem('service').value, 'web-development');
        fill();
        replies.push(new Error('Offline'), Response.json({ received: true }));
        submit();
        submit();
        await flush();
        assert.equal(status.dataset.status, 'error');
        assert.equal(button.disabled, false);
        // Analytics is optional and must never turn success into a delivery failure.
        window.__tcAnalyticsAllowed = window.__tcGaLoaded = true;
        window.gtag = () => { throw new Error('Analytics blocked'); };
        submit();
        await flush();
        assert.equal(status.dataset.status, 'success');
        assert.equal(requests.length, 3);
        assert.equal(requests[1].url, form.dataset.terraForm);
        assert.equal(requests[1].options.body, requests[2].options.body);
        const { submissionId, answers } = JSON.parse(requests[1].options.body);
        assert.match(submissionId, /^[a-f0-9-]{36}$/);
        assert.equal(answers.details, 'Test enquiry');
        assert.equal(answers.first_name, 'Pat');
        assert.ok(answers.service);
    });

    test(file + ' fails closed on paused, malformed or untrusted Desk configuration', async t => {
        for (const mode of ['paused', 'malformed', 'untrusted']) {
            const { form, requests, replies, button, submit, status, run } = browser(t, '/get-a-quote/');
            form.dataset.terraForm = mode === 'untrusted' ? 'https://example.test/form' : directDesk;
            replies.push(mode === 'paused' ? Response.json({ available: false }) : new Response('oops'));
            run(file);
            await flush();
            assert.equal(button.disabled, true);
            assert.ok(status.querySelector('a[href^="mailto:"]'));
            submit();
            assert.equal(requests.length, mode === 'untrusted' ? 0 : 1);
        }
    });

    test(file + ' uses the site quote proof only after its delay, with fresh proofs for retries', async t => {
        const { window, requests, replies, status, button, fill, form, submit, run } = siteQuote(t);
        const waits = [];
        let now = 10000;
        window.Date.now = () => now;
        window.setTimeout = (fn, ms) => { waits.push({ fn, ms }); return waits.length; };
        replies.push(Response.json({ proof: 'initial', delay: 2 }));
        run(file);
        await flush();
        assert.equal(button.disabled, false);
        assert.equal(requests[0].url, siteReceiver + '?start=1');
        assert.equal(requests[0].options.body, '{}');
        fill();
        form.elements.namedItem('website_check').value = 'test-field';
        replies.push(Response.json({ received: false }));
        submit();
        submit();
        assert.equal(requests.length, 1);
        const delay = waits.at(-1);
        assert.equal(delay.ms, 2100);
        now += delay.ms;
        delay.fn();
        await flush();
        assert.equal(requests.length, 2);
        assert.equal(requests[1].url, siteReceiver);
        const first = JSON.parse(requests[1].options.body);
        assert.equal(first.proof, 'initial');
        assert.equal(first.website_check, 'test-field');
        assert.equal(first.answers.details, 'Test enquiry');
        assert.equal(status.dataset.status, 'error');
        replies.push(Response.json({ proof: 'retry', delay: 0 }), Response.json({ received: true }));
        submit();
        await flush();
        assert.equal(requests[2].url, siteReceiver + '?start=1');
        assert.equal(waits.at(-1).ms, 100);
        now += 100;
        waits.at(-1).fn();
        await flush();
        const retry = JSON.parse(requests[3].options.body);
        assert.equal(first.submissionId, retry.submissionId);
        assert.equal(retry.proof, 'retry');
        assert.equal(status.dataset.status, 'success');
        for (const { options } of requests) {
            assert.equal(options.credentials, 'omit');
            assert.equal(options.cache, 'no-store');
            assert.equal(options.redirect, 'error');
            assert.equal(options.method, 'POST');
            assert.equal(options.headers['Content-Type'], 'application/json');
        }
    });

    test(file + ' never submits a stale or unsupported site proof', async t => {
        const { window, requests, replies, status, button, fill, submit, run } = siteQuote(t);
        let now = 10000;
        window.Date.now = () => now;
        replies.push(Response.json({ proof: 'stale', delay: 1 }));
        run(file);
        await flush();
        now += 90 * 60 * 1000 + 1;
        fill();
        replies.push(Response.json({ proof: 'challenge', siteKey: 'unsupported', delay: 0 }));
        submit();
        await flush();
        assert.equal(requests.length, 2);
        assert.equal(requests[1].url, siteReceiver + '?start=1');
        assert.equal(status.dataset.status, 'error');
        assert.equal(button.disabled, false);

        for (const config of [{ proof: ' ' }, { delay: -1 }, { delay: 16 }, { delay: 1.2 }, { delay: '2' }]) {
            const ui = siteQuote(t);
            ui.replies.push(Response.json({ proof: 'unused', delay: 1, ...config }));
            ui.run(file);
            await flush();
            assert.equal(ui.button.disabled, true);
            assert.equal(ui.status.dataset.status, 'error');
            ui.submit();
            assert.equal(ui.requests.length, 1);
        }
    });

    test(file + ' ignores stale consent, allows withdrawal and honours cross-tab changes', t => {
        const { window, document, run } = browser(t);
        const key = 'tc_cookie_consent';
        window.localStorage.setItem(key, 'accepted');
        document.cookie = key + '=%invalid; path=/';
        run(file);
        const banner = document.getElementById('cookieConsent');
        assert.equal(banner.style.display, 'flex');
        assert.equal(window.__tcAnalyticsAllowed, false);
        assert.equal(document.querySelector('script[src*="googletagmanager"]'), null);
        document.getElementById('cookieAccept').click();
        assert.equal(window.__tcAnalyticsAllowed, true);
        assert.equal(document.querySelectorAll('script[src*="googletagmanager"]').length, 1);
        document.querySelector('[data-cookie-settings]').click();
        assert.equal(banner.style.display, 'flex');
        document.cookie = '_ga=test; path=/';
        window.localStorage.setItem('_gid', 'demo');
        document.getElementById('cookieDecline').click();
        assert.equal(window.__tcAnalyticsAllowed, false);
        assert.ok(!document.cookie.includes('_ga='));
        assert.equal(window.localStorage.getItem('_gid'), null);
        document.cookie = key + '=accepted; path=/';
        window.dispatchEvent(new window.StorageEvent('storage', { key }));
        assert.equal(window.__tcAnalyticsAllowed, true);
        document.cookie = key + '=; max-age=0; path=/';
        window.dispatchEvent(new window.PageTransitionEvent('pageshow', { persisted: true }));
        assert.equal(window.__tcAnalyticsAllowed, false);
        assert.equal(banner.style.display, 'flex');
    });

    test(file + ' still binds forms with blocked storage and missing optional browser APIs', t => {
        const { window, document, button, run } = browser(t);
        const blocked = () => { throw new Error('Storage is blocked'); };
        Object.defineProperty(document, 'cookie', { get: blocked, set: blocked });
        for (const key of ['localStorage', 'sessionStorage']) Object.defineProperty(window, key, { get: blocked });
        delete window.IntersectionObserver;
        delete window.MutationObserver;
        run(file);
        document.getElementById('cookieDecline').click();
        assert.equal(button.disabled, false);
        assert.equal(window.__tcAnalyticsAllowed, false);
    });
}

for (const suffix of versions) {
    test('home3d' + suffix + ' disposes previous scenes on viewport and motion changes', async t => {
        const { window, document, run } = browser(t, '/');
        const { documentElement, body } = document;
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        const phone = window.matchMedia('(max-width: 1024px)');
        const originalScripts = document.scripts.length;
        const initialModels = document.querySelectorAll('.services-home .art-model').length;
        assert.ok(initialModels > 0);
        const active = new Set();
        class Observer {
            observe() { active.add(this); }
            disconnect() { active.delete(this); }
        }
        window.ResizeObserver = window.IntersectionObserver = Observer;
        window.requestAnimationFrame = () => 1;
        window.cancelAnimationFrame = () => {};
        window.getComputedStyle = () => ({
            backgroundImage: 'url("/test.webp")', transform: 'none',
            width: '1px', height: '1px', left: '0px', top: '0px', borderRadius: '0px',
        });
        // Exercise the non-WebGL fallback without requiring a GPU.
        window.HTMLCanvasElement.prototype.getContext = type => type === '2d' ? {
            createRadialGradient: () => ({ addColorStop() {} }), fillRect() {},
        } : null;
        function change(query, value) {
            query.matches = value;
            query.dispatchEvent(new window.Event('change'));
        }
        run('home3d' + suffix);
        await flush();
        assert.equal(body.querySelectorAll('.home3d-surface').length, 1);
        assert.equal(body.querySelectorAll('.home3d-service-orbit').length, initialModels);
        const observers = active.size;
        assert.ok(observers > 0);
        for (let i = 0; i < 3; i++) {
            change(phone, true);
            assert.equal(body.querySelectorAll('.home3d-surface').length, 0);
            change(phone, false);
            assert.equal(body.querySelectorAll('.home3d-service-orbit').length, initialModels);
            assert.equal(active.size, observers);
            assert.equal(document.scripts.length, originalScripts);
        }
        change(motion, true);
        assert.equal(documentElement.classList.contains('has-3d'), false);
        assert.equal(active.size, 0);
        assert.equal(body.querySelector('.home3d-service-orbit, .home3d-solid-object'), null);
        assert.equal(body.querySelectorAll('.services-home .art-model').length, initialModels);
        change(motion, false);
        assert.equal(body.querySelectorAll('.home3d-surface').length, 1);
    });

    test('home-scenes' + suffix + ' keeps carousel controls usable without observers', t => {
        const { window, document, run } = browser(t, '/');
        const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
        motion.matches = true;
        const phone = window.matchMedia('(max-width: 1024px)');
        const catalog = document.getElementById('catalog');
        catalog.getBoundingClientRect = () => ({ top: 0, bottom: 600 });
        const frames = new Map();
        let id = 0;
        window.requestAnimationFrame = fn => { frames.set(++id, fn); return id; };
        window.cancelAnimationFrame = key => frames.delete(key);
        function settle() {
            for (let i = 0; frames.size && i < 12; i++) {
                const scheduled = [...frames.values()];
                frames.clear();
                for (const fn of scheduled) fn(i * 16);
            }
            assert.equal(frames.size, 0);
        }
        run('home-scenes' + suffix);
        const next = document.getElementById('nextBtn');
        const count = document.querySelectorAll('#carouselDots button').length;
        const selected = () => catalog.querySelector('.home3d-camera-count').textContent;
        settle();
        assert.ok(count > 1);
        assert.equal(selected(), '1 / ' + count);
        next.click();
        settle();
        assert.equal(selected(), '2 / ' + count);
        phone.matches = true;
        phone.dispatchEvent(new window.Event('change'));
        settle();
        document.getElementById('prevBtn').click();
        settle();
        assert.equal(selected(), count + ' / ' + count);
        next.click();
        settle();
        assert.equal(selected(), '1 / ' + count);
    });
}

for (const suffix of versions) test('webmcp' + suffix + ' uses public paths and company data from PHP with anonymous, bounded requests', async t => {
    const { document, window, requests, replies, run } = browser(t);
    const script = document.querySelector('script[data-paths][data-company]');
    assert.ok(script);
    Object.defineProperty(document, 'currentScript', { value: script });
    const tools = new Map();
    document.modelContext = { registerTool(tool) { tools.set(tool.name, tool.execute); } };
    await flush();
    run('webmcp' + suffix);
    assert.equal(tools.size, 5);
    const info = JSON.parse(await tools.get('get_company_info')());
    assert.equal(info.name, 'Terra Connect Ltd');
    assert.equal(info.quotePage, origin + '/get-a-quote/');
    const read = tools.get('read_page');
    const open = tools.get('open_page');
    for (const path of ['/admin/', '/unpublished/', 'https://example.test/contacts/', 12]) {
        assert.match(await read({ path }), /Only public/);
        assert.match(await open({ path }), /Only public/);
    }
    const search = tools.get('search_terra_connect');
    for (const query of ['  ', '\u00fc'.repeat(129), false]) assert.match(await search({ query }), /UTF-8/);
    assert.equal(requests.length, 0);
    replies.push(
        new Response('# Contact us', { headers: { 'Content-Type': 'text/markdown; charset=utf-8' } }),
        new Response('No results', { headers: { 'Content-Type': 'text/markdown' } }),
        new Response('Directory'),
        new Response('Wrong type', { headers: { 'Content-Type': 'text/html' } }),
        new Response('Not found', { status: 404 }),
    );
    assert.equal(await read({}), '# Contact us');
    assert.equal(requests[0].url, '/contacts/');
    assert.equal(await search({ query: 'AI & chat' }), 'No results');
    assert.equal(requests[1].url, '/.well-known/search?q=AI+%26+chat');
    assert.equal(await tools.get('list_pages')(), 'Directory');
    await assert.rejects(read({ path: '/about-us' }), /unavailable/);
    await assert.rejects(read({ path: '/our-services/' }), /unavailable/);
    for (const { options } of requests) {
        assert.equal(options.credentials, 'omit');
        assert.equal(options.redirect, 'error');
        assert.ok(options.signal);
    }
});

test('the optional loader clears its deadline and releases the page on history restore', t => {
    const { window, document } = browser(t);
    const loader = readFileSync(join(root, 'includes/page-loader.php'), 'utf8').split('<script>')[1].split('</script>')[0];
    const timers = new Map();
    window.setTimeout = (fn, ms) => { timers.set(ms, fn); return ms; };
    window.clearTimeout = ms => timers.delete(ms);
    window.eval(loader);
    assert.ok(timers.has(5000));
    window.dispatchEvent(new window.PageTransitionEvent('pageshow', { persisted: true }));
    assert.ok(!timers.has(5000));
    const finish = timers.get(500);
    window.dispatchEvent(new window.Event('load'));
    assert.equal(timers.get(500), finish);
    finish();
    assert.equal(document.documentElement.classList.contains('tc-loading'), false);
});

for (const suffix of versions) {
    test('theme and reading progress' + suffix + ' recover after switching themes', async t => {
        const { window, document, run } = browser(t, '/process/support-updates/');
        await flush();
        const main = document.querySelector('main');
        main.style.setProperty('--pp-shade', '0');
        window.HTMLCanvasElement.prototype.getContext = () => null;
        window.requestAnimationFrame = fn => { fn(0); return 1; };
        window.matchMedia('(prefers-reduced-motion: reduce)').matches = true;
        window.scrollY = -20;
        Object.defineProperty(document.documentElement, 'scrollHeight', { value: 1400 });
        run('site-theme' + suffix);
        run('process-pages' + suffix);
        const bar = document.querySelector('.pp-progress');
        assert.equal(Number(bar.style.getPropertyValue('--pp-read')), 0);
        const prev = document.querySelector('.pp-pager a');
        assert.equal(new URL(prev.href).origin, origin);
        const button = document.querySelector('.tc-theme-toggle');
        const dark = main.style.background;
        assert.ok(dark);
        button.click();
        assert.notEqual(main.style.background, dark);
        button.click();
        assert.equal(main.style.background, dark);
        window.scrollY = 1400;
        window.dispatchEvent(new window.Event('scroll'));
        assert.equal(Number(bar.style.getPropertyValue('--pp-read')), 1);
        assert.ok([...document.querySelectorAll('.pp-toc a')].at(-1).hasAttribute('aria-current'));
    });

    test('scroll-bright' + suffix + ' restores the dark cover even without another scroll', async t => {
        const { window, document, run } = browser(t, '/free-tools/');
        await flush();
        const main = document.querySelector('main');
        main.style.setProperty('--sb-shade', '0');
        window.HTMLCanvasElement.prototype.getContext = () => null;
        window.requestAnimationFrame = fn => { fn(0); return 1; };
        run('site-theme' + suffix);
        run('scroll-bright' + suffix);
        const button = document.querySelector('.tc-theme-toggle');
        const dark = main.style.background;
        assert.ok(dark);
        button.click();
        assert.notEqual(main.style.background, dark);
        button.click();
        assert.equal(main.style.background, dark);
    });
}
