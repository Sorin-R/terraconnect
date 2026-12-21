/* Brighten paragraphs as they enter the reading zone. Keep native text
   nodes intact for line wrapping, selection, assistive tech and CMS editing. */
(function () {
    'use strict';

    var SKIP = '.hero, .ab-hero, .process-roadmap, .pp-toc, .pp-pager, .btn, .cta-section, .ab-cta, .faq-answer, .faq-question, .form-section, .comparison-table, ' +
        '.service-card, .sv-card, .highlight-box, .example-item, .analogy-item, .benefit-card, nav, [role="button"]';

    /* Text inside its own card (any ancestor below <main> with a solid
       background or a background image) is already readable: leave it alone. */
    function onCard(el, main) {
        for (var a = el; a && a !== main; a = a.parentElement) {
            var cs = getComputedStyle(a);
            if (cs.backgroundImage && cs.backgroundImage !== 'none') return true;
            var m = cs.backgroundColor.match(/[\d.]+/g);
            if (m && (m.length < 4 ? 1 : +m[3]) > 0.3) return true;
        }
        return false;
    }

    function init() {
        var main = document.querySelector('main');
        if (!main) return;

        var shade = getComputedStyle(main).getPropertyValue('--sb-shade').trim() &&
            getComputedStyle(document.documentElement).getPropertyValue('--tc-surface-rgb').trim();
        if (shade) {
            var frame = 0, previous = '';
            function updateCover() {
                frame = 0;
                if (document.documentElement.dataset.theme === 'light') { previous = ''; return; }
                var alpha = (0.8 + Math.min(1, Math.max(0, window.scrollY / 520)) * 0.16).toFixed(3);
                if (previous === alpha) return;
                previous = alpha;
                main.style.setProperty('background', 'rgba(' + shade + ',' + alpha + ')', 'important');
            }
            window.addEventListener('scroll', function () {
                if (!frame) frame = requestAnimationFrame(updateCover);
            }, { passive: true });
            updateCover();
        }

        if (!window.IntersectionObserver || matchMedia('(prefers-reduced-motion: reduce)').matches ||
            document.querySelector('[data-cms-id]')) return;
        // Observe just the bottom reading boundary. Text above the viewport
        // stays bright, including on history restoration and anchor jumps.
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                var lit = entry.isIntersecting || entry.boundingClientRect.bottom <= 0;
                entry.target.style.setProperty('--sb-ink', lit ? '100%' : '0%');
            });
        }, { rootMargin: '0px 0px -64px 0px' });
        var blocks = 'p, li, h2, h3, h4, blockquote, dd';
        var items = Array.prototype.filter.call(main.querySelectorAll(blocks), function (el) {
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
