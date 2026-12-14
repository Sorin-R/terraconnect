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
    // All current layouts and models arrive in the initial response.
    // Only motion waits until load; there is no late stylesheet swap.
    (document.fonts ? document.fonts.ready : Promise.resolve()).then(ready);
    function ready() {
        if (disabled()) { return; }
        // Establish the page backdrop/layout before the first gesture.
        start();
    }

    function start() {
        if (disabled()) { return; }
        if (phone.matches) { startMobile(); return; }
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
        if (image === 'none' || veil === 'transparent') { return; }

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
        if (sprites.some(sprite => !sprite)) { return; }

        function surface(withPhoto = true) {
            const layer = document.createElement('div');
            layer.className = 'home3d-surface';
            layer.setAttribute('aria-hidden', 'true');
            layer.setAttribute('inert', '');
            // Mobile uses the same CSS photo plane from the first paint.
            // The canvas adds lights without replacing that background.
            const photo = withPhoto ? document.createElement('div') : null;
            if (photo) {
                photo.className = 'home3d-photo';
                photo.style.backgroundImage = image;
                photos.push(photo);
                layer.appendChild(photo);
            }
            const canvas = document.createElement('canvas');
            canvas.className = 'home3d-specks';
            canvas.dataset.count = String(specks.length);
            fields.push({ canvas, context: canvas.getContext('2d', { alpha: true }) });
            layer.appendChild(canvas);
            return layer;
        }
        const background = surface();
        nodes.push(background);
        document.body.prepend(background);
        if (!phone.matches) {
            for (const panel of [catalog, catalog.querySelector('.holl')]) {
                if (!panel) continue;
                const window = document.createElement('div');
                window.className = 'home3d-window';
                window.setAttribute('aria-hidden', 'true');
                window.setAttribute('inert', '');
                window.appendChild(surface(false));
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
        cleanupHero = enhanceHero(document.querySelector('.hero'));
        cleanupUI = scheduleHomeUI();
        cleanupRest = scheduleRestUI();
        resume();
    }

    function startMobile() {
        const ctx = restContext();
        ctx.mark(root, 'has-3d');
        ctx.cleanups.push(enhanceHero(document.querySelector('.hero')));
        ctx.cleanups.push(scheduleHomeUI());
        ctx.cleanups.push(scheduleRestUI());
        ctx.on(phone, 'change', () => { ctx.destroy(); if (!disabled()) startAgain(); });
        ctx.on(motion, 'change', () => { if (disabled()) ctx.destroy(); });
        if (connection) ctx.on(connection, 'change', () => { if (disabled()) ctx.destroy(); });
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
                    vec2 direction=vec2(cos(a),sin(a));
                    float curl=fbm(samplePoint*10.+vec2(flow*5.,-t*1.8)+direction*1.6);
                    float radius=ringRadius;
                    float d=abs(r-radius);
                    float rim=exp(-d*760.)*(.65+.35*noise(direction*14.+vec2(-t*5.,t)));
                    float halo=exp(-d*60.);
                    float cloud=pow(max(0.,curl*1.6-.3),2.)*exp(-pow((r-(radius-.027))/.14,2.));
                    float wisps=pow(max(0.,flow-curl*.65),2.)*exp(-d*8.);
                    // Even smoke bank all the way round, broken into drifting
                    // clumps so it looks chaotic rather than uniform.
                    float clump=noise(direction*3.+vec2(t*.6,-t*.4))*.9
                        +noise(direction*7.-vec2(t*.9,t*.3))*.6;
                    float bank=(.08+.8*pow(max(0.,flow*1.6-curl*.35-.2),2.))
                        *exp(-pow((r-radius)/.15,2.));
                    cloud+=bank*(.35+clump*.85);
                    wisps*=1.+clump*.45;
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
        const presentation = document.createElement('div');
        presentation.className = 'home3d-hero-presentation';
        presentation.appendChild(content);
        hero.appendChild(presentation);
        ctx.cleanups.push(() => hero.replaceChildren(...originalHero));
        hero.prepend(canvas);
        // Keep the rim independent of the slower smoke shader on every screen.
        // Its actual SVG radius changes, so it always remains a true circle.
        let ringSvg = null, ringCircle = null, ringBand = null, ringOrigin = null, bandMorph = null;
        let puffSvg = null, puffOrigin = null, puffScale = null;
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
            presentation.prepend(ringSvg);
            // Smoke puffs drifting around the ring, drawn in front of it, so
            // the ring dips in and out of the smog. Unit radius 100, scaled.
            puffSvg = document.createElementNS(ns, 'svg');
            puffSvg.classList.add('home3d-hero-ring-smoke');
            puffSvg.setAttribute('aria-hidden', 'true');
            puffSvg.setAttribute('focusable', 'false');
            let puffs = '<defs><radialGradient id="home3d-puff"><stop offset="0" class="home3d-puff-core"/>' +
                '<stop offset=".45" class="home3d-puff-mid"/><stop offset="1" class="home3d-puff-edge"/></radialGradient></defs>';
            puffs += '<g class="home3d-puff-origin"><g class="home3d-puff-scale">';
            const puffSeeds = [[0, 61, 1, 11], [52, 83, -1, 14], [118, 70, 1, 9], [170, 97, -1, 16],
                [221, 66, 1, 12], [268, 88, -1, 10], [318, 74, 1, 15]];
            puffSeeds.forEach(([start, dur, dir, fade], i) => {
                const end = start + dir * 360, d = (i * 2.3).toFixed(1);
                puffs += '<g transform="rotate(' + start + ')"><animateTransform attributeName="transform" type="rotate" from="' +
                    start + '" to="' + end + '" dur="' + dur + 's" repeatCount="indefinite"/>' +
                    '<g opacity="0"><animate attributeName="opacity" values="0;.95;.35;.85;0" dur="' + fade +
                    's" begin="-' + d + 's" repeatCount="indefinite"/>' +
                    '<ellipse cx="100" cy="0" rx="' + (24 + i % 3 * 5) + '" ry="' + (12 + i % 2 * 4) + '" fill="url(#home3d-puff)"/>' +
                    '<ellipse cx="' + (90 + i % 3 * 3) + '" cy="' + (i % 2 ? 6 : -6) + '" rx="16" ry="10" fill="url(#home3d-puff)"/>' +
                    '<ellipse cx="' + (110 - i % 2 * 4) + '" cy="' + (i % 2 ? -5 : 5) + '" rx="14" ry="10" fill="url(#home3d-puff)"/>' +
                    '</g></g>';
            });
            puffSvg.innerHTML = puffs + '</g></g>';
            puffOrigin = puffSvg.querySelector('.home3d-puff-origin');
            puffScale = puffSvg.querySelector('.home3d-puff-scale');
            ringSvg.after(puffSvg);
        }
        const syncPuffs = (cx, cy, radius) => {
            if (!puffSvg) return;
            if (cx != null) {
                puffSvg.setAttribute('viewBox', ringSvg.getAttribute('viewBox'));
                puffOrigin.setAttribute('transform', 'translate(' + cx + ' ' + cy + ')');
            }
            if (radius != null) puffScale.setAttribute('transform', 'scale(' + (radius / 100).toFixed(4) + ')');
        };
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
        let wantedWidth = 1, wantedHeight = 1, cssWidth = 0, canvasHeight = 980, ringSize = 980, scale = 1;
        let layoutDirty = true, lastPointer = null, lastWake = -100, lastViewportHeight = 0;
        let headerInset = 0, ringCenter = 400, sceneHeight = 800, contentHeight = 800, radius = .397, lastTitleSize = -1, titleFactor = .064, bodySize = 18;
        let geometryTime = 0, baseRingCenter = 400;
        const updateGeometry = (now = performance.now(), immediate = false) => {
            if (ctx.closed) return;
            // A short, time-based catch-up absorbs uneven touch-scroll events.
            // The circle, text and shader share this one interpolated radius.
            const travel = Math.max(0, scrollY) / 420;
            const target = .16 + .237 * Math.exp(-travel * travel);
            if (!phone.matches || immediate) radius = target;
            else {
                const dt = Math.min(.1, Math.max(0, (now - (geometryTime || now - 16.67)) / 1000));
                radius += (target - radius) * (1 - Math.exp(-12 * dt));
                if (Math.abs(target - radius) < .00002) radius = target;
            }
            geometryTime = now;
            const diameter = ringSize * radius * 2;
            const titleSize = diameter * titleFactor;
            if (Math.abs(titleSize - lastTitleSize) <= .0001) return;
            const ratio = radius / .397;
            if (phone.matches) {
                const buttonHeight = (14 * 1.25 + (cssWidth <= 360 ? 6 : 7) * 2 + 4);
                ringCenter = (contentHeight + 96 - (24 + buttonHeight) * ratio) / 2;
                hero.style.setProperty('--hero-content-scale', ratio.toFixed(6));
                hero.style.setProperty('--hero-center-shift', (ringCenter - baseRingCenter).toFixed(3) + 'px');
                layoutDirty = true;
            }
            if (ringCircle && !phone.matches) {
                ringCircle.setAttribute('r', (diameter / 2).toFixed(3));
                paintFireBand(diameter / 2);
                syncPuffs(null, null, diameter / 2);
            }
            if (!phone.matches) {
                hero.style.setProperty('--hero-title-size', titleSize.toFixed(2) + 'px');
                hero.style.setProperty('--hero-title-width', (diameter * .8).toFixed(2) + 'px');
                hero.style.setProperty('--hero-body-size', (bodySize * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-group-gap', (24 * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-button-size', (18 * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-button-width', (180 * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-button-pad-y', (12 * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-button-pad-x', (20 * ratio).toFixed(2) + 'px');
                hero.style.setProperty('--hero-button-gap', (18 * ratio).toFixed(2) + 'px');
            }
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
            contentHeight = phone.matches ? parseFloat(root.style.getPropertyValue('--tc-hero-content-height')) || sceneHeight : sceneHeight;
            const availableHeight = Math.max(1, contentHeight - 96);
            ringCenter = (contentHeight + 96) / 2;
            hero.style.setProperty('--hero-scene-height', contentHeight + 'px');
            const cssHeight = Math.max(980, hero.clientHeight + headerInset);
            canvasHeight = cssHeight;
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
                syncPuffs(cssWidth / 2, ringCenter, null);
            }
            bodySize = phone.matches ? Math.min(16, Math.max(1, availableHeight - 32) * .04) :
                Math.min(18, Math.max(1, availableHeight - 32) * 18 / 778.12);
            titleFactor = phone.matches ? (cssWidth <= 360 ? .057 : .06) : .064;
            if (phone.matches) {
                const buttonHeight = 14 * 1.25 + (cssWidth <= 360 ? 6 : 7) * 2 + 4;
                baseRingCenter = (contentHeight + 96 - 24 - buttonHeight) / 2;
                ringCircle.setAttribute('r', initialDiameter / 2);
                ringCircle.setAttribute('cy', baseRingCenter);
                ringOrigin.setAttribute('transform', 'translate(' + cssWidth / 2 + ' ' + baseRingCenter + ')');
                syncPuffs(cssWidth / 2, baseRingCenter, initialDiameter / 2);
                hero.style.setProperty('--hero-ring-center', baseRingCenter + 'px');
                hero.style.setProperty('--hero-title-size', (initialDiameter * titleFactor).toFixed(2) + 'px');
                hero.style.setProperty('--hero-title-width', (initialDiameter * .8).toFixed(2) + 'px');
                hero.style.setProperty('--hero-body-size', bodySize + 'px');
            } else {
                hero.style.setProperty('--hero-ring-center', ringCenter + 'px');
                hero.style.setProperty('--hero-title-size', (ringSize * radius * 2 * titleFactor).toFixed(2) + 'px');
                hero.style.setProperty('--hero-title-width', (ringSize * radius * 1.6).toFixed(2) + 'px');
            }
            hero.style.setProperty('--hero-base-diameter', initialDiameter + 'px');
            if (phone.matches) paintFireBand(initialDiameter / 2);
            lastTitleSize = -1;
            updateGeometry(performance.now(), true);
            layoutDirty = true;
        };
        const draw = now => {
            frame = 0;
            if (ctx.closed || !visible || document.hidden) return;
            frame = requestAnimationFrame(draw);
            // Main-thread WebGL fallback must leave time for touch/typography.
            // Worker smoke retains the existing resolution; only soft smoke
            // sampling changes here, never the photo or the SVG circle.
            const limit = phone.matches ? (canvas.dataset.smokeRenderer === 'main' ? 160 : 320) : 980;
            const nextScale = Math.min(1, limit / cssWidth);
            if (Math.abs(scale - nextScale) > .00001) {
                scale = nextScale;
                wantedWidth = Math.max(1, Math.round(cssWidth * scale));
                wantedHeight = Math.max(1, Math.round(canvasHeight * scale));
                layoutDirty = true;
            }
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
        ctx.on(window, 'scroll', () => {
            if (!phone.matches) updateGeometry();
        }, { passive: true });
        ctx.on(document, 'visibilitychange', wake);
        ctx.on(window, 'pagehide', () => { visible = false; wake(); });
        ctx.on(window, 'pageshow', () => { visible = hero.getBoundingClientRect().bottom > 0; wake(); });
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
            if (puffSvg) puffSvg.remove();
            renderer.destroy();
        });
        measure();
        return () => ctx.destroy();
    }

    // Layout is server-rendered. Allocate decorative process motion only nearby.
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

    /* Process particles and pointer tilt. Layout and navigation already exist. */
    function enhanceHomeUI() {
        const section = document.querySelector('.progress-section');
        if (!section) return () => {};
        const events = new AbortController();
        const cleanups = [];
        const animations = [];
        const on = (el, type, fn, options = {}) =>
            el.addEventListener(type, fn, { ...options, signal: events.signal });
        root.classList.add('has-home3d-ui');

        const scene = section.querySelector(phone.matches ? '.mobile-align-blocks' : '.align-blocks');
        const tiles = [...scene.querySelectorAll(phone.matches
            ? '.left-block-row,.midle-block-row,.right-block-row'
            : '.top-block-row,.lower-block-row')]
            .sort((a, b) => Number(a.querySelector('h3').textContent) - Number(b.querySelector('h3').textContent));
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
                    { transform: 'translateY(28px)' },
                    { transform: 'none' },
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
            ctx.store(tile);
            return {tile,brushes:[],data:new Float32Array(24)};
        });
        ctx.mark(section,'home3d-particle-process');section.prepend(canvas);
        gl.enable(gl.BLEND);gl.blendFunc(gl.ONE,gl.ONE);
        const uniforms=Object.fromEntries(['resolution','origin','tileSize','time','pixelScale','brushes']
            .map(name=>[name,gl.getUniformLocation(program,name==='brushes'?'brushes[0]':name)]));
        let frame=0,last=0,visible=false,width=1,height=1,scale=1,dirty=true;
        const reset=state=>{
            state.brushes.length=0;
            state.tile.style.removeProperty('--home3d-diamond-mask');
            state.tile.style.removeProperty('--home3d-diamond-copy-mask');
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
                const faceMasks=[],copyMasks=[];
                const centerX=state.tile.offsetWidth/2,centerY=state.tile.offsetHeight/2;
                state.brushes.forEach((brush,index)=>{
                    const elapsed=Math.max(0,(now-brush.start)/1000);
                    const amount=Math.min(1,(1-Math.exp(-elapsed*40))*Math.exp(-elapsed*5.5)*1.5);
                    state.data.set([brush.x,brush.y,brush.radius,amount],index*4);
                    const alpha=(1-amount).toFixed(4);
                    const mask=(x,y)=>'radial-gradient(circle '+brush.radius.toFixed(2)+'px at '+
                        (x+centerX).toFixed(2)+'px '+(y+centerY).toFixed(2)+'px,rgba(0,0,0,'+alpha+
                        ') 0%,rgba(0,0,0,'+alpha+') 55%,#000 100%)';
                    faceMasks.push(mask(brush.x,brush.y));
                    copyMasks.push(mask((brush.x-brush.y)*Math.SQRT1_2,(brush.x+brush.y)*Math.SQRT1_2));
                });
                state.tile.style.setProperty('--home3d-diamond-mask',faceMasks.join(','));
                state.tile.style.setProperty('--home3d-diamond-copy-mask',copyMasks.join(','));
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
        measure();
        return()=>ctx.destroy();
    }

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

    // Start decorative motion independently when each rendered section is nearby.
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

    // The layout and SVG cards already exist in the server response. Only
    // visibility-controlled animation is attached here; no legacy swap occurs.
    function enhanceTechnologies(section) {
        const ctx = restContext();
        if (!section) return () => {};
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(entries => {
                if (!ctx.closed) section.classList.toggle('home3d-in-view', entries[0].isIntersecting);
            });
            observer.observe(section);
            ctx.cleanups.push(() => observer.disconnect());
        }
        ctx.cleanups.push(() => section.classList.remove('home3d-in-view'));
        return () => ctx.destroy();
    }

    function enhanceServices(section) {
        const ctx = restContext();
        const cards = [...section.querySelectorAll('.service-block')];
        ctx.mark(section, 'home3d-services');
        const artworks = [];
        cards.forEach(card => {
            ctx.store(card);
            artworks.push(card.querySelector('.home3d-service-art'));
            const details = card.querySelector('.home3d-service-details');
            ctx.on(details, 'toggle', () => card.classList.toggle('home3d-service-expanded', details.open));
            ctx.cleanups.push(() => card.classList.remove('home3d-service-expanded'));
        });
        let depthReady = false;
        const prepareDepth = () => {
            if (ctx.closed || depthReady) return;
            depthReady = true;
            solidServiceArtworks(artworks);
            serviceDepthMotion(section, cards, ctx);
        };
        // Layout is prepared immediately. Absolute-positioned depth slices can
        // wait until nearby without changing the card/section dimensions.
        if (phone.matches && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver(entries => {
                if (entries.some(entry => entry.isIntersecting)) {
                    observer.disconnect();
                    prepareDepth();
                }
            }, { rootMargin: '700px 0px' });
            observer.observe(section);
            ctx.cleanups.push(() => observer.disconnect());
        } else prepareDepth();

        return () => ctx.destroy();
    }

    function solidServiceArtworks(arts) {
        // Write all structures, read all face geometry, then write extrusions.
        // Interleaving these phases for each card forces repeated page layouts.
        const models = arts.map(art => {
            art.setAttribute('inert', '');
            const model = art.querySelector('.art-model');
            const orbit = document.createElement('div');
            orbit.className = 'home3d-service-orbit';
            model.before(orbit);
            orbit.appendChild(model);
            return model;
        });
        const objects = models.flatMap(model =>
            [...model.querySelectorAll(':scope > .art-phone,:scope > .art-window,' +
                ':scope > .art-widget,:scope > .art-core,:scope > .art-node,:scope > .art-server,' +
                ':scope > .art-module,:scope > .art-envelope')].map((face, index) => {
                const css = getComputedStyle(face);
                return { face, index, left: css.left, top: css.top, width: css.width,
                    height: css.height, radius: css.borderRadius, transform: css.transform };
            }));
        objects.forEach(object => {
            const index = object.index;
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
        const visible = new IntersectionObserver(entries => {
            grid.classList.toggle('home3d-ratings-visible', entries[0].isIntersecting);
        });
        visible.observe(grid);
        ctx.cleanups.push(() => { visible.disconnect(); grid.classList.remove('home3d-ratings-visible'); });
        if (!phone.matches) {
            const middle = Math.floor(cards.length / 2);
            cards.forEach((card, i) => {
                const side = Math.sign(i - middle);
                const base = side ? 'translate3d(' + (side * 2) + 'px,12px,0) rotateY(' + (-side * 8) + 'deg) rotateZ(' + (side * 1.5) + 'deg)' : 'translateY(-10px)';
                tilt(card, ctx.on, ctx.cleanups, 6, 0, base);
            });
            ctx.cleanups.push(() => { if (!phone.matches) cards.forEach(card => card.style.removeProperty('transform')); });
        }
        return () => ctx.destroy();
    }

    function startAgain() {
        const replacement = document.createElement('script');
        replacement.src = document.querySelector('script[src*="/scripts/home3d.min.js"]').src;
        replacement.async = true;
        document.body.appendChild(replacement);
    }
})();
