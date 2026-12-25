<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('home'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head>
    <!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->

    <!-- Primary SEO -->
    <title<?= tc_cms_attrs('home.f0001', 'v1') ?>><?= tc_cms_content('home.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('home.f0002') ?>" <?= tc_cms_bindings(['content' => 'home.f0002']) ?>/>
    <meta name="keywords"
        content="AI agency London, web development London, app development UK, AI chatbots, backend systems, London tech company, UK software development" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/" />
    <meta property="og:title" content="<?= tc_cms_attribute('home.f0003') ?>" <?= tc_cms_bindings(['content' => 'home.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('home.f0004') ?>" <?= tc_cms_bindings(['content' => 'home.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <?php tc_social_card('/images/img-webp/services/our-services-hero.webp', 'Terra Connect web, app and AI development services'); ?>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/homepage.min.css?v=20261225-1" as="style" />
    <link rel="preload" href="/images/img-webp/jeremiah-mobile.webp" as="image" fetchpriority="high" media="(max-width: 1024px)" />
    <link rel="preload" href="/images/img-webp/jeremiah-desktop.webp" as="image" fetchpriority="high" media="(min-width: 1025px) and (max-width: 2559px)" />
    <link rel="preload" href="/images/img-webp/jeremiah.webp" as="image" fetchpriority="high" media="(min-width: 2560px)" />


    <!-- Fonts / Icons -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <script>
        // Mobile browser bars can emit height changes while the page scrolls.
        // Capture the page and content heights once; only a width/orientation
        // change can replace them. No scroll event writes the hero height.
        (function () {
            var lockedWidth = 0;
            var root = document.documentElement;
            function lockHeroHeight() {
                var width = root.clientWidth || window.innerWidth;
                if (width > 1024 || (!navigator.maxTouchPoints && !matchMedia('(pointer: coarse)').matches)) {
                    root.style.removeProperty('--tc-viewport-height');
                    root.style.removeProperty('--tc-hero-content-height');
                    lockedWidth = 0;
                    return;
                }
                if (width === lockedWidth) return;
                lockedWidth = width;
                var contentHeight = Math.round(Math.max(root.clientHeight, window.innerHeight));
                var screenHeight = contentHeight;
                if (navigator.maxTouchPoints > 0) {
                    screenHeight = width < contentHeight ? Math.max(screen.width, screen.height) : Math.min(screen.width, screen.height);
                }
                root.style.setProperty('--tc-viewport-height', Math.max(contentHeight, screenHeight) + 'px');
                root.style.setProperty('--tc-hero-content-height', contentHeight + 'px');
            }
            lockHeroHeight();
            window.addEventListener('resize', lockHeroHeight, { passive: true });
            window.addEventListener('pageshow', lockHeroHeight, { passive: true });
        })();
        if (!new URLSearchParams(location.search).has('flat') &&
            !matchMedia('(prefers-reduced-motion: reduce)').matches &&
            !(navigator.connection && navigator.connection.saveData))
            document.documentElement.classList.add('home3d-boot');
    </script>
    <link rel="stylesheet" href="/styles/homepage.min.css?v=20261225-1" />

    <noscript><style>
        .hero-h1,.hero-p{opacity:1!important;transform:none!important}
        #catalog.home3d-catalog{height:auto!important}
        #catalog.home3d-catalog .home3d-catalog-stage{height:auto;position:relative;top:auto;display:block}
        #catalog.home3d-catalog .carousel-container{overflow-x:auto;padding:24px;touch-action:auto!important}
        #catalog.home3d-catalog .caroucel-item{touch-action:auto!important}
        #catalog.home3d-catalog #carouselWrap{position:relative;left:auto;top:auto;translate:none;margin:0;width:max-content;height:auto;display:flex;gap:24px}
        #catalog.home3d-catalog #carouselWrap>.caroucel-link{position:relative;inset:auto;width:var(--catalog-card-width);height:auto;visibility:visible!important}
        #catalog .home3d-catalog-controls,.home3d-quotes>.home3d-quote-controls{display:none!important}
        .home3d-quotes{display:grid;grid-template-rows:none;row-gap:24px}
        .home3d-quotes>.testimonial-card{grid-area:auto;transform:none!important;opacity:1!important}
        .home3d-quotes>.testimonial-card>*{visibility:visible!important}
    </style></noscript>
    <!-- Structured Data for Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "@id": "https://terraconnect.co.uk/#organization",
        "name": "Terra Connect Ltd",
        "alternateName": "Terra Connect",
        "url": "https://terraconnect.co.uk/",
        "logo": {
            "@type": "ImageObject",
            "url": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
            "width": 200,
            "height": 60
        },
        "legalName": "Terra Connect Ltd",
        "identifier": {
            "@type": "PropertyValue",
            "propertyID": "Companies House company number",
            "value": "12492304"
        },
        "description": "Professional web & app development company in London, UK. We provide front-end, back-end and full-stack development for startups and businesses.",
        "telephone": "+44 7537 988738",
        "email": "hello@terraconnect.co.uk",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+44 7537 988738",
            "email": "hello@terraconnect.co.uk",
            "contactType": "customer service",
            "areaServed": "GB",
            "availableLanguage": "English"
        },
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "London",
            "addressCountry": "GB"
        },
        "sameAs": [
            "https://www.facebook.com/TerraConnectLtd",
            "https://www.linkedin.com/in/sorin-rotaru-terraconnect/",
            "https://x.com/sorin03032839?s=11"
        ]
    }
    </script>

    <!-- Structured Data for LocalBusiness -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Terra Connect Ltd",
        "image": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
        "description": "AI agency in London offering web development, mobile apps, AI chatbots, and automation solutions for startups and businesses.",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "London",
            "addressRegion": "England",
            "addressCountry": "GB"
        },
        "telephone": "+44 7537 988738",
        "email": "hello@terraconnect.co.uk",
        "url": "https://terraconnect.co.uk/",
        "areaServed": [
            {"@type": "City", "name": "Basildon"},
            {"@type": "City", "name": "London"},
            {"@type": "Country", "name": "United Kingdom"}
        ],
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
                "opens": "09:30",
                "closes": "17:30"
            },
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": "Saturday",
                "opens": "09:30",
                "closes": "13:00"
            }
        ],
        "sameAs": [
            "https://www.facebook.com/TerraConnectLtd",
            "https://www.linkedin.com/in/sorin-rotaru-terraconnect/",
            "https://x.com/sorin03032839?s=11"
        ]
    }
    </script>

    <!-- Structured Data for Services -->
    <script type="application/ld+json">
    [{
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "Front-End Development",
            "description": "Custom website development with React, HTML5, CSS3, and modern JavaScript frameworks for fast, responsive, and accessible websites.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/frontend-development/"
        },
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "Back-End Development",
            "description": "Robust backend systems, APIs, databases, and server-side development with Node.js and modern technologies.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/backend-development/"
        },
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "AI Agency & Automation",
            "description": "AI chatbots, AI agents, and automation solutions to streamline business operations and improve customer engagement.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/ai-automation-agency/"
        },
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "Mobile Application Development",
            "description": "Custom iOS and Android app development including native and cross-platform solutions for businesses.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/mobile-applications/"
        },
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "AI Workflow Automation",
            "description": "Design and implementation of end-to-end automated workflows using AI, integrations, and no-code platforms.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/ai-workflow-automation/"
        },
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "Marketing Automation Services",
            "description": "AI-driven marketing automation for lead nurturing, campaign orchestration, segmentation, and reporting.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd"
            },
            "areaServed": {
                "@type": "Country",
                "name": "GB"
            },
            "url": "https://terraconnect.co.uk/marketing-automation-services/"
        }
    ]
    </script>

    <!-- Security (UPDATED CSP to allow GTM and other external resources) -->
    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://*.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com;
        ">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />

</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('home.f0007') ?>"<?= tc_cms_attrs('home.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0007']) ?>><?= tc_cms_content('home.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/home-scenes.php'; ?>
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="tc-hero-stage">
                <div class="hero-content">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1">
                        <span class="home3d-hero-title-line"<?= tc_cms_attrs('home.f0009', 'v1') ?>><?= tc_cms_content('home.f0009', 'v1') ?></span> <span class="home3d-hero-title-line"<?= tc_cms_attrs('home.f0010', 'v1') ?>><?= tc_cms_content('home.f0010', 'v1') ?></span> <br /><span class="home3d-hero-title-line"<?= tc_cms_attrs('home.f0011', 'v1') ?>><?= tc_cms_content('home.f0011', 'v1') ?></span> <br /><span class="home3d-hero-title-line"<?= tc_cms_attrs('home.f0012', 'v1') ?>><?= tc_cms_content('home.f0012', 'v1') ?></span>
                    </h1>
                    <div class="hero-p-background">
                        <p class="hero-p"<?= tc_cms_attrs('home.f0013', 'v1') ?>><?= tc_cms_content('home.f0013', 'v1') ?></p>
                    </div>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0014') ?>"<?= tc_cms_attrs('home.f0015', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0014']) ?>><?= tc_cms_content('home.f0015', 'v1') ?></a>
                    <a class="btn secondary focus-ring hero-know-more" href="<?= tc_cms_attribute('home.f0016') ?>"<?= tc_cms_attrs('home.f0017', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0016']) ?>><?= tc_cms_content('home.f0017', 'v1') ?></a>
                    <a class="btn secondary focus-ring hero-explore-3d" href="<?= tc_cms_attribute('home.f0018') ?>"<?= tc_cms_attrs('home.f0019', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0018']) ?>><?= tc_cms_content('home.f0019', 'v1') ?></a>
                </div>
                </div>
                </div>
            </section>

            <!-- Tech stack icons -->
            <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/technologies.php'; ?>

            <!-- Progress section (desktop) -->
            <section class="progress-section home3d-particle-process" aria-labelledby="process-heading">
                <h2 id="process-heading"<?= tc_cms_attrs('home.f0020', 'v1') ?>><?= tc_cms_content('home.f0020', 'v1') ?></h2>

                <div class="align-blocks" aria-label="Project process">
                    <aside class="top-block visible">
                        <div class="top-block-row a-1 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>2</h3>
                                <p<?= tc_cms_attrs('home.process.step-2.title', 'v1') ?>><?= tc_cms_content('home.process.step-2.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0021') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-2.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0021', 'aria-label' => 'home.process.step-2.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-2.title') ?></span></a>
                        </div>
                        <div class="top-block-row a-2 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>4</h3>
                                <p<?= tc_cms_attrs('home.process.step-4.title', 'v1') ?>><?= tc_cms_content('home.process.step-4.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0022') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-4.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0022', 'aria-label' => 'home.process.step-4.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-4.title') ?></span></a>
                        </div>
                        <div class="top-block-row a-3 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>6</h3>
                                <p<?= tc_cms_attrs('home.process.step-6.title', 'v1') ?>><?= tc_cms_content('home.process.step-6.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0023') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-6.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0023', 'aria-label' => 'home.process.step-6.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-6.title') ?></span></a>
                        </div>
                        <div class="top-block-row radius-right a-4 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>8</h3>
                                <p<?= tc_cms_attrs('home.process.step-8.title', 'v1') ?>><?= tc_cms_content('home.process.step-8.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0024') ?>" aria-label="<?= tc_cms_attribute('home.process.step-8.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0024', 'aria-label' => 'home.process.step-8.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-8.title') ?></span></a>
                        </div>
                    </aside>

                    <aside class="lower-block visible">
                        <div class="lower-block-row radius-left a-5 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>1</h3>
                                <p<?= tc_cms_attrs('home.process.step-1.title', 'v1') ?>><?= tc_cms_content('home.process.step-1.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0025') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-1.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0025', 'aria-label' => 'home.process.step-1.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-1.title') ?></span></a>
                        </div>
                        <div class="lower-block-row a-6 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>3</h3>
                                <p<?= tc_cms_attrs('home.process.step-3.title', 'v1') ?>><?= tc_cms_content('home.process.step-3.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0026') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-3.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0026', 'aria-label' => 'home.process.step-3.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-3.title') ?></span></a>
                        </div>
                        <div class="lower-block-row a-7 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>5</h3>
                                <p<?= tc_cms_attrs('home.process.step-5.title', 'v1') ?>><?= tc_cms_content('home.process.step-5.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0027') ?>"
                                aria-label="<?= tc_cms_attribute('home.process.step-5.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0027', 'aria-label' => 'home.process.step-5.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-5.title') ?></span></a>
                        </div>
                        <div class="lower-block-row a-8 home3d-tile">
                            <div class="home3d-tile-copy">
                                <h3>7</h3>
                                <p<?= tc_cms_attrs('home.process.step-7.title', 'v1') ?>><?= tc_cms_content('home.process.step-7.title', 'v1') ?></p>
                            </div>
                            <a class="tile-link" href="<?= tc_cms_attribute('home.f0028') ?>" aria-label="<?= tc_cms_attribute('home.process.step-7.title') ?>"<?= tc_cms_bindings(['href' => 'home.f0028', 'aria-label' => 'home.process.step-7.title']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-7.title') ?></span></a>
                        </div>
                    </aside>
                </div>

                <!-- Progress section for mobile-->

                <div class="mobile-align-blocks" aria-label="Project process (mobile)">
                    <aside class="left-block">
                        <div class="left-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0029') ?>" class="tile-link"
                                aria-label="Initial Consultation & Project Scoping"<?= tc_cms_bindings(['href' => 'home.f0029']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-1.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>1</h3>
                                <p<?= tc_cms_attrs('home.process.step-1.title', 'v2') ?>><?= tc_cms_content('home.process.step-1.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="left-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0030') ?>" class="tile-link"
                                aria-label="Implement Agile Development"<?= tc_cms_bindings(['href' => 'home.f0030']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-5.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>5</h3>
                                <p<?= tc_cms_attrs('home.process.step-5.title', 'v2') ?>><?= tc_cms_content('home.process.step-5.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="left-block-row midle-block-row-8 home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0031') ?>" class="tile-link" aria-label="Support and Updates"<?= tc_cms_bindings(['href' => 'home.f0031']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-8.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>8</h3>
                                <p<?= tc_cms_attrs('home.process.step-8.title', 'v2') ?>><?= tc_cms_content('home.process.step-8.title', 'v2') ?></p>
                            </div>
                        </div>
                    </aside>

                    <aside class="midle-block">
                        <div class="midle-block-row midle-block-row-2 home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0032') ?>" class="tile-link"
                                aria-label="Identify Optimal Solutions"<?= tc_cms_bindings(['href' => 'home.f0032']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-2.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>2</h3>
                                <p<?= tc_cms_attrs('home.process.step-2.title', 'v2') ?>><?= tc_cms_content('home.process.step-2.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="midle-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0033') ?>" class="tile-link"
                                aria-label="Create a Working Prototype"<?= tc_cms_bindings(['href' => 'home.f0033']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-3.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>4</h3>
                                <p<?= tc_cms_attrs('home.process.step-4.title', 'v2') ?>><?= tc_cms_content('home.process.step-4.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="midle-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0034') ?>" class="tile-link" aria-label="Launch the Product"<?= tc_cms_bindings(['href' => 'home.f0034']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-7.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>7</h3>
                                <p<?= tc_cms_attrs('home.process.step-7.title', 'v2') ?>><?= tc_cms_content('home.process.step-7.title', 'v2') ?></p>
                            </div>
                        </div>
                    </aside>

                    <aside class="right-block">
                        <div class="right-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0035') ?>" class="tile-link"
                                aria-label="Design User Interface"<?= tc_cms_bindings(['href' => 'home.f0035']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-4.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>3</h3>
                                <p<?= tc_cms_attrs('home.process.step-3.title', 'v2') ?>><?= tc_cms_content('home.process.step-3.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="right-block-row home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0036') ?>" class="tile-link"
                                aria-label="Conduct Quality Assurance Testing"<?= tc_cms_bindings(['href' => 'home.f0036']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-6.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>6</h3>
                                <p<?= tc_cms_attrs('home.process.step-6.title', 'v2') ?>><?= tc_cms_content('home.process.step-6.title', 'v2') ?></p>
                            </div>
                        </div>

                        <div class="right-block-row midle-block-row-9 home3d-tile">
                            <a href="<?= tc_cms_attribute('home.f0037') ?>" class="tile-link"
                                aria-label="Monitoring & Optimization"<?= tc_cms_bindings(['href' => 'home.f0037']) ?>><span class="visually-hidden"><?= tc_cms_attribute('home.process.step-9.title') ?></span></a>
                            <div class="home3d-tile-copy">
                                <h3>9</h3>
                                <p<?= tc_cms_attrs('home.process.step-9.title', 'v1') ?>><?= tc_cms_content('home.process.step-9.title', 'v1') ?></p>
                            </div>
                        </div>
                    </aside>
                </div>
                <!-- <div class="hero-cta">
                    <a class="btn focus-ring" href="/contacts/">GET A QUOTE</a>
                    <a class="btn secondary focus-ring" href="/contacts/">KNOW MORE</a>
                </div> -->
            </section>
            <!-- End Progress section for mobile-->
            <!-- Portfolio Carousel -->
            <section class="home3d-catalog" id="catalog" role="region" aria-roledescription="carousel" aria-label="Our works">
                <div class="home3d-catalog-stage">
                <div class="holl">
                    <h2<?= tc_cms_attrs('home.f0038', 'v1') ?>><?= tc_cms_content('home.f0038', 'v1') ?></h2>
                </div>

                <div class="carousel-container">


                    <div class="caroucel-wrap" id="carouselWrap" tabindex="0">

                        <a href="<?= tc_cms_attribute('home.f0041') ?>" class="caroucel-link is-current" style="--card-index:0"<?= tc_cms_bindings(['href' => 'home.f0041']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('integration') ?>
                                <h3 id="catalog-react-native-title"<?= tc_cms_attrs('home.f0042', 'v1') ?>><?= tc_cms_content('home.f0042', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0043', 'v1') ?>><?= tc_cms_content('home.f0043', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0044', 'v1') ?>><?= tc_cms_content('home.f0044', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0045') ?>" class="caroucel-link" style="--card-index:1"<?= tc_cms_bindings(['href' => 'home.f0045']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('agents') ?>
                                <h3<?= tc_cms_attrs('home.f0046', 'v1') ?>><?= tc_cms_content('home.f0046', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0047', 'v1') ?>><?= tc_cms_content('home.f0047', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0048', 'v1') ?>><?= tc_cms_content('home.f0048', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0049') ?>" class="caroucel-link" style="--card-index:2"<?= tc_cms_bindings(['href' => 'home.f0049']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('operations') ?>
                                <h3<?= tc_cms_attrs('home.f0050', 'v1') ?>><?= tc_cms_content('home.f0050', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0051', 'v1') ?>><?= tc_cms_content('home.f0051', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0052', 'v1') ?>><?= tc_cms_content('home.f0052', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0053') ?>" class="caroucel-link" style="--card-index:3"<?= tc_cms_bindings(['href' => 'home.f0053']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('outbound') ?>
                                <h3<?= tc_cms_attrs('home.f0054', 'v1') ?>><?= tc_cms_content('home.f0054', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0055', 'v1') ?>><?= tc_cms_content('home.f0055', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0056', 'v1') ?>><?= tc_cms_content('home.f0056', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0057') ?>" class="caroucel-link" style="--card-index:4"<?= tc_cms_bindings(['href' => 'home.f0057']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('support') ?>
                                <h3<?= tc_cms_attrs('home.f0058', 'v1') ?>><?= tc_cms_content('home.f0058', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0059', 'v1') ?>><?= tc_cms_content('home.f0059', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0060', 'v1') ?>><?= tc_cms_content('home.f0060', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0061') ?>" class="caroucel-link" style="--card-index:5"<?= tc_cms_bindings(['href' => 'home.f0061']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('knowledge') ?>
                                <h3<?= tc_cms_attrs('home.f0062', 'v1') ?>><?= tc_cms_content('home.f0062', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0063', 'v1') ?>><?= tc_cms_content('home.f0063', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0064', 'v1') ?>><?= tc_cms_content('home.f0064', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0065') ?>" class="caroucel-link" style="--card-index:6"<?= tc_cms_bindings(['href' => 'home.f0065']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('audit') ?>
                                <h3<?= tc_cms_attrs('home.f0066', 'v1') ?>><?= tc_cms_content('home.f0066', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0067', 'v1') ?>><?= tc_cms_content('home.f0067', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0068', 'v1') ?>><?= tc_cms_content('home.f0068', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="<?= tc_cms_attribute('home.f0069') ?>" class="caroucel-link" style="--card-index:7"<?= tc_cms_bindings(['href' => 'home.f0069']) ?>>
                            <div class="caroucel-item no-image"><?= tcHomeCatalogArtwork('crossapp') ?>
                                <h3<?= tc_cms_attrs('home.f0070', 'v1') ?>><?= tc_cms_content('home.f0070', 'v1') ?></h3>
                                <p<?= tc_cms_attrs('home.f0071', 'v1') ?>><?= tc_cms_content('home.f0071', 'v1') ?></p>
                                <span class="caroucel-item-cta"<?= tc_cms_attrs('home.f0072', 'v1') ?>><?= tc_cms_content('home.f0072', 'v1') ?></span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        

                    </div>
                </div>
            <div class="home3d-catalog-controls"><button class="nav-arrow prev-arrow focus-ring" id="prevBtn" aria-label="Previous slide">‹</button><button class="nav-arrow next-arrow focus-ring" id="nextBtn" aria-label="Next slide">›</button><div class="carousel-dots" id="carouselDots" role="tablist" aria-label="Carousel slide indicators"><button type="button" class="carousel-dot active" role="tab" aria-label="Go to slide 1" aria-selected="true"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 2" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 3" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 4" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 5" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 6" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 7" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 8" aria-selected="false"></button></div><div class="home3d-camera-hint">Scroll to explore</div><span class="home3d-camera-count" role="status" aria-live="polite">1 / 8</span></div>
                </div>
            </section>
            <script src="/scripts/home-scenes.min.js?v=20261225-1" defer></script>
            <!-- End Portfolio Carousel -->

            <!-- Services -->
            <div class="services-home-background">
                <section class="services-home home3d-services" aria-labelledby="services-heading">
                    <h2 id="services-heading"<?= tc_cms_attrs('home.f0073', 'v1') ?>><?= tc_cms_content('home.f0073', 'v1') ?></h2>

                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0074', 'v1') ?>><?= tc_cms_content('home.f0074', 'v1') ?></h3><?= tcHomeArtwork('frontend', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0075', 'v1') ?>><?= tc_cms_content('home.f0075', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0076', 'v1') ?>><?= tc_cms_content('home.f0076', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0077', 'v1') ?>><?= tc_cms_content('home.f0077', 'v1') ?></p></details>
                        <br>
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0078') ?>"<?= tc_cms_attrs('home.f0079', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0078']) ?>><?= tc_cms_content('home.f0079', 'v1') ?></a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0080', 'v1') ?>><?= tc_cms_content('home.f0080', 'v1') ?></h3><?= tcHomeArtwork('backend', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0081', 'v1') ?>><?= tc_cms_content('home.f0081', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0082', 'v1') ?>><?= tc_cms_content('home.f0082', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0083', 'v1') ?>><?= tc_cms_content('home.f0083', 'v1') ?></p></details>
                        <br>

                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0084') ?>"<?= tc_cms_attrs('home.f0085', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0084']) ?>><?= tc_cms_content('home.f0085', 'v1') ?></a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0086', 'v1') ?>><?= tc_cms_content('home.f0086', 'v1') ?></h3><?= tcHomeArtwork('custom', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0087', 'v1') ?>><?= tc_cms_content('home.f0087', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0088', 'v1') ?>><?= tc_cms_content('home.f0088', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0089', 'v1') ?>><?= tc_cms_content('home.f0089', 'v1') ?></p></details>

                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0090') ?>"<?= tc_cms_attrs('home.f0091', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0090']) ?>><?= tc_cms_content('home.f0091', 'v1') ?></a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0092', 'v1') ?>><?= tc_cms_content('home.f0092', 'v1') ?></h3><?= tcHomeArtwork('workflow', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0093', 'v1') ?>><?= tc_cms_content('home.f0093', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0094', 'v1') ?>><?= tc_cms_content('home.f0094', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0095', 'v1') ?>><?= tc_cms_content('home.f0095', 'v1') ?></p></details>
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0096') ?>"<?= tc_cms_attrs('home.f0097', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0096']) ?>><?= tc_cms_content('home.f0097', 'v1') ?></a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0098', 'v1') ?>><?= tc_cms_content('home.f0098', 'v1') ?></h3><?= tcHomeArtwork('marketing', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0099', 'v1') ?>><?= tc_cms_content('home.f0099', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0100', 'v1') ?>><?= tc_cms_content('home.f0100', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0101', 'v1') ?>><?= tc_cms_content('home.f0101', 'v1') ?></p></details>
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0102') ?>"<?= tc_cms_attrs('home.f0103', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0102']) ?>><?= tc_cms_content('home.f0103', 'v1') ?></a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0104', 'v1') ?>><?= tc_cms_content('home.f0104', 'v1') ?></h3><?= tcHomeArtwork('mobile', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0105', 'v1') ?>><?= tc_cms_content('home.f0105', 'v1') ?></p>
<details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0106', 'v1') ?>><?= tc_cms_content('home.f0106', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0107', 'v1') ?>><?= tc_cms_content('home.f0107', 'v1') ?></p></details>
                        <br>
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0108') ?>"<?= tc_cms_attrs('home.f0109', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0108']) ?>><?= tc_cms_content('home.f0109', 'v1') ?></a>
                    </article>
                    
                    <article class="service-block" style="grid-column: 1 / -1">
                        <div class="home3d-service-header"><h3<?= tc_cms_attrs('home.f0123', 'v1') ?>><?= tc_cms_content('home.f0123', 'v1') ?></h3><?= tcHomeArtwork('custom', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro"<?= tc_cms_attrs('home.f0124', 'v1') ?>><?= tc_cms_content('home.f0124', 'v1') ?></p>
                        <details class="home3d-service-details"><summary<?= tc_cms_attrs('home.f0125', 'v1') ?>><?= tc_cms_content('home.f0125', 'v1') ?></summary><p<?= tc_cms_attrs('home.f0126', 'v1') ?>><?= tc_cms_content('home.f0126', 'v1') ?></p></details>
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('home.f0127') ?>"<?= tc_cms_attrs('home.f0128', 'v1') ?><?= tc_cms_bindings(['href' => 'home.f0127']) ?>><?= tc_cms_content('home.f0128', 'v1') ?></a>
                    </article>
                </section>
                <!-- <div class="hero-cta services-cta">
                    <a class="btn focus-ring" href="/contacts/">GET A QUOTE</a>
                    <a class="btn secondary focus-ring" href="/contacts/">KNOW MORE</a>
                </div> -->
            </div>

            <section class="testimonials-section home3d-ratings" aria-labelledby="testimonials-heading">
                <h2 id="testimonials-heading">Tools we built for handling enquiries</h2>
                <div class="tc-projects">
                    <article>
                        <h3>Terra Forms</h3>
                        <p>Build a quote form in your browser. Show follow-up questions based on each answer, then download the form to run on your website.</p>
                        <a href="/terra-forms/" class="focus-ring">Explore Terra Forms</a>
                    </article>
                    <article>
                        <h3>Terraconnect Chat</h3>
                        <p>Answer common questions using your own content. When a visitor asks to speak to someone, your team can take over the same conversation.</p>
                        <a href="/terra-chat/" class="focus-ring">Explore Terraconnect Chat</a>
                    </article>
                    <article>
                        <h3>Terra Desk</h3>
                        <p>Bring emails, form submissions and social messages into one inbox. Follow each enquiry from the first message through to a quote.</p>
                        <a href="/terra-desk/" class="focus-ring">Explore Terra Desk</a>
                    </article>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261225-1" defer></script>
    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () {
                if (new URLSearchParams(window.location.search).has('flat') ||
                    window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                    (navigator.connection && navigator.connection.saveData)) return;
                function activateHome3d() {
                    if (new URLSearchParams(location.search).get('edit') === '1' &&
                        new URLSearchParams(location.search).get('preview') !== '1') return;
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                        (navigator.connection && navigator.connection.saveData)) return;
                    var home3d = document.createElement('script');
                    home3d.src = '/scripts/home3d.min.js?v=20261225-1';
                    home3d.async = true;
                    home3d.fetchPriority = 'low';
                    document.body.appendChild(home3d);
                }
                // Leave the initial paint and controls ahead of decorative WebGL.
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(activateHome3d, { timeout: 1500 });
                } else {
                    activateHome3d();
                }
            }, 0);
        }, { once: true });
    </script>

</body>

</html>
