<header id="site-header">
    <a href="/" class="logo-link" aria-label="Terra Connect Home">
        <img class="logo-header" src="/images/img-svg/logo.svg?v=20261205-vector2" alt="Terra Connect logo" width="200" height="50"
            fetchpriority="high" />
    </a>

    <button class="menu-icon focus-ring" id="menuToggle" aria-controls="navMenu" aria-expanded="false"
        aria-label="Open menu">
        <span class="menu-glyph" aria-hidden="true"><span></span><span></span><span></span></span>
    </button>

    <nav id="navMenu" aria-label="Primary">
        <ul>
            <li><a href="/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10H6V10m3 10v-7h6v7"/></svg>Home</a></li>
            <li><a href="/portfolio/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="3"/><path d="M8 5V3h8v2M3 11h18m-11 0v3h4v-3"/></svg>Portfolio</a></li>
            <li><a href="/our-services/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 10 5-10 5L2 8Zm-9 9 9 5 9-5M3 16l9 5 9-5"/></svg>Our Services</a></li>
            <li><a href="/process/initial-consultation/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="5" r="2"/><circle cx="19" cy="19" r="2"/><path d="M7 5h9a4 4 0 0 1 0 8H8a3 3 0 0 0 0 6h9"/></svg>Our Process</a></li>
            <li><a href="/about-us/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="7" r="4"/><path d="M3 21v-3a7 7 0 0 1 14 0v3m0-18a4 4 0 0 1 0 8m3 10v-3a7 7 0 0 0-2-5"/></svg>About</a></li>
            <li><a href="/contacts/"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 7 9-7"/></svg>Contact</a></li>
            <?php $tc3dPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
            <li><a class="nav-3d" href="/metaverse/#<?= htmlspecialchars($tc3dPath, ENT_QUOTES, 'UTF-8') ?>"><svg class="menu-link-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 9 5v10l-9 5-9-5V7Zm0 10v10M3 7l9 5 9-5M7.5 4.5l9 5"/></svg>Explore in 3D</a></li>
        </ul>
    </nav>
</header>
