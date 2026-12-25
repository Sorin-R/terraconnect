(function () {
    'use strict';

    const root = document.documentElement;
    const button = document.querySelector('.tc-theme-toggle');
    const themeColor = document.querySelector('meta[name="theme-color"]');
    const defaultColor = themeColor?.content;
    const key = 'tc-theme';
    const setIcon = createPixelIcon(button);
    let coverFrame = 0;
    let coverProgress = null;

    function updateLightCover() {
        coverFrame = 0;
        if (root.dataset.theme !== 'light') return;
        const progress = Math.round(1000 * Math.max(0, Math.min(1, scrollY / 520))) / 1000;
        if (progress === coverProgress) return;
        coverProgress = progress;
        /* Paint <main>'s background directly. A variable on <body> changed every
           frame restyles every element on the page and makes scrolling stutter. */
        const main = document.querySelector('main');
        if (main) main.style.setProperty('background', 'rgb(245 243 250 / ' + ((main.querySelector('#catalog') ? 0.25 : 0.75) * progress).toFixed(4) + ')', 'important');
    }

    function scheduleLightCover() {
        if (coverFrame || root.dataset.theme !== 'light') return;
        coverFrame = requestAnimationFrame(updateLightCover);
    }

    function applyTheme(light, animate = false) {
        const changed = light !== (root.dataset.theme === 'light');
        if (light) root.dataset.theme = 'light';
        else delete root.dataset.theme;

        if (themeColor) themeColor.content = light ? '#f5f3fa' : defaultColor;
        if (button) {
            const label = light ? 'Switch to dark mode' : 'Switch to light mode';
            button.setAttribute('aria-label', label);
            button.title = label;
        }
        setIcon(light, animate);
        if (light) scheduleLightCover();
        else if (coverProgress !== null) {
            const main = document.querySelector('main');
            if (main) main.style.removeProperty('background');
            coverProgress = null;
        }
        if (changed) window.dispatchEvent(new Event('tc:themechange'));
    }

    function readPreference() {
        try {
            applyTheme(localStorage.getItem(key) === 'light');
        } catch (_) {
            applyTheme(root.dataset.theme === 'light');
        }
    }

    readPreference();
    if (button) {
        button.hidden = false;
        button.addEventListener('click', function () {
            const light = root.dataset.theme !== 'light';
            applyTheme(light, true);
            try {
                localStorage.setItem(key, light ? 'light' : 'dark');
            } catch (_) { /* The current page can still be switched. */ }
        });
    }

    window.addEventListener('storage', function (event) {
        if (event.key === key || event.key === null) readPreference();
    });
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) readPreference();
        else scheduleLightCover();
    });
    window.addEventListener('scroll', scheduleLightCover, { passive: true });

    function createPixelIcon(control) {
        const canvas = control?.querySelector('.tc-theme-pixels');
        const context = canvas?.getContext('2d');
        if (!context) return () => {};

        // Both glyphs share the same 13-by-13 pixel grid.
        const moon = [
            '..........#..',
            '....#....###.',
            '..###.....#..',
            '.###.........',
            '.###.........',
            '.###........#',
            '#####........',
            '#####........',
            '.#####.......',
            '.##########..',
            '..########...',
            '...######....',
            '.............'
        ];
        const sun = [
            '......#......',
            '..#...#...#..',
            '...#.....#...',
            '.....###.....',
            '....#####....',
            '...#######...',
            '##.#######.##',
            '...#######...',
            '....#####....',
            '.....###.....',
            '...#.....#...',
            '..#...#...#..',
            '......#......'
        ];
        const readPixels = rows => rows.flatMap((row, y) =>
            Array.from(row, (dot, x) => dot === '#' ? { x, y, alpha: 1 } : null).filter(Boolean));
        const remaining = readPixels(sun);
        const centre = { x: 6, y: 6, alpha: 0 };
        const pixels = readPixels(moon).map(from => {
            let nearest = -1;
            let closest = Infinity;
            for (const [index, point] of remaining.entries()) {
                const distance = (point.x - from.x) ** 2 + (point.y - from.y) ** 2;
                if (distance < closest) { nearest = index; closest = distance; }
            }
            const to = nearest === -1 ? centre : remaining.splice(nearest, 1)[0];
            return { from, to };
        });
        for (const to of remaining) pixels.push({ from: centre, to });

        const motion = matchMedia('(prefers-reduced-motion: reduce)');
        const size = 28;
        const scale = Math.min(devicePixelRatio || 1, 3);
        canvas.width = canvas.height = Math.round(size * scale);
        context.scale(canvas.width / size, canvas.height / size);
        control.dataset.pixelIcon = '';

        const lerp = (from, to, fraction) => from + (to - from) * fraction;
        const ease = fraction => fraction * fraction * (3 - 2 * fraction);
        let position = 0;
        let frame = 0;

        function paint() {
            context.clearRect(0, 0, size, size);
            const step = 1.45;
            const offset = (size - 13 * step) / 2;
            const progress = ease(position);
            control.style.setProperty('--switch-position', progress.toFixed(4));
            const scatter = Math.sin(Math.PI * position) ** 2;
            context.fillStyle = `rgb(${Math.round(lerp(249, 55, progress))}, ${Math.round(lerp(247, 39, progress))}, ${Math.round(lerp(255, 22, progress))})`;
            for (const [index, { from, to }] of pixels.entries()) {
                const angle = index * 2.39996;
                const distance = scatter * (2.4 + (index % 7) * .92);
                const x = lerp(from.x, to.x, progress) * step + offset + Math.cos(angle) * distance;
                const y = lerp(from.y, to.y, progress) * step + offset + Math.sin(angle) * distance;
                context.globalAlpha = lerp(from.alpha, to.alpha, progress) * (1 - scatter * (index % 4) * .16);
                const dot = 1.18 - scatter * (index % 3) * .17;
                context.fillRect(x, y, dot, dot);
            }
            context.globalAlpha = 1;
        }

        return function updateIcon(light, animate) {
            cancelAnimationFrame(frame);
            const target = Number(light);
            const start = position;
            if (!animate || motion.matches || start === target) {
                position = target;
                paint();
                return;
            }

            let started;
            const duration = Math.max(140, 440 * Math.abs(target - start));
            function tick(now) {
                started ??= now;
                const elapsed = motion.matches ? 1 : Math.min((now - started) / duration, 1);
                position = lerp(start, target, elapsed);
                paint();
                if (elapsed < 1) frame = requestAnimationFrame(tick);
            }
            frame = requestAnimationFrame(tick);
        };
    }
})();

/* Click spark: a small glowing dot puffs out wherever the visitor clicks.
   Uses transform and opacity only, so it never slows scrolling. */
(function () {
    'use strict';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    document.addEventListener('pointerdown', function (event) {
        if (motion.matches || (event.button !== 0 && event.pointerType === 'mouse')) return;
        // Elements with their own click animation (homepage process tiles) opt out.
        if (event.target instanceof Element && event.target.closest('.home3d-tile, [data-no-spark]')) return;
        const spark = document.createElement('span');
        spark.className = 'tc-spark';
        spark.setAttribute('aria-hidden', 'true');
        spark.style.setProperty('--x', event.clientX + 'px');
        spark.style.setProperty('--y', event.clientY + 'px');
        document.body.appendChild(spark);
        setTimeout(function () { spark.remove(); }, 650);
    }, { passive: true });
})();
