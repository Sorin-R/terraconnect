/*
 * WebMCP: exposes read-only site tools to in-browser AI agents.
 * Uses document.modelContext (current Chrome API) or navigator.modelContext
 * (earlier drafts and polyfills). Does nothing in browsers without either.
 */
(function () {
    'use strict';
    const config = document.currentScript?.dataset;
    if (!config?.paths || !config.company) return;
    const ORIGIN = 'https://terraconnect.co.uk';
    const paths = new Set(config.paths.split(' '));
    let company;
    try { company = JSON.parse(config.company); } catch { return; }
    const COMPANY = {
        ...company,
        servicesPage: ORIGIN + '/our-services/',
        siteGuide: ORIGIN + '/llms.txt',
    };

    function sitePath(value) {
        if (typeof value !== 'string' || !value.trim()) return null;
        try {
            const url = new URL(value, location.origin);
            if (url.origin !== location.origin || url.username || url.password) return null;
            const path = url.pathname.endsWith('/') ? url.pathname : url.pathname + '/';
            return /^\/(?:[a-z0-9-]+\/)*$/.test(path) && paths.has(path) ? path : null;
        } catch {
            return null;
        }
    }

    async function readText(path, type = 'text/markdown') {
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 10000);
        try {
            const response = await fetch(path, {
                headers: { Accept: type }, credentials: 'omit', redirect: 'error', signal: controller.signal,
            });
            const received = response.headers.get('Content-Type')?.split(';')[0].trim().toLowerCase();
            if (!response.ok || received !== type) throw new Error('Public content unavailable');
            return await response.text();
        } finally {
            clearTimeout(timer);
        }
    }

    function tools(legacy) {
        function reply(value) {
            const text = typeof value === 'string' ? value : JSON.stringify(value, null, 2);
            return legacy ? { content: [{ type: 'text', text: text }] } : text;
        }
        const readOnly = { readOnlyHint: true };
        return [
            {
                name: 'search_terra_connect',
                description: 'Find Terra Connect services, articles and policies using public keywords only.',
                inputSchema: {
                    type: 'object', properties: { query: { type: 'string', minLength: 1, maxLength: 256 } },
                    required: ['query'], additionalProperties: false
                },
                annotations: readOnly,
                execute: async function (input) {
                    const query = input?.query;
                    if (typeof query !== 'string' || !query.trim() || new TextEncoder().encode(query).length > 256) {
                        return reply('Use a non-empty search query of up to 256 UTF-8 bytes.');
                    }
                    const params = new URLSearchParams({ q: query.trim() });
                    return reply(await readText('/.well-known/search?' + params));
                }
            },
            {
                name: 'get_company_info',
                description: 'Get Terra Connect contact details, location, opening hours and key links (contact, quote, services).',
                inputSchema: { type: 'object', properties: {}, additionalProperties: false },
                annotations: readOnly,
                execute: function () { return Promise.resolve(reply(COMPANY)); }
            },
            {
                name: 'read_page',
                description: 'Read a page of terraconnect.co.uk as Markdown, for example "/our-services/" or "/about-us/". Defaults to the current page.',
                inputSchema: {
                    type: 'object',
                    additionalProperties: false,
                    properties: { path: { type: 'string', description: 'Site path such as "/about-us/". Leave empty for the current page.' } }
                },
                annotations: readOnly,
                execute: function (input) {
                    const path = sitePath(input?.path === '' ? location.pathname : input?.path ?? location.pathname);
                    if (!path) return Promise.resolve(reply('Only public Terra Connect pages can be read.'));
                    return readText(path).then(reply);
                }
            },
            {
                name: 'list_pages',
                description: 'List the main pages of terraconnect.co.uk (services, company, process and policies) with short descriptions.',
                inputSchema: { type: 'object', properties: {}, additionalProperties: false },
                annotations: readOnly,
                execute: function () {
                    return readText('/llms.txt', 'text/plain').then(reply);
                }
            },
            {
                name: 'open_page',
                description: 'Navigate the browser to a page on terraconnect.co.uk, for example "/get-a-quote/" to start a project quote or "/contacts/" to get in touch.',
                inputSchema: {
                    type: 'object',
                    additionalProperties: false,
                    properties: { path: { type: 'string', description: 'Site path such as "/get-a-quote/".' } },
                    required: ['path']
                },
                execute: function (input) {
                    const path = sitePath(input?.path);
                    if (!path) return Promise.resolve(reply('Only public Terra Connect pages can be opened.'));
                    setTimeout(function () { location.assign(location.origin + path); }, 0);
                    return Promise.resolve(reply('Opening ' + ORIGIN + path));
                }
            }
        ];
    }

    function register() {
        const modern = document.modelContext;
        const context = modern || navigator.modelContext;
        if (!context) return;
        const list = tools(!modern);
        if (typeof context.registerTool === 'function') {
            const lifetime = new AbortController();
            window.addEventListener('pagehide', function (event) {
                if (!event.persisted) lifetime.abort();
            });
            const registerTool = (modern && window.tcRegisterTool) || context.registerTool.bind(context);
            list.forEach(function (tool) {
                try {
                    const result = registerTool(tool, { signal: lifetime.signal });
                    if (result && typeof result.catch === 'function') result.catch(function () {});
                } catch (e) { /* already registered or unsupported */ }
            });
        } else if (typeof context.provideContext === 'function') {
            try {
                Promise.resolve(context.provideContext({ tools: list })).catch(() => {});
            } catch { /* unsupported */ }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', register, { once: true });
    } else {
        register();
    }
})();
