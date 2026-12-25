/* Current homepage layout and controls. No legacy carousel or scene handoff. */
(() => {
    'use strict';
    const editorQuery = new URLSearchParams(location.search);
    if (editorQuery.get('edit') === '1' && editorQuery.get('preview') !== '1') return;
    const root = document.documentElement;
    const phone = matchMedia('(max-width: 1024px)');
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const connection = navigator.connection;
    const catalog = document.getElementById('catalog');
    if (!catalog || typeof AbortController !== 'function') return;
    const staticMotion = () => motion.matches || new URLSearchParams(location.search).has('flat') || Boolean(connection && connection.saveData);
    function restContext() {
        const events = new AbortController(), cleanups = [], snapshots = new Map(), animations = [];
        let closed = false;
        const on = (el, type, fn, options = {}) =>
            el.addEventListener(type, fn, { ...options, signal: events.signal });
        const store = (el, names = ['style']) => {
            if (!snapshots.has(el)) snapshots.set(el, new Map());
            const attrs = snapshots.get(el);
            for (const name of names) if (!attrs.has(name)) attrs.set(name, el.getAttribute(name));
        };
        const mark = (el, name) => { if (!el.classList.contains(name)) { el.classList.add(name); cleanups.push(() => el.classList.remove(name)); } };
        on(document, 'visibilitychange', () => {
            animations.filter(a => a.playState !== 'idle' && a.playState !== 'finished')
                .forEach(a => document.hidden ? a.pause() : a.play());
        });
        return { on, store, mark, cleanups, animations, get closed() { return closed; },
            destroy() {
                if (closed) return;
                closed = true;
                events.abort();
                animations.forEach(a => a.cancel());
                cleanups.forEach(fn => fn());
                for (const [el, attrs] of snapshots) for (const [name, value] of attrs) {
                    if (value === null) el.removeAttribute(name); else el.setAttribute(name, value);
                }
            },
        };
    }


    function enhanceCatalogCamera(container) {
        const wrap = document.getElementById('carouselWrap');
        if (!container || !wrap) return () => {};
        const cards = [...wrap.querySelectorAll(':scope > .caroucel-link')];
        const items = cards.map(card => card.querySelector('.caroucel-item'));
        const prev = document.getElementById('prevBtn');
        const next = document.getElementById('nextBtn');
        const dots = document.getElementById('carouselDots');
        const count = cards.length;
        const initial = 0;
        const clamp = (n, a = 0, b = 1) => Math.max(a, Math.min(b, n));
        const smooth = n => { n = clamp(n); return n * n * n * (n * (n * 6 - 15) + 10); };
        const lerp = (a, b, t) => a + (b - a) * t;
        const stage = catalog.querySelector('.home3d-catalog-stage');
        const heading = stage?.querySelector('.holl');
        if (!heading || !prev || !next || !dots || count < 2 || items.some(item => !item)) return () => {};
        const hint = stage.querySelector('.home3d-camera-hint');
        const status = stage.querySelector('.home3d-camera-count');
        const controls = stage.querySelector('.home3d-catalog-controls');
        const dotButtons = [...dots.querySelectorAll('button')];
        if (!hint || !status || !controls || dotButtons.length !== count) return () => {};
        const ctx = restContext();
        dotButtons.forEach(dot => ctx.store(dot, ['class', 'aria-selected']));
        ctx.store(catalog);
        ctx.store(wrap);
        ctx.store(container);
        ctx.cleanups.push(() => {
            if (dragging && container.hasPointerCapture(dragging.id)) container.releasePointerCapture(dragging.id);
            container.classList.remove('home3d-reading', 'home3d-dragging');
        });
        ctx.store(prev, ['disabled', 'aria-disabled']);
        ctx.store(next, ['disabled', 'aria-disabled']);
        cards.forEach(card => ctx.store(card, ['style', 'class', 'tabindex', 'aria-current']));
        items.forEach(item => ctx.store(item));
        ctx.mark(catalog, 'home3d-catalog');
        ctx.mark(document.body, 'home3d-camera-page');
        let width = 360, cardHeight = 500, stageHeight = 800, travel = 3000;
        let top = 0, selected = clamp(initial, 0, count - 1), previous = -1;
        let progress = 0, manual = selected, pinned = true, visible = false;
        let frame = 0, last = 0, settleFrames = 0, dragging = null, suppressUntil = 0;
        let state = null, lastScroll = scrollY, measureSignature = null;
        let navigation = null, scrollSettleTimer = 0, scrollIdle = true;
        const cycle = index => ((index % count) + count) % count;
        const readingProgress = index => 0.12 + clamp(index, 0, count - 1) / (count - 1) * 0.76;
        // Cards have solid fronts, backs, and a 14px edge. These are decorative
        // surfaces only: every heading, paragraph and link stays original HTML.
        dotButtons.forEach((dot, i) => ctx.on(dot, 'click', () => go(i)));

        function target() {
            if (pinned && !dragging && scrollIdle && progress >= .12 && progress <= .88) {
                return { index: clamp(Math.round((progress - .12) / .76 * (count - 1)), 0, count - 1),
                    yaw: 0, pitch: 0, z: 0, spread: 1.02, depth: 270, lift: 16, turn: 32 };
            }
            if (!pinned || dragging) {
                return { index: manual, yaw: dragging ? clamp((manual - Math.round(manual)) * 28, -12, 12) : 0,
                    pitch: dragging ? -3 : 0, z: 0, spread: 1.02, depth: 270, lift: 16, turn: 32 };
            }
            if (progress < 0.12) {
                const approach = smooth(progress / 0.12);
                return { index: 0, yaw: lerp(-14, 0, approach), pitch: lerp(4, 0, approach),
                    z: lerp(-120, 0, approach), spread: 1.02, depth: 270, lift: 16, turn: 32 };
            }
            if (progress <= 0.88) {
                const position = (progress - 0.12) / 0.76 * (count - 1);
                const index = Math.min(count - 1, Math.floor(position));
                const segment = smooth((position - index - 0.18) / 0.64);
                const passing = Math.sin(segment * Math.PI);
                return { index: index + segment, yaw: passing * 8,
                    pitch: -passing * 1.8, z: -passing * 80, spread: 1.02,
                    depth: 270, lift: 16, turn: 32 };
            }
            const retreat = smooth((progress - 0.88) / 0.12);
            return { index: count - 1, yaw: -12 * retreat, pitch: 3 * retreat,
                z: lerp(0, -140, retreat), spread: 1.02, depth: 270, lift: 16, turn: 32 };
        }
        function paint() {
            const unit = phone.matches ? 0.72 : Math.min(1, container.clientWidth / 1200);
            const reading = !dragging && !navigation && Math.abs(state.index - Math.round(state.index)) < .00001 &&
                Math.abs(state.yaw) < .001 && Math.abs(state.pitch) < .001 && Math.abs(state.z) < .001;
            if (reading) alignReadingPosition();
            wrap.style.transform = 'translateZ(' + (state.z * unit).toFixed(2) + 'px) rotateX(' +
                state.pitch.toFixed(2) + 'deg) rotateY(' + state.yaw.toFixed(2) + 'deg)';
            cards.forEach((card, i) => {
                const d = phone.matches ? cycle(i - state.index + count / 2) - count / 2 : i - state.index;
                const distance = Math.abs(d);
                const fade = 1 - smooth((distance - 1.2) / 0.65);
                const focus = 1 - smooth((distance - 0.06) / 0.38);
                card.style.transform = 'translate3d(' + (d * width * state.spread).toFixed(2) +
                    'px,' + (d * d * state.lift * unit).toFixed(2) + 'px,' +
                    ((-7 - distance * state.depth) * unit).toFixed(2) + 'px) rotateY(' +
                    (-clamp(d, -3, 3) * state.turn).toFixed(2) + 'deg) scale(' +
                    (1 - Math.min(distance, 1) * 0.13).toFixed(3) + ')';
                // Opacity/filter on this preserving-3D parent would flatten its
                // edge and front. Apply lighting to the face instead.
                card.style.visibility = fade < 0.01 ? 'hidden' : 'visible';
                card.style.pointerEvents = distance > 1.4 ? 'none' : '';
                items[i].style.opacity = String(fade);
                items[i].style.filter = distance < .001 ? 'none' :
                    'brightness(' + (1 - Math.min(distance, 2) * 0.12).toFixed(3) + ')';
                items[i].style.setProperty('--home3d-card-focus', focus.toFixed(3));
                items[i].style.setProperty('--home3d-preview-art-shift', (d < 0 ? 280 : 0) + 'px');
            });
            // During the final overview keep the last reading selection stable.
            selected = phone.matches ? cycle(Math.round(state.index)) : clamp(Math.round(state.index), 0, count - 1);
            if (previous !== selected) {
                previous = selected;
                cards.forEach((card, i) => {
                    card.classList.toggle('is-current', i === selected);
                    card.tabIndex = i === selected ? 0 : -1;
                    if (i === selected) card.setAttribute('aria-current', 'true');
                    else card.removeAttribute('aria-current');
                    dotButtons[i].classList.toggle('active', i === selected);
                    dotButtons[i].setAttribute('aria-selected', String(i === selected));
                });
                status.textContent = (selected + 1) + ' / ' + count;
            }
            prev.disabled = !phone.matches && selected === 0;
            next.disabled = !phone.matches && selected === count - 1;
            prev.setAttribute('aria-disabled', String(prev.disabled));
            next.setAttribute('aria-disabled', String(next.disabled));
            container.classList.toggle('home3d-reading', reading);
        }
        function tick(now) {
            frame = 0;
            if (ctx.closed || document.hidden || !visible) { last = 0; return; }
            progress = clamp((scrollY - top) / travel);
            const goal = target();
            const tween = !pinned && !dragging && navigation;
            if (tween) {
                const elapsed = clamp((now - tween.start) / tween.duration);
                goal.index = lerp(tween.from, tween.to, smooth(elapsed));
                if (elapsed === 1) navigation = null;
            }
            const amount = dragging || staticMotion() ? 1 : 1 - Math.exp(-12 * Math.min((now - (last || now - 16)) / 1000, 0.06));
            last = now;
            let difference = 0;
            if (!state) state = { ...goal };
            for (const key of Object.keys(goal)) {
                const delta = goal[key] - state[key];
                difference = Math.max(difference, Math.abs(delta) * (key === 'index' ? width : 1));
                state[key] += delta * (tween && key === 'index' ? 1 : amount);
            }
            if (!dragging && !navigation && difference <= .025) state = { ...goal };
            paint();
            if (navigation || difference > .025 || settleFrames-- > 0) frame = requestAnimationFrame(tick);
            else last = 0;
        }
        function wake() {
            if (visible && !frame && !ctx.closed && !document.hidden) frame = requestAnimationFrame(tick);
        }
        function go(index, focus = false, absolute = false) {
            index = Math.round(index);
            if (phone.matches) {
                // Keep a continuous logical position through the seam. Only the
                // visible card number wraps, so last-to-first never reverses.
                if (!absolute) index = Math.round(manual) + cycle(index - Math.round(manual) + count / 2) - count / 2;
            } else index = clamp(index, 0, count - 1);
            manual = index;
            navigation = !pinned && !staticMotion() && state && Math.abs(state.index - index) > .00001 ? {
                from: state.index, to: index, start: performance.now(),
                duration: 520 + 100 * Math.min(2, Math.abs(state.index - index)),
            } : null;
            if (pinned) {
                window.scrollTo({ top: top + readingProgress(index) * travel, behavior: staticMotion() ? 'auto' : 'smooth' });
            }
            settleFrames = 4;
            wake();
            if (focus) cards[cycle(index)].focus({ preventScroll: true });
        }
        function alignReadingPosition() {
            const ratio = devicePixelRatio || 1, rect = container.getBoundingClientRect();
            const x = (container.clientWidth - width) / 2;
            const y = container.clientHeight * (phone.matches ? .5 : .45) - cardHeight / 2;
            container.style.setProperty('--home3d-reading-left', (Math.round((rect.left + x) * ratio) / ratio - rect.left) + 'px');
            container.style.setProperty('--home3d-reading-top', (Math.round((rect.top + y) * ratio) / ratio - rect.top) + 'px');
        }
        function measure(force = false) {
            if (ctx.closed) return;
            const viewportWidth = container.clientWidth;
            const header = document.getElementById('site-header');
            const inset = Math.ceil(header ? header.getBoundingClientRect().bottom + 8 : 80);
            const copyHeight = heading.offsetHeight;
            const mobileHeight = parseFloat(root.style.getPropertyValue('--tc-hero-content-height')) || innerHeight;
            const available = (phone.matches ? mobileHeight : innerHeight) - inset;
            const signature = [viewportWidth, inset, copyHeight, available, staticMotion()].join(':');
            if (force !== true && measureSignature === signature) return;
            measureSignature = signature;
            width = Math.min(phone.matches ? 350 : 820, viewportWidth * (phone.matches ? 0.88 : 0.62));
            width = Math.max(260, Math.round(width / 2) * 2);
            wrap.style.width = width + 'px';
            wrap.style.marginLeft = (-width / 2) + 'px';
            cards.forEach(card => {
                card.style.width = width + 'px';
            });
            // Measure real copy at its final width, including text zoom. Never
            // clip a paragraph to make a card fit the scene.
            items.forEach(item => { item.style.height = 'auto'; });
            cardHeight = Math.max(phone.matches ? 430 : 420, ...items.map(item => item.offsetHeight + 2));
            items.forEach(item => { item.style.height = ''; });
            wrap.style.height = cardHeight + 'px';
            cards.forEach(card => { card.style.height = cardHeight + 'px'; });

            const minimum = copyHeight + cardHeight + 106 + (phone.matches ? 64 : 0);
            pinned = !phone.matches && !staticMotion() && available >= minimum;
            stageHeight = Math.max(available, minimum);
            travel = pinned ? (phone.matches ? 2300 : 3100) : 1;
            catalog.classList.toggle('home3d-catalog-unpinned', !pinned);
            catalog.style.setProperty('--home3d-stage-height', stageHeight + 'px');
            catalog.style.setProperty('--home3d-stage-top', inset + 'px');
            catalog.style.height = (stageHeight + (pinned ? travel : 0)) + 'px';
            container.style.setProperty('--home3d-unit', String(phone.matches ? .72 : Math.min(1, container.clientWidth / 1200)));
            const rect = catalog.getBoundingClientRect();
            top = rect.top + scrollY - inset;
            progress = clamp((scrollY - top) / travel);
            hint.textContent = phone.matches ? 'Swipe to explore' : pinned ? 'Scroll to explore' : 'Drag to explore';
            if (!state) state = target();
            visible = rect.top < innerHeight && rect.bottom > 0;
            if (visible) alignReadingPosition();
            wake();
        }
        ctx.on(prev, 'click', e => { e.preventDefault(); go(phone.matches ? manual - 1 : selected - 1, false, phone.matches); });
        ctx.on(next, 'click', e => { e.preventDefault(); go(phone.matches ? manual + 1 : selected + 1, false, phone.matches); });
        ctx.on(stage, 'keydown', e => {
            if (!container.contains(e.target) && !controls.contains(e.target)) return;
            if (e.altKey || e.ctrlKey || e.metaKey) return;
            let index;
            if (e.key === 'ArrowLeft') index = (phone.matches ? manual : selected) - 1;
            else if (e.key === 'ArrowRight') index = (phone.matches ? manual : selected) + 1;
            else if (e.key === 'Home') index = 0;
            else if (e.key === 'End') index = count - 1;
            else return;
            e.preventDefault();
            go(index, Boolean(e.target.closest('.caroucel-link')), phone.matches && /^Arrow/.test(e.key));
        });
        ctx.on(wrap, 'focusin', e => {
            const index = cards.indexOf(e.target.closest('.caroucel-link'));
            if (index >= 0 && (index !== selected ||
                (pinned && Math.abs(progress - readingProgress(index)) > 0.015))) go(index);
        });
        ctx.on(wrap, 'click', e => {
            const index = cards.indexOf(e.target.closest('.caroucel-link'));
            if (index >= 0 && index !== selected) { e.preventDefault(); go(index); }
        });
        ctx.on(container, 'pointerdown', e => {
            if (dragging || !e.isPrimary || (e.pointerType === 'mouse' && e.button !== 0) || e.target.closest('button')) return;
            navigation = null;
            manual = state ? state.index : manual;
            dragging = { id: e.pointerId, x: e.clientX, y: e.clientY, index: manual,
                lastX: e.clientX, lastTime: performance.now(), velocity: 0, active: false };
        });
        ctx.on(container, 'pointermove', e => {
            if (!dragging || e.pointerId !== dragging.id) return;
            const dx = e.clientX - dragging.x, dy = e.clientY - dragging.y;
            if (!dragging.active && Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) {
                const index = Math.round(dragging.index); dragging = null;
                if (phone.matches) go(index, false, true);
                return;
            }
            if (!dragging.active && Math.abs(dx) < 8) return;
            if (!dragging.active) {
                dragging.active = true;
                container.setPointerCapture(e.pointerId);
                container.classList.add('home3d-dragging');
            }
            const now = performance.now();
            const velocity = (e.clientX - dragging.lastX) / Math.max(8, now - dragging.lastTime);
            dragging.velocity = dragging.velocity * .45 + velocity * .55;
            dragging.lastX = e.clientX; dragging.lastTime = now;
            manual = dragging.index - dx / (width * 1.02);
            if (!phone.matches) manual = clamp(manual, 0, count - 1);
            e.preventDefault();
            wake();
        });
        function endDrag(e) {
            if (!dragging || e.pointerId !== dragging.id) return;
            const gesture = dragging;
            dragging = null;
            container.classList.remove('home3d-dragging');
            if (container.hasPointerCapture(e.pointerId)) container.releasePointerCapture(e.pointerId);
            if (!gesture.active) { if (!pinned) go(Math.round(manual), false, phone.matches); else wake(); return; }
            suppressUntil = performance.now() + 400;
            const velocity = performance.now() - gesture.lastTime < 100 ? clamp(gesture.velocity, -2.2, 2.2) : 0;
            let index = Math.round(manual - velocity * 120 / (width * 1.02));
            const dx = e.clientX - gesture.x;
            if (index === Math.round(gesture.index) && Math.abs(dx) > Math.min(50, width * .14)) index += dx < 0 ? 1 : -1;
            go(e.type === 'pointercancel' || e.type === 'lostpointercapture' ? Math.round(gesture.index) : index, false, phone.matches);
        }
        ctx.on(container, 'pointerup', endDrag);
        ctx.on(container, 'pointercancel', endDrag);
        ctx.on(container, 'lostpointercapture', e => {
            if (e.target === container && dragging) endDrag(e);
        });
        ctx.on(container, 'click', e => {
            if (e.detail && performance.now() < suppressUntil) { e.preventDefault(); e.stopPropagation(); }
        }, { capture: true });
        ctx.on(container, 'dragstart', e => e.preventDefault());
        ctx.on(window, 'scroll', () => {
            if (Math.abs(scrollY - lastScroll) < 0.2) return;
            lastScroll = scrollY;
            if (pinned) {
                scrollIdle = false;
                clearTimeout(scrollSettleTimer);
                scrollSettleTimer = setTimeout(() => { scrollIdle = true; wake(); }, 160);
            }
            if (!observer) {
                const rect = catalog.getBoundingClientRect();
                visible = rect.top < innerHeight && rect.bottom > 0;
            }
            wake();
        }, { passive: true });
        ctx.on(window, 'resize', measure, { passive: true });
        ctx.on(document, 'visibilitychange', () => {
            if (document.hidden) { cancelAnimationFrame(frame); frame = 0; last = 0; }
            else wake();
        });
        const observer = 'IntersectionObserver' in window ? new IntersectionObserver(entries => {
            visible = entries[0].isIntersecting;
            if (visible) { measure(); wake(); }
            else { cancelAnimationFrame(frame); frame = 0; last = 0; }
        }) : null;
        if (observer) observer.observe(catalog);
        const resize = typeof ResizeObserver === 'function' ? new ResizeObserver(measure) : null;
        resize?.observe(container);
        resize?.observe(heading);
        measure();
        if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(() => measure(true));
        return () => {
            cancelAnimationFrame(frame);
            clearTimeout(scrollSettleTimer);
            if (observer) observer.disconnect();
            resize?.disconnect();
            catalog.classList.remove('home3d-catalog-unpinned');
            ctx.destroy();
        };
    }


    function initReviewStack() {
        if (!phone.matches) return () => {};
        const grid = document.querySelector('.testimonials-grid');
        if (!grid) return () => {};
        const cards = [...grid.querySelectorAll('.testimonial-card')];
        const prev = grid.querySelector('.home3d-quote-prev');
        const next = grid.querySelector('.home3d-quote-next');
        const status = grid.querySelector('.home3d-quote-status');
        if (!prev || !next || !status || cards.length < 2) return () => {};
        const ctx = restContext();
        cards.forEach(card => ctx.store(card, ['style', 'aria-hidden', 'inert']));
        ctx.store(grid, ['role', 'aria-roledescription', 'aria-labelledby', 'tabindex']);
        grid.setAttribute('role', 'group');
        grid.setAttribute('aria-roledescription', 'carousel');
        grid.setAttribute('aria-labelledby', 'testimonials-heading');
        grid.tabIndex = 0;
        let selected = 0, drag = null;
        const paint = () => {
            cards.forEach((card, i) => {
                const depth = (i - selected + cards.length) % cards.length;
                const x = depth ? (depth % 2 ? 8 : -8) : 0;
                card.style.transform = depth ? 'translate3d(' + x + 'px,' + (depth * 14) + 'px,' +
                    (24 - depth * 24) + 'px) scale(' + (1 - depth * 0.04) +
                    ') rotateZ(' + (depth % 2 ? 1.5 : -1.5) + 'deg)' : 'none';
                card.style.zIndex = String(cards.length - depth);
                card.style.opacity = depth ? String(0.65 - (depth - 1) * 0.2) : '1';
                card.setAttribute('aria-hidden', String(depth !== 0));
                card.inert = depth !== 0;
            });
            status.textContent = (selected + 1) + ' / ' + cards.length;
        };
        const go = value => {
            selected = (value % cards.length + cards.length) % cards.length;
            paint();
        };
        paint();
        ctx.on(prev, 'click', () => go(selected - 1));
        ctx.on(next, 'click', () => go(selected + 1));
        ctx.on(grid, 'keydown', e => {
            if (e.altKey || e.ctrlKey || e.metaKey) return;
            if (e.key === 'ArrowLeft') go(selected - 1);
            else if (e.key === 'ArrowRight') go(selected + 1);
            else if (e.key === 'Home') go(0);
            else if (e.key === 'End') go(cards.length - 1);
            else return;
            e.preventDefault();
        });
        ctx.on(grid, 'pointerdown', e => {
            if (drag || !e.isPrimary || e.target.closest('button') || (e.pointerType === 'mouse' && e.button !== 0)) return;
            drag = { id: e.pointerId, x: e.clientX, y: e.clientY, dx: 0, active: false };
        });
        ctx.on(grid, 'pointermove', e => {
            if (!drag || drag.id !== e.pointerId) return;
            const dx = e.clientX - drag.x, dy = e.clientY - drag.y;
            if (!drag.active && Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) { drag = null; return; }
            if (!drag.active && Math.abs(dx) < 8) return;
            if (!drag.active) {
                drag.active = true;
                grid.setPointerCapture(e.pointerId);
                grid.classList.add('home3d-quote-dragging');
            }
            e.preventDefault();
            drag.dx = dx;
            cards[selected].style.transform = 'translate3d(' + dx.toFixed(2) +
                'px,0,0) rotateZ(' + (dx / grid.clientWidth * 6).toFixed(2) + 'deg)';
        });
        const end = e => {
            if (!drag || drag.id !== e.pointerId) return;
            const gesture = drag; drag = null;
            grid.classList.remove('home3d-quote-dragging');
            if (grid.hasPointerCapture(e.pointerId)) grid.releasePointerCapture(e.pointerId);
            if (gesture.active && Math.abs(gesture.dx) > 40 && e.type !== 'pointercancel')
                go(selected + (gesture.dx < 0 ? 1 : -1));
            else paint();
        };
        ctx.on(grid, 'pointerup', end);
        ctx.on(grid, 'pointercancel', end);
        ctx.on(grid, 'lostpointercapture', e => {
            if (e.target === grid && drag) { drag = null; grid.classList.remove('home3d-quote-dragging'); paint(); }
        });
        ctx.on(grid, 'dragstart', e => e.preventDefault());
        ctx.cleanups.push(() => {
            if (drag && grid.hasPointerCapture(drag.id)) grid.releasePointerCapture(drag.id);
            grid.classList.remove('home3d-quote-dragging');
        });
        return () => ctx.destroy();
    }

    let destroyCatalog = () => {}, destroyReviews = () => {};
    function initialize() {
        destroyCatalog(); destroyReviews();
        destroyCatalog = enhanceCatalogCamera(catalog.querySelector('.carousel-container'));
        destroyReviews = initReviewStack();
        root.classList.add('home-scenes-ready');
    }
    // The deferred script runs once the catalog and review controls both exist.
    initialize();
    phone.addEventListener('change', initialize);
    motion.addEventListener('change', initialize);
    let saveData = Boolean(connection?.saveData);
    connection?.addEventListener('change', () => {
        if (saveData === Boolean(connection.saveData)) return;
        saveData = Boolean(connection.saveData);
        initialize();
    });
})();
