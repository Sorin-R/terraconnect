<header id="site-header">
    <a href="<?= tc_cms_attribute('global.header.f0001') ?>" class="logo-link" aria-label="Terra Connect Home"<?= tc_cms_bindings(['href' => 'global.header.f0001']) ?>>
        <img class="logo-header" src="/images/img-svg/logo.svg?v=20261205-vector2" alt="<?= tc_cms_attribute('global.header.f0002') ?>" width="200" height="50"
            fetchpriority="high" <?= tc_cms_bindings(['alt' => 'global.header.f0002']) ?>/>
    </a>

    <?php $tc3dPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
    <div class="header-actions">
        <a class="header-explore-3d focus-ring" href="/metaverse/#<?= htmlspecialchars($tc3dPath, ENT_QUOTES, 'UTF-8') ?>"<?= tc_cms_attrs('global.header.f0003', 'v1') ?>><?= tc_cms_content('global.header.f0003', 'v1') ?></a>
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
        </ul>
    </nav>
</header>

<?= tc_cms_toolbar() ?>
