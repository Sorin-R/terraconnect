<header id="site-header">
    <a href="/" class="logo-link" aria-label="Terra Connect Home">
        <img class="logo-header" src="/images/img-svg/logo.svg?v=20261205-vector2" alt="Terra Connect logo" width="200" height="50"
            fetchpriority="high" />
    </a>

    <button class="menu-icon focus-ring" id="menuToggle" aria-controls="navMenu" aria-expanded="false"
        aria-label="Open menu">
        <img src="/images/img-svg/burger.svg" alt="Open menu" width="28" height="28" aria-hidden="true" />
    </button>

    <nav id="navMenu" aria-label="Primary">
        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/portfolio/">Portfolio</a></li>
            <li><a href="/our-services/">Our Services</a></li>
            <li><a href="/process/initial-consultation/">Our Process</a></li>
            <li><a href="/about-us/">About</a></li>
            <li><a href="/contacts/">Contact</a></li>
            <?php $tc3dPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
            <li><a class="nav-3d" href="/metaverse/#<?= htmlspecialchars($tc3dPath, ENT_QUOTES, 'UTF-8') ?>">Explore in 3D</a></li>
        </ul>
    </nav>
</header>
