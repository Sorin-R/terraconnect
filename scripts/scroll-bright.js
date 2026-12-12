/* Keep the type intact while the reading colour follows viewport position. */
(() => {
    'use strict';

    const excluded = [
        '.hero', '.ab-hero', '.process-roadmap', '.pp-toc', '.pp-pager', '.btn', '.cta-section',
        '.ab-cta', '.faq-answer', '.faq-question', '.form-section', '.comparison-table',
        '.service-card', '.sv-card', '.highlight-box', '.example-item', '.analogy-item',
        '.benefit-card', 'nav', '[role="button"]'
    ].join(',');
    const text = 'p, li, h2, h3, h4, blockquote, dd';

    function init() {
        const main = document.querySelector('main');
        if (!main) return;

        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        const items = [...main.querySelectorAll(text)].filter(element =>
            element.textContent.trim() && !element.closest(excluded) && !element.querySelector(text)
        ).map(element => ({ element, ink: null }));
        items.forEach(({ element }) => element.setAttribute('data-scroll-tone', ''));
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
                if (showFull) return 100;
                const rect = element.getBoundingClientRect();
                const start = height * .98;
                const end = height * .58 - Math.min(rect.height * .3, height * .16);
                const t = Math.min(1, Math.max(0, (start - rect.top) / (start - end)));
                return Math.round(100 * t * t * (3 - 2 * t));
            });

            main.style.setProperty('--sb-shade', shade.toFixed(3));
            items.forEach((item, index) => {
                if (item.ink === progress[index]) return;
                item.ink = progress[index];
                item.element.style.setProperty('--sb-ink', item.ink + '%');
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
