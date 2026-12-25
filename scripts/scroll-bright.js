/* Brighten paragraphs as they enter the reading zone. Keep native text
   nodes intact for line wrapping, selection, assistive tech and CMS editing. */
(function () {
    'use strict';

    const SKIP = '.hero, .ab-hero, .process-roadmap, .pp-toc, .pp-pager, .btn, .cta-section, .ab-cta, .faq-answer, .faq-question, .form-section, .comparison-table, ' +
        '.service-card, .sv-card, .highlight-box, .example-item, .analogy-item, .benefit-card, nav, [role="button"]';

    /* Text inside its own card (any ancestor below <main> with a solid
       background or a background image) is already readable: leave it alone. */
    function onCard(el, main) {
        for (let a = el; a && a !== main; a = a.parentElement) {
            const cs = getComputedStyle(a);
            if (cs.backgroundImage && cs.backgroundImage !== 'none') return true;
            const m = cs.backgroundColor.match(/[\d.]+/g);
            if (m && (m.length < 4 ? 1 : +m[3]) > 0.3) return true;
        }
        return false;
    }

    function init() {
        const main = document.querySelector('main');
        if (!main) return;

        const style = getComputedStyle(main);
        const hasCover = style.getPropertyValue('--sb-shade').trim();
        if (hasCover && !style.getPropertyValue('--pp-shade').trim()) {
            let frame = 0, previous = '';
            function updateCover() {
                frame = 0;
                if (document.documentElement.dataset.theme === 'light') { previous = ''; return; }
                const alpha = (0.8 + Math.min(1, Math.max(0, window.scrollY / 520)) * 0.16).toFixed(3);
                if (previous === alpha) return;
                previous = alpha;
                main.style.setProperty('background', 'rgba(var(--tc-surface-rgb), ' + alpha + ')', 'important');
            }
            window.addEventListener('scroll', function () {
                if (!frame) frame = requestAnimationFrame(updateCover);
            }, { passive: true });
            window.addEventListener('tc:themechange', () => {
                previous = '';
                updateCover();
            });
            updateCover();
        }

        if (!window.IntersectionObserver || matchMedia('(prefers-reduced-motion: reduce)').matches ||
            document.querySelector('[data-cms-id]')) return;
        // Observe just the bottom reading boundary. Text above the viewport
        // stays bright, including on history restoration and anchor jumps.
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                const lit = entry.isIntersecting || entry.boundingClientRect.bottom <= 0;
                entry.target.style.setProperty('--sb-ink', lit ? '100%' : '0%');
            });
        }, { rootMargin: '0px 0px -64px 0px' });
        const blocks = 'p, li, h2, h3, h4, blockquote, dd';
        const items = Array.prototype.filter.call(main.querySelectorAll(blocks), function (el) {
            return !el.closest(SKIP) && !el.querySelector(blocks) && el.textContent.trim() && !onCard(el, main);
        });
        // Batch writes after all style reads. No geometry polling on scroll.
        main.classList.add('sb-js');
        items.forEach(function (el) {
            el.setAttribute('data-scroll-tone', '');
            observer.observe(el);
        });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
