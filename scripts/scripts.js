/* scripts/scripts.js
   Terra Connect — site interactions (menu, header, hero, reveals, carousel, fullscreen)
   ------------------------------------------------------------------------------ */

(function () {
    const body = document.body;
    const menuToggle = document.getElementById('menuToggle');
    const navMenu = document.getElementById('navMenu');
    const GA_MEASUREMENT_ID = 'G-2REQR762M8';
    const CONSENT_COOKIE_KEY = 'tc_cookie_consent';
    const CONSENT_MAX_AGE_DAYS = 365;
    const CONSENT_ACCEPTED = 'accepted';
    const CONSENT_DECLINED = 'declined';
    const TECH_STACK_INFO = {
        html: {
            title: 'HTML5',
            description:
                'HTML is the structure of every webpage. It defines headings, text, buttons, forms, and content blocks so browsers know what to display.',
        },
        css: {
            title: 'CSS3',
            description:
                'CSS controls design and layout. It handles colors, spacing, typography, animations, and responsive behavior across desktop, tablet, and mobile.',
        },
        javascript: {
            title: 'JavaScript',
            description:
                'JavaScript adds interactivity. It powers dynamic UI behavior like sliders, menus, form validation, and live updates without reloading pages.',
        },
        bootstrap: {
            title: 'Bootstrap',
            description:
                'Bootstrap is a UI framework with prebuilt components and grid utilities. It speeds up development and helps keep pages consistent and responsive.',
        },
        react: {
            title: 'React',
            description:
                'React is a component-based frontend library. It helps build fast, scalable interfaces where reusable blocks update efficiently as data changes.',
        },
        nodejs: {
            title: 'Node.js',
            description:
                'Node.js runs JavaScript on the server. It is used for APIs, backend services, integrations, and realtime features with high performance.',
        },
    };
    const NON_ESSENTIAL_COOKIE_PATTERNS = [
        /^_ga($|_)/i,
        /^_gid$/i,
        /^_gat/i,
        /^AMP_/i,
        /^amplitude_/i,
    ];
    const NON_ESSENTIAL_STORAGE_PATTERNS = [
        /^_ga($|_)/i,
        /^_gid$/i,
        /^_gat/i,
        /amplitude/i,
        /google_analytics/i,
        /ga:/i,
    ];

    window[`ga-disable-${GA_MEASUREMENT_ID}`] = true;

    function cookies() {
        try {
            return document.cookie.split(';').map(value => value.trim());
        } catch {
            return []; // Browser storage is disabled.
        }
    }

    function writeCookie(value) {
        try {
            document.cookie = value;
        } catch {
            // A blocked cookie must not prevent the visitor making a choice.
        }
    }

    function getCandidateDomains() {
        const host = window.location.hostname;
        if (!host) return [];
        const parts = host.split('.').filter(Boolean);
        const domains = new Set([host, `.${host}`]);
        for (let i = 1; i < parts.length - 1; i += 1) {
            const domain = parts.slice(i).join('.');
            domains.add(domain);
            domains.add(`.${domain}`);
        }
        return Array.from(domains);
    }

    function deleteCookieEverywhere(name) {
        const secureFlag = window.location.protocol === 'https:' ? '; Secure' : '';
        const expires = 'Thu, 01 Jan 1970 00:00:00 GMT';
        const domains = [null, ...getCandidateDomains()];
        domains.forEach(domain => {
            const domainPart = domain ? `; Domain=${domain}` : '';
            writeCookie(`${name}=; Expires=${expires}; Max-Age=0; Path=/${domainPart}${secureFlag}`);
            writeCookie(`${name}=; Expires=${expires}; Max-Age=0; Path=/${domainPart}; SameSite=Lax${secureFlag}`);
        });
    }

    function clearNonEssentialClientData() {
        const cookieNames = cookies().map(value => value.split('=')[0]);
        cookieNames.forEach(name => {
            if (NON_ESSENTIAL_COOKIE_PATTERNS.some(pattern => pattern.test(name))) {
                deleteCookieEverywhere(name);
            }
        });

        try {
            const keysToDelete = [];
            for (let i = 0; i < localStorage.length; i += 1) {
                const key = localStorage.key(i);
                if (!key) continue;
                if (
                    key !== CONSENT_COOKIE_KEY &&
                    NON_ESSENTIAL_STORAGE_PATTERNS.some(pattern => pattern.test(key))
                ) {
                    keysToDelete.push(key);
                }
            }
            keysToDelete.forEach(key => localStorage.removeItem(key));
        } catch (_err) {
            // Ignore storage access failures.
        }

        try {
            const keysToDelete = [];
            for (let i = 0; i < sessionStorage.length; i += 1) {
                const key = sessionStorage.key(i);
                if (!key) continue;
                if (NON_ESSENTIAL_STORAGE_PATTERNS.some(pattern => pattern.test(key))) {
                    keysToDelete.push(key);
                }
            }
            keysToDelete.forEach(key => sessionStorage.removeItem(key));
        } catch (_err) {
            // Ignore storage access failures.
        }
    }

    function readStoredConsent() {
        // The cookie expires after a year. A localStorage backup must never
        // silently renew consent after the cookie expires or is removed.
        const prefix = CONSENT_COOKIE_KEY + '=';
        const matches = cookies().filter(value => value.startsWith(prefix));
        if (matches.length !== 1) return null;
        const value = matches[0].slice(prefix.length);
        return value === CONSENT_ACCEPTED || value === CONSENT_DECLINED ? value : null;
    }

    function storeConsent(value) {
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        writeCookie(CONSENT_COOKIE_KEY + '=' + value + '; Max-Age=' +
            CONSENT_MAX_AGE_DAYS * 86400 + '; Path=/; SameSite=Lax' + secure);
        try {
            localStorage.setItem(CONSENT_COOKIE_KEY, value);
        } catch {
            // No cross-tab notification if storage is unavailable.
        }
    }

    function ensureGoogleAnalyticsLoaded() {
        if (window.__tcGaLoaded) return;

        window.dataLayer = window.dataLayer || [];
        if (typeof window.gtag !== 'function') {
            window.gtag = function gtag() {
                window.dataLayer.push(arguments);
            };
        }

        const script = document.createElement('script');
        script.async = true;
        script.src = `https://www.googletagmanager.com/gtag/js?id=${GA_MEASUREMENT_ID}`;
        script.addEventListener('error', () => {
            script.remove();
            window.__tcGaLoaded = false;
        }, { once: true });
        document.head.appendChild(script);

        window.gtag('js', new Date());
        window.gtag('config', GA_MEASUREMENT_ID, {
            page_location: window.location.origin + window.location.pathname,
            anonymize_ip: true,
            allow_google_signals: false,
            allow_ad_personalization_signals: false,
        });

        window.__tcGaLoaded = true;
    }

    function applyAnalyticsConsent(consent) {
        window.__tcAnalyticsAllowed = consent === CONSENT_ACCEPTED;
        if (consent === CONSENT_ACCEPTED) {
            window[`ga-disable-${GA_MEASUREMENT_ID}`] = false;
            try {
                ensureGoogleAnalyticsLoaded();
            } catch {
                // A blocked or unavailable widget cannot prevent page setup.
                window.__tcGaLoaded = false;
            }
            return;
        }
        window[`ga-disable-${GA_MEASUREMENT_ID}`] = true;
        clearNonEssentialClientData();
    }

    function buildCookieBanner() {
        const existing = document.getElementById('cookieConsent');
        if (existing) return existing;

        const banner = document.createElement('div');
        banner.id = 'cookieConsent';
        banner.className = 'cookie-consent';
        banner.setAttribute('role', 'dialog');
        banner.setAttribute('aria-label', 'Cookie consent');
        banner.style.display = 'none';
        banner.innerHTML = `
            <div class="cookie-consent-content">
                <p>We use essential cookies to run this website and optional analytics cookies to improve performance. Click &ldquo;Accept&rdquo; to allow analytics cookies, or &ldquo;Decline&rdquo; to continue with essential cookies only. See our <a href="/cookie-policy/">Cookie Policy</a> for details.</p>
                <div class="cookie-consent-buttons">
                    <button id="cookieAccept" class="btn cookie-btn-accept" type="button">Accept</button>
                    <button id="cookieDecline" class="btn cookie-btn-decline" type="button">Decline</button>
                </div>
            </div>
        `;

        body.appendChild(banner);
        return banner;
    }

    function setBannerVisible(banner, visible) {
        if (!banner) return;
        banner.style.display = visible ? 'flex' : 'none';
    }

    function initCookieConsent() {
        const banner = buildCookieBanner();
        const accept = banner.querySelector('#cookieAccept');
        const decline = banner.querySelector('#cookieDecline');
        const settings = document.querySelector('[data-cookie-settings]');
        let openedBySettings = false;

        function restore() {
            const consent = readStoredConsent();
            applyAnalyticsConsent(consent);
            setBannerVisible(banner, !consent || openedBySettings);
        }

        function choose(value) {
            storeConsent(value);
            applyAnalyticsConsent(value);
            setBannerVisible(banner, false);
            if (openedBySettings) settings.focus({ preventScroll: true });
            openedBySettings = false;
        }

        accept?.addEventListener('click', () => choose(CONSENT_ACCEPTED));
        decline?.addEventListener('click', () => choose(CONSENT_DECLINED));
        settings?.addEventListener('click', event => {
            event.preventDefault();
            openedBySettings = true;
            setBannerVisible(banner, true);
            accept?.focus({ preventScroll: true });
        });
        window.addEventListener('storage', event => {
            if (event.key === CONSENT_COOKIE_KEY || event.key === null) restore();
        });
        window.addEventListener('pageshow', event => { if (event.persisted) restore(); });
        restore();
    }

    function normalizePath(pathname) {
        if (!pathname) return '/';
        let path = pathname.split('?')[0].split('#')[0];
        path = path.replace(/\/index\.(html|php)$/i, '/');
        path = path.replace(/\/{2,}/g, '/');
        if (path !== '/' && path.endsWith('/')) path = path.slice(0, -1);
        return path || '/';
    }

    function hrefToPath(href) {
        try {
            const url = new URL(href, window.location.origin);
            return url.origin === window.location.origin ? normalizePath(url.pathname) : '';
        } catch (_err) {
            return normalizePath(href);
        }
    }

    function fallbackLabelFromPath() {
        const parts = normalizePath(window.location.pathname)
            .split('/')
            .filter(Boolean);
        const last = parts[parts.length - 1] || 'Page';
        let decoded = last;
        try { decoded = decodeURIComponent(last); } catch { /* Keep the literal label. */ }
        return decoded
            .replace(/[-_]+/g, ' ')
            .replace(/\b\w/g, c => c.toUpperCase());
    }

    function buildDynamicMenuLabel() {
        const h1 = document.querySelector('h1');
        const headingText = (h1 ? h1.textContent : '')
            .replace(/\s+/g, ' ')
            .trim();
        if (!headingText) return fallbackLabelFromPath();
        const words = headingText.split(' ');
        if (words.length > 3) return words.slice(0, 3).join(' ');
        return headingText;
    }

    function initTechInfoModal() {
        const techIcons = Array.from(
            document.querySelectorAll('.web-section .web-icon[data-tech]')
        );
        if (!techIcons.length) return;

        let modal = document.getElementById('techInfoModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'techInfoModal';
            modal.className = 'tech-info-modal';
            modal.hidden = true;
            modal.innerHTML = `
                <div class="tech-info-modal__overlay" data-tech-close="true"></div>
                <div class="tech-info-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="techInfoModalTitle">
                    <button type="button" class="tech-info-modal__close" aria-label="Close technology info" data-tech-close="true">&times;</button>
                    <h3 id="techInfoModalTitle" class="tech-info-modal__title"></h3>
                    <p class="tech-info-modal__text" id="techInfoModalText"></p>
                </div>
            `;
            body.appendChild(modal);
        }

        const titleEl = modal.querySelector('#techInfoModalTitle');
        const textEl = modal.querySelector('#techInfoModalText');
        if (!titleEl || !textEl) return;

        let lastFocusedElement = null;

        const closeModal = () => {
            modal.classList.remove('is-open');
            modal.hidden = true;
            if (!navMenu || !navMenu.classList.contains('active')) {
                body.classList.remove('no-scroll');
            }
            if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
                lastFocusedElement.focus();
            }
        };

        const openModal = (techKey, triggerElement) => {
            const info = TECH_STACK_INFO[techKey];
            if (!info) return;
            titleEl.textContent = info.title;
            textEl.textContent = info.description;
            lastFocusedElement = triggerElement || document.activeElement;
            modal.hidden = false;
            modal.classList.add('is-open');
            body.classList.add('no-scroll');
            const closeBtn = modal.querySelector('.tech-info-modal__close');
            if (closeBtn) closeBtn.focus();
        };

        techIcons.forEach(icon => {
            const techKey = (icon.dataset.tech || '').trim().toLowerCase();
            const info = TECH_STACK_INFO[techKey];
            if (!info) return;

            icon.classList.add('is-interactive');
            icon.setAttribute('aria-haspopup', 'dialog');
            const visibleLabel = icon.querySelector('.tech-label')?.textContent.trim() || info.title;
            icon.setAttribute('aria-label', `${visibleLabel} — learn more`);

            icon.addEventListener('click', () => openModal(techKey, icon));
            // Native buttons provide Enter and Space activation through the click event.
        });

        modal.addEventListener('click', event => {
            const target = event.target;
            if (!(target instanceof HTMLElement)) return;
            if (target.matches('[data-tech-close="true"]')) {
                closeModal();
            }
        });

        document.addEventListener('keydown', event => {
            if (!modal.classList.contains('is-open')) return;
            if (event.key === 'Tab') {
                event.preventDefault();
                modal.querySelector('.tech-info-modal__close')?.focus();
            }
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    }

    function syncCurrentPageInHeaderMenu() {
        if (!navMenu) return;
        const list = navMenu.querySelector('ul');
        if (!list) return;

        const currentPath = normalizePath(window.location.pathname);
        const isProcessSection =
            currentPath === '/process' || currentPath.startsWith('/process/');
        const isServicesSection =
            currentPath === '/services' || currentPath.startsWith('/services/');
        const links = Array.from(list.querySelectorAll('a[href]'));
        const linkData = links.map(link => ({
            link,
            path: hrefToPath(link.getAttribute('href')),
        }));

        let matchedLink = null;

        // 1) Exact path match
        matchedLink =
            linkData.find(item => item.path === currentPath)?.link || null;

        // 2) Section fallback for process steps: keep "Our Process" active
        if (!matchedLink && isProcessSection) {
            matchedLink =
                linkData.find(item => item.path.startsWith('/process'))?.link ||
                null;
        }

        // 3) Section fallback for new service detail pages
        if (!matchedLink && isServicesSection) {
            matchedLink =
                linkData.find(item => item.path === '/our-services')?.link ||
                null;
        }

        const matched = Boolean(matchedLink);

        links.forEach(link => {
            const isCurrent = link === matchedLink;
            if (isCurrent) {
                link.classList.add('active-page');
                link.setAttribute('aria-current', 'page');
            } else {
                link.classList.remove('active-page');
                link.removeAttribute('aria-current');
            }
        });

        if (matched || currentPath === '/') return;

        const li = document.createElement('li');
        li.className = 'menu-dynamic-current';

        const link = document.createElement('a');
        link.href = window.location.origin + currentPath + '/';
        link.textContent = buildDynamicMenuLabel();
        link.classList.add('active-page');
        link.setAttribute('aria-current', 'page');

        li.appendChild(link);
        list.appendChild(li);
    }

    syncCurrentPageInHeaderMenu();
    document.addEventListener('DOMContentLoaded', syncCurrentPageInHeaderMenu);
    window.addEventListener('pageshow', syncCurrentPageInHeaderMenu);
    initCookieConsent();
    initTechInfoModal();

    /* =======================
     Header drawer toggle
  ======================= */

    function setMenuToggleIcon(isOpen) {
        if (!menuToggle) return;
        menuToggle.classList.toggle('is-open', isOpen);
    }

    const mobileMenu = window.matchMedia('(max-width: 1024px)');
    const menuBackground = [...document.querySelectorAll('main, .footer-background')];
    const previousInert = new Map();
    let menuScrollY = 0;
    const previousBodyStyle = new Map();

    function openMenu() {
        if (navMenu.classList.contains('active')) return;
        navMenu.inert = false;
        navMenu.removeAttribute('aria-hidden');
        navMenu.classList.add('active');
        menuScrollY = window.scrollY;
        const pageWidth = document.documentElement.clientWidth;
        document.documentElement.style.setProperty('--menu-scrollbar', (window.innerWidth - pageWidth) + 'px');
        for (const name of ['position', 'top', 'width']) previousBodyStyle.set(name, body.style[name]);
        body.style.position = 'fixed';
        body.style.top = -menuScrollY + 'px';
        body.style.width = pageWidth + 'px';
        body.classList.add('no-scroll', 'nav-open');
        menuBackground.forEach(el => { previousInert.set(el, el.inert); el.inert = true; });
        menuToggle.setAttribute('aria-expanded', 'true');
        menuToggle.setAttribute('aria-label', 'Close menu');
        setMenuToggleIcon(true);
        navMenu.querySelector('a')?.focus({ preventScroll: true });
    }

    function closeMenu(restoreFocus = true) {
        if (!navMenu.classList.contains('active')) return;
        navMenu.classList.remove('active');
        body.classList.remove('no-scroll', 'nav-open');
        for (const [name, value] of previousBodyStyle) body.style[name] = value;
        previousBodyStyle.clear();
        document.documentElement.style.removeProperty('--menu-scrollbar');
        window.scrollTo({ top: menuScrollY, behavior: 'instant' });
        menuBackground.forEach(el => { if (previousInert.has(el)) el.inert = previousInert.get(el); });
        previousInert.clear();
        navMenu.inert = true;
        navMenu.setAttribute('aria-hidden', 'true');
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open menu');
        setMenuToggleIcon(false);
        if (restoreFocus) menuToggle.focus({ preventScroll: true });
    }

    function toggleMenu() {
        if (!navMenu) return;
        const isOpen = navMenu.classList.contains('active');
        isOpen ? closeMenu() : openMenu();
    }

    if (menuToggle && navMenu) {
        setMenuToggleIcon(false);
        navMenu.inert = true;
        navMenu.setAttribute('aria-hidden', 'true');
        [...navMenu.querySelectorAll('li')].forEach((el, i) => el.style.setProperty('--menu-order', i));
        mobileMenu.addEventListener('change', () => closeMenu(false));

        navMenu.addEventListener('click', e => {
            if (e.target.closest('a')) closeMenu(false);
            else if (e.target === navMenu) closeMenu();
        });

        menuToggle.addEventListener('click', e => {
            e.stopPropagation();
            toggleMenu();
        });

        // Close when clicking outside the drawer at any screen size
        document.addEventListener('click', e => {
            if (!navMenu.classList.contains('active')) return;
            const clickInsideNav =
                navMenu.contains(e.target) || menuToggle.contains(e.target);
            if (!clickInsideNav) closeMenu();
        });

        // Close on ESC
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && navMenu.classList.contains('active')) {
                closeMenu();
            }
            if (e.key === 'Tab' && navMenu.classList.contains('active')) {
                const targets = [...document.querySelectorAll('#site-header a[href], #site-header button:not([disabled])')]
                    .filter(el => el.getClientRects().length && getComputedStyle(el).visibility !== 'hidden');
                if (!targets.length) return;
                const first = targets[0], last = targets[targets.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus({ preventScroll: true }); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus({ preventScroll: true }); }
            }
        });
    }

    /* =======================
     Header background on scroll
  ======================= */
    const header = document.getElementById('site-header');
    function updateHeader() {
        if (!header) return;
        if (window.scrollY > 0) header.classList.add('scrolled');
        else header.classList.remove('scrolled');
    }
    window.addEventListener('scroll', updateHeader, { passive: true });
    requestAnimationFrame(() => requestAnimationFrame(updateHeader));

    /* =======================
     Hero entrance animations
  ======================= */
    if (!document.documentElement.classList.contains('home3d-boot')) {
        const title = document.querySelector('.hero-h1');
        const description = document.querySelector('.hero-p');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
        requestAnimationFrame(() => {
            title?.classList.add('animate-h1');
            description?.classList.add('animate-p');
        });

        if (!document.querySelector('.hero[data-hero-zoom]')) {
            const targets = [
                { el: document.querySelector('.hero-text h1'), mobile: 35, desktop: 65, min: 25, rate: 0.1 },
                { el: document.querySelector('.hero-text p:not(.pp-kicker)'), mobile: 15, desktop: 25, min: 12, rate: 0.05 },
            ].filter(target => target.el);

            function sizeHero() {
                const y = reducedMotion.matches ? 0 : Math.max(0, window.scrollY);
                for (const { el, mobile, desktop, min, rate } of targets) {
                    const size = mobileMenu.matches ? mobile : Math.max(desktop - y * rate, min);
                    el.style.fontSize = size + 'px';
                }
            }
            function bindHero() {
                window.removeEventListener('scroll', sizeHero);
                if (!mobileMenu.matches && !reducedMotion.matches) {
                    window.addEventListener('scroll', sizeHero, { passive: true });
                }
                sizeHero();
            }
            if (targets.length) {
                mobileMenu.addEventListener('change', bindHero);
                reducedMotion.addEventListener('change', bindHero);
                bindHero();
            }
        }
    }

    /* =======================
     Reveal on scroll (h2 & .service-block & process rows)
     Uses IntersectionObserver for perf
  ======================= */
    const io =
        typeof IntersectionObserver === 'function'
            ? new IntersectionObserver(
                  entries => {
                      entries.forEach(entry => {
                          if (entry.isIntersecting)
                              entry.target.classList.add('visible');
                          else entry.target.classList.remove('visible');
                      });
                  },
                  { root: null, rootMargin: '0px 0px -10% 0px', threshold: 0.1 }
              )
            : null;

    const revealSelectors = [
        'h2',
        '.service-block',
        '.top-block',
        '.lower-block',
    ];
    revealSelectors.forEach(sel => {
        document.querySelectorAll(sel).forEach(el => {
            if (io) io.observe(el);
            else el.classList.add('visible'); // fallback
        });
    });

    /* =======================
     Fullscreen modal
  ======================= */
    const fullscreenContainer = document.getElementById('fullscreenContainer');
    const fullscreenContent = document.getElementById('fullscreenContent');

    function openFullscreen(button) {
        // button is the 🔍 inside a .caroucel-item
        const item = button?.parentElement;
        if (!item || !fullscreenContainer || !fullscreenContent) return;

        const bg = window.getComputedStyle(item).backgroundImage; // url("...")
        fullscreenContent.style.backgroundImage = bg;
        fullscreenContainer.style.display = 'flex';
        fullscreenContainer.setAttribute('aria-hidden', 'false');
        body.style.overflow = 'hidden';
    }

    function closeFullscreen() {
        if (!fullscreenContainer) return;
        fullscreenContainer.style.display = 'none';
        fullscreenContainer.setAttribute('aria-hidden', 'true');
        body.style.overflow = '';
    }

    // Click backdrop to close
    if (fullscreenContainer) {
        fullscreenContainer.addEventListener('click', e => {
            if (e.target === fullscreenContainer) closeFullscreen();
        });
    }

    // ESC to close
    document.addEventListener('keydown', e => {
        if (
            e.key === 'Escape' &&
            fullscreenContainer &&
            fullscreenContainer.style.display === 'flex'
        ) {
            closeFullscreen();
        }
    });

    // Expose for inline onclick handlers
    window.openFullscreen = openFullscreen;
    window.closeFullscreen = closeFullscreen;
})();

/* FAQ Accordion */
const faqItems = document.querySelectorAll('.faq-item');
faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    if (!question) return;
    question.setAttribute('aria-expanded', String(item.classList.contains('active')));

    question.addEventListener('click', () => {
        const isActive = item.classList.contains('active');

        // close others
        faqItems.forEach(other => {
            if (other !== item) {
                other.classList.remove('active');
                other.querySelector('.faq-question')?.setAttribute('aria-expanded', 'false');
            }
        });

        // toggle this one
        if (isActive) {
            item.classList.remove('active');
            question.setAttribute('aria-expanded', 'false');
        } else {
            item.classList.add('active');
            question.setAttribute('aria-expanded', 'true');
        }
    });
});

// Static HTML carries the final values. Optional decoration must not prevent
// the forms below from working on browsers without observer support.
if (typeof IntersectionObserver === 'function' &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const sections = document.querySelectorAll('.about-section');
    const counters = document.querySelectorAll('.benefit-counter');
    if (sections.length || counters.length) {
        const observer = new IntersectionObserver(entries => {
            for (const { target, isIntersecting } of entries) {
                if (!isIntersecting) continue;
                observer.unobserve(target);
                if (target.classList.contains('benefit-counter')) {
                    animateCounter(target);
                } else {
                    target.style.opacity = '1';
                    target.style.transform = 'translateY(0)';
                }
            }
        }, { rootMargin: '0px 0px -50px 0px' });
        sections.forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(section);
        });
        counters.forEach(counter => observer.observe(counter));
    }
}

function animateCounter(counter) {
    const value = Number(counter.dataset.target);
    if (!Number.isSafeInteger(value) || value < 0) return;
    const suffix = counter.dataset.suffix || '';
    const start = performance.now();
    function draw(now) {
        const progress = Math.max(0, Math.min(1, (now - start) / 2000));
        counter.textContent = Math.floor(progress * value) + suffix;
        if (progress < 1 && counter.isConnected) requestAnimationFrame(draw);
    }
    requestAnimationFrame(draw);
}

// Lead tracking. Sends GA4 events only when analytics consent was given
// (gtag is loaded only after the visitor accepts cookies).
function tcTrack(eventName, params) {
    if (!window.__tcAnalyticsAllowed || !window.__tcGaLoaded || typeof window.gtag !== 'function') return;
    try {
        window.gtag('event', eventName, params || {});
    } catch {
        // Optional analytics must never affect a form submission or a link.
    }
}

document.addEventListener('click', function (e) {
    const link = e.target.closest && e.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href') || '';
    const where = link.closest('header') ? 'header' : link.closest('footer') ? 'footer' : 'page';
    if (href.startsWith('tel:')) {
        tcTrack('contact_click', { method: 'phone', link_location: where, page_path: window.location.pathname });
    } else if (href.startsWith('mailto:')) {
        tcTrack('contact_click', { method: 'email', link_location: where, page_path: window.location.pathname });
    } else if (/^https:\/\/cal\.com\//.test(href)) {
        tcTrack('book_call_click', { link_location: where, page_path: window.location.pathname });
    } else if (/^\/get-a-quote\/?(?:[?#]|$)/.test(href) || /^https:\/\/terraconnect\.co\.uk\/get-a-quote\//.test(href)) {
        tcTrack('quote_cta_click', { link_text: (link.textContent || '').trim().slice(0, 60), page_path: window.location.pathname });
    }
}, { capture: true, passive: true });

// Terraconnect Chat tracking. The widget lives in an open shadow root
// (#terraconnect-chat), so we listen inside it once it appears.
// chat_open: launcher opened. chat_start: first message sent on this page view.
// chat_human_request: visitor asked for a person (also sent as generate_lead).
(function () {
    let started = false;
    function hook(host) {
        const root = host.shadowRoot;
        if (!root || host.dataset.tcTracked) return;
        host.dataset.tcTracked = '1';
        const page = () => window.location.pathname;
        const firstMessage = () => {
            if (started) return;
            const input = root.querySelector('textarea');
            if (input && !input.value.trim()) return;
            started = true;
            tcTrack('chat_start', { page_path: page() });
        };
        root.addEventListener('click', function (e) {
            const t = e.target.closest && e.target.closest('button');
            if (!t) return;
            if (t.classList.contains('launcher')) tcTrack('chat_open', { page_path: page() });
            else if (t.classList.contains('send')) firstMessage();
            else if (t.classList.contains('human')) {
                tcTrack('chat_human_request', { page_path: page() });
                tcTrack('generate_lead', { form_type: 'Chat handover', page_path: page() });
            }
        }, true);
        root.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && e.target && e.target.tagName === 'TEXTAREA') firstMessage();
        }, true);
    }
    function find() {
        const host = document.getElementById('terraconnect-chat');
        if (host && host.shadowRoot) { hook(host); return true; }
        return false;
    }
    if (find() || typeof MutationObserver !== 'function') return;
    const obs = new MutationObserver(() => {
        if (!find()) return;
        clearTimeout(timer);
        obs.disconnect();
    });
    const timer = setTimeout(() => obs.disconnect(), 30000);
    obs.observe(document.documentElement, { childList: true, subtree: true });
})();

// Quote form: preselect the service when a page links to /get-a-quote/?service=...
document.addEventListener('DOMContentLoaded', function () {
    const select = document.querySelector('#quote-form select[name="service"]');
    if (!select) return;
    const wanted = new URLSearchParams(window.location.search).get('service');
    if (wanted && [...select.options].some(o => o.value === wanted)) select.value = wanted;
});

// Quotes use the configured site receiver or direct Terra Desk. The remaining forms use
// EmailJS's multipart endpoint, without loading a third-party script.
(() => {
    'use strict';
    const deliveryError = 'We could not confirm delivery. Please try again or email hello@terraconnect.co.uk.';
    const quoteAttempts = new WeakMap();
    const quoteProofs = new WeakMap();
    const siteReceiver = 'https://terraconnect.co.uk/website-quote/submit.php';
    const deskReceiver = 'https://desk.terraconnect.co.uk/f/8ce9ffbe-f3ba-41c3-b246-86cbe5a821ec';
    const proofLifetime = 90 * 60 * 1000;

    function status(form, message, type) {
        const output = form.querySelector('.form-status');
        if (!output) return;
        output.textContent = message;
        output.dataset.status = type;
    }

    async function request(url, options, timeout, json) {
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), timeout);
        try {
            const response = await fetch(url, {
                ...options, credentials: 'omit', redirect: 'error', signal: controller.signal,
            });
            const data = json ? await response.json() : await response.text();
            return { response, data };
        } finally {
            clearTimeout(timer);
        }
    }

    function quoteEndpoint(form) {
        const url = new URL(form.dataset.terraForm, window.location.origin);
        if (url.href === deskReceiver) return url;
        if (url.href === siteReceiver && url.origin === window.location.origin &&
            form.elements.namedItem('website_check')) return url;
        throw new Error('Invalid quote endpoint');
    }

    async function startQuote(form) {
        const { response, data } = await request(siteReceiver + '?start=1', {
            method: 'POST', cache: 'no-store', headers: { 'Content-Type': 'application/json' }, body: '{}',
        }, 8000, true);
        if (!response.ok || typeof data?.proof !== 'string' || !data.proof.trim() || data.siteKey ||
            data.available === false || !Number.isInteger(data.delay) || data.delay < 0 || data.delay > 15) {
            throw new Error('Quote verification unavailable');
        }
        const issued = Date.now();
        const challenge = { proof: data.proof, issued, ready: issued + data.delay * 1000 + 100 };
        quoteProofs.set(form, challenge);
        return challenge;
    }

    async function claimQuoteProof(form) {
        let challenge = quoteProofs.get(form);
        // Recheck the deadline after waiting. A suspended tab may have slept
        // through the entire proof lifetime.
        for (;;) {
            const now = Date.now();
            if (!challenge || now - challenge.issued > proofLifetime || now < challenge.issued) {
                challenge = await startQuote(form);
            } else if (now < challenge.ready) {
                await new Promise(resolve => { setTimeout(resolve, challenge.ready - now); });
            } else {
                break;
            }
        }
        quoteProofs.delete(form);
        return challenge.proof;
    }

    async function checkQuoteAvailability(form) {
        const controls = [...form.elements].filter(control => !control.disabled);
        controls.forEach(control => { control.disabled = true; });
        status(form, 'Checking quote form availability...', 'pending');
        let paused = false;
        try {
            const url = quoteEndpoint(form);
            if (url.href === siteReceiver) {
                await startQuote(form);
            } else {
                url.searchParams.set('status', '1');
                const { response, data } = await request(url, { cache: 'no-store' }, 8000, true);
                paused = response.ok && data?.available === false;
                if (!response.ok || data?.available !== true) throw new Error('Desk unavailable');
            }
            controls.forEach(control => { control.disabled = false; });
            return true;
        } catch {
            // Keep controls disabled until availability can be confirmed.
        }
        status(form, paused ? 'Online quotes are paused. Please email ' :
            'Online quotes are temporarily unavailable. Please email ', 'error');
        const link = document.createElement('a');
        link.href = 'mailto:hello@terraconnect.co.uk';
        link.textContent = 'hello@terraconnect.co.uk';
        form.querySelector('.form-status')?.append(link, '.');
        return false;
    }

    async function sendQuote(form, fields) {
        const answers = {};
        for (const [source, key] of Object.entries({
            firstName: 'first_name', lastName: 'last_name', email: 'email',
            phone: 'phone', company: 'company', message: 'details',
        })) {
            const value = fields.get(source);
            if (value) answers[key] = value;
        }
        for (const key of ['service', 'budget', 'timeline']) {
            const select = form.elements.namedItem(key);
            if (select?.value) answers[key] = select.selectedOptions[0].textContent.trim();
        }
        if (!answers.first_name || !answers.last_name || !answers.email || !answers.details) {
            return 'Please fill in all required fields.';
        }
        // Retry with the same ID if a network error hid a successful delivery.
        const signature = JSON.stringify(answers);
        let attempt = quoteAttempts.get(form);
        if (!attempt || attempt.signature !== signature) {
            attempt = { signature, submissionId: crypto.randomUUID() };
            quoteAttempts.set(form, attempt);
        }
        const url = quoteEndpoint(form);
        const payload = { submissionId: attempt.submissionId, answers };
        if (url.href === siteReceiver) {
            payload.proof = await claimQuoteProof(form);
            payload.website_check = form.elements.namedItem('website_check').value;
        }
        const { response, data } = await request(url, {
            method: 'POST', cache: 'no-store',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        }, 20000, true);

        if (!response.ok || data?.received !== true) {
            return response.status === 422 && typeof data?.error === 'string' && data.error.trim()
                ? data.error.slice(0, 500) : deliveryError;
        }
        quoteAttempts.delete(form);
        return null;
    }

    async function sendEmail(form, fields) {
        const { emailjsService, emailjsTemplate, emailjsPublicKey } = form.dataset;
        if (![emailjsService, emailjsTemplate, emailjsPublicKey].every(
            value => value && /^[\w-]+$/.test(value) && !/^YOUR_/i.test(value)
        )) return 'This form is unavailable. Please email hello@terraconnect.co.uk.';

        const submitted = new Date();
        const fullName = [fields.get('firstName'), fields.get('lastName')].join(' ').trim();
        const subject = 'New ' + fields.get('formType').toLowerCase() + ' from ' + fullName;
        const metadata = {
            service_id: emailjsService, template_id: emailjsTemplate, user_id: emailjsPublicKey,
            subject, title: subject, name: fullName, from_name: fullName, reply_to: fields.get('email'),
            time: submitted.toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' }),
            pageUrl: window.location.origin + window.location.pathname, submittedAt: submitted.toISOString(),
        };
        for (const [key, value] of Object.entries(metadata)) fields.set(key, value);

        const { response } = await request('https://api.emailjs.com/api/v1.0/email/send-form',
            { method: 'POST', body: fields }, 20000, false);
        return response.ok ? null : deliveryError;
    }

    function collectFields(form) {
        if (!form.reportValidity()) return null;
        const fields = new FormData();
        for (const name of ['formType', 'firstName', 'lastName', 'email', 'phone', 'company',
            'service', 'budget', 'timeline', 'message']) {
            const control = form.elements.namedItem(name);
            if (!control || control.disabled) continue;
            const value = control.value.trim();
            if ((control.required && !value) || (control.maxLength > 0 && value.length > control.maxLength) ||
                (name !== 'message' && /[\r\n]/.test(value))) {
                control.focus();
                return null;
            }
            fields.set(name, value);
        }
        return fields.get('formType') && fields.get('firstName') && fields.get('lastName') &&
            fields.get('email') ? fields : null;
    }

    async function initForm(form) {
        const button = form.querySelector('button[type="submit"]');
        const isQuote = form.hasAttribute('data-terra-form');
        let ready = false;
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (!ready || !button || button.disabled) return;
            const fields = collectFields(form);
            if (!fields) {
                status(form, 'Please check all required fields and their lengths.', 'error');
                return;
            }
            // Disable only controls we can safely re-enable after this attempt.
            const controls = [...form.elements].filter(control => !control.disabled);
            const label = button.textContent;
            controls.forEach(control => { control.disabled = true; });
            button.textContent = 'Sending...';
            status(form, 'Sending...', 'pending');
            let error;
            try {
                error = isQuote ? await sendQuote(form, fields) : await sendEmail(form, fields);
            } catch {
                error = deliveryError;
            } finally {
                controls.forEach(control => { control.disabled = false; });
                button.textContent = label;
            }
            if (error) {
                status(form, error, 'error');
                return;
            }

            form.reset();
            status(form, form.dataset.successMessage || 'Message sent. We will get back to you soon.', 'success');
            tcTrack('generate_lead', { form_type: fields.get('formType'), page_path: window.location.pathname });
            const id = form.dataset.reveal;
            const reveal = id?.startsWith('#') && document.getElementById(id.slice(1));
            if (reveal) {
                reveal.hidden = false;
                reveal.scrollIntoView?.({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
                    block: 'start',
                });
            }
        });
        if (!button) return;
        button.disabled = true;
        if (isQuote && !await checkQuoteAvailability(form)) return;
        status(form, '', 'idle');
        ready = true;
        button.disabled = false;
    }

    document.querySelectorAll('.contact-form').forEach(form => {
        initForm(form).catch(() => status(form, deliveryError, 'error'));
    });
})();

/* Hero zoom on scroll: same curve as the homepage hero (scripts/home3d.js).
   Applies to any <section class="hero" data-hero-zoom>. */
(function () {
    const hero = document.querySelector('.hero[data-hero-zoom]');
    if (!hero) return;
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let frame = 0;
    function update() {
        frame = 0;
        const t = Math.max(0, window.scrollY) / 420;
        const zoom = (0.16 + 0.237 * Math.exp(-t * t)) / 0.397;
        hero.style.setProperty('--hero-zoom', zoom.toFixed(4));
    }
    function scroll() {
        if (!frame) frame = requestAnimationFrame(update);
    }
    function syncMotion() {
        if (motion.matches) {
            window.removeEventListener('scroll', scroll);
            cancelAnimationFrame(frame);
            frame = 0;
            hero.style.removeProperty('--hero-zoom');
        } else {
            window.addEventListener('scroll', scroll, { passive: true });
            update();
        }
    }
    motion.addEventListener('change', syncMotion);
    syncMotion();
})();
