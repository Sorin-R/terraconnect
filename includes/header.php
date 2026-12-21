<?php if (($GLOBALS['tc_cms_page'] ?? '') === 'get-a-quote'): ?>
    <?php foreach (TC_QUOTE_SERVICES as $serviceKey): ?>
        <span hidden id="quote-<?= $serviceKey ?>"></span>
    <?php endforeach; ?>
    <script>
    (() => {
        function selectQuoteService() {
            const formService = document.querySelector('#quote-form select[name="service"]');
            if (!formService || !location.hash.startsWith('#quote-')) return;
            const service = location.hash.slice('#quote-'.length);
            if ([...formService.options].some(option => option.value === service)) {
                formService.value = service;
            }
        }
        window.addEventListener('DOMContentLoaded', selectQuoteService);
        window.addEventListener('hashchange', selectQuoteService);
    })();
    </script>
<?php endif; ?>
<header id="site-header">
    <a href="<?= tc_cms_attribute('global.header.f0001') ?>" class="logo-link" aria-label="Terra Connect Home"<?= tc_cms_bindings(['href' => 'global.header.f0001']) ?>>
        <img class="logo-header" src="/images/img-svg/logo.svg?v=20261205-vector2" alt="<?= tc_cms_attribute('global.header.f0002') ?>" width="200" height="50"
            fetchpriority="high" <?= tc_cms_bindings(['alt' => 'global.header.f0002']) ?>/>
    </a>

    <?php $tc3dPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
    <div class="header-actions">
        <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>
        <a class="header-book focus-ring" href="<?= TC_BOOKING_URL ?>" target="_blank" rel="noopener" data-book-call><?= tc_booking_icon() ?><span>Book a free call</span></a>
        <a class="header-call focus-ring" href="tel:+447537988738" aria-label="Call Terra Connect on 07537 988738"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><use href="/images/img-svg/site-icons.svg#phone"></use></svg><span class="header-call-number">07537 988738</span></a>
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
            <a class="focus-ring" href="tel:+447537988738"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><use href="/images/img-svg/site-icons.svg#phone"></use></svg><span>Call 07537 988738</span></a>
        </div>
    </nav>
</header>

<?= tc_cms_toolbar() ?>
