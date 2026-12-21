/*
 * WebMCP: exposes read-only site tools to in-browser AI agents.
 * Uses document.modelContext (current Chrome API) or navigator.modelContext
 * (earlier drafts and polyfills). Does nothing in browsers without either.
 */
(function () {
    'use strict';
    var ORIGIN = 'https://terraconnect.co.uk';
    var COMPANY = {
        name: 'Terra Connect Ltd',
        summary: 'London AI agency and software studio building websites, web apps, mobile apps, AI chatbots and workflow automation for startups and businesses across the UK.',
        email: 'hello@terraconnect.co.uk',
        telephone: '+44 7537 988738',
        location: 'London, England, United Kingdom',
        openingHours: 'Monday to Friday from 9:30 am to 5:30 am the next day, and Saturday from 9:30 am to 1 am on Sunday (UK time). We reopen on Monday at 9:30 am.',
        contactPage: ORIGIN + '/contacts/',
        quotePage: ORIGIN + '/get-a-quote/',
        servicesPage: ORIGIN + '/our-services/',
        siteGuide: ORIGIN + '/llms.txt'
    };

    function sitePath(value) {
        var url;
        try { url = new URL(String(value || '/'), location.origin); } catch (e) { return null; }
        if (url.origin !== location.origin) return null;
        var path = url.pathname;
        if (!/\/$/.test(path)) path += '/';
        if (/^\/(admin|includes|agent|mcp)\//.test(path)) return null;
        return path;
    }

    function tools(legacy) {
        function reply(value) {
            var text = typeof value === 'string' ? value : JSON.stringify(value, null, 2);
            return legacy ? { content: [{ type: 'text', text: text }] } : text;
        }
        var readOnly = { readOnlyHint: true };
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
                    var response = await fetch('/.well-known/search?q=' + encodeURIComponent(input.query), {
                        credentials: 'omit', redirect: 'error'
                    });
                    if (!response.ok) throw new Error('Search failed (' + response.status + ')');
                    return reply(await response.text());
                }
            },
            {
                name: 'get_company_info',
                description: 'Get Terra Connect contact details, location, opening hours and key links (contact, quote, services).',
                inputSchema: { type: 'object', properties: {} },
                annotations: readOnly,
                execute: function () { return Promise.resolve(reply(COMPANY)); }
            },
            {
                name: 'read_page',
                description: 'Read a page of terraconnect.co.uk as Markdown, for example "/our-services/" or "/about-us/". Defaults to the current page.',
                inputSchema: {
                    type: 'object',
                    properties: { path: { type: 'string', description: 'Site path such as "/about-us/". Leave empty for the current page.' } }
                },
                annotations: readOnly,
                execute: function (input) {
                    var path = sitePath((input && input.path) || location.pathname);
                    if (!path) return Promise.resolve(reply('Only terraconnect.co.uk pages can be read.'));
                    return fetch(path, { headers: { Accept: 'text/markdown' }, credentials: 'omit' })
                        .then(function (r) { return r.text(); })
                        .then(reply);
                }
            },
            {
                name: 'list_pages',
                description: 'List the main pages of terraconnect.co.uk (services, company, process and policies) with short descriptions.',
                inputSchema: { type: 'object', properties: {} },
                annotations: readOnly,
                execute: function () {
                    return fetch('/llms.txt', { credentials: 'omit' }).then(function (r) { return r.text(); }).then(reply);
                }
            },
            {
                name: 'open_page',
                description: 'Navigate the browser to a page on terraconnect.co.uk, for example "/get-a-quote/" to start a project quote or "/contacts/" to get in touch.',
                inputSchema: {
                    type: 'object',
                    properties: { path: { type: 'string', description: 'Site path such as "/get-a-quote/".' } },
                    required: ['path']
                },
                execute: function (input) {
                    var path = sitePath(input && input.path);
                    if (!path) return Promise.resolve(reply('Only terraconnect.co.uk pages can be opened.'));
                    setTimeout(function () { location.assign(path); }, 0);
                    return Promise.resolve(reply('Opening ' + ORIGIN + path));
                }
            }
        ];
    }

    function register() {
        var modern = document.modelContext;
        var context = modern || navigator.modelContext;
        if (!context) return;
        var list = tools(!modern);
        if (typeof context.registerTool === 'function') {
            var lifetime = new AbortController();
            window.addEventListener('pagehide', function (event) {
                if (!event.persisted) lifetime.abort();
            });
            var registerTool = (modern && window.tcRegisterTool) || context.registerTool.bind(context);
            list.forEach(function (tool) {
                try {
                    var result = registerTool(tool, { signal: lifetime.signal });
                    if (result && typeof result.catch === 'function') result.catch(function () {});
                } catch (e) { /* already registered or unsupported */ }
            });
        } else if (typeof context.provideContext === 'function') {
            try { context.provideContext({ tools: list }); } catch (e) { /* unsupported */ }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', register, { once: true });
    } else {
        register();
    }
})();
