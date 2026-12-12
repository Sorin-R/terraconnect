/* Scroll-linked text brightening for pages where text sits on the photo.
   Text starts dim and lights up letter by letter, left to right in reading
   order, as each paragraph/heading scrolls up through the reading zone.
   Pages that declare --sb-shade on <main> also get a backdrop that darkens
   as the reader scrolls.

   Colours come from CSS (site-theme.css), so the sweep works in dark and
   light mode. Letters are wrapped in spans only for visitors. When the CMS editor is
   active (elements carry data-cms-id) the markup is left untouched and
   whole elements brighten instead, so edits never save the extra spans. */
(function () {
    'use strict';

    var SKIP = '.hero, .ab-hero, .process-roadmap, .pp-toc, .pp-pager, .btn, .cta-section, .ab-cta, .faq-answer, .faq-question, .form-section, .comparison-table, ' +
        '.service-card, .sv-card, .highlight-box, .example-item, .analogy-item, .benefit-card, nav, [role="button"]';

    function wrapWords(el) {
        var walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, null);
        var nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        var n = 0;
        nodes.forEach(function (node) {
            var parts = node.nodeValue.split(/(\s+)/);
            if (parts.length === 1 && !parts[0].trim()) return;
            var frag = document.createDocumentFragment();
            parts.forEach(function (part) {
                if (!part) return;
                if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(part)); return; }
                /* One span per word (keeps words from breaking across lines),
                   one span per letter inside it for the sweep. */
                var w = document.createElement('span');
                w.className = 'sb-w';
                Array.from(part).forEach(function (ch) {
                    var c = document.createElement('span');
                    c.className = 'sb-c';
                    c.style.setProperty('--i', n++);
                    c.textContent = ch;
                    w.appendChild(c);
                });
                frag.appendChild(w);
            });
            node.parentNode.replaceChild(frag, node);
        });
        el.style.setProperty('--n', n);
        el.classList.add('sb-words');
    }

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
        main.classList.add('sb-js');

        var editing = !!document.querySelector('[data-cms-id]');
        /* Pages that darken <main> while scrolling declare --sb-shade in CSS. */
        var shade = getComputedStyle(main).getPropertyValue('--sb-shade').trim() !== '' &&
            getComputedStyle(document.documentElement).getPropertyValue('--tc-surface-rgb').trim();
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var items = Array.prototype.filter.call(
            main.querySelectorAll('p, li, h2, h3, h4, blockquote, dd'),
            function (el) {
                if (el.closest(SKIP)) return false;
                if (onCard(el, main)) return false;
                if (el.parentElement && el.parentElement.closest('p')) return false;
                if (el.querySelector('p, li, h2, h3, h4, blockquote')) return false;
                return (el.textContent || '').trim().length > 0;
            }
        );
        if (!editing && !reduce) items.forEach(wrapWords);

        /* Each item's weight is its letter count; offsets lay all words of the
           page out in one reading-order sequence. */
        var total = 0;
        var meta = items.map(function (el) {
            var n = parseInt(el.style.getPropertyValue('--n'), 10) ||
                ((el.textContent || '').replace(/\s+/g, '').length || 1);
            var m = { el: el, n: n, off: total, t: -1 };
            total += n;
            return m;
        });

        /* Whole elements (CMS editor, reduced motion) use the theme-aware
           [data-scroll-tone] rule in site-theme.css, so light mode works too. */
        function paintWhole(el, t) {
            if (!el.hasAttribute('data-scroll-tone')) el.setAttribute('data-scroll-tone', '');
            el.style.setProperty('--sb-ink', Math.round(t * 100) + '%');
        }

        /* target = how many letters the scroll position says should be lit.
           shown  = how many are lit now; it chases target in strict order,
           so a paragraph never starts before the one above it finishes. */
        var target = 0, shown = 0, last = 0, running = false;

        function measure() {
            if (shade && document.documentElement.dataset.theme !== 'light') {
                var a = 0.8 + Math.min(1, window.scrollY / 520) * 0.16;
                main.style.setProperty('background', 'rgba(' + shade + ',' + a.toFixed(3) + ')', 'important');
            }
            var doc = document.documentElement;
            if (reduce || window.scrollY + window.innerHeight >= doc.scrollHeight - 4) { target = total; return; }
            var vh = window.innerHeight, sum = 0;
            for (var i = 0; i < meta.length; i++) {
                var r = meta[i].el.getBoundingClientRect();
                var start = vh * 0.9, end = vh * 0.55 - Math.min(r.height, vh * 0.3);
                var t = (start - r.top) / (start - end);
                sum += meta[i].n * (t < 0 ? 0 : t > 1 ? 1 : t);
            }
            target = sum;
        }

        /* Light letters one by one with an inline --k on each letter span.
           Setting a variable on the paragraph instead would restyle every
           letter in it on every frame, which made scrolling stutter. Only the
           letters inside the 10-letter fade window change per frame. */
        function paintLetters(m, t) {
            if (!m.letters) m.letters = m.el.querySelectorAll('.sb-c');
            var L = t * (m.n + 10);
            var prev = m.L === undefined ? 0 : m.L;
            var from = Math.max(0, Math.floor(Math.min(prev, L)) - 11);
            var to = Math.min(m.letters.length - 1, Math.ceil(Math.max(prev, L)) + 1);
            if (m.L === undefined) { from = 0; to = m.letters.length - 1; }
            for (var i = from; i <= to; i++) {
                var k = (L - i) / 10;
                k = k < 0 ? 0 : k > 1 ? 1 : Math.round(k * 100) / 100;
                var c = m.letters[i];
                if (c._k !== k) { c._k = k; c.style.setProperty('--k', k); }
            }
            m.L = L;
        }

        function paint() {
            for (var i = 0; i < meta.length; i++) {
                var m = meta[i];
                var t = (shown - m.off) / m.n;
                t = t < 0 ? 0 : t > 1 ? 1 : Math.round(t * 1000) / 1000;
                if (m.t === t) continue;
                m.t = t;
                if (m.el.classList.contains('sb-words')) paintLetters(m, t);
                else paintWhole(m.el, t);
            }
        }

        function frame(now) {
            var dt = Math.min(0.25, (now - last) / 1000 || 0.016);
            last = now;
            var gap = target - shown;
            /* About 380 letters a second, faster when far behind (e.g. a jump link). */
            var speed = Math.max(380, Math.abs(gap) * 2.5);
            var step = speed * dt;
            shown = Math.abs(gap) <= step ? target : shown + (gap > 0 ? step : -step);
            paint();
            if (shown !== target) requestAnimationFrame(frame);
            else running = false;
        }

        var pending = false;
        function kick() {
            if (pending) return;
            pending = true;
            requestAnimationFrame(function () { pending = false; settle(); });
        }
        function settle() {
            measure();
            if (!running && shown !== target) {
                running = true;
                last = performance.now();
                requestAnimationFrame(frame);
            }
        }
        window.addEventListener('scroll', kick, { passive: true });
        window.addEventListener('resize', kick);
        measure();
        if (reduce) { shown = target; paint(); } else { paint(); settle(); }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
