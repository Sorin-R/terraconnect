/* How We Work (process) and service pages: progressive enhancements.
   Adds the step kicker and numeral, roadmap progress, a contents rail
   with scroll-spy, a reading progress bar, previous/next step links
   and gentle scroll reveals. Without it the page stays fully readable. */
(function () {
    'use strict';

    function init() {
        function localPage(href) {
            if (!href) return null;
            try {
                const url = new URL(href, window.location.href);
                if (url.origin === window.location.origin && !url.username && !url.password) return url.href;
            } catch { /* Skip an invalid pager entry. */ }
            return null;
        }

        const main = document.querySelector('main');
        const hasReadingCover = main && getComputedStyle(main).getPropertyValue('--pp-shade').trim() !== '';
        const track = document.querySelector('.process-roadmap-track');
        if (!track && !(main && main.hasAttribute('data-pp-step'))) return;
        const steps = track ? Array.prototype.slice.call(track.querySelectorAll('.process-roadmap-step')) : [];
        let current = -1;
        steps.forEach(function (li, i) {
            if (li.classList.contains('is-current') || li.querySelector('a[aria-current="page"]')) current = i;
        });
        const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const pad = function (n) { return (n < 10 ? '0' : '') + n; };

        /* Roadmap: mark finished steps and fill the line up to this one. */
        if (current >= 0) {
            steps.forEach(function (li, i) { if (i < current) li.classList.add('is-done'); });
            const fill = steps.length > 1 ? current / (steps.length - 1) : 0;
            if (reduce) track.style.setProperty('--pp-progress', fill);
            else requestAnimationFrame(function () {
                requestAnimationFrame(function () { track.style.setProperty('--pp-progress', fill); });
            });
            const roadmap = track.closest('.process-roadmap');
            if (roadmap && roadmap.scrollWidth > roadmap.clientWidth) {
                const dot = steps[current];
                roadmap.scrollLeft = Math.max(0, dot.offsetLeft - (roadmap.clientWidth - dot.offsetWidth) / 2);
            }
        }

        /* Hero: "Step 05 of 08" kicker and a large outlined numeral.
           Service pages give their place in data-pp-step / data-pp-total. */
        const heroText = document.querySelector('.hero .hero-text');
        let stepNo = current + 1, stepTotal = steps.length, stepLabel = 'How we work &middot; Step ';
        if (current < 0 && main) {
            stepNo = parseInt(main.getAttribute('data-pp-step'), 10) || 0;
            stepTotal = parseInt(main.getAttribute('data-pp-total'), 10) || 0;
            stepLabel = 'Our services &middot; ';
        }
        if (heroText && stepNo > 0) {
            const kicker = document.createElement('p');
            kicker.className = 'pp-kicker';
            kicker.innerHTML = '<span>' + stepLabel + '<b>' + pad(stepNo) + '</b> of ' + pad(stepTotal) + '</span>';
            heroText.insertBefore(kicker, heroText.firstChild);
            const ghost = document.createElement('span');
            ghost.className = 'pp-ghost';
            ghost.setAttribute('aria-hidden', 'true');
            ghost.textContent = pad(stepNo);
            /* With an illustration the numeral is stamped on its corner. */
            const art = heroText.parentNode.querySelector(':scope > .pp-art');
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
        const container = document.querySelector('.content-container');
        const headOf = function (sec) { return sec.querySelector(':scope > h2, :scope > .notes-section > h2, :scope > .form-section > h2'); };
        const sections = container ? Array.prototype.slice.call(container.querySelectorAll(':scope > .content-section:not(.cta-section), :scope > .benefits-section, :scope > .faq-section, :scope > .contact-section')).filter(headOf) : [];
        const links = [];
        if (container && sections.length > 2) {
            const nav = document.createElement('nav');
            nav.className = 'pp-toc';
            nav.setAttribute('aria-label', 'On this page');
            const title = document.createElement('p');
            title.className = 'pp-toc__title';
            title.textContent = 'On this page';
            const list = document.createElement('ol');
            sections.forEach(function (sec, i) {
                const h = headOf(sec);
                if (!sec.id) sec.id = 'pp-section-' + (i + 1);
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.href = '#' + sec.id;
                const num = document.createElement('span');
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
            const pager = document.createElement('nav');
            pager.className = 'pp-pager';
            pager.setAttribute('aria-label', 'Process steps');
            const make = function (idx, cls, label) {
                const a = steps[idx] && steps[idx].querySelector('a');
                const href = localPage(a?.getAttribute('href'));
                if (!href) return;
                const link = document.createElement('a');
                link.className = cls;
                link.href = href;
                const small = document.createElement('small');
                small.textContent = label + ' · Step ' + pad(idx + 1);
                const strong = document.createElement('strong');
                const lab = a.querySelector('.process-roadmap-label');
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
            const spager = document.createElement('nav');
            spager.className = 'pp-pager';
            spager.setAttribute('aria-label', 'Other services');
            [['data-pp-prev', 'pp-prev', '← Previous service'], ['data-pp-next', 'pp-next', 'Next service →']].forEach(function (d) {
                const v = main.getAttribute(d[0]);
                if (!v) return;
                const parts = v.split('|');
                const href = localPage(parts[0]);
                if (!href) return;
                const link = document.createElement('a');
                link.className = d[1];
                link.href = href;
                const small = document.createElement('small');
                small.textContent = d[2];
                const strong = document.createElement('strong');
                strong.textContent = parts[1] || parts[0];
                link.appendChild(small);
                link.appendChild(strong);
                spager.appendChild(link);
            });
            if (spager.children.length) container.appendChild(spager);
        }

        /* Content pictures that fail to load leave no empty frame behind. */
        Array.prototype.forEach.call(document.querySelectorAll('main .content-section img'), function (img) {
            const hide = function () {
                const box = img.closest('figure, .image-container') || img;
                box.classList.add('sv-img-missing');
            };
            if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) hide();
            else img.addEventListener('error', hide);
        });

        /* Reading progress bar. */
        const bar = document.createElement('div');
        bar.className = 'pp-progress';
        bar.setAttribute('aria-hidden', 'true');
        bar.appendChild(document.createElement('span'));
        document.body.appendChild(bar);

        if (main) main.classList.add('pp-js');
        let currentSection = null;
        let ticking = false;
        function onScroll() {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () {
                ticking = false;
                const doc = document.documentElement;
                const max = doc.scrollHeight - window.innerHeight;
                const position = Math.max(0, window.scrollY);
                const line = window.innerHeight * 0.3;
                let reading = sections[0];
                for (const section of sections) {
                    if (section.getBoundingClientRect().top <= line) reading = section;
                }
                if (max > 0 && position >= max - 1) reading = sections[sections.length - 1];
                bar.style.setProperty('--pp-read', max > 0 ? Math.min(1, position / max).toFixed(4) : 0);
                /* Darken the photo behind the text as the reader scrolls in,
                   and brighten the section being read. */
                /* Set the background itself, not an inherited variable on <main>:
                   a variable there restyles every element on the page each frame. */
                if (hasReadingCover && document.documentElement.dataset.theme !== 'light') {
                    const opacity = (0.8 + Math.max(0, Math.min(1, window.scrollY / 520)) * 0.16).toFixed(3);
                    const cover = 'rgba(var(--tc-surface-rgb), ' + opacity + ')';
                    main.style.setProperty('background', cover, 'important');
                }
                if (reading === currentSection) return;
                currentSection = reading;
                sections.forEach(section => section.classList.toggle('is-reading', section === reading));
                links.forEach(function (l) {
                    const on = l.sec === reading;
                    l.a.classList.toggle('is-active', on);
                    if (on) l.a.setAttribute('aria-current', 'location'); else l.a.removeAttribute('aria-current');
                });
            });
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll);
        window.addEventListener('tc:themechange', onScroll);
        onScroll();

        /* Scroll reveals for cards, list rows and callouts. */
        if (!reduce && 'IntersectionObserver' in window) {
            const io = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) {
                    if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
            const groups = document.querySelectorAll('.process-grid, .feature-list, .service-grid, .examples-grid, .benefits-grid, .analogy-grid, .why-choose-list, .backend-features, .faq-section');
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
