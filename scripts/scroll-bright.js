/* Sweep the reading colour through each line as it enters the viewport. */
(() => {
    'use strict';

    const excluded = [
        '.hero', '.ab-hero', '.process-roadmap', '.pp-toc', '.pp-pager', '.btn', '.cta-section',
        '.ab-cta', '.faq-answer', '.faq-question', '.form-section', '.comparison-table',
        '.service-card', '.sv-card', '.highlight-box', '.example-item', '.analogy-item',
        '.benefit-card', 'nav', '[role="button"]'
    ].join(',');
    const text = 'p, li, h2, h3, h4, blockquote, dd';

    function wrapReadingText(element) {
        const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT, {
            acceptNode: node => node.parentElement.closest('a,code,kbd,samp,pre,[aria-hidden="true"]')
                ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT
        });
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);

        let index = 0;
        for (const node of nodes) {
            const parts = node.nodeValue.split(/(\s+)/);
            if (!parts.some(part => part.trim())) continue;

            const fragment = document.createDocumentFragment();
            for (const part of parts) {
                // Long strings retain their existing wrapping on narrow screens.
                if (!part.trim() || part.length > 28) {
                    fragment.append(part);
                    continue;
                }

                const word = document.createElement('span');
                word.className = 'sb-w';
                // Keep each word's glyphs together so the browser preserves kerning.
                word.style.setProperty('--sb-start', index);
                word.style.setProperty('--sb-count', part.length);
                word.textContent = part;
                index += part.length;
                fragment.append(word);
            }
            node.replaceWith(fragment);
        }
        if (index) element.style.setProperty('--sb-length', index);
    }

    function init() {
        const main = document.querySelector('main');
        if (!main) return;

        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        const items = [...main.querySelectorAll(text)].filter(element =>
            element.textContent.trim() && !element.closest(excluded) && !element.querySelector(text)
        ).map(element => ({ element, ink: null }));
        const canSplit = !motion.matches && !main.querySelector('[data-cms-id]');
        items.forEach(({ element }) => {
            element.setAttribute('data-scroll-tone', '');
            if (canSplit) wrapReadingText(element);
        });
        main.classList.add('sb-js');

        let frame = 0;
        function paint() {
            frame = 0;
            const height = innerHeight;
            const shade = Math.min(1, Math.max(0, scrollY / 520));
            const editing = document.body.classList.contains('cms-editing');
            const showFull = motion.matches || editing ||
                scrollY + height >= document.documentElement.scrollHeight - 4;
            const progress = items.map(({ element }) => {
                if (showFull) return 1;
                const rect = element.getBoundingClientRect();
                const start = height * .98;
                const end = height * .58 - Math.min(rect.height * .3, height * .16);
                const t = Math.min(1, Math.max(0, (start - rect.top) / (start - end)));
                return Math.round(10000 * t * t * (3 - 2 * t)) / 10000;
            });

            main.style.setProperty('--sb-shade', shade.toFixed(3));
            items.forEach((item, index) => {
                if (item.ink === progress[index]) return;
                item.ink = progress[index];
                item.element.style.setProperty('--sb-progress', item.ink);
            });
        }

        function schedule() {
            if (!frame) frame = requestAnimationFrame(paint);
        }

        addEventListener('scroll', schedule, { passive: true });
        addEventListener('resize', schedule, { passive: true });
        motion.addEventListener('change', schedule);
        addEventListener('pageshow', schedule);
        paint();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
    else init();
})();
