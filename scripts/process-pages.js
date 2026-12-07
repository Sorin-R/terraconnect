/* How We Work (process) pages: progressive enhancements.
   Adds the step kicker and numeral, roadmap progress, a contents rail
   with scroll-spy, a reading progress bar, previous/next step links
   and gentle scroll reveals. Without it the page stays fully readable. */
(function () {
    'use strict';

    function init() {
        var track = document.querySelector('.process-roadmap-track');
        if (!track) return;
        var steps = Array.prototype.slice.call(track.querySelectorAll('.process-roadmap-step'));
        var current = -1;
        steps.forEach(function (li, i) {
            if (li.classList.contains('is-current') || li.querySelector('a[aria-current="page"]')) current = i;
        });
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var pad = function (n) { return (n < 10 ? '0' : '') + n; };

        /* Roadmap: mark finished steps and fill the line up to this one. */
        if (current >= 0) {
            steps.forEach(function (li, i) { if (i < current) li.classList.add('is-done'); });
            var fill = steps.length > 1 ? current / (steps.length - 1) : 0;
            if (reduce) track.style.setProperty('--pp-progress', fill);
            else requestAnimationFrame(function () {
                requestAnimationFrame(function () { track.style.setProperty('--pp-progress', fill); });
            });
            var roadmap = track.closest('.process-roadmap');
            if (roadmap && roadmap.scrollWidth > roadmap.clientWidth) {
                var dot = steps[current];
                roadmap.scrollLeft = Math.max(0, dot.offsetLeft - (roadmap.clientWidth - dot.offsetWidth) / 2);
            }
        }

        /* Hero: "Step 05 of 08" kicker and a large outlined numeral. */
        var heroText = document.querySelector('.hero .hero-text');
        if (heroText && current >= 0) {
            var kicker = document.createElement('p');
            kicker.className = 'pp-kicker';
            kicker.innerHTML = 'How we work &middot; Step <b>' + pad(current + 1) + '</b> of ' + pad(steps.length);
            heroText.insertBefore(kicker, heroText.firstChild);
            var ghost = document.createElement('span');
            ghost.className = 'pp-ghost';
            ghost.setAttribute('aria-hidden', 'true');
            ghost.textContent = pad(current + 1);
            heroText.parentNode.insertBefore(ghost, heroText);
        }

        /* Contents rail with scroll-spy. */
        var container = document.querySelector('.content-container');
        var sections = container ? Array.prototype.slice.call(container.querySelectorAll(':scope > .content-section:not(.cta-section)')) : [];
        var links = [];
        if (container && sections.length > 2) {
            var nav = document.createElement('nav');
            nav.className = 'pp-toc';
            nav.setAttribute('aria-label', 'On this page');
            var title = document.createElement('p');
            title.className = 'pp-toc__title';
            title.textContent = 'On this page';
            var list = document.createElement('ol');
            sections.forEach(function (sec, i) {
                var h = sec.querySelector('h2');
                if (!h) return;
                if (!sec.id) sec.id = 'pp-section-' + (i + 1);
                var li = document.createElement('li');
                var a = document.createElement('a');
                a.href = '#' + sec.id;
                var num = document.createElement('span');
                num.textContent = pad(i + 1);
                a.appendChild(num);
                a.appendChild(document.createTextNode(h.textContent.trim()));
                li.appendChild(a);
                list.appendChild(li);
                links.push({ a: a, sec: sec });
            });
            nav.appendChild(title);
            nav.appendChild(list);
            container.insertBefore(nav, container.firstChild);
            container.classList.add('pp-has-toc');
        }

        /* Previous / next step, taken from the roadmap links. */
        if (container && current >= 0) {
            var pager = document.createElement('nav');
            pager.className = 'pp-pager';
            pager.setAttribute('aria-label', 'Process steps');
            var make = function (idx, cls, label) {
                var a = steps[idx] && steps[idx].querySelector('a');
                if (!a) return;
                var link = document.createElement('a');
                link.className = cls;
                link.href = a.getAttribute('href');
                var small = document.createElement('small');
                small.textContent = label + ' · Step ' + pad(idx + 1);
                var strong = document.createElement('strong');
                var lab = a.querySelector('.process-roadmap-label');
                strong.textContent = lab ? lab.textContent.trim() : a.textContent.trim();
                link.appendChild(small);
                link.appendChild(strong);
                pager.appendChild(link);
            };
            if (current > 0) make(current - 1, 'pp-prev', '← Previous');
            if (current < steps.length - 1) make(current + 1, 'pp-next', 'Next →');
            if (pager.children.length) container.appendChild(pager);
        }

        /* Reading progress bar. */
        var bar = document.createElement('div');
        bar.className = 'pp-progress';
        bar.setAttribute('aria-hidden', 'true');
        bar.appendChild(document.createElement('span'));
        document.body.appendChild(bar);

        var main = document.querySelector('main');
        if (main) main.classList.add('pp-js');
        var allSections = container ? Array.prototype.slice.call(container.querySelectorAll(':scope > .content-section')) : [];
        var ticking = false;
        function onScroll() {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                var doc = document.documentElement;
                var max = doc.scrollHeight - window.innerHeight;
                bar.style.setProperty('--pp-read', max > 0 ? Math.min(1, window.scrollY / max).toFixed(4) : 0);
                /* Darken the photo behind the text as the reader scrolls in,
                   and brighten the section being read. */
                if (main) main.style.setProperty('--pp-shade', Math.min(1, window.scrollY / 520).toFixed(3));
                var line = window.innerHeight * 0.3;
                var reading = null;
                allSections.forEach(function (sec) { if (sec.getBoundingClientRect().top <= line) reading = sec; });
                if (!reading && allSections.length) reading = allSections[0];
                allSections.forEach(function (sec) { sec.classList.toggle('is-reading', sec === reading); });
                if (!links.length) return;
                var active = links[0];
                links.forEach(function (l) { if (l.sec.getBoundingClientRect().top <= line) active = l; });
                links.forEach(function (l) {
                    var on = l === active;
                    l.a.classList.toggle('is-active', on);
                    if (on) l.a.setAttribute('aria-current', 'location'); else l.a.removeAttribute('aria-current');
                });
            });
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        onScroll();

        /* Scroll reveals for cards, list rows and callouts. */
        if (!reduce && 'IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
            var groups = document.querySelectorAll('.process-grid, .feature-list');
            Array.prototype.forEach.call(groups, function (g) {
                Array.prototype.forEach.call(g.children, function (el, i) {
                    el.classList.add('pp-reveal');
                    el.style.setProperty('--pp-delay', Math.min(i, 6) * 0.07 + 's');
                    io.observe(el);
                });
            });
            Array.prototype.forEach.call(document.querySelectorAll('.highlight-box, .pp-pager'), function (el) {
                el.classList.add('pp-reveal');
                io.observe(el);
            });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
