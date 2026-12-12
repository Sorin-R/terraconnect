<style id="tc-header-call-css">
.header-call{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid var(--tc-lavender,#7678ed);border-radius:999px;color:var(--tc-text,#fbfaff);font-size:15px;font-weight:600;line-height:1.4;white-space:nowrap;text-decoration:none;background:rgba(61,52,139,.18);transition:background-color 180ms,border-color 180ms}
.header-call:hover{border-color:var(--tc-yellow,#f7b801);background:rgba(118,120,237,.2)}
.header-call svg{flex:0 0 18px;color:var(--tc-yellow,#f7b801)}
@media (max-width:1024px){.header-call{width:44px;height:44px;padding:0;justify-content:center;margin-right:8px}.header-call-number{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}}
@media (max-width:400px){.header-call{width:40px;height:40px;margin-right:6px}#site-header .logo-header{width:170px;height:auto}}
.header-book{display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border:1px solid var(--tc-yellow,#f7b801);border-radius:999px;color:var(--tc-text,#fbfaff);font-size:15px;font-weight:600;line-height:1.4;white-space:nowrap;text-decoration:none;background:rgba(247,184,1,.12);transition:background-color 180ms}
.header-book:hover{background:rgba(247,184,1,.24)}
.header-book svg{flex:0 0 18px;color:var(--tc-yellow,#f7b801)}
@media (max-width:1180px){.header-book{display:none}}
.tc-book{display:inline-flex;align-items:center;justify-content:center;gap:8px;white-space:nowrap}.hero-cta .tc-book{padding-left:16px;padding-right:16px}.tc-book svg{flex:0 0 18px}
/* While the menu is open, the Book and Call buttons fade out so the panel edge never cuts through them; the same actions sit at the bottom of the panel. */

.header-book,.header-call{transition:opacity 200ms,visibility 0s linear 0s}
body.nav-open .header-book,body.nav-open .header-call{opacity:0;visibility:hidden;pointer-events:none;transition:opacity 150ms,visibility 0s linear 150ms}
#navMenu .menu-contact{display:none}
#site-header #navMenu.active .menu-contact,#site-header #navMenu .menu-contact{display:flex;flex-direction:column;gap:10px;margin-top:26px;padding-top:22px;border-top:1px solid rgba(118,120,237,.25);opacity:0;transform:translate3d(0,10px,0);transition:opacity 250ms,transform 350ms cubic-bezier(.22,.8,.25,1)}
#site-header #navMenu.active .menu-contact{opacity:1;transform:none;transition-delay:320ms}
#navMenu .menu-contact-title{margin:0 0 4px;font-size:12px;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:#a9a6dc}
#navMenu .menu-contact a{display:flex;align-items:center;justify-content:center;gap:10px;min-height:48px;padding:10px 16px;border-radius:999px;font-size:16px;font-weight:600;text-decoration:none;color:var(--tc-text,#fbfaff);border:1px solid var(--tc-lavender,#7678ed);background:rgba(61,52,139,.18);transition:background-color 180ms,border-color 180ms}
#navMenu .menu-contact a:hover{border-color:var(--tc-yellow,#f7b801)}
#navMenu .menu-contact a.menu-book{color:#1b1446;background:var(--tc-yellow,#f7b801);border-color:var(--tc-yellow,#f7b801)}
#navMenu .menu-contact a.menu-book:hover{background:#ffc93a}
#navMenu .menu-contact svg{flex:0 0 18px}
#navMenu .menu-contact a:not(.menu-book) svg{color:var(--tc-yellow,#f7b801)}
</style>
<header id="site-header">
    <a href="<?= tc_cms_attribute('global.header.f0001') ?>" class="logo-link" aria-label="Terra Connect Home"<?= tc_cms_bindings(['href' => 'global.header.f0001']) ?>>
        <img class="logo-header" src="/images/img-svg/logo.svg?v=20261205-vector2" alt="<?= tc_cms_attribute('global.header.f0002') ?>" width="200" height="50"
            fetchpriority="high" <?= tc_cms_bindings(['alt' => 'global.header.f0002']) ?>/>
    </a>

    <?php $tc3dPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
    <div class="header-actions">
        <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>
        <a class="header-book focus-ring" href="<?= TC_BOOKING_URL ?>" target="_blank" rel="noopener" data-book-call><?= tc_booking_icon() ?><span>Book a free call</span></a>
        <a class="header-call focus-ring" href="tel:+447537988738" aria-label="Call Terra Connect on 07537 988738"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span class="header-call-number">07537 988738</span></a>
        <a class="header-explore-3d focus-ring" href="/metaverse/#<?= htmlspecialchars($tc3dPath, ENT_QUOTES, 'UTF-8') ?>"<?= tc_cms_attrs('global.header.f0003', 'v1') ?>><?= tc_cms_content('global.header.f0003', 'v1') ?></a>
        <button type="button" class="tc-theme-toggle" aria-label="Switch to light mode" title="Switch to light mode" hidden>
            <span class="tc-theme-thumb" aria-hidden="true">
                <canvas class="tc-theme-pixels" width="28" height="28"></canvas>
                <span class="tc-theme-moon">☾</span>
                <span class="tc-theme-sun">☼</span>
            </span>
        </button>
        <button type="button" class="menu-icon focus-ring" id="menuToggle" aria-controls="navMenu" aria-expanded="false"
            aria-label="Open menu">
            <span class="menu-glyph" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>
    </div>
    <div class="menu-backdrop" aria-hidden="true"></div>

    <nav id="navMenu" aria-label="Primary">
        <ul>
            <li><a href="<?= tc_cms_attribute('global.header.f0004') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0004']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10H6V10m3 10v-7h6v7"/></svg><span<?= tc_cms_attrs('global.header.f0005', 'v1') ?>><?= tc_cms_content('global.header.f0005', 'v1') ?></span></a></li>
            <li><a href="<?= tc_cms_attribute('global.header.f0006') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0006']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="3"/><path d="M8 5V3h8v2M3 11h18m-11 0v3h4v-3"/></svg><span<?= tc_cms_attrs('global.header.f0007', 'v1') ?>><?= tc_cms_content('global.header.f0007', 'v1') ?></span></a></li>
            <li><a href="<?= tc_cms_attribute('global.header.f0008') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0008']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 10 5-10 5L2 8Zm-9 9 9 5 9-5M3 16l9 5 9-5"/></svg><span<?= tc_cms_attrs('global.header.f0009', 'v1') ?>><?= tc_cms_content('global.header.f0009', 'v1') ?></span></a></li>
            <li><a href="<?= tc_cms_attribute('global.header.f0010') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0010']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="5" r="2"/><circle cx="19" cy="19" r="2"/><path d="M7 5h9a4 4 0 0 1 0 8H8a3 3 0 0 0 0 6h9"/></svg><span<?= tc_cms_attrs('global.header.f0011', 'v1') ?>><?= tc_cms_content('global.header.f0011', 'v1') ?></span></a></li>
            <li><a href="<?= tc_cms_attribute('global.header.f0012') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0012']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="7" r="4"/><path d="M3 21v-3a7 7 0 0 1 14 0v3m0-18a4 4 0 0 1 0 8m3 10v-3a7 7 0 0 0-2-5"/></svg><span<?= tc_cms_attrs('global.header.f0013', 'v1') ?>><?= tc_cms_content('global.header.f0013', 'v1') ?></span></a></li>
            <li><a href="<?= tc_cms_attribute('global.header.f0014') ?>"<?= tc_cms_bindings(['href' => 'global.header.f0014']) ?>><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg><span<?= tc_cms_attrs('global.header.f0015', 'v1') ?>><?= tc_cms_content('global.header.f0015', 'v1') ?></span></a></li>
            <li><a href="/free-tools/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12v9H4v-9M2 7h20v5H2zm10 14V7m0 0H7.5a2.5 2.5 0 1 1 0-5C11 2 12 7 12 7Zm0 0h4.5a2.5 2.5 0 1 0 0-5C13 2 12 7 12 7Z"/></svg><span>Free tools</span></a></li>
            <li><a href="/blog/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h12l4 4v12H4zM16 4v4h4M8 12h8M8 16h6M8 8h4"/></svg><span>Blog</span></a></li>
        </ul>
        <div class="menu-contact">
            <p class="menu-contact-title">Talk to us</p>
            <a class="menu-book focus-ring" href="<?= TC_BOOKING_URL ?>" target="_blank" rel="noopener" data-book-call><?= tc_booking_icon() ?><span>Book a free 20-minute call</span></a>
            <a class="focus-ring" href="tel:+447537988738"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><span>Call 07537 988738</span></a>
        </div>
    </nav>
</header>

<?= tc_cms_toolbar() ?>
