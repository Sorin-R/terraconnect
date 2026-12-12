/* How We Work (process) and service pages: progressive enhancements.
   Adds the step kicker and numeral, roadmap progress, a contents rail
   with scroll-spy, a reading progress bar, previous/next step links
   and gentle scroll reveals. Without it the page stays fully readable. */
(function () {
    'use strict';

    function init() {
        var main = document.querySelector('main');
        var hasReadingCover = main && getComputedStyle(main).getPropertyValue('--pp-shade').trim() !== '';
        var track = document.querySelector('.process-roadmap-track');
        if (!track && !(main && main.hasAttribute('data-pp-step'))) return;
        var steps = track ? Array.prototype.slice.call(track.querySelectorAll('.process-roadmap-step')) : [];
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

        /* Hero: "Step 05 of 08" kicker and a large outlined numeral.
           Service pages give their place in data-pp-step / data-pp-total. */
        var heroText = document.querySelector('.hero .hero-text');
        var stepNo = current + 1, stepTotal = steps.length, stepLabel = 'How we work &middot; Step ';
        if (current < 0 && main) {
            stepNo = parseInt(main.getAttribute('data-pp-step'), 10) || 0;
            stepTotal = parseInt(main.getAttribute('data-pp-total'), 10) || 0;
            stepLabel = 'Our services &middot; ';
        }
        if (heroText && stepNo > 0) {
            var kicker = document.createElement('p');
            kicker.className = 'pp-kicker';
            kicker.innerHTML = '<span>' + stepLabel + '<b>' + pad(stepNo) + '</b> of ' + pad(stepTotal) + '</span>';
            heroText.insertBefore(kicker, heroText.firstChild);
            var ghost = document.createElement('span');
            ghost.className = 'pp-ghost';
            ghost.setAttribute('aria-hidden', 'true');
            ghost.textContent = pad(stepNo);
            /* With an illustration the numeral is stamped on its corner. */
            var art = heroText.parentNode.querySelector(':scope > .pp-art');
            if (art) art.appendChild(ghost);
            else heroText.parentNode.insertBefore(ghost, heroText);
        }

        /* The hero intro has hard line breaks for a centred layout; in this
           left-aligned one they leave ragged lines, so turn them into spaces
           (not in CMS edit mode, where the markup must stay as stored). */
        Array.prototype.forEach.call(document.querySelectorAll('.hero .hero-p, .hero .hero-h1'), function (el) {
            if (el.hasAttribute('data-cms-id')) return;
            Array.prototype.forEach.call(el.querySelectorAll('br'), function (br) {
                br.parentNode.replaceChild(document.createTextNode(' '), br);
            });
        });

        /* Contents rail with scroll-spy. */
        var container = document.querySelector('.content-container');
        var headOf = function (sec) { return sec.querySelector(':scope > h2, :scope > .notes-section > h2, :scope > .form-section > h2'); };
        var sections = container ? Array.prototype.slice.call(container.querySelectorAll(':scope > .content-section:not(.cta-section), :scope > .benefits-section, :scope > .faq-section, :scope > .contact-section')).filter(headOf) : [];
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
                var h = headOf(sec);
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
        } else if (container && main && (main.hasAttribute('data-pp-prev') || main.hasAttribute('data-pp-next'))) {
            /* Service pages: "href|Title" in data-pp-prev / data-pp-next. */
            var spager = document.createElement('nav');
            spager.className = 'pp-pager';
            spager.setAttribute('aria-label', 'Other services');
            [['data-pp-prev', 'pp-prev', '← Previous service'], ['data-pp-next', 'pp-next', 'Next service →']].forEach(function (d) {
                var v = main.getAttribute(d[0]);
                if (!v) return;
                var parts = v.split('|');
                var link = document.createElement('a');
                link.className = d[1];
                link.href = parts[0];
                var small = document.createElement('small');
                small.textContent = d[2];
                var strong = document.createElement('strong');
                strong.textContent = parts[1] || parts[0];
                link.appendChild(small);
                link.appendChild(strong);
                spager.appendChild(link);
            });
            if (spager.children.length) container.appendChild(spager);
        }

        /* Content pictures that fail to load leave no empty frame behind. */
        Array.prototype.forEach.call(document.querySelectorAll('main .content-section img'), function (img) {
            var hide = function () {
                var box = img.closest('figure, .image-container') || img;
                box.classList.add('sv-img-missing');
            };
            if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) hide();
            else img.addEventListener('error', hide);
        });

        /* Reading progress bar. */
        var bar = document.createElement('div');
        bar.className = 'pp-progress';
        bar.setAttribute('aria-hidden', 'true');
        bar.appendChild(document.createElement('span'));
        document.body.appendChild(bar);

        if (main) main.classList.add('pp-js');
        var allSections = sections;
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
                /* Set the background itself, not an inherited variable on <main>:
                   a variable there restyles every element on the page each frame. */
                if (hasReadingCover && document.documentElement.dataset.theme !== 'light') {
                    var opacity = (0.8 + Math.max(0, Math.min(1, window.scrollY / 520)) * 0.16).toFixed(3);
                    var cover = 'rgba(var(--tc-surface-rgb), ' + opacity + ')';
                    main.style.setProperty('background', cover, 'important');
                }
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
            var groups = document.querySelectorAll('.process-grid, .feature-list, .service-grid, .examples-grid, .benefits-grid, .analogy-grid, .why-choose-list, .backend-features, .faq-section');
            Array.prototype.forEach.call(groups, function (g) {
                Array.prototype.forEach.call(g.children, function (el, i) {
                    if (el.tagName === 'H2') return;
                    el.classList.add('pp-reveal');
                    el.style.setProperty('--pp-delay', Math.min(i, 6) * 0.07 + 's');
                    io.observe(el);
                });
            });
            Array.prototype.forEach.call(document.querySelectorAll('.highlight-box, .pp-pager, .analogy-box, .comparison-table, .section-figure'), function (el) {
                el.classList.add('pp-reveal');
                io.observe(el);
            });
        }
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
