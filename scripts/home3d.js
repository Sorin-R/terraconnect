/* Homepage enhancement: the photo is a rigid CSS plane. Canvas only draws
   decorative lights; content, backgrounds, and the original veils stay HTML. */
(() => {
    'use strict';
    const root = document.documentElement;
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const phone = matchMedia('(max-width: 1024px)');
    const pointer = matchMedia('(hover: hover) and (pointer: fine)');
    const connection = navigator.connection;
    const disabled = () => new URLSearchParams(location.search).has('flat') ||
        motion.matches || Boolean(connection && connection.saveData);
    if (disabled() || root.classList.contains('has-3d')) return;
    const main = document.querySelector('main');
    const catalog = document.getElementById('catalog');
    if (!main || !catalog) return;
    const sheet = document.createElement('link');
    sheet.rel = 'stylesheet';
    sheet.href = '/styles/home3d.css?v=20261205-performance-1';
    // Let late fonts from the existing asynchronous stylesheet settle first.
    sheet.onload = () => (document.fonts ? document.fonts.ready : Promise.resolve()).then(ready);
    sheet.onerror = () => sheet.remove();
    document.head.appendChild(sheet);
    let previewHero = null;

    function ready() {
        if (disabled()) { sheet.remove(); return; }
        if (phone.matches && scrollY <= 1) {
            // The opening phone view needs only its smoke shader. Keep the
            // full-screen particle field and other scenes deferred until scroll.
            previewHero = enhanceHero(document.querySelector('.hero'));
            const pending = new AbortController();
            const discard = () => {
                pending.abort();
                if (previewHero) previewHero();
                previewHero = null;
                sheet.remove();
            };
            const begin = () => {
                if (disabled()) { discard(); return; }
                if (phone.matches && scrollY <= 1) return;
                pending.abort(); start();
            };
            window.addEventListener('scroll', begin, { passive: true, signal: pending.signal });
            phone.addEventListener('change', begin, { signal: pending.signal });
            motion.addEventListener('change', () => { if (disabled()) discard(); }, { signal: pending.signal });
            if (connection) connection.addEventListener('change', () => { if (disabled()) discard(); }, { signal: pending.signal });
            return;
        }
        start();
    }

    function start() {
        if (disabled()) { sheet.remove(); return; }
        const nodes = [], photos = [], fields = [], listeners = [];
        let cleanupUI = () => {}, cleanupRest = () => {}, cleanupHero = () => {};
        let stopped = false, frame = 0, last = 0, lastPaint = 0, age = 0;
        let width = innerWidth, height = innerHeight, scrollRange = 1;
        let progress = 0, lookX = 0, lookY = 0, targetX = 0, targetY = 0;
        let sampleTime = 0, sampleFrames = 0, lowPower = false;
        let dpr = Math.min(devicePixelRatio || 1, 2), previousTransform = '';
        const on = (target, event, handler, options) => {
            target.addEventListener(event, handler, options);
            listeners.push(() => target.removeEventListener(event, handler, options));
        };
        const clamp = (n, min, max) => Math.max(min, Math.min(max, n));
        const smooth = n => n * n * (3 - 2 * n);
        // Read the computed veil but leave it exactly where it is. Clipped
        // views of the same camera keep the catalog's opaque panels bright.
        const veil = getComputedStyle(main).backgroundColor;
        const image = getComputedStyle(document.body).backgroundImage;
        if (image === 'none' || veil === 'transparent') { sheet.remove(); return; }

        let seed = 7391;
        const random = () => {
            seed = (seed * 16807) % 2147483647;
            return (seed - 1) / 2147483646;
        };
        const specks = Array.from({ length: phone.matches ? 40 : 80 }, (_, i) => ({
            depth: 0.2 + random() * 0.8,
            duration: 38 + random() * 52,
            x: random(), phase: random(), drift: (random() - 0.5) * 45, color: i % 2,
        }));
        // Cache two tiny sprites. Draw the field ONCE, then copy it to visible
        // panels. No animated DOM particles or inherited per-frame variables.
        const sprites = ['118,120,237', '247,184,1'].map(color => {
            const sprite = document.createElement('canvas');
            sprite.width = sprite.height = 32;
            const context = sprite.getContext('2d');
            if (!context) return null;
            const glow = context.createRadialGradient(16, 16, 0, 16, 16, 16);
            glow.addColorStop(0, 'rgba(' + color + ',1)');
            glow.addColorStop(1, 'rgba(' + color + ',0)');
            context.fillStyle = glow;
            context.fillRect(0, 0, 32, 32);
            return sprite;
        });
        if (sprites.some(sprite => !sprite)) { sheet.remove(); return; }

        function surface() {
            const layer = document.createElement('div');
            layer.className = 'home3d-surface';
            layer.setAttribute('aria-hidden', 'true');
            layer.setAttribute('inert', '');
            const photo = document.createElement('div');
            photo.className = 'home3d-photo';
            photo.style.backgroundImage = image;
            photos.push(photo);
            const canvas = document.createElement('canvas');
            canvas.className = 'home3d-specks';
            canvas.dataset.count = String(specks.length);
            fields.push({ canvas, context: canvas.getContext('2d', { alpha: true }) });
            layer.append(photo, canvas);
            return layer;
        }
        const background = surface();
        nodes.push(background);
        document.body.prepend(background);
        if (!phone.matches) {
            for (const panel of [catalog, catalog.querySelector('.holl'), catalog.querySelector('.right-holl')]) {
                if (!panel) continue;
                const window = document.createElement('div');
                window.className = 'home3d-window';
                window.setAttribute('aria-hidden', 'true');
                window.setAttribute('inert', '');
                window.appendChild(surface());
                panel.prepend(window);
                nodes.push(window);
            }
        }
        function measure() {
            width = background.clientWidth;
            height = background.clientHeight;
            scrollRange = Math.max(1, root.scrollHeight - innerHeight);
            const position = getComputedStyle(document.body).backgroundPosition;
            const source = getComputedStyle(document.body).backgroundImage;
            for (const photo of photos) { photo.style.backgroundPosition = position; photo.style.backgroundImage = source; }
            if (!lowPower) dpr = Math.min(devicePixelRatio || 1, 2);
        }
        function stop() {
            if (stopped) return;
            stopped = true;
            cancelAnimationFrame(frame);
            cleanupUI();
            cleanupRest();
            cleanupHero();
            root.classList.remove('has-3d', 'home3d-paused');
            for (const remove of listeners) remove();
            resizeObserver.disconnect();
            for (const node of nodes) node.remove();
            sheet.remove();
        }
        function sizeField(field) {
            const w = Math.round(width * dpr), h = Math.round(height * dpr);
            if (field.canvas.width !== w || field.canvas.height !== h) {
                field.canvas.width = w;
                field.canvas.height = h;
            }
        }
        function paintLights(depthX, depthY, catalogVisible) {
            const first = fields[0];
            sizeField(first);
            const context = first.context;
            context.setTransform(dpr, 0, 0, dpr, 0, 0);
            context.clearRect(0, 0, width, height);
            for (const speck of specks) {
                const phase = (speck.phase + age / speck.duration) % 1;
                const fade = Math.min(1, phase / 0.12, (1 - phase) / 0.15);
                const size = 3 + speck.depth * 6;
                const x = speck.x * width + depthX * speck.depth + phase * speck.drift;
                const y = (1.05 - phase * 1.15) * height + depthY * speck.depth;
                context.globalAlpha = (0.18 + speck.depth * 0.35) * fade;
                context.drawImage(sprites[speck.color], x, y, size, size);
            }
            // Allocate/copy the extra buffers only when the catalog is visible.
            if (catalogVisible) {
                for (let i = 1; i < fields.length; i++) {
                    const field = fields[i];
                    sizeField(field);
                    field.context.clearRect(0, 0, field.canvas.width, field.canvas.height);
                    field.context.drawImage(first.canvas, 0, 0);
                }
            }
        }
        function tick(now) {
            if (stopped || document.hidden) return;
            const elapsed = last ? (now - last) / 1000 : 0;
            last = now;
            if (!lowPower && sampleTime < 4 && elapsed > 0) {
                sampleTime += elapsed;
                sampleFrames++;
                if (sampleTime > 2 && sampleTime / sampleFrames > 0.033) {
                    lowPower = true;
                    dpr = 1;
                }
            }
            frame = requestAnimationFrame(tick);
            // Slow-moving phone backdrops need only 30 updates per second;
            // foreground CSS animations and controls keep their native rate.
            if ((lowPower || phone.matches) && now - lastPaint < 32) return;
            const dt = Math.min((now - (lastPaint || now)) / 1000, 0.1);
            lastPaint = now;
            age += dt;
            const ease = 1 - Math.exp(-4 * dt);
            progress += (clamp(scrollY / scrollRange, 0, 1) - progress) * ease;
            lookX += (targetX - lookX) * ease;
            lookY += (targetY - lookY) * ease;
            const intro = 1 - Math.pow(1 - Math.min(age / 2.4, 1), 5);
            const pullBack = smooth(clamp((progress - 0.74) / 0.26, 0, 1));
            const travel = smooth(clamp(progress / 0.74, 0, 1));
            const zoom = (1.10 + 0.058 * intro + 0.081 * travel) * (1 - pullBack) + 1.10 * pullBack;
            const x = width * (-0.03 * travel * (1 - pullBack) + lookX * 0.012);
            const y = height * (0.018 * travel * (1 - pullBack) + lookY * 0.012);
            const rect = catalog.getBoundingClientRect();
            const transform = 'translate3d(' + x.toFixed(2) + 'px,' + y.toFixed(2) +
                'px,0) scale(' + zoom.toFixed(5) + ')';
            if (transform !== previousTransform) {
                for (const photo of photos) photo.style.transform = transform;
                previousTransform = transform;
            }
            paintLights(lookX * width * 0.025 - progress * width * 0.018,
                lookY * height * 0.025 - progress * height * 0.05,
                rect.top < innerHeight && rect.bottom > 0);
        }
        const resizeObserver = new ResizeObserver(measure);
        resizeObserver.observe(document.body);
        resizeObserver.observe(main);
        if (fields.some(field => !field.context)) { stop(); return; }
        for (const field of fields) on(field.canvas, 'contextlost', stop);
        on(window, 'resize', measure, { passive: true });
        if (window.visualViewport) on(visualViewport, 'resize', measure, { passive: true });
        on(window, 'pointermove', event => {
            if (phone.matches || !pointer.matches || event.pointerType === 'touch') return;
            targetX = clamp(event.clientX / width * 2 - 1, -1, 1);
            targetY = clamp(event.clientY / height * 2 - 1, -1, 1);
        }, { passive: true });
        on(document, 'pointerleave', () => { targetX = targetY = 0; });
        on(window, 'blur', () => { targetX = targetY = 0; });
        const pause = () => {
            cancelAnimationFrame(frame);
            root.classList.add('home3d-paused');
            last = lastPaint = 0;
        };
        const resume = () => {
            if (disabled()) { stop(); return; }
            pause();
            if (!document.hidden) {
                root.classList.remove('home3d-paused');
                frame = requestAnimationFrame(tick);
            }
        };
        on(document, 'visibilitychange', resume);
        on(motion, 'change', () => { if (disabled()) stop(); });
        if (connection) on(connection, 'change', () => { if (disabled()) stop(); });
        on(phone, 'change', () => { stop(); if (!disabled()) startAgain(); });
        on(window, 'pagehide', pause);
        on(window, 'pageshow', resume);
        measure();
        void background.offsetWidth;
        root.classList.add('has-3d');
        cleanupHero = previewHero || enhanceHero(document.querySelector('.hero'));
        previewHero = null;
        cleanupUI = scheduleHomeUI();
        cleanupRest = scheduleRestUI();
        resume();
    }

    // Only the decorative smoke is drawn here. The photograph and every word
    // remain separate HTML layers; this shader never samples the bridge.
    function createMainHeroSmoke(canvas, vertexSource, fragmentSource) {
        let gl, program, buffer; const shaders = [];
        try {
            gl = canvas.getContext('webgl2', { alpha: true, antialias: false, depth: false,
                stencil: false, premultipliedAlpha: false, powerPreference: 'low-power' });
            if (!gl) return null;
            const compile = (type, source) => {
                const shader = gl.createShader(type); shaders.push(shader);
                gl.shaderSource(shader, source); gl.compileShader(shader);
                if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw new Error('Smoke shader unavailable');
                return shader;
            };
            program = gl.createProgram();
            gl.attachShader(program, compile(gl.VERTEX_SHADER, vertexSource));
            gl.attachShader(program, compile(gl.FRAGMENT_SHADER, fragmentSource));
            gl.linkProgram(program);
            if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw new Error('Smoke program unavailable');
            gl.useProgram(program); buffer = gl.createBuffer(); gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
            gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1,-1,1,-1,-1,1,-1,1,1,-1,1,1]), gl.STATIC_DRAW);
            const position = gl.getAttribLocation(program, 'position');
            gl.enableVertexAttribArray(position); gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);
            const uniforms = Object.fromEntries(['resolution','ring','time','ringRadius','wakes[0]']
                .map(name => [name, gl.getUniformLocation(program, name)]));
            gl.uniform1f(gl.getUniformLocation(program, 'ringRim'), 0);
            canvas.dataset.smokeRenderer = 'main';
            return {
                resize(width, height, scale, center) {
                    if (canvas.width !== width || canvas.height !== height) {
                        canvas.width = width; canvas.height = height; gl.viewport(0, 0, width, height);
                    }
                    gl.uniform2f(uniforms.resolution, width, height); gl.uniform2f(uniforms.ring, scale, center);
                },
                draw(time, radius, wakes) {
                    gl.uniform1f(uniforms.time, time); gl.uniform1f(uniforms.ringRadius, radius);
                    gl.uniform4fv(uniforms['wakes[0]'], wakes); gl.drawArrays(gl.TRIANGLES, 0, 6);
                },
                destroy() { shaders.forEach(s => gl.deleteShader(s)); gl.deleteBuffer(buffer); gl.deleteProgram(program); }
            };
        } catch (_) {
            if (gl) { shaders.forEach(s => gl.deleteShader(s)); if (buffer) gl.deleteBuffer(buffer); if (program) gl.deleteProgram(program); }
            return null;
        }
    }

    function createHeroSmokeRenderer(canvas, vertex, fragment, replaceCanvas, lost) {
        if (!canvas.transferControlToOffscreen || typeof Worker === 'undefined')
            return createMainHeroSmoke(canvas, vertex, fragment);
        let worker = null, fallback = null, size = null, lastFrame = null, closed = false, transferred = false;
        const useFallback = () => {
            if (closed || fallback) return;
            if (worker) { worker.terminate(); worker = null; }
            if (transferred) {
                const next = canvas.cloneNode(false); canvas.replaceWith(next); canvas = next; replaceCanvas(next);
            }
            fallback = createMainHeroSmoke(canvas, vertex, fragment);
            if (!fallback) { lost(); return; }
            if (size) fallback.resize(size.width, size.height, size.scale, size.center);
            if (lastFrame) fallback.draw(lastFrame.time, lastFrame.radius, lastFrame.wakes);
        };
        try {
            worker = new Worker('/scripts/hero-smoke-worker.js?v=20261205-performance-1');
            const offscreen = canvas.transferControlToOffscreen(); transferred = true;
            worker.onmessage = event => {
                if (event.data.type === 'unsupported') useFallback();
                else if (event.data.type === 'lost') lost();
                else if (event.data.type === 'ready') canvas.dataset.smokeRenderer = 'worker';
            };
            worker.onerror = event => { event.preventDefault(); useFallback(); };
            worker.postMessage({ type: 'init', canvas: offscreen, vertex, fragment }, [offscreen]);
        } catch (_) { useFallback(); }
        return {
            resize(width, height, scale, center) {
                size = { width, height, scale, center };
                if (fallback) fallback.resize(width, height, scale, center);
            },
            draw(time, radius, wakes) {
                lastFrame = { time, radius, wakes };
                if (closed || !size) return;
                if (fallback) fallback.draw(time, radius, wakes);
                else if (worker) worker.postMessage({ type: 'frame', size, time, radius, wakes });
            },
            destroy() { closed = true; if (worker) worker.terminate(); if (fallback) fallback.destroy(); }
        };
    }

    function enhanceHero(hero) {
        if (!hero) return () => {};
        const ctx = restContext();
        let canvas = document.createElement('canvas');
        canvas.className = 'home3d-hero-smog';
        canvas.setAttribute('aria-hidden', 'true');
        canvas.setAttribute('inert', '');
        const vertexSource = `#version 300 es
                in vec2 position;
                void main(){gl_Position=vec4(position,0.,1.);}`;
        const fragmentSource = `#version 300 es
                precision highp float;
                uniform vec2 resolution;
                uniform vec2 ring;
                uniform vec4 wakes[8];
                uniform float time;
                uniform float ringRadius;
                uniform float ringRim;
                out vec4 color;
                float hash(vec2 p){p=fract(p*vec2(123.34,456.21));p+=dot(p,p+45.32);return fract(p.x*p.y);}
                float noise(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);
                    return mix(mix(hash(i),hash(i+vec2(1,0)),f.x),mix(hash(i+vec2(0,1)),hash(i+vec2(1)),f.x),f.y);}
                float fbm(vec2 p){float n=0.,a=.55;for(int i=0;i<4;i++){n+=a*noise(p);p=mat2(.8,-.6,.6,.8)*p*2.03+8.7;a*=.5;}return n;}
                void main(){
                    vec2 p=(gl_FragCoord.xy-vec2(resolution.x*.5,resolution.y-ring.y))/ring.x;
                    float r=length(p),a=atan(p.y,p.x);
                    float t=time*.16;
                    vec2 stir=vec2(0.);
                    float wake=0.;
                    if(wakes[0].z>.001){
                        for(int i=0;i<8;i++){
                            vec2 delta=p-wakes[i].xy;
                            float force=exp(-dot(delta,delta)*100.)*wakes[i].z;
                            stir+=vec2(-delta.y,delta.x)*force*.8;
                            wake+=force*.22;
                        }
                    }
                    vec2 samplePoint=p+stir;
                    float flow=fbm(samplePoint*5.+vec2(-t,t*.7));
                    float curl=fbm(samplePoint*10.+vec2(flow*3.,-t*1.8));
                    vec2 direction=vec2(cos(a),sin(a));
                    float radius=ringRadius;
                    float d=abs(r-radius);
                    float rim=exp(-d*760.)*(.65+.35*noise(direction*14.+vec2(-t*5.,t)));
                    float halo=exp(-d*60.);
                    float cloud=pow(max(0.,curl*1.6-.3),2.)*exp(-pow((r-(radius-.027))/.14,2.));
                    float wisps=pow(max(0.,flow-curl*.65),2.)*exp(-d*8.);
                    // Reuse the existing flowing noise to fill the quieter
                    // right-hand arc, without another noise-sampling pass.
                    float rightSide=smoothstep(.02,.22,p.x);
                    float rightBank=(.12+.75*pow(max(0.,flow*1.6-curl*.35-.2),2.))
                        *exp(-pow((r-radius)/.14,2.));
                    cloud+=rightSide*rightBank;
                    wisps*=1.+rightSide*.35;
                    float pointerFog=0.;
                    if(wake>.001)pointerFog=wake*(.3+fbm(samplePoint*15.+vec2(t,-t)));
                    float edge=1.-smoothstep(radius+.053,radius+.283,r);
                    // Keep full clouds around the ring, with a quieter reading
                    // area inside it. Pointer smoke still responds everywhere.
                    float copyZone=(1.-smoothstep(radius*.72,radius*.92,abs(p.x)))
                        *(1.-smoothstep(radius*.62,radius*.84,abs(p.y)));
                    copyZone*=1.-smoothstep(radius*.87,radius*.98,r);
                    float readingArea=mix(1.,.12,copyZone);
                    vec3 light=(vec3(.463,.471,.929)*(cloud*1.9+wisps*.95)
                        *readingArea
                        +(vec3(.945,.529,.004)*halo*.35+vec3(.969,.722,.004)*rim*1.1)*ringRim)*edge
                        +mix(vec3(.463,.471,.929),vec3(.945,.529,.004),clamp(wake*.3,0.,.3))*pointerFog*3.*max(.3,readingArea);
                    float alpha=clamp(max(max(light.r,light.g),light.b),0.,.88);
                    color=vec4(light,alpha);
                }`;
        const renderer = createHeroSmokeRenderer(canvas, vertexSource, fragmentSource, node => {
            canvas = node;
            ctx.on(canvas, 'webglcontextlost', e => { e.preventDefault(); ctx.destroy(); });
        }, () => ctx.destroy());
        if (!renderer) return () => {};
        ctx.mark(hero, 'home3d-hero'); ctx.mark(root, 'home3d-atmosphere');
        ctx.store(hero);
        const originalHero = [...hero.childNodes];
        const heading = hero.querySelector('h1');
        const originalHeading = [...heading.childNodes];
        const titleLines = [];
        for (const node of originalHeading) {
            if (node.nodeType !== Node.TEXT_NODE) { titleLines.push(node); continue; }
            const text = node.textContent;
            if (!text.trim()) continue;
            const split = text.indexOf('Solutions that');
            const parts = split > 0 ? [text.slice(0, split), text.slice(split)] : [text];
            for (const part of parts) {
                const line = document.createElement('span');
                line.className = 'home3d-hero-title-line'; line.textContent = part;
                titleLines.push(line);
            }
        }
        heading.replaceChildren(...titleLines);
        ctx.cleanups.push(() => heading.replaceChildren(...originalHeading));
        const content = hero.querySelector('.hero-content');
        ctx.mark(content, 'home3d-hero-content');
        ctx.cleanups.push(() => hero.replaceChildren(...originalHero));
        hero.prepend(canvas);
        // Keep the rim independent of the slower smoke shader on every screen.
        // Its actual SVG radius changes, so it always remains a true circle.
        let ringSvg = null, ringCircle = null, ringBand = null, ringOrigin = null, bandMorph = null;
        {
            const ns = 'http://www.w3.org/2000/svg';
            ringSvg = document.createElementNS(ns, 'svg');
            ringSvg.classList.add('home3d-hero-ring');
            ringSvg.setAttribute('aria-hidden', 'true');
            ringSvg.setAttribute('focusable', 'false');
            ringSvg.innerHTML = '<defs><linearGradient id="home3d-hero-fire" x1="50%" y1="0%" x2="50%" y2="100%">' +
                '<stop offset="0" stop-color="#fff0a3"/><stop offset=".2" stop-color="#F7B801"/>' +
                '<stop offset=".55" stop-color="#F18701"/><stop offset=".8" stop-color="#F35B04"/>' +
                '<stop offset="1" stop-color="#b92713"/></linearGradient></defs>';
            ringOrigin = document.createElementNS(ns, 'g');
            ringBand = document.createElementNS(ns, 'path');
            ringBand.classList.add('home3d-ring-fire-band');
            ringBand.setAttribute('fill', 'url(#home3d-hero-fire)');
            bandMorph = document.createElementNS(ns, 'animate');
            for (const [key, value] of Object.entries({ attributeName: 'd', dur: '5.6s',
                repeatCount: 'indefinite', calcMode: 'spline', keyTimes: '0;.5;1',
                keySplines: '.42 0 .58 1;.42 0 .58 1' })) bandMorph.setAttribute(key, value);
            ringBand.appendChild(bandMorph);
            ringOrigin.appendChild(ringBand);
            ringCircle = document.createElementNS(ns, 'circle');
            ringSvg.append(ringOrigin, ringCircle);
            canvas.after(ringSvg);
        }
        const paintFireBand = radius => {
            // Stationary profiles trade thickness on both opposing axes.
            // Matching cubic commands morph evenly, without rotating the ring.
            const point = (angle, side, balance) => {
                const s = Math.sin(angle), c = Math.cos(angle);
                const weight = c * c * c - s * s * s;
                const r = radius + side * (6 + 4 * weight * balance) / 2;
                const slope = -side * 6 * s * c * (c + s) * balance;
                return { x: r * c, y: r * s, dx: slope * c - r * s, dy: slope * s + r * c };
            };
            const xy = (x, y) => x.toFixed(3) + ' ' + y.toFixed(3);
            const profiles = [1, -1].map(balance => {
                let path = '';
                for (const side of [1, -1]) {
                    const step = side * Math.PI * 2 / 16;
                    let a = side === 1 ? 0 : Math.PI * 2, p = point(a, side, balance);
                    path += (side === 1 ? 'M' : 'L') + xy(p.x, p.y);
                    for (let i = 0; i < 16; i++) {
                        const q = point(a + step, side, balance);
                        path += 'C' + xy(p.x + p.dx * step / 3, p.y + p.dy * step / 3) + ' ' +
                            xy(q.x - q.dx * step / 3, q.y - q.dy * step / 3) + ' ' + xy(q.x, q.y);
                        a += step; p = q;
                    }
                }
                return path + 'Z';
            });
            ringBand.setAttribute('d', profiles[0]);
            bandMorph.setAttribute('values', profiles[0] + ';' + profiles[1] + ';' + profiles[0]);
        };
        const wakeData = new Float32Array(32);
        const wakes = Array.from({ length: 8 }, () => ({ x: 0, y: 0, born: -100, strength: 0 }));
        let frame = 0, visible = false, previous = 0, age = 0, drawn = 0;
        let wantedWidth = 1, wantedHeight = 1, cssWidth = 0, ringSize = 980, scale = 1;
        let layoutDirty = true, lastPointer = null, lastWake = -100, lastViewportHeight = 0;
        let headerInset = 0, ringCenter = 400, sceneHeight = 800, radius = .397, lastTitleSize = -1, titleFactor = .064, bodySize = 18;
        let geometryTime = 0;
        const updateGeometry = (now = performance.now(), immediate = false) => {
            if (ctx.closed) return;
            // A short, time-based catch-up absorbs uneven touch-scroll events.
            // The circle, text and shader share this one interpolated radius.
            const travel = Math.max(0, scrollY) / 420;
            const target = .16 + .237 * Math.exp(-travel * travel);
            if (!phone.matches || immediate) radius = target;
            else {
                const dt = Math.min(.034, Math.max(0, (now - (geometryTime || now - 16.67)) / 1000));
                radius += (target - radius) * (1 - Math.exp(-18 * dt));
                if (Math.abs(target - radius) < .00002) radius = target;
            }
            geometryTime = now;
            const diameter = ringSize * radius * 2;
            const titleSize = diameter * titleFactor;
            if (Math.abs(titleSize - lastTitleSize) <= .01) return;
            const ratio = radius / .397;
            if (phone.matches) {
                const buttonHeight = (14 * 1.25 + (cssWidth <= 360 ? 6 : 7) * 2) * ratio + 4;
                ringCenter = (sceneHeight + 96 - 24 - buttonHeight) / 2;
                hero.style.setProperty('--hero-ring-center', ringCenter.toFixed(3) + 'px');
                ringCircle.setAttribute('cy', ringCenter.toFixed(3));
                ringOrigin.setAttribute('transform', 'translate(' + cssWidth / 2 + ' ' + ringCenter.toFixed(3) + ')');
                layoutDirty = true;
            }
            if (ringCircle) {
                ringCircle.setAttribute('r', (diameter / 2).toFixed(3));
                paintFireBand(diameter / 2);
            }
            hero.style.setProperty('--hero-title-size', titleSize.toFixed(2) + 'px');
            hero.style.setProperty('--hero-title-width', (diameter * .8).toFixed(2) + 'px');
            hero.style.setProperty('--hero-body-size', (bodySize * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-group-gap', ((phone.matches ? (cssWidth <= 360 ? 6 : 12) : 24) * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-button-size', ((phone.matches ? 14 : 18) * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-button-width', ((phone.matches ? (cssWidth <= 360 ? 100 : 108) : 180) * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-button-pad-y', ((phone.matches ? (cssWidth <= 360 ? 6 : 7) : 12) * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-button-pad-x', ((phone.matches ? 6 : 20) * ratio).toFixed(2) + 'px');
            hero.style.setProperty('--hero-button-gap', ((phone.matches ? (cssWidth <= 360 ? 10 : 12) : 18) * ratio).toFixed(2) + 'px');
            lastTitleSize = titleSize;
        };
        const measure = () => {
            if (ctx.closed) return;
            const viewportHeight = hero.clientHeight;
            if (hero.clientWidth === cssWidth && viewportHeight === lastViewportHeight) return;
            cssWidth = hero.clientWidth;
            lastViewportHeight = viewportHeight;
            // Cover the whole hero. Height is stable during headline shrink,
            // and the ring uses one pixel scale for both axes of this plane.
            headerInset = Math.max(0, hero.getBoundingClientRect().top + scrollY);
            sceneHeight = Math.max(1, viewportHeight);
            const availableHeight = Math.max(1, sceneHeight - 96);
            ringCenter = (sceneHeight + 96) / 2;
            hero.style.setProperty('--hero-scene-height', sceneHeight + 'px');
            const cssHeight = Math.max(980, hero.clientHeight + headerInset);
            canvas.style.height = cssHeight + 'px';
            canvas.style.top = -headerInset + 'px';
            scale = Math.min(1, (phone.matches ? 320 : 980) / cssWidth);
            wantedWidth = Math.max(1, Math.round(cssWidth * scale));
            wantedHeight = Math.max(1, Math.round(cssHeight * scale));
            const initialDiameter = Math.max(1, Math.min(
                Math.min(980, cssWidth * (phone.matches ? 1.24 : 1.15)) * .794 * (phone.matches ? .80 : .94),
                cssWidth - (phone.matches ? 48 : 32), availableHeight - (phone.matches ? 128 : 32)));
            ringSize = initialDiameter / .794;
            if (ringSvg) {
                ringSvg.setAttribute('viewBox', '0 0 ' + cssWidth + ' ' + sceneHeight);
                ringCircle.setAttribute('cx', cssWidth / 2);
                ringCircle.setAttribute('cy', ringCenter);
                ringOrigin.setAttribute('transform', 'translate(' + cssWidth / 2 + ' ' + ringCenter + ')');
            }
            bodySize = phone.matches ? Math.min(16, Math.max(1, availableHeight - 32) * .04) :
                Math.min(18, Math.max(1, availableHeight - 32) * 18 / 778.12);
            titleFactor = phone.matches ? (cssWidth <= 360 ? .057 : .06) : .064;
            hero.style.setProperty('--hero-ring-center', ringCenter + 'px');
            hero.style.setProperty('--hero-title-size', (ringSize * radius * 2 * titleFactor).toFixed(2) + 'px');
            hero.style.setProperty('--hero-title-width', (ringSize * radius * 1.6).toFixed(2) + 'px');
            hero.style.setProperty('--hero-base-diameter', initialDiameter + 'px');
            lastTitleSize = -1;
            updateGeometry(performance.now(), true);
            layoutDirty = true;
        };
        const draw = now => {
            frame = 0;
            if (ctx.closed || !visible || document.hidden) return;
            frame = requestAnimationFrame(draw);
            updateGeometry(now);
            if (phone.matches && now - drawn < 32) return;
            const dt = Math.min((now - (previous || now)) / 1000, .1);
            age += dt;
            previous = drawn = now;
            if (layoutDirty) {
                renderer.resize(wantedWidth, wantedHeight, ringSize * scale, (ringCenter + headerInset) * scale);
                layoutDirty = false;
            }
            for (let i = 0; i < wakes.length; i++) {
                const mark = wakes[i];
                wakeData[i * 4] = mark.x; wakeData[i * 4 + 1] = mark.y;
                wakeData[i * 4 + 2] = mark.strength * Math.exp(-(now / 1000 - mark.born) * 2.4);
            }
            renderer.draw(age, radius, wakeData);
        };
        const wake = () => {
            cancelAnimationFrame(frame); frame = 0; previous = drawn = geometryTime = 0;
            if (visible && !document.hidden && !ctx.closed) frame = requestAnimationFrame(draw);
        };
        const observer = new IntersectionObserver(entries => { visible = entries[0].isIntersecting; wake(); });
        observer.observe(hero);
        const size = new ResizeObserver(measure); size.observe(hero);
        ctx.on(window, 'resize', measure, { passive: true });
        if (window.visualViewport) ctx.on(visualViewport, 'resize', measure, { passive: true });
        ctx.on(window, 'scroll', () => {
            if (!phone.matches) updateGeometry();
        }, { passive: true });
        ctx.on(document, 'visibilitychange', wake);
        ctx.on(window, 'pagehide', () => { visible = false; wake(); });
        ctx.on(window, 'pageshow', () => { measure(); visible = hero.getBoundingClientRect().bottom > 0; wake(); });
        const disturbSmog = e => {
            const area = hero.getBoundingClientRect();
            if (e.clientY < Math.max(0, area.top - headerInset) || e.clientY > area.bottom) return;
            const r = canvas.getBoundingClientRect();
            const x = (e.clientX - r.left - r.width / 2) / ringSize;
            const y = (ringCenter + headerInset - (e.clientY - r.top)) / ringSize;
            const distance = lastPointer ? Math.hypot(x - lastPointer.x, y - lastPointer.y) : .06;
            const stamp = performance.now() / 1000;
            if (distance < .005 || stamp - lastWake < .035) return;
            wakes.pop();
            wakes.unshift({ x, y, born: stamp, strength: Math.min(1, .45 + distance * 8) });
            lastPointer = { x, y }; lastWake = stamp;
        };
        ctx.on(window, 'pointermove', e => {
            if (pointer.matches && e.pointerType !== 'touch') disturbSmog(e);
        }, { passive: true });
        for (const event of ['touchstart', 'touchmove']) ctx.on(window, event, e => {
            const touch = e.touches[0];
            if (touch) disturbSmog(touch);
        }, { passive: true });
        ctx.on(window, 'touchend', () => { lastPointer = null; }, { passive: true });
        ctx.on(document, 'pointerleave', () => { lastPointer = null; });
        ctx.on(canvas, 'webglcontextlost', e => { e.preventDefault(); ctx.destroy(); });
        ctx.cleanups.push(() => {
            cancelAnimationFrame(frame); observer.disconnect(); size.disconnect(); canvas.remove();
            if (ringSvg) ringSvg.remove();
            renderer.destroy();
        });
        measure();
        return () => ctx.destroy();
    }

    // Leave below-the-fold 3D scenes unallocated during the first view. The
    // original HTML and flat controller keep working until this handoff.
    function scheduleHomeUI() {
        let closed = false, started = false, destroy = () => {};
        let observer;
        const activate = () => {
            if (closed || started || disabled() || !root.classList.contains('has-3d')) return;
            started = true;
            if (observer) observer.disconnect();
            destroy = enhanceHomeUI();
        };
        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(entries => {
                if (entries.some(entry => entry.isIntersecting)) activate();
            }, { rootMargin: '100px 0px' });
            document.querySelectorAll('.progress-section,#catalog').forEach(el => observer.observe(el));
        } else activate();
        return () => { closed = true; if (observer) observer.disconnect(); destroy(); };
    }

    /* Phase 2: CSS process depth and a single, accessible carousel controller. */
    function enhanceHomeUI() {
        const section = document.querySelector('.progress-section');
        const wrap = document.getElementById('carouselWrap');
        const container = wrap && wrap.closest('.carousel-container');
        const flat = window.tcHomeFlatCarousel;
        if (!section || !container || !flat) return () => {};
        const events = new AbortController();
        const cleanups = [];
        const snapshots = new Map();
        const animations = [];
        const on = (el, type, fn, options = {}) =>
            el.addEventListener(type, fn, { ...options, signal: events.signal });
        const remember = (el, attrs = ['class', 'style']) => {
            if (!snapshots.has(el)) snapshots.set(el, attrs.map(name => [name, el.getAttribute(name)]));
        };
        const clamp = (v, min, max) => Math.max(min, Math.min(max, v));
        const cards = [...wrap.querySelectorAll(':scope > .caroucel-link')];
        const count = cards.length;
        if (count < 2) return () => {};
        root.classList.add('has-home3d-ui');

        const scene = section.querySelector(phone.matches ? '.mobile-align-blocks' : '.align-blocks');
        const tiles = [...scene.querySelectorAll(phone.matches
            ? '.left-block-row,.midle-block-row,.right-block-row'
            : '.top-block-row,.lower-block-row')]
            .sort((a, b) => Number(a.querySelector('h3').textContent) - Number(b.querySelector('h3').textContent));
        for (const tile of tiles) {
            remember(tile);
            tile.classList.add('home3d-tile');
            tilt(tile, on, cleanups, 12, phone.matches ? 12 : 22);
        }
        const ns = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(ns, 'svg');
        svg.classList.add('home3d-process-path');
        svg.setAttribute('aria-hidden', 'true');
        svg.setAttribute('focusable', 'false');
        const path = document.createElementNS(ns, 'path');
        path.setAttribute('fill', 'none');
        svg.appendChild(path);
        scene.prepend(svg);
        cleanups.push(() => svg.remove());
        let entered = false;
        function measurePath() {
            const rect = scene.getBoundingClientRect();
            svg.setAttribute('viewBox', '0 0 ' + rect.width + ' ' + rect.height);
            const points = tiles.filter(t => Number(t.querySelector('h3').textContent) <= 8).map(t => {
                const r = t.getBoundingClientRect();
                return [r.left + r.width / 2 - rect.left, r.top + r.height / 2 - rect.top];
            });
            path.setAttribute('d', points.map((p, i) => (i ? 'L' : 'M') + p.join(' ')).join(' '));
            path.style.strokeDasharray = String(path.getTotalLength());
        }
        function rise() {
            if (entered) return;
            entered = true;
            tiles.forEach(tile => {
                if (tile.contains(document.activeElement)) return;
                const number = Number(tile.querySelector('h3').textContent);
                animations.push(tile.animate([
                    { transform: 'translateY(28px) translateZ(-32px) rotateZ(45deg)' },
                    { transform: 'translateY(0px) translateZ(0px) rotateZ(45deg)' },
                ], { duration: 650, delay: (number - 1) * 90,
                    easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' }));
            });
            animations.push(path.animate([
                { strokeDashoffset: path.getTotalLength() },
                { strokeDashoffset: 0 },
            ], { duration: 1450, easing: 'ease-out' }));
        }
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(entries => {
                if (entries.some(e => e.isIntersecting)) { rise(); observer.disconnect(); }
            }, { threshold: 0.1 });
            observer.observe(scene);
            cleanups.push(() => observer.disconnect());
        }
        // Without an observer, every tile and the complete path remain visible.

        const destroyParticles = enhanceProcessParticles(section);
        cleanups.push(destroyParticles);
        const destroyCatalog = scheduleCatalogCamera(container, flat);
        on(document, 'visibilitychange', () => {
            animations.filter(a => a.playState !== 'finished' && a.playState !== 'idle')
                .forEach(a => document.hidden ? a.pause() : a.play());
        });
        const sizeObserver = new ResizeObserver(() => {
            if (events.signal.aborted) return;
            measurePath();
        });
        sizeObserver.observe(scene);
        cleanups.push(() => sizeObserver.disconnect());
        measurePath();
        return () => {
            events.abort();
            animations.forEach(a => a.cancel());
            cleanups.forEach(fn => fn());
            root.classList.remove('has-home3d-ui');
            for (const [el, attrs] of snapshots) for (const [name, value] of attrs) {
                // Materialize pending CSSOM changes before removing the style
                // attribute, so Chrome cannot later serialize an empty one.
                if (name === 'style') el.getAttribute(name);
                if (value === null) el.removeAttribute(name); else el.setAttribute(name, value);
            }
            destroyCatalog();
        };
    }

    function enhanceProcessParticles(section) {
        if (!CSS.supports('mask-composite', 'intersect')) return () => {};
        const ctx = restContext();
        const scene = section.querySelector(phone.matches ? '.mobile-align-blocks' : '.align-blocks');
        const tiles = [...scene.querySelectorAll('.home3d-tile')];
        const canvas = document.createElement('canvas');
        canvas.className = 'home3d-process-particles';
        canvas.setAttribute('aria-hidden', 'true'); canvas.setAttribute('inert', '');
        const gl = canvas.getContext('webgl2', { alpha: true, antialias: false,
            depth: false, stencil: false, premultipliedAlpha: true, powerPreference: 'low-power' });
        if (!gl) return () => {};
        const shaders = [];
        let program, buffer;
        const compile = (type, source) => {
            const shader = gl.createShader(type); shaders.push(shader);
            gl.shaderSource(shader, source); gl.compileShader(shader);
            if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw new Error('diamond particles');
            return shader;
        };
        const count = 2200;
        try {
            program = gl.createProgram();
            gl.attachShader(program, compile(gl.VERTEX_SHADER, `#version 300 es
                precision highp float;
                in vec3 localPosition;
                in vec3 scatterDirection;
                in float seed;
                uniform vec2 resolution;
                uniform vec2 origin;
                uniform vec2 tileSize;
                uniform vec4 brushes[6];
                uniform float time;
                uniform float pixelScale;
                out vec4 tint;
                void main(){
                    vec3 p=localPosition*vec3(tileSize,8.);
                    float amount=0.;vec2 brush=vec2(0.);
                    for(int i=0;i<6;i++){
                        if(brushes[i].w<.001)continue;
                        float influence=1.-smoothstep(brushes[i].z*.55,brushes[i].z,length(p.xy-brushes[i].xy));
                        float force=influence*brushes[i].w;
                        if(force>amount){amount=force;brush=brushes[i].xy;}
                    }
                    if(amount<.001){gl_Position=vec4(2.,2.,0.,1.);gl_PointSize=1.;tint=vec4(0.);return;}
                    p.xy=mat2(.7071068,.7071068,-.7071068,.7071068)*p.xy;
                    vec2 impulse=mat2(.7071068,.7071068,-.7071068,.7071068)*brush;
                    vec3 away=normalize(vec3(p.xy-impulse,scatterDirection.z*tileSize.x*.5)+vec3(.001));
                    p+=scatterDirection*tileSize.x*amount*.18+away*tileSize.x*amount*.08;
                    p.y-=amount*(3.+sin(time*1.4+seed*25.)*2.);
                    float perspective=700./(700.+p.z);
                    vec2 pixel=origin+p.xy*perspective;
                    gl_Position=vec4(pixel/resolution*vec2(2.,-2.)+vec2(-1.,1.),0.,1.);
                    gl_PointSize=clamp((.9+seed)*pixelScale*perspective,1.,4.);
                    vec3 violet=vec3(.463,.471,.929),gold=vec3(.969,.722,.004);
                    tint=vec4(mix(violet,gold,seed),smoothstep(.015,.14,amount)*(.55+seed*.4));
                }`));
            gl.attachShader(program, compile(gl.FRAGMENT_SHADER, `#version 300 es
                precision mediump float;
                in vec4 tint;
                out vec4 color;
                void main(){float r=length(gl_PointCoord-.5)*2.;float a=(1.-smoothstep(.1,1.,r))*tint.a;
                    color=vec4(tint.rgb*a,a);}`));
            gl.linkProgram(program);
            if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw new Error('diamond particle program');
            gl.useProgram(program);
            let seed=5129;
            const random=()=>{seed=seed*16807%2147483647;return(seed-1)/2147483646;};
            const data=new Float32Array(count*7);
            for(let i=0;i<count;i++){
                let x,y;
                do{x=random()-.5;y=random()-.5;}while(Math.hypot(Math.max(0,Math.abs(x)-.33),Math.max(0,Math.abs(y)-.33))>.17);
                const dx=random()*2-1,dy=random()*2-1,dz=random()*2-1,length=Math.hypot(dx,dy,dz)||1;
                data.set([x,y,random()-.5,dx/length,dy/length,dz/length,random()],i*7);
            }
            buffer=gl.createBuffer();gl.bindBuffer(gl.ARRAY_BUFFER,buffer);gl.bufferData(gl.ARRAY_BUFFER,data,gl.STATIC_DRAW);
            [['localPosition',3,0],['scatterDirection',3,3],['seed',1,6]].forEach(([name,size,offset])=>{
                const location=gl.getAttribLocation(program,name);gl.enableVertexAttribArray(location);
                gl.vertexAttribPointer(location,size,gl.FLOAT,false,28,offset*4);
            });
        }catch(_){
            shaders.forEach(shader=>gl.deleteShader(shader));if(program)gl.deleteProgram(program);if(buffer)gl.deleteBuffer(buffer);
            return()=>{};
        }
        const states=tiles.map(tile=>{
            const nodes=[...tile.childNodes],link=tile.querySelector('.tile-link'),css=getComputedStyle(tile);
            const face=document.createElement('div');face.className='home3d-diamond-face';
            Object.assign(face.style,{background:css.background,border:css.border,borderRadius:css.borderRadius,boxShadow:'none'});
            nodes.forEach(node=>{if(node!==link)face.appendChild(node);});tile.replaceChildren(face,link);
            ctx.store(tile);ctx.mark(tile,'home3d-dissolve-ready');
            ctx.cleanups.push(()=>tile.replaceChildren(...nodes));
            return{tile,brushes:[],data:new Float32Array(24)};
        });
        ctx.mark(section,'home3d-particle-process');section.prepend(canvas);
        gl.enable(gl.BLEND);gl.blendFunc(gl.ONE,gl.ONE);
        const uniforms=Object.fromEntries(['resolution','origin','tileSize','time','pixelScale','brushes']
            .map(name=>[name,gl.getUniformLocation(program,name==='brushes'?'brushes[0]':name)]));
        let frame=0,last=0,visible=false,width=1,height=1,scale=1,dirty=true;
        const reset=state=>{
            state.brushes.length=0;
            state.tile.style.removeProperty('--home3d-diamond-mask');
            state.tile.classList.remove('home3d-disintegrating');
        };
        const resetAll=()=>{states.forEach(reset);cancelAnimationFrame(frame);frame=0;last=0;
            if(!gl.isContextLost()){gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT);}};
        const measure=()=>{
            if(ctx.closed)return;
            scale=Math.min(devicePixelRatio||1,1.5,1500/section.clientWidth);
            width=Math.max(1,Math.round(section.clientWidth*scale));height=Math.max(1,Math.round(section.clientHeight*scale));dirty=true;
        };
        const wake=(force=false)=>{
            if(!frame&&visible&&!document.hidden&&!ctx.closed&&(force||states.some(s=>s.brushes.length)))
                frame=requestAnimationFrame(draw);
        };
        function draw(now){
            frame=0;if(ctx.closed||!visible||document.hidden)return;
            last=now;
            if(dirty){
                if(canvas.width!==width||canvas.height!==height){canvas.width=width;canvas.height=height;}
                gl.viewport(0,0,width,height);gl.uniform2f(uniforms.resolution,section.clientWidth,section.clientHeight);
                gl.uniform1f(uniforms.pixelScale,scale);dirty=false;
            }
            gl.clearColor(0,0,0,0);gl.clear(gl.COLOR_BUFFER_BIT);
            gl.uniform1f(uniforms.time,now/1000);
            const sectionRect=section.getBoundingClientRect();
            let busy=false;
            for(const state of states){
                state.brushes=state.brushes.filter(brush=>now-brush.start<1000);
                if(!state.brushes.length){reset(state);continue;}
                busy=true;
                state.data.fill(0);
                const masks=state.brushes.map((brush,index)=>{
                    const elapsed=Math.max(0,(now-brush.start)/1000);
                    const amount=Math.min(1,(1-Math.exp(-elapsed*40))*Math.exp(-elapsed*5.5)*1.5);
                    state.data.set([brush.x,brush.y,brush.radius,amount],index*4);
                    const alpha=(1-amount).toFixed(4),x=(brush.x+state.tile.offsetWidth/2).toFixed(2),y=(brush.y+state.tile.offsetHeight/2).toFixed(2);
                    return 'radial-gradient(circle '+brush.radius.toFixed(2)+'px at '+x+'px '+y+'px,rgba(0,0,0,'+alpha+') 0%,rgba(0,0,0,'+alpha+') 55%,#000 100%)';
                });
                state.tile.style.setProperty('--home3d-diamond-mask',masks.join(','));
                const r=state.tile.getBoundingClientRect();
                gl.uniform2f(uniforms.origin,r.left+r.width/2-sectionRect.left,r.top+r.height/2-sectionRect.top);
                gl.uniform2f(uniforms.tileSize,state.tile.offsetWidth,state.tile.offsetHeight);
                gl.uniform4fv(uniforms.brushes,state.data);
                gl.drawArrays(gl.POINTS,0,count);
            }
            if(busy)frame=requestAnimationFrame(draw);else last=0;
        }
        const disturbTile=(state,e,touch=false)=>{
                if(!touch&&(!pointer.matches||e.pointerType==='touch'||state.tile.contains(document.activeElement)))return;
                const r=state.tile.getBoundingClientRect();
                const dx=e.clientX-r.left-r.width/2,dy=e.clientY-r.top-r.height/2;
                const x=(dx+dy)*Math.SQRT1_2,y=(-dx+dy)*Math.SQRT1_2,radius=state.tile.offsetWidth*(touch?.18:.13),now=performance.now();
                state.brushes=state.brushes.filter(brush=>now-brush.start<1000);
                const near=state.brushes.find(brush=>Math.hypot(brush.x-x,brush.y-y)<radius*.65);
                if(near){near.x+=(x-near.x)*.6;near.y+=(y-near.y)*.6;if(now-near.start>50)near.start=now-50;}
                else{if(state.brushes.length===6)state.brushes.shift();state.brushes.push({x,y,radius,start:now});}
                state.tile.classList.add('home3d-disintegrating');wake();
        };
        states.forEach(state=>{
            const disturb=e=>disturbTile(state,e);
            ctx.on(state.tile,'pointerenter',disturb);ctx.on(state.tile,'pointermove',disturb,{passive:true});
            ctx.on(state.tile,'focusin',()=>{reset(state);wake(true);});
            ctx.on(state.tile,'pointerdown',e=>{if(e.pointerType!=='touch'){reset(state);wake(true);}});
        });
        for(const event of ['touchstart','touchmove'])ctx.on(scene,event,e=>{
            const touch=e.touches[0];if(!touch)return;
            const hit=document.elementFromPoint(touch.clientX,touch.clientY);
            const tile=hit&&hit.closest('.home3d-tile');
            const state=states.find(state=>state.tile===tile);
            if(state)disturbTile(state,touch,true);
        },{passive:true});
        const observer=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;if(!visible)resetAll();else wake();});
        observer.observe(section);
        const size=new ResizeObserver(measure);size.observe(section);
        ctx.on(document,'visibilitychange',()=>{if(document.hidden)resetAll();else wake();});
        ctx.on(canvas,'webglcontextlost',e=>{e.preventDefault();ctx.destroy();});
        ctx.cleanups.push(()=>{
            resetAll();observer.disconnect();size.disconnect();canvas.remove();
            shaders.forEach(shader=>gl.deleteShader(shader));gl.deleteBuffer(buffer);gl.deleteProgram(program);
        });
        measure();settleSectionAnchor(section,'#process-heading',ctx);
        return()=>ctx.destroy();
    }

    function scheduleCatalogCamera(container, flat) {
        let closed = false, destroy = null, observer = null;
        const activate = () => {
            if (closed || destroy || disabled()) return;
            if (observer) observer.disconnect();
            destroy = enhanceCatalogCamera(container, flat);
        };
        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(entries => {
                if (entries.some(entry => entry.isIntersecting)) activate();
            }, { rootMargin: '200px 0px' });
            observer.observe(catalog);
        } else activate();
        return () => { closed = true; if (observer) observer.disconnect(); if (destroy) destroy(); };
    }

    // A sticky HTML stage: the viewpoint orbits a deep arc, then visits each
    // card. Scroll, buttons, drag and keyboard share one timeline.
    function enhanceCatalogCamera(container, flat) {
        const ctx = restContext();
        const wrap = document.getElementById('carouselWrap');
        const cards = [...wrap.querySelectorAll(':scope > .caroucel-link')];
        const items = cards.map(card => card.querySelector('.caroucel-item'));
        const prev = document.getElementById('prevBtn');
        const next = document.getElementById('nextBtn');
        const dots = document.getElementById('carouselDots');
        const count = cards.length;
        const initial = flat.pause();
        const clamp = (n, a = 0, b = 1) => Math.max(a, Math.min(b, n));
        const smooth = n => { n = clamp(n); return n * n * (3 - 2 * n); };
        const lerp = (a, b, t) => a + (b - a) * t;
        const originalChildren = [...catalog.children].filter(el => !el.classList.contains('home3d-window'));
        const stage = document.createElement('div');
        stage.className = 'home3d-catalog-stage';
        catalog.appendChild(stage);
        originalChildren.forEach(el => stage.appendChild(el));
        const hint = document.createElement('div');
        hint.className = 'home3d-camera-hint';
        hint.textContent = 'Scroll to explore';
        const status = document.createElement('span');
        status.className = 'home3d-camera-count';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        // Keep controls outside perspective: transformed card faces must never
        // participate in the controls' paint order or pointer hit testing.
        const controls = document.createElement('div');
        controls.className = 'home3d-catalog-controls';
        controls.append(prev, next, dots, hint, status);
        stage.appendChild(controls);
        ctx.store(catalog);
        ctx.store(wrap);
        ctx.store(container);
        ctx.cleanups.push(() => container.classList.remove('home3d-reading'));
        ctx.store(prev, ['disabled', 'aria-disabled']);
        ctx.store(next, ['disabled', 'aria-disabled']);
        cards.forEach(card => ctx.store(card, ['style', 'class', 'tabindex', 'aria-current']));
        items.forEach(item => ctx.store(item));
        const artTypes = ['native', 'mobile', 'workflow', 'marketing', 'backend', 'frontend', 'custom', 'webapp'];
        const artwork = items.map((item, i) => {
            const art = createServiceArtwork(artTypes[i % artTypes.length]);
            item.prepend(art);
            return art;
        });
        ctx.mark(catalog, 'home3d-catalog');
        ctx.mark(document.body, 'home3d-camera-page');
        let width = 360, cardHeight = 500, stageHeight = 800, travel = 3000;
        let top = 0, selected = clamp(initial, 0, count - 1), previous = -1;
        let progress = 0, manual = selected, pinned = true, visible = false;
        let frame = 0, last = 0, settleFrames = 0, dragging = null, suppressUntil = 0;
        let state = null, lastScroll = scrollY;
        const cycle = index => ((index % count) + count) % count;
        const readingProgress = index => 0.12 + clamp(index, 0, count - 1) / (count - 1) * 0.76;
        // Cards have solid fronts, backs, and a 14px edge. These are decorative
        // surfaces only: every heading, paragraph and link stays original HTML.
        const edges = cards.map(card => {
            const edge = document.createElement('span');
            edge.className = 'home3d-card-edge';
            edge.setAttribute('aria-hidden', 'true');
            edge.innerHTML = Array.from({ length: 6 }, (_, layer) =>
                '<span class="home3d-card-slice" style="--home3d-edge-z:' +
                (-5 + layer * 2) + 'px"></span>').join('');
            card.appendChild(edge);
            return edge;
        });
        const dotButtons = cards.map((card, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'carousel-dot';
            dot.setAttribute('role', 'tab');
            dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
            ctx.on(dot, 'click', () => go(i));
            return dot;
        });
        dots.replaceChildren(...dotButtons);

        function target() {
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
                const segment = smooth((position - index - 0.28) / 0.44);
                const passing = Math.sin(segment * Math.PI);
                return { index: index + segment, yaw: passing * (phone.matches ? 8 : 15),
                    pitch: -passing * 3, z: -passing * 140, spread: 1.02,
                    depth: 270, lift: 16, turn: 32 };
            }
            const retreat = smooth((progress - 0.88) / 0.12);
            return { index: count - 1, yaw: -12 * retreat, pitch: 3 * retreat,
                z: lerp(0, -140, retreat), spread: 1.02, depth: 270, lift: 16, turn: 32 };
        }
        function paint() {
            const unit = phone.matches ? 0.72 : Math.min(1, container.clientWidth / 1200);
            const reading = !dragging && Math.abs(state.index - Math.round(state.index)) < .0005 &&
                Math.abs(state.yaw) < .01 && Math.abs(state.pitch) < .01 && Math.abs(state.z) < .01;
            if (reading) alignReadingPosition();
            wrap.style.transform = 'translateZ(' + (state.z * unit).toFixed(2) + 'px) rotateX(' +
                state.pitch.toFixed(2) + 'deg) rotateY(' + state.yaw.toFixed(2) + 'deg)';
            cards.forEach((card, i) => {
                const d = ((i - state.index + count / 2) % count + count) % count - count / 2;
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
            selected = clamp(Math.round(state.index), 0, count - 1);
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
            prev.disabled = next.disabled = false;
            prev.setAttribute('aria-disabled', 'false'); next.setAttribute('aria-disabled', 'false');
            container.classList.toggle('home3d-reading', reading);
        }
        function tick(now) {
            frame = 0;
            if (ctx.closed || document.hidden || !visible) { last = 0; return; }
            progress = clamp((scrollY - top) / travel);
            const goal = target();
            const amount = dragging ? 1 : 1 - Math.exp(-12 * Math.min((now - (last || now - 16)) / 1000, 0.06));
            last = now;
            let difference = 0;
            if (!state) state = { ...goal };
            for (const key of Object.keys(goal)) {
                const delta = goal[key] - state[key];
                difference = Math.max(difference, Math.abs(delta));
                state[key] += delta * amount;
            }
            if (!dragging && difference <= .002) state = { ...goal };
            paint();
            if (difference > 0.002 || settleFrames-- > 0) frame = requestAnimationFrame(tick);
            else last = 0;
        }
        function wake() {
            if (visible && !frame && !ctx.closed && !document.hidden) frame = requestAnimationFrame(tick);
        }
        function go(index, focus = false) {
            index = cycle(Math.round(index));
            manual = index;
            if (pinned) {
                window.scrollTo({ top: top + readingProgress(index) * travel, behavior: 'smooth' });
            }
            settleFrames = 4;
            wake();
            if (focus) cards[index].focus({ preventScroll: true });
        }
        function alignReadingPosition() {
            const ratio = devicePixelRatio || 1, rect = container.getBoundingClientRect();
            const x = (container.clientWidth - width) / 2;
            const y = container.clientHeight * (phone.matches ? .5 : .45) - cardHeight / 2;
            container.style.setProperty('--home3d-reading-left', (Math.round((rect.left + x) * ratio) / ratio - rect.left) + 'px');
            container.style.setProperty('--home3d-reading-top', (Math.round((rect.top + y) * ratio) / ratio - rect.top) + 'px');
        }
        function measure() {
            if (ctx.closed) return;
            width = Math.min(phone.matches ? 350 : 820, container.clientWidth * (phone.matches ? 0.88 : 0.62));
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
            const header = document.getElementById('site-header');
            const inset = Math.ceil(header ? header.getBoundingClientRect().bottom + 8 : 80);
            const copyHeight = stage.querySelector('.holl').offsetHeight;
            const available = innerHeight - inset;
            const minimum = copyHeight + cardHeight + 106 + (phone.matches ? 64 : 0);
            pinned = !phone.matches && available >= minimum;
            stageHeight = Math.max(available, minimum);
            travel = pinned ? (phone.matches ? 2300 : 3100) : 1;
            catalog.classList.toggle('home3d-catalog-unpinned', !pinned);
            catalog.style.setProperty('--home3d-stage-height', stageHeight + 'px');
            catalog.style.setProperty('--home3d-stage-top', inset + 'px');
            catalog.style.height = (stageHeight + (pinned ? travel : 0)) + 'px';
            container.style.setProperty('--home3d-unit', String(phone.matches ? .72 : Math.min(1, container.clientWidth / 1200)));
            alignReadingPosition();
            top = catalog.getBoundingClientRect().top + scrollY - inset;
            progress = clamp((scrollY - top) / travel);
            hint.textContent = phone.matches ? 'Swipe to explore' : pinned ? 'Scroll to explore' : 'Drag to explore';
            if (!state) state = target();
            visible = catalog.getBoundingClientRect().top < innerHeight && catalog.getBoundingClientRect().bottom > 0;
            wake();
        }
        ctx.on(prev, 'click', e => { e.preventDefault(); go(selected - 1); });
        ctx.on(next, 'click', e => { e.preventDefault(); go(selected + 1); });
        ctx.on(stage, 'keydown', e => {
            if (!container.contains(e.target) && !controls.contains(e.target)) return;
            if (e.altKey || e.ctrlKey || e.metaKey) return;
            let index;
            if (e.key === 'ArrowLeft') index = selected - 1;
            else if (e.key === 'ArrowRight') index = selected + 1;
            else if (e.key === 'Home') index = 0;
            else if (e.key === 'End') index = count - 1;
            else return;
            e.preventDefault();
            go(index, Boolean(e.target.closest('.caroucel-link')));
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
            if ((e.pointerType === 'mouse' && e.button !== 0) || e.target.closest('button')) return;
            dragging = { id: e.pointerId, x: e.clientX, y: e.clientY, index: selected, active: false };
            manual = selected;
        });
        ctx.on(container, 'pointermove', e => {
            if (!dragging || e.pointerId !== dragging.id) return;
            const dx = e.clientX - dragging.x, dy = e.clientY - dragging.y;
            if (!dragging.active && Math.abs(dy) > Math.abs(dx) && Math.abs(dy) > 8) { dragging = null; return; }
            if (!dragging.active && Math.abs(dx) < 8) return;
            dragging.active = true;
            container.setPointerCapture(e.pointerId);
            container.classList.add('home3d-dragging');
            manual = clamp(dragging.index - dx / (width * 0.72), 0, count - 1);
            e.preventDefault();
            wake();
        });
        function endDrag(e) {
            if (!dragging || e.pointerId !== dragging.id) return;
            const gesture = dragging;
            dragging = null;
            container.classList.remove('home3d-dragging');
            if (container.hasPointerCapture(e.pointerId)) container.releasePointerCapture(e.pointerId);
            if (!gesture.active) { wake(); return; }
            suppressUntil = performance.now() + 400;
            let index = Math.round(manual);
            const dx = e.clientX - gesture.x;
            if (index === gesture.index && Math.abs(dx) > 35) index += dx < 0 ? 1 : -1;
            go(e.type === 'pointercancel' ? gesture.index : index);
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
            // No wheel interception, snap points, or automatic scrolling. A
            // stationary scroll position is also a stationary camera.
            if (Math.abs(scrollY - lastScroll) < 0.2) return;
            lastScroll = scrollY;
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
        const resize = new ResizeObserver(measure);
        resize.observe(container);
        resize.observe(stage.querySelector('.holl'));
        measure();
        return () => {
            cancelAnimationFrame(frame);
            if (observer) observer.disconnect();
            resize.disconnect();
            edges.forEach(edge => edge.remove());
            artwork.forEach(art => art.remove());
            hint.remove(); status.remove();
            container.prepend(prev, next);
            container.appendChild(dots);
            controls.remove();
            catalog.classList.remove('home3d-catalog-unpinned');
            originalChildren.forEach(el => catalog.appendChild(el));
            stage.remove();
            ctx.destroy();
            flat.resume(selected);
        };
    }

    function createServiceArtwork(kind) {
        const artMarkup = {
            native: '<div class="art-orbit"></div><div class="art-phone phone-back"><i></i><b></b><em></em></div><div class="art-phone phone-front"><i></i><b></b><em></em><small></small></div><div class="art-spark"></div>',
            mobile: '<div class="art-phone phone-back"><i></i><b></b><em></em></div><div class="art-phone phone-front"><i></i><b></b><em></em><small></small></div><div class="art-widget"><i></i><b></b><em></em></div>',
            workflow: '<div class="art-wire wire-one"></div><div class="art-wire wire-two"></div><div class="art-wire wire-three"></div><div class="art-core"><i></i><b></b></div><div class="art-node node-one"><i></i></div><div class="art-node node-two"><i></i></div><div class="art-node node-three"><i></i></div>',
            marketing: '<div class="art-window"><i class="art-toolbar"></i><div class="art-bars"><i></i><i></i><i></i><i></i></div></div><div class="art-envelope"><i></i></div><div class="art-node node-three"><i></i></div>',
            backend: '<div class="art-server server-one"><i></i><b></b><em></em></div><div class="art-server server-two"><i></i><b></b><em></em></div><div class="art-server server-three"><i></i><b></b><em></em></div><div class="art-orbit"></div>',
            frontend: '<div class="art-window window-back"><i class="art-toolbar"></i><b></b></div><div class="art-window window-front"><i class="art-toolbar"></i><div class="art-browser-layout"><b></b><em></em><small></small></div></div><div class="art-widget"><i></i><b></b><em></em></div>',
            custom: '<div class="art-module module-one"><i></i></div><div class="art-module module-two"><i></i></div><div class="art-module module-three"><i></i></div><div class="art-module module-four"><i></i></div><div class="art-orbit"></div>',
            webapp: '<div class="art-window window-back"><i class="art-toolbar"></i></div><div class="art-window window-front"><i class="art-toolbar"></i><div class="art-dashboard"><b></b><em></em><small></small><div class="art-bars"><i></i><i></i><i></i><i></i></div></div></div><div class="art-spark"></div>'
        };
        const art = document.createElement('div');
        art.className = 'home3d-card-art art-' + kind;
        art.setAttribute('aria-hidden', 'true');
        art.innerHTML = '<div class="art-ground"></div><div class="art-model">' + artMarkup[kind] + '</div>';
        return art;
    }

    // One tilt implementation for process diamonds and testimonials.
    function tilt(el, on, cleanups, maxAngle = 12, lift = 22, base = 'rotateZ(45deg)', steadyControls = false, hitTarget = el) {
        let pending = 0, x = 0, y = 0;
        const cancelMotion = () => el.getAnimations().forEach(animation => {
            if (animation.effect.getKeyframes().some(frame => 'transform' in frame)) animation.cancel();
        });
        const set = (rx, ry, z) => {
            el.style.transform = 'translateZ(' + z + 'px) rotateX(' +
                rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) ' + base;
        };
        const reset = () => {
            cancelAnimationFrame(pending);
            pending = 0;
            set(0, 0, hitTarget.contains(document.activeElement) ? lift : 0);
        };
        on(hitTarget, 'pointermove', e => {
            if (!pointer.matches || e.pointerType === 'touch') return;
            if (el.classList.contains('home3d-disintegrating')) { cancelMotion(); reset(); return; }
            if (steadyControls && e.target.closest('a,button,summary')) {
                cancelMotion();
                reset();
                return;
            }
            const r = hitTarget.getBoundingClientRect();
            x = Math.max(-1, Math.min(1, (e.clientX - r.left) / r.width * 2 - 1));
            y = Math.max(-1, Math.min(1, (e.clientY - r.top) / r.height * 2 - 1));
            if (pending) return;
            pending = requestAnimationFrame(() => {
                pending = 0;
                if (el.classList.contains('home3d-disintegrating')) { cancelMotion(); reset(); return; }
                cancelMotion();
                set(-y * maxAngle, x * maxAngle, lift);
            });
        });
        on(hitTarget, 'pointerleave', reset);
        on(hitTarget, 'focusin', () => { cancelMotion(); set(0, 0, lift); });
        on(hitTarget, 'focusout', reset);
        cleanups.push(() => cancelAnimationFrame(pending));
        if (hitTarget.contains(document.activeElement)) set(0, 0, lift);
    }


    // Each Phase 3 section starts independently, only when it reaches the view.
    function scheduleRestUI() {
        let closed = false;
        const active = [];
        const jobs = new Map([
            [document.querySelector('.web-section'), enhanceTechnologies],
            [document.querySelector('.services-home'), enhanceServices],
            [document.querySelector('.testimonials-grid'), enhanceTestimonials],
        ].filter(([el]) => el));
        const activate = el => {
            if (closed || disabled() || !root.classList.contains('has-3d')) return;
            const setup = jobs.get(el);
            if (setup) { jobs.delete(el); active.push(setup(el)); }
        };
        let observer;
        // Prepare disclosure layout before the reader reaches Services. Moving
        // its long paragraphs while it is on screen can shift the scroll anchor.
        const services = document.querySelector('.services-home');
        if (services) activate(services);
        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(entries => {
                for (const entry of entries) if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    activate(entry.target);
                }
            });
            for (const el of jobs.keys()) observer.observe(el);
        } else for (const el of [...jobs.keys()]) activate(el);
        return () => { closed = true; if (observer) observer.disconnect(); active.forEach(fn => fn()); };
    }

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
        const mark = (el, name) => { el.classList.add(name); cleanups.push(() => el.classList.remove(name)); };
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

    function enhanceTechnologies(section) {
        const ctx = restContext();
        /* Technology SVGs: Devicon v2.17.0, https://github.com/devicons/devicon
         * The MIT License (MIT)
         * 
         * Copyright (c) 2015 konpa
         * 
         * Permission is hereby granted, free of charge, to any person obtaining a copy of
         * this software and associated documentation files (the "Software"), to deal in
         * the Software without restriction, including without limitation the rights to
         * use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of
         * the Software, and to permit persons to whom the Software is furnished to do so,
         * subject to the following conditions:
         * 
         * The above copyright notice and this permission notice shall be included in all
         * copies or substantial portions of the Software.
         * 
         * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
         * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS
         * FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR
         * COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER
         * IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN
         * CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.
         */
        const logos = {"html":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><path fill=\"#E44D26\" d=\"M19.037 113.876L9.032 1.661h109.936l-10.016 112.198-45.019 12.48z\"/><path fill=\"#F16529\" d=\"M64 116.8l36.378-10.086 8.559-95.878H64z\"/><path fill=\"#EBEBEB\" d=\"M64 52.455H45.788L44.53 38.361H64V24.599H29.489l.33 3.692 3.382 37.927H64zm0 35.743l-.061.017-15.327-4.14-.979-10.975H33.816l1.928 21.609 28.193 7.826.063-.017z\"/><path fill=\"#fff\" d=\"M63.952 52.455v13.763h16.947l-1.597 17.849-15.35 4.143v14.319l28.215-7.82.207-2.325 3.234-36.233.335-3.696h-3.708zm0-27.856v13.762h33.244l.276-3.092.628-6.978.329-3.692z\"/></svg>","css":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><path fill=\"#1572B6\" d=\"M18.814 114.123L8.76 1.352h110.48l-10.064 112.754-45.243 12.543-45.119-12.526z\"/><path fill=\"#33A9DC\" d=\"M64.001 117.062l36.559-10.136 8.601-96.354h-45.16v106.49z\"/><path fill=\"#fff\" d=\"M64.001 51.429h18.302l1.264-14.163H64.001V23.435h34.682l-.332 3.711-3.4 38.114h-30.95V51.429z\"/><path fill=\"#EBEBEB\" d=\"M64.083 87.349l-.061.018-15.403-4.159-.985-11.031H33.752l1.937 21.717 28.331 7.863.063-.018v-14.39z\"/><path fill=\"#fff\" d=\"M81.127 64.675l-1.666 18.522-15.426 4.164v14.39l28.354-7.858.208-2.337 2.406-26.881H81.127z\"/><path fill=\"#EBEBEB\" d=\"M64.048 23.435v13.831H30.64l-.277-3.108-.63-7.012-.331-3.711h34.646zm-.047 27.996v13.831H48.792l-.277-3.108-.631-7.012-.33-3.711h16.447z\"/></svg>","javascript":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><path fill=\"#F0DB4F\" d=\"M1.408 1.408h125.184v125.185H1.408z\"/><path fill=\"#323330\" d=\"M116.347 96.736c-.917-5.711-4.641-10.508-15.672-14.981-3.832-1.761-8.104-3.022-9.377-5.926-.452-1.69-.512-2.642-.226-3.665.821-3.32 4.784-4.355 7.925-3.403 2.023.678 3.938 2.237 5.093 4.724 5.402-3.498 5.391-3.475 9.163-5.879-1.381-2.141-2.118-3.129-3.022-4.045-3.249-3.629-7.676-5.498-14.756-5.355l-3.688.477c-3.534.893-6.902 2.748-8.877 5.235-5.926 6.724-4.236 18.492 2.975 23.335 7.104 5.332 17.54 6.545 18.873 11.531 1.297 6.104-4.486 8.08-10.234 7.378-4.236-.881-6.592-3.034-9.139-6.949-4.688 2.713-4.688 2.713-9.508 5.485 1.143 2.499 2.344 3.63 4.26 5.795 9.068 9.198 31.76 8.746 35.83-5.176.165-.478 1.261-3.666.38-8.581zM69.462 58.943H57.753l-.048 30.272c0 6.438.333 12.34-.714 14.149-1.713 3.558-6.152 3.117-8.175 2.427-2.059-1.012-3.106-2.451-4.319-4.485-.333-.584-.583-1.036-.667-1.071l-9.52 5.83c1.583 3.249 3.915 6.069 6.902 7.901 4.462 2.678 10.459 3.499 16.731 2.059 4.082-1.189 7.604-3.652 9.448-7.401 2.666-4.915 2.094-10.864 2.07-17.444.06-10.735.001-21.468.001-32.237z\"/></svg>","bootstrap":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><defs><linearGradient id=\"tech-bootstrap-a\" x1=\"76.079\" x2=\"523.48\" y1=\"10.798\" y2=\"365.95\" gradientTransform=\"translate(1.11 14.613) scale(.24566)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\"0\" stop-color=\"#9013fe\"/><stop offset=\"1\" stop-color=\"#6610f2\"/></linearGradient><linearGradient id=\"tech-bootstrap-b\" x1=\"193.51\" x2=\"293.51\" y1=\"109.74\" y2=\"278.87\" gradientTransform=\"translate(0 52)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\"0\" stop-color=\"#fff\"/><stop offset=\"1\" stop-color=\"#f1e5fc\"/></linearGradient><filter id=\"tech-bootstrap-c\" width=\"197\" height=\"249\" x=\"161.9\" y=\"135.46\" color-interpolation-filters=\"sRGB\" filterUnits=\"userSpaceOnUse\"><feFlood flood-opacity=\"0\" result=\"BackgroundImageFix\"/><feColorMatrix in=\"SourceAlpha\" values=\"0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0\"/><feOffset dy=\"4\"/><feGaussianBlur stdDeviation=\"8\"/><feColorMatrix values=\"0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.15 0\"/><feBlend in2=\"BackgroundImageFix\" result=\"effect1_dropShadow\"/><feBlend in=\"SourceGraphic\" in2=\"effect1_dropShadow\" result=\"shape\"/></filter></defs><path fill=\"url(#tech-bootstrap-a)\" d=\"M14.985 27.712c-.237-6.815 5.072-13.099 12.249-13.099h73.54c7.177 0 12.486 6.284 12.249 13.099-.228 6.546.068 15.026 2.202 21.94 2.141 6.936 5.751 11.319 11.664 11.883v6.387c-5.913.564-9.523 4.947-11.664 11.883-2.134 6.914-2.43 15.394-2.202 21.94.237 6.815-5.072 13.098-12.249 13.098h-73.54c-7.177 0-12.486-6.284-12.249-13.098.228-6.546-.068-15.026-2.203-21.94-2.14-6.935-5.76-11.319-11.673-11.883v-6.387c5.913-.563 9.533-4.947 11.673-11.883 2.135-6.914 2.43-15.394 2.203-21.94z\"/><path fill=\"url(#tech-bootstrap-b)\" d=\"M267.1 364.46c47.297 0 75.798-23.158 75.798-61.355 0-28.873-20.336-49.776-50.532-53.085v-1.203c22.185-3.609 39.594-24.211 39.594-47.219 0-32.783-25.882-54.138-65.322-54.138h-88.74v217zm-54.692-189.48h45.911c24.958 0 39.131 11.128 39.131 31.279 0 21.505-16.484 33.535-46.372 33.535h-38.67zm0 161.96v-71.431h45.602c32.661 0 49.608 12.03 49.608 35.49 0 23.459-16.484 35.941-47.605 35.941z\" filter=\"url(#tech-bootstrap-c)\" transform=\"translate(1.494 2.203) scale(.24566)\"/></svg>","react":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><g fill=\"#61DAFB\"><circle cx=\"64\" cy=\"64\" r=\"11.4\"/><path d=\"M107.3 45.2c-2.2-.8-4.5-1.6-6.9-2.3.6-2.4 1.1-4.8 1.5-7.1 2.1-13.2-.2-22.5-6.6-26.1-1.9-1.1-4-1.6-6.4-1.6-7 0-15.9 5.2-24.9 13.9-9-8.7-17.9-13.9-24.9-13.9-2.4 0-4.5.5-6.4 1.6-6.4 3.7-8.7 13-6.6 26.1.4 2.3.9 4.7 1.5 7.1-2.4.7-4.7 1.4-6.9 2.3C8.2 50 1.4 56.6 1.4 64s6.9 14 19.3 18.8c2.2.8 4.5 1.6 6.9 2.3-.6 2.4-1.1 4.8-1.5 7.1-2.1 13.2.2 22.5 6.6 26.1 1.9 1.1 4 1.6 6.4 1.6 7.1 0 16-5.2 24.9-13.9 9 8.7 17.9 13.9 24.9 13.9 2.4 0 4.5-.5 6.4-1.6 6.4-3.7 8.7-13 6.6-26.1-.4-2.3-.9-4.7-1.5-7.1 2.4-.7 4.7-1.4 6.9-2.3 12.5-4.8 19.3-11.4 19.3-18.8s-6.8-14-19.3-18.8zM92.5 14.7c4.1 2.4 5.5 9.8 3.8 20.3-.3 2.1-.8 4.3-1.4 6.6-5.2-1.2-10.7-2-16.5-2.5-3.4-4.8-6.9-9.1-10.4-13 7.4-7.3 14.9-12.3 21-12.3 1.3 0 2.5.3 3.5.9zM81.3 74c-1.8 3.2-3.9 6.4-6.1 9.6-3.7.3-7.4.4-11.2.4-3.9 0-7.6-.1-11.2-.4-2.2-3.2-4.2-6.4-6-9.6-1.9-3.3-3.7-6.7-5.3-10 1.6-3.3 3.4-6.7 5.3-10 1.8-3.2 3.9-6.4 6.1-9.6 3.7-.3 7.4-.4 11.2-.4 3.9 0 7.6.1 11.2.4 2.2 3.2 4.2 6.4 6 9.6 1.9 3.3 3.7 6.7 5.3 10-1.7 3.3-3.4 6.6-5.3 10zm8.3-3.3c1.5 3.5 2.7 6.9 3.8 10.3-3.4.8-7 1.4-10.8 1.9 1.2-1.9 2.5-3.9 3.6-6 1.2-2.1 2.3-4.2 3.4-6.2zM64 97.8c-2.4-2.6-4.7-5.4-6.9-8.3 2.3.1 4.6.2 6.9.2 2.3 0 4.6-.1 6.9-.2-2.2 2.9-4.5 5.7-6.9 8.3zm-18.6-15c-3.8-.5-7.4-1.1-10.8-1.9 1.1-3.3 2.3-6.8 3.8-10.3 1.1 2 2.2 4.1 3.4 6.1 1.2 2.2 2.4 4.1 3.6 6.1zm-7-25.5c-1.5-3.5-2.7-6.9-3.8-10.3 3.4-.8 7-1.4 10.8-1.9-1.2 1.9-2.5 3.9-3.6 6-1.2 2.1-2.3 4.2-3.4 6.2zM64 30.2c2.4 2.6 4.7 5.4 6.9 8.3-2.3-.1-4.6-.2-6.9-.2-2.3 0-4.6.1-6.9.2 2.2-2.9 4.5-5.7 6.9-8.3zm22.2 21l-3.6-6c3.8.5 7.4 1.1 10.8 1.9-1.1 3.3-2.3 6.8-3.8 10.3-1.1-2.1-2.2-4.2-3.4-6.2zM31.7 35c-1.7-10.5-.3-17.9 3.8-20.3 1-.6 2.2-.9 3.5-.9 6 0 13.5 4.9 21 12.3-3.5 3.8-7 8.2-10.4 13-5.8.5-11.3 1.4-16.5 2.5-.6-2.3-1-4.5-1.4-6.6zM7 64c0-4.7 5.7-9.7 15.7-13.4 2-.8 4.2-1.5 6.4-2.1 1.6 5 3.6 10.3 6 15.6-2.4 5.3-4.5 10.5-6 15.5C15.3 75.6 7 69.6 7 64zm28.5 49.3c-4.1-2.4-5.5-9.8-3.8-20.3.3-2.1.8-4.3 1.4-6.6 5.2 1.2 10.7 2 16.5 2.5 3.4 4.8 6.9 9.1 10.4 13-7.4 7.3-14.9 12.3-21 12.3-1.3 0-2.5-.3-3.5-.9zM96.3 93c1.7 10.5.3 17.9-3.8 20.3-1 .6-2.2.9-3.5.9-6 0-13.5-4.9-21-12.3 3.5-3.8 7-8.2 10.4-13 5.8-.5 11.3-1.4 16.5-2.5.6 2.3 1 4.5 1.4 6.6zm9-15.6c-2 .8-4.2 1.5-6.4 2.1-1.6-5-3.6-10.3-6-15.6 2.4-5.3 4.5-10.5 6-15.5 13.8 4 22.1 10 22.1 15.6 0 4.7-5.8 9.7-15.7 13.4z\"/></g></svg>","nodejs":"<svg focusable=\"false\" aria-hidden=\"true\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 128 128\"><path fill=\"url(#tech-nodejs-a)\" d=\"M66.958.825a6.07 6.07 0 0 0-6.035 0L11.103 29.76c-1.895 1.072-2.96 3.095-2.96 5.24v57.988c0 2.143 1.183 4.167 2.958 5.24l49.82 28.934a6.07 6.07 0 0 0 6.036 0l49.82-28.935c1.894-1.072 2.958-3.096 2.958-5.24V35c0-2.144-1.183-4.167-2.958-5.24z\"/><path fill=\"url(#tech-nodejs-b)\" d=\"M116.897 29.76 66.841.825A8.161 8.161 0 0 0 65.302.23L9.21 96.798a6.251 6.251 0 0 0 1.657 1.43l50.057 28.934c1.42.833 3.076 1.072 4.615.595l52.66-96.925a3.702 3.702 0 0 0-1.302-1.072z\"/><path fill=\"url(#tech-nodejs-c)\" d=\"M116.898 98.225c1.42-.833 2.485-2.262 2.958-3.81L65.066.108c-1.42-.238-2.959-.119-4.26.715L11.104 29.639l53.606 98.355c.71-.12 1.54-.358 2.25-.715z\"/><defs><linearGradient id=\"tech-nodejs-a\" x1=\"34.513\" x2=\"27.157\" y1=\"15.535\" y2=\"30.448\" gradientTransform=\"translate(-129.242 -73.715) scale(6.18523)\" gradientUnits=\"userSpaceOnUse\"><stop stop-color=\"#3F873F\"/><stop offset=\".33\" stop-color=\"#3F8B3D\"/><stop offset=\".637\" stop-color=\"#3E9638\"/><stop offset=\".934\" stop-color=\"#3DA92E\"/><stop offset=\"1\" stop-color=\"#3DAE2B\"/></linearGradient><linearGradient id=\"tech-nodejs-b\" x1=\"30.009\" x2=\"50.533\" y1=\"23.359\" y2=\"8.288\" gradientTransform=\"translate(-129.242 -73.715) scale(6.18523)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\".138\" stop-color=\"#3F873F\"/><stop offset=\".402\" stop-color=\"#52A044\"/><stop offset=\".713\" stop-color=\"#64B749\"/><stop offset=\".908\" stop-color=\"#6ABF4B\"/></linearGradient><linearGradient id=\"tech-nodejs-c\" x1=\"21.917\" x2=\"40.555\" y1=\"22.261\" y2=\"22.261\" gradientTransform=\"translate(-129.242 -73.715) scale(6.18523)\" gradientUnits=\"userSpaceOnUse\"><stop offset=\".092\" stop-color=\"#6ABF4B\"/><stop offset=\".287\" stop-color=\"#64B749\"/><stop offset=\".598\" stop-color=\"#52A044\"/><stop offset=\".862\" stop-color=\"#3F873F\"/></linearGradient></defs></svg>"};
        const colors = {
            html: '238,106,58', css: '65,161,234', javascript: '244,211,87',
            bootstrap: '164,124,246', react: '97,218,251', nodejs: '113,190,99'
        };
        const icons = [...section.querySelectorAll('.web-icon')];
        const grid = document.createElement('div');
        grid.className = 'home3d-tech-grid';
        icons.forEach(icon => grid.appendChild(icon));
        section.appendChild(grid);
        ctx.cleanups.push(() => {
            icons.forEach(icon => section.appendChild(icon));
            grid.remove();
        });
        ctx.mark(section, 'home3d-tech');
        ctx.mark(section, 'home3d-in-view');
        icons.forEach((icon, i) => {
            ctx.store(icon);
            const tech = icon.dataset.tech;
            icon.style.setProperty('--tech-rgb', colors[tech]);
            icon.style.setProperty('--tech-angle', (i % 2 ? 12 : -16) + 'deg');
            icon.style.setProperty('--tech-float-duration', (6.5 + i * 0.55) + 's');
            icon.style.setProperty('--tech-float-delay', (-i * 1.2) + 's');
            const sculpture = document.createElement('div');
            sculpture.className = 'home3d-tech-sculpture';
            sculpture.setAttribute('aria-hidden', 'true');
            // A rounded extrusion needs rounded cross-sections. Flat top/side
            // rectangles protrude beyond the face's curved corners.
            const roundedDepth = Array.from({ length: 9 }, (_, layer) =>
                '<span class="tech-emblem-depth" style="--tech-depth:' +
                (-8 + layer * 2) + 'px"></span>').join('');
            sculpture.innerHTML = '<div class="home3d-tech-float"><div class="home3d-tech-object">' +
                '<span class="tech-emblem-back"></span>' + roundedDepth + '<span class="tech-emblem-face">' +
                logos[tech] + '</span></div></div><span class="tech-emblem-pedestal"></span>';
            icon.querySelector(':scope > div').prepend(sculpture);
            ctx.cleanups.push(() => sculpture.remove());
        });
        // The heading used to be visually hidden. Correct an explicit deep
        // link once, after its new flow position replaces that hidden anchor.
        if (location.hash === '#web-services-heading') {
            const anchorFrame = requestAnimationFrame(() => {
                if (ctx.closed) return;
                const header = document.getElementById('site-header');
                const inset = header ? header.getBoundingClientRect().bottom + 10 : 100;
                window.scrollTo({ top: section.getBoundingClientRect().top + scrollY - inset,
                    behavior: 'instant' });
            });
            ctx.cleanups.push(() => cancelAnimationFrame(anchorFrame));
        }
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(entries => {
                if (!ctx.closed) section.classList.toggle('home3d-in-view', entries[0].isIntersecting);
            });
            observer.observe(section);
            ctx.cleanups.push(() => observer.disconnect());
        }
        return () => ctx.destroy();
    }

    function enhanceServices(section) {
        const ctx = restContext();
        const cards = [...section.querySelectorAll('.service-block')];
        ctx.mark(section, 'home3d-services');
        const artTypes = ['frontend', 'backend', 'custom', 'workflow', 'marketing', 'mobile'];
        cards.forEach((card, index) => {
            ctx.store(card);
            const originalNodes = [...card.childNodes];
            const heading = card.querySelector('h3');
            const link = card.querySelector('a');
            const header = document.createElement('div');
            header.className = 'home3d-service-header';
            const art = createServiceArtwork(artTypes[index % artTypes.length]);
            art.classList.add('home3d-service-art');
            header.append(heading, art);
            card.prepend(header);
            const existingDetails = card.querySelector('.home3d-service-details');
            if (existingDetails) {
                solidServiceArtwork(art);
                ctx.on(existingDetails, 'toggle', () => card.classList.toggle('home3d-service-expanded', existingDetails.open));
                ctx.cleanups.push(() => {
                    card.classList.remove('home3d-service-expanded');
                    card.replaceChildren(...originalNodes);
                });
                return;
            }
            const description = card.querySelector('p');
            const paragraphNodes = [...description.childNodes];
            const intro = document.createElement('p');
            intro.className = 'home3d-service-intro';
            // Move the existing opening paragraph, rather than cloning or
            // shortening its words. Keep every remaining node in the disclosure.
            for (const node of paragraphNodes) {
                if (node.nodeName === 'BR') break;
                intro.appendChild(node);
            }
            const details = document.createElement('details');
            details.className = 'home3d-service-details';
            const summary = document.createElement('summary');
            summary.textContent = 'Full description';
            details.append(summary, description);
            card.insertBefore(intro, link);
            card.insertBefore(details, link);
            solidServiceArtwork(art);
            ctx.on(details, 'toggle', () => card.classList.toggle('home3d-service-expanded', details.open));
            ctx.cleanups.push(() => {
                card.classList.remove('home3d-service-expanded');
                description.replaceChildren(...paragraphNodes);
                card.replaceChildren(...originalNodes);
            });
        });
        serviceDepthMotion(section, cards, ctx);
        settleSectionAnchor(section, '#services-heading', ctx);
        return () => ctx.destroy();
    }

    function settleSectionAnchor(section, hash, ctx) {
        if (location.hash === hash) {
            // Earlier lazy sections can grow while this deep link loads.
            // Follow those initial layout changes, then release the viewport.
            const guard = new AbortController();
            let pending = 0, closed = false;
            const align = () => {
                pending = 0;
                if (closed || ctx.closed) return;
                const header = document.getElementById('site-header');
                const inset = header ? header.getBoundingClientRect().bottom : 100;
                const target = section.getBoundingClientRect().top + scrollY - inset;
                if (Math.abs(scrollY - target) > 2) window.scrollTo({ top: target, behavior: 'instant' });
            };
            const observer = new ResizeObserver(() => {
                if (!closed && !pending) pending = requestAnimationFrame(align);
            });
            observer.observe(main);
            const stop = () => {
                closed = true;
                guard.abort();
                observer.disconnect();
                cancelAnimationFrame(pending);
                clearTimeout(timer);
            };
            const timer = setTimeout(stop, 1500);
            for (const event of ['wheel', 'pointerdown', 'keydown', 'touchmove'])
                window.addEventListener(event, stop, { passive: true, once: true, signal: guard.signal });
            pending = requestAnimationFrame(align);
            ctx.cleanups.push(stop);
        }
    }

    function solidServiceArtwork(art) {
        art.setAttribute('inert', '');
        const model = art.querySelector('.art-model');
        const orbit = document.createElement('div');
        orbit.className = 'home3d-service-orbit';
        model.before(orbit);
        orbit.appendChild(model);
        const objects = [...model.querySelectorAll(':scope > .art-phone,:scope > .art-window,' +
            ':scope > .art-widget,:scope > .art-core,:scope > .art-node,:scope > .art-server,' +
            ':scope > .art-module,:scope > .art-envelope')].map(face => {
            const css = getComputedStyle(face);
            return { face, left: css.left, top: css.top, width: css.width,
                height: css.height, radius: css.borderRadius, transform: css.transform };
        });
        objects.forEach((object, index) => {
            const body = document.createElement('div');
            body.className = 'home3d-solid-object';
            Object.assign(body.style, { left: object.left, top: object.top, width: object.width,
                height: object.height, borderRadius: object.radius,
                transform: (object.transform === 'none' ? '' : object.transform) +
                    ' translateZ(' + Math.min(30, index * 18 - 12) + 'px)' });
            if (object.face.matches('.art-phone')) {
                body.style.setProperty('--solid-light', '#F7B801');
                body.style.setProperty('--solid-dark', '#F18701');
            } else if (object.face.matches('.art-core,.art-module')) {
                body.style.setProperty('--solid-light', '#F18701');
                body.style.setProperty('--solid-dark', '#F35B04');
            }
            object.face.before(body);
            body.innerHTML = Array.from({ length: 7 }, (_, layer) =>
                '<span class="home3d-solid-slice" style="--solid-z:' + (-8 + layer * 2.5) +
                'px"></span>').join('') + '<span class="home3d-solid-back"></span>';
            object.face.classList.add('home3d-solid-face');
            body.appendChild(object.face);
        });
    }

    function serviceDepthMotion(section, cards, ctx) {
        let frame = 0;
        const clamp = (n, a, b) => Math.max(a, Math.min(b, n));
        const states = cards.map((card, index) => {
            card.style.setProperty('--service-orbit-delay', (-index * 0.8) + 's');
            return { card, art: card.querySelector('.home3d-service-art'), x: 0, y: 0, side: index % 2 ? -1 : 1 };
        });
        function paint() {
            frame = 0;
            if (ctx.closed) return;
            const origin = section.getBoundingClientRect().top;
            const height = innerHeight;
            const measured = states.map(state => {
                const top = origin + state.card.offsetTop;
                const cardHeight = state.card.offsetHeight;
                const visible = !document.hidden && top < height && top + cardHeight > 0;
                const approach = clamp((height * 0.88 - top) / (height * 0.58), 0, 1);
                const entry = 1 - approach * approach * (3 - 2 * approach);
                const travel = clamp(((height * 0.48 - top) / Math.max(cardHeight, height * 0.55)), -1, 1);
                return { state, visible, entry, travel };
            });
            for (const { state, visible, entry, travel } of measured) {
                state.card.classList.toggle('home3d-service-in-view', visible);
                state.card.style.setProperty('--service-card-x', (entry * 14).toFixed(2) + 'deg');
                state.card.style.setProperty('--service-card-y', (entry * state.side * 22).toFixed(2) + 'deg');
                state.card.style.setProperty('--service-card-z', (-entry * 100).toFixed(2) + 'px');
                state.card.style.setProperty('--service-card-rise', (entry * 38).toFixed(2) + 'px');
                state.art.style.setProperty('--service-view-yaw', (travel * 14 + state.x * 15).toFixed(2) + 'deg');
                state.art.style.setProperty('--service-view-pitch', (travel * 5 - state.y * 8).toFixed(2) + 'deg');
            }
        }
        function wake() {
            if (!frame && !ctx.closed) frame = requestAnimationFrame(paint);
        }
        states.forEach(state => {
            const engage = e => {
                if (e.target.closest('a,button,summary')) state.card.classList.add('home3d-service-engaged');
            };
            ctx.on(state.card, 'pointerover', engage);
            ctx.on(state.card, 'pointerdown', engage);
            ctx.on(state.card, 'focusin', engage);
            ctx.on(state.card, 'pointermove', e => {
                if (!pointer.matches || e.pointerType === 'touch') return;
                const rect = state.card.getBoundingClientRect();
                const reading = e.target.closest('a,button,details');
                state.x = reading ? 0 : clamp((e.clientX - rect.left) / rect.width * 2 - 1, -1, 1);
                state.y = reading ? 0 : clamp((e.clientY - rect.top) / rect.height * 2 - 1, -1, 1);
                wake();
            });
            ctx.on(state.card, 'pointerleave', () => {
                state.x = state.y = 0;
                state.card.classList.remove('home3d-service-engaged');
                wake();
            });
        });
        ctx.on(window, 'scroll', wake, { passive: true });
        ctx.on(window, 'resize', wake, { passive: true });
        ctx.on(document, 'visibilitychange', wake);
        const size = new ResizeObserver(wake);
        size.observe(section);
        ctx.cleanups.push(() => {
            cancelAnimationFrame(frame);
            size.disconnect();
            cards.forEach(card => card.classList.remove('home3d-service-in-view', 'home3d-service-engaged'));
        });
        paint();
    }

    function enhanceTestimonials(grid) {
        const ctx = restContext();
        const cards = [...grid.querySelectorAll('.testimonial-card')];
        ctx.mark(grid, 'home3d-quotes');
        ctx.mark(grid.closest('.testimonials-section'), 'home3d-ratings');
        cards.forEach(card => ctx.store(card, ['style', 'aria-hidden', 'inert']));
        const starPoints = [[50,0],[62,34],[98,36],[70,59],[79,96],[50,75],[21,96],[30,59],[2,36],[38,34]];
        const starPolygon = starPoints.map(p => p.join(',')).join(' ');
        const starFace = '<svg viewBox="0 0 100 100" focusable="false" aria-hidden="true"><polygon points="' + starPolygon + '"/></svg>';
        const starEdges = starPoints.map((point, i) => {
            const next = starPoints[(i + 1) % starPoints.length];
            const x = point[0] * .74, y = point[1] * .74;
            const dx = (next[0] - point[0]) * .74, dy = (next[1] - point[1]) * .74;
            const length = Math.hypot(dx, dy).toFixed(3);
            const angle = (Math.atan2(dy, dx) * 180 / Math.PI).toFixed(3);
            return '<span class="home3d-star-edge" style="width:' + length +
                'px;background:var(--tc-' + (i % 2 ? 'orange' : 'tangerine') +
                ');transform:translate3d(' + x.toFixed(3) + 'px,' + y.toFixed(3) +
                'px,-5px) rotateZ(' + angle + 'deg) rotateX(90deg)"></span>';
        }).join('');
        cards.forEach((card, index) => {
            const star = document.createElement('div');
            star.className = 'home3d-rating-scene';
            star.setAttribute('aria-hidden', 'true');
            star.setAttribute('inert', '');
            star.innerHTML = '<span class="home3d-rating-shadow"></span><span class="home3d-rating-star">' +
                '<span class="home3d-star-face home3d-star-back">' + starFace + '</span>' +
                starEdges + '<span class="home3d-star-face home3d-star-front">' + starFace + '</span></span>';
            star.style.setProperty('--rating-delay', (-index * 1.8) + 's');
            card.prepend(star);
            const footer = card.querySelector('footer');
            const originalNodes = [...footer.childNodes];
            const author = document.createElement('span');
            author.className = 'home3d-rating-author';
            author.append(...originalNodes);
            const initials = document.createElement('span');
            initials.className = 'home3d-rating-initials';
            initials.setAttribute('aria-hidden', 'true');
            initials.textContent = author.querySelector('strong').textContent.trim().split(/\s+/).slice(0, 2).map(word => word[0]).join('');
            footer.append(initials, author);
            ctx.cleanups.push(() => { star.remove(); footer.replaceChildren(...originalNodes); });
        });
        const visible = new IntersectionObserver(entries => {
            grid.classList.toggle('home3d-ratings-visible', entries[0].isIntersecting);
        });
        visible.observe(grid);
        settleSectionAnchor(grid.closest('.testimonials-section'), '#testimonials-heading', ctx);
        ctx.cleanups.push(() => { visible.disconnect(); grid.classList.remove('home3d-ratings-visible'); });
        if (!phone.matches) {
            const middle = Math.floor(cards.length / 2);
            cards.forEach((card, i) => {
                const side = Math.sign(i - middle);
                const base = side ? 'translate3d(' + (side * 2) +
                    'px,12px,-22px) rotateY(' + (-side * 8) + 'deg) rotateZ(' + (side * 1.5) + 'deg)' :
                    'translateZ(34px)';
                card.style.transform = base;
                tilt(card, ctx.on, ctx.cleanups, 6, 14, base);
            });
            return () => ctx.destroy();
        }

        ctx.store(grid, ['style', 'role', 'aria-roledescription', 'aria-labelledby', 'tabindex']);
        ctx.mark(grid, 'home3d-quote-stack');
        grid.setAttribute('role', 'group');
        grid.setAttribute('aria-roledescription', 'carousel');
        grid.setAttribute('aria-labelledby', 'testimonials-heading');
        grid.tabIndex = 0;
        const controls = document.createElement('div');
        controls.className = 'home3d-quote-controls';
        const button = (label, glyph, name) => {
            const el = document.createElement('button');
            el.type = 'button'; el.className = name + ' focus-ring';
            el.setAttribute('aria-label', label); el.textContent = glyph;
            return el;
        };
        const prev = button('Previous testimonial', '‹', 'home3d-quote-prev');
        const next = button('Next testimonial', '›', 'home3d-quote-next');
        const status = document.createElement('span');
        status.className = 'home3d-quote-status';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.setAttribute('aria-atomic', 'true');
        controls.append(prev, status, next);
        grid.appendChild(controls);
        ctx.cleanups.push(() => controls.remove());
        let selected = 0, drag = null;
        const paint = () => {
            cards.forEach((card, i) => {
                const depth = (i - selected + cards.length) % cards.length;
                const x = depth ? (depth % 2 ? 8 : -8) : 0;
                card.style.transform = 'translate3d(' + x + 'px,' + (depth * 14) + 'px,' +
                    (24 - depth * 24) + 'px) scale(' + (1 - depth * 0.04) +
                    ') rotateZ(' + (depth ? (depth % 2 ? 1.5 : -1.5) : 0) + 'deg)';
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
        const measure = () => {
            if (ctx.closed) return;
            const height = Math.max(...cards.map(card => card.offsetHeight)) + 104;
            if (grid.style.height !== height + 'px') grid.style.height = height + 'px';
        };
        paint(); measure();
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
            if (e.target.closest('button') || (e.pointerType === 'mouse' && e.button !== 0)) return;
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
                'px,0,24px) rotateZ(' + (dx / grid.clientWidth * 6).toFixed(2) + 'deg)';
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
        const size = new ResizeObserver(measure);
        size.observe(grid);
        ctx.cleanups.push(() => {
            size.disconnect();
            if (drag && grid.hasPointerCapture(drag.id)) grid.releasePointerCapture(drag.id);
            grid.classList.remove('home3d-quote-dragging');
        });
        return () => ctx.destroy();
    }

    function startAgain() {
        const replacement = document.createElement('script');
        replacement.src = '/scripts/home3d.js?v=20261205-performance-1';
        replacement.async = true;
        document.body.appendChild(replacement);
    }
})();
