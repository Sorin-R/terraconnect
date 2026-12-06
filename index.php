<!DOCTYPE html>
<html lang="en-GB">

<head>
    <!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->

    <!-- Primary SEO -->
    <title>AI Agency — Web & App Development in London | Terra Connect</title>
    <meta name="description"
        content="London AI Agency: web & app development. We build fast, accessible AI chatbots, websites, apps, and backend systems for startups and growing UK businesses." />
    <meta name="keywords"
        content="AI agency London, web development London, app development UK, AI chatbots, backend systems, London tech company, UK software development" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/" />
    <meta property="og:title" content="AI Agency — Web & App Development in London | Terra Connect" />
    <meta property="og:description"
        content="London AI Agency: web & app development. We build fast, accessible AI chatbots, websites, apps, and backend systems for UK businesses." />
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="AI Agency — Web & App Development in London | Terra Connect" />
    <meta name="twitter:description"
        content="London AI Agency: web & app development. We build fast, accessible AI chatbots, websites, apps, and backend systems for UK businesses." />

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/homepage.min.css?v=20261206-server-scenes-2" as="style" />
    <link rel="preload" href="/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin />
    <link rel="preload" href="/images/img-webp/jeremiah-mobile.webp" as="image" fetchpriority="high" media="(max-width: 1024px)" />
    <link rel="preload" href="/images/img-webp/jeremiah-desktop.webp" as="image" fetchpriority="high" media="(min-width: 1025px) and (max-width: 2559px)" />
    <link rel="preload" href="/images/img-webp/jeremiah.webp" as="image" fetchpriority="high" media="(min-width: 2560px)" />

    <link rel="preload" href="/scripts/home-scenes.min.js?v=20261206-server-scenes-2" as="script" />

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
    <link rel="stylesheet" href="/styles/homepage.min.css?v=20261206-server-scenes-2" />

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
        "name": "Terra Connect Ltd",
        "alternateName": "Terra Connect",
        "url": "https://terraconnect.co.uk/",
        "logo": {
            "@type": "ImageObject",
            "url": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
            "width": 200,
            "height": 60
        },
        "description": "Professional web & app development company in London, UK. We provide front-end, back-end and full-stack development for startups and businesses.",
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
        "email": "hello@terraconnect.co.uk",
        "url": "https://terraconnect.co.uk/",
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
            "opens": "09:00",
            "closes": "18:00"
        },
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
        script-src 'self' https://www.googletagmanager.com https://app.chatwoot.com https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://www.google-analytics.com https://app.chatwoot.com wss://app.chatwoot.com https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com https://app.chatwoot.com;
        ">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />

</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="#main">Skip to content</a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/home-scenes.php'; ?>
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-content">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1">
                        <span class="home3d-hero-title-line">Ai Agency &amp; Digital </span><span class="home3d-hero-title-line">Solutions that </span><br /><span class="home3d-hero-title-line">Drive Growth for </span><br /><span class="home3d-hero-title-line">Startups &amp; Businesses</span>
                    </h1>
                    <div class="hero-p-background">
                        <p class="hero-p">
                            “We design and develop AI agents, chatbots, and websites<br>
                            plus mobile apps and backend systems<br>
                            that help your business grow and scale.”
                        </p>
                    </div>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="/get-a-quote/">GET A QUOTE</a>
                    <a class="btn secondary focus-ring hero-know-more" href="/about-us/">KNOW MORE</a>
                    <a class="btn secondary focus-ring hero-explore-3d" href="/metaverse/#/">Explore in 3D</a>
                </div>
                </div>
            </section>

            <!-- Tech stack icons -->
            <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/technologies.php'; ?>

            <!-- Progress section (desktop) -->
            <section class="progress-section home3d-particle-process" aria-labelledby="process-heading">
                <h2 id="process-heading">How we work</h2>

                <div class="align-blocks" aria-label="Project process">
                    <aside class="top-block visible">
                        <div class="top-block-row a-1 home3d-tile">
                            <h3>2</h3>
                            <p>Identify Optimal Solutions</p>
                            <a class="tile-link" href="/process/optimal-solutions/"
                                aria-label="Identify Optimal Solutions"></a>
                        </div>
                        <div class="top-block-row a-2 home3d-tile">
                            <h3>4</h3>
                            <p>Create a Working Prototype</p>
                            <a class="tile-link" href="/process/working-prototype/"
                                aria-label="Create a Working Prototype"></a>
                        </div>
                        <div class="top-block-row a-3 home3d-tile">
                            <h3>6</h3>
                            <p>Conduct Quality Assurance Testing</p>
                            <a class="tile-link" href="/process/quality-assurance/"
                                aria-label="Conduct Quality Assurance Testing"></a>
                        </div>
                        <div class="top-block-row radius-right a-4 home3d-tile">
                            <h3>8</h3>
                            <p>Support and Updates</p>
                            <a class="tile-link" href="/process/support-updates/" aria-label="Support and Updates"></a>
                        </div>
                    </aside>

                    <aside class="lower-block visible">
                        <div class="lower-block-row radius-left a-5 home3d-tile">
                            <h3>1</h3>
                            <p>Initial Consultation &amp; Project Scoping</p>
                            <a class="tile-link" href="/process/initial-consultation/"
                                aria-label="Initial Consultation & Project Scoping"></a>
                        </div>
                        <div class="lower-block-row a-6 home3d-tile">
                            <h3>3</h3>
                            <p>Design User Interface</p>
                            <a class="tile-link" href="/process/design-user-interface/"
                                aria-label="Design User Interface"></a>
                        </div>
                        <div class="lower-block-row a-7 home3d-tile">
                            <h3>5</h3>
                            <p>Implement Agile Development</p>
                            <a class="tile-link" href="/process/agile-development/"
                                aria-label="Implement Agile Development"></a>
                        </div>
                        <div class="lower-block-row a-8 home3d-tile">
                            <h3>7</h3>
                            <p>Launch the Product</p>
                            <a class="tile-link" href="/process/launch-product/" aria-label="Launch the Product"></a>
                        </div>
                    </aside>
                </div>

                <!-- Progress section for mobile-->

                <div class="mobile-align-blocks" aria-label="Project process (mobile)">
                    <aside class="left-block">
                        <div class="left-block-row home3d-tile">
                            <a href="/process/initial-consultation/" class="tile-link"
                                aria-label="Initial Consultation & Project Scoping"></a>
                            <div class="content">
                                <h3>1</h3>
                                <p>Initial Consultation &amp; Project Scoping</p>
                            </div>
                        </div>

                        <div class="left-block-row home3d-tile">
                            <a href="/process/agile-development/" class="tile-link"
                                aria-label="Implement Agile Development"></a>
                            <div class="content">
                                <h3>5</h3>
                                <p>Implement Agile Development</p>
                            </div>
                        </div>

                        <div class="left-block-row midle-block-row-8 home3d-tile">
                            <a href="/process/support-updates/" class="tile-link" aria-label="Support and Updates"></a>
                            <div class="content">
                                <h3>8</h3>
                                <p>Support and Updates</p>
                            </div>
                        </div>
                    </aside>

                    <aside class="midle-block">
                        <div class="midle-block-row midle-block-row-2 home3d-tile">
                            <a href="/process/optimal-solutions/" class="tile-link"
                                aria-label="Identify Optimal Solutions"></a>
                            <div class="content">
                                <h3>2</h3>
                                <p>Identify Optimal Solutions</p>
                            </div>
                        </div>

                        <div class="midle-block-row home3d-tile">
                            <a href="/process/working-prototype/" class="tile-link"
                                aria-label="Create a Working Prototype"></a>
                            <div class="content">
                                <h3>4</h3>
                                <p>Create a Working Prototype</p>
                            </div>
                        </div>

                        <div class="midle-block-row home3d-tile">
                            <a href="/process/launch-product/" class="tile-link" aria-label="Launch the Product"></a>
                            <div class="content">
                                <h3>7</h3>
                                <p>Launch the Product</p>
                            </div>
                        </div>
                    </aside>

                    <aside class="right-block">
                        <div class="right-block-row home3d-tile">
                            <a href="/process/design-user-interface/" class="tile-link"
                                aria-label="Design User Interface"></a>
                            <div class="content">
                                <h3>3</h3>
                                <p>Design User <br> Interface</p>
                            </div>
                        </div>

                        <div class="right-block-row home3d-tile">
                            <a href="/process/quality-assurance/" class="tile-link"
                                aria-label="Conduct Quality Assurance Testing"></a>
                            <div class="content">
                                <h3>6</h3>
                                <p>Conduct Quality Assurance Testing</p>
                            </div>
                        </div>

                        <div class="right-block-row midle-block-row-9 home3d-tile">
                            <a href="/process/support-updates/" class="tile-link"
                                aria-label="Monitoring & Optimization"></a>
                            <div class="content">
                                <h3>9</h3>
                                <p>Monitoring &amp; Optimization</p>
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
                    <h2>Unlock the Power of AI</h2>
                    <div class="hero-cta">
                        <a class="btn focus-ring" href="/contacts/">CONTACT US</a>
                        
                    </div>
                </div>

                <div class="carousel-container">


                    <div class="caroucel-wrap" id="carouselWrap" tabindex="0">

                        <a href="/mobile-applications/" class="caroucel-link is-current" style="--card-index:0">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('native') ?>
                                <h3 id="catalog-react-native-title">React Native</h3>
                                <p>Need to create a React Native app that performs across devices? Our team delivers
                                    react native development services for startups and growing businesses. We plan
                                    architecture, build reusable components, and integrate APIs for stable releases.
                                    From MVP scope to app store submission, we focus on speed, quality, and long-term
                                    maintainability.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/mobile-applications/" class="caroucel-link" style="--card-index:1">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('mobile') ?>
                                <h3>Mobile App</h3>
                                <p>Our mobile app development process covers product strategy, UI design, coding, and
                                    launch support in one workflow. We deliver ios and android app development with
                                    clear milestones, transparent communication, and production-ready builds. If you
                                    need cross platform app development or native features, we align technology to
                                    your business goals and timeline.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/ai-workflow-automation/" class="caroucel-link" style="--card-index:2">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('workflow') ?>
                                <h3>AI Workflow</h3>
                                <p>Scale operations with ai workflow automation built for real business processes.
                                    We connect CRM, email, forms, payments, and internal tools to remove repetitive
                                    work and reduce manual errors. As an ai automation services partner, we design
                                    smart triggers, approval paths, and monitoring so your team saves time and moves
                                    faster with reliable automation.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/marketing-automation-services/" class="caroucel-link" style="--card-index:3">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('marketing') ?>
                                <h3>Marketing Automation</h3>
                                <p>As your marketing automation consultant, we implement journeys that turn leads
                                    into opportunities using practical data and segmentation. Our ai marketing
                                    automation setup covers email flows, campaign triggers, scoring models, and
                                    performance dashboards. You get consistent follow-up, better conversion rates,
                                    and visibility into what channels, messages, and offers generate qualified
                                    pipeline.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/backend-development/" class="caroucel-link" style="--card-index:4">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('backend') ?>
                                <h3>Backend Development</h3>
                                <p>Our backend development services are designed for performance, security, and
                                    stable scaling under growth. We build API-first systems, optimize database
                                    structure, and manage integrations across your platform. Whether you need
                                    backend web development for a new product or refactoring for an existing app, we
                                    deliver reliable architecture and maintainable code standards.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/frontend-development/" class="caroucel-link" style="--card-index:5">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('frontend') ?>
                                <h3>Front End Development</h3>
                                <p>We provide front end React development focused on speed, usability, and clean UI
                                    architecture. If you need a react js developer or a react front end developer for
                                    a business platform, we deliver responsive interfaces with accessible components,
                                    optimized loading, and clear state management. The result is better user
                                    engagement and smoother product experience.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/our-services/" class="caroucel-link" style="--card-index:6">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('custom') ?>
                                <h3>Custom Software</h3>
                                <p>Looking for custom software development that fits your workflows and growth plans?
                                    We deliver tailored products with modern architecture, secure integrations, and
                                    practical release cycles. Our software development services include discovery,
                                    planning, development, QA, and support. You get a focused team that turns complex
                                    requirements into scalable, business-ready digital solutions.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        <a href="/our-services/" class="caroucel-link" style="--card-index:7">
                            <div class="caroucel-item no-image"><?= tcHomeArtwork('webapp') ?>
                                <h3>Web Application</h3>
                                <p>We build web application development projects for teams that need speed, clarity,
                                    and strong technical execution. From MVP products to enterprise portals, our
                                    process aligns strategy, design, and engineering. As an application development
                                    company in the UK, we create secure, responsive platforms that support your users,
                                    operations, and long-term product roadmap.</p>
                                <span class="caroucel-item-cta">Learn More</span>
                            </div>
                        <?= tcHomeCardEdge() ?></a>

                        

                    </div>
                </div>
            <div class="home3d-catalog-controls"><button class="nav-arrow prev-arrow focus-ring" id="prevBtn" aria-label="Previous slide">‹</button><button class="nav-arrow next-arrow focus-ring" id="nextBtn" aria-label="Next slide">›</button><div class="carousel-dots" id="carouselDots" role="tablist" aria-label="Carousel slide indicators"><button type="button" class="carousel-dot active" role="tab" aria-label="Go to slide 1" aria-selected="true"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 2" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 3" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 4" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 5" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 6" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 7" aria-selected="false"></button><button type="button" class="carousel-dot" role="tab" aria-label="Go to slide 8" aria-selected="false"></button></div><div class="home3d-camera-hint">Scroll to explore</div><span class="home3d-camera-count" role="status" aria-live="polite">1 / 8</span></div>
                </div>
            </section>
            <script src="/scripts/home-scenes.min.js?v=20261206-server-scenes-2"></script>
            <!-- End Portfolio Carousel -->

            <!-- Services -->
            <div class="services-home-background">
                <section class="services-home home3d-services" aria-labelledby="services-heading">
                    <h2 id="services-heading">Services we provide</h2>

                    <article class="service-block">
                        <div class="home3d-service-header"><h3>Front-End Development</h3><?= tcHomeArtwork('frontend', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            Looking for a web development company in London that can help your business grow?
                            We build websites that are easy to use, fast, and designed to get results.

                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>As a trusted website development company in the UK, we work with startups, small
                            businesses,
                            and larger brands. Our goal is simple:
                            to create websites that fit your needs and connect with your customers.

                            <br><br>Our skilled web developers focus on making sites that are secure, responsive, and
                            built
                            to
                            last. Whether you want an online shop, a business portfolio,
                            or a custom platform, our professional website developers can bring your ideas to life.
                        </p></details>
                        <br>
                        <a class="btn focus-ring" href="/frontend-development/">Read More...</a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3>Back-End Development</h3><?= tcHomeArtwork('backend', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            Looking for a London development team that handles the nitty-gritty work your website or app
                            needs? We build back-end systems that actually work.

                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>We're a UK software development company that's worked with startups, small
                            businesses,
                            and larger companies. We sort out your data mess, speed things up, and secure everything
                            properly. No fancy promises – just backend work that won't fall over.

                            <br><br>Our backend developers are experts in databases and servers. Secure logins? Payment
                            processing? Complete back-end from scratch? We've got you covered.

                        </p></details>
                        <br>

                        <a class="btn focus-ring" href="/backend-development/">Read More...</a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3>AI Agency & Automation</h3><?= tcHomeArtwork('custom', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            Artificial intelligence (AI) has moved far beyond being just a trendy term—it’s now a core
                            part of how businesses work, grow, and connect with their customers. From automating
                            everyday tasks to running personalised marketing campaigns.
                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>
                            Two of the standout technologies driving this change are the AI chatbot
                            and the AI agent. They may sound similar, but each plays a distinct role, and together they
                            can completely transform how your business runs.
                            <br><br>
                            The good news? You don’t need to be a developer or data expert to take advantage of them,
                            and we can help you to integrate them into your business
                            operations quickly and affordably.
                        </p></details>

                        <a class="btn focus-ring" href="/ai-automation-agency/">Read More...</a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3>AI Workflow Automation</h3><?= tcHomeArtwork('workflow', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            Manual tasks slow down growth and create bottlenecks across sales, operations, and support.
                            We design AI-powered workflows that connect your tools, automate repetitive work, and keep
                            data moving in real time.
                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>
                            From lead routing and CRM updates to proposal generation, onboarding, and internal
                            approvals,
                            our workflow automations reduce errors and free your team for higher-value work.
                            <br><br>
                            We build on trusted platforms like Make, n8n, and API-based integrations to deliver reliable
                            automations that scale with your business.
                        </p></details>
                        <a class="btn focus-ring" href="/ai-workflow-automation/">Read More...</a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3>Marketing Automation Services</h3><?= tcHomeArtwork('marketing', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            We help you automate the full marketing funnel with smarter campaigns, better segmentation,
                            and personalized messaging powered by AI.
                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>
                            Our team sets up lead nurturing sequences, email automation, audience scoring, campaign
                            triggers,
                            and reporting dashboards so your marketing runs consistently without manual follow-up.
                            <br><br>
                            The result is faster pipeline growth, improved conversion rates, and clear visibility on
                            what drives ROI.
                        </p></details>
                        <a class="btn focus-ring" href="/marketing-automation-services/">Read More...</a>
                    </article>
                    <article class="service-block">
                        <div class="home3d-service-header"><h3>Mobile Application Development</h3><?= tcHomeArtwork('mobile', true) ?></div>
                        <hr>
                        <p class="home3d-service-intro">
                            In today’s mobile-first world, having a dedicated mobile application is essential for
                            business success.
                            We develop custom iOS and Android apps that engage users, drive revenue, and build lasting
                            customer relationships.
                            </p>
<details class="home3d-service-details"><summary>Full description</summary><p>
                            Whether you need a native iOS app, a powerful Android application, or a cross-platform
                            solution that reaches both markets,
                            our experienced mobile development team delivers high-quality apps that exceed user
                            expectations.
                            <br><br>
                            From initial concept and design through launch and ongoing support, we guide you through
                            every step of the mobile app development process.
                            Our apps achieve 3x higher conversion rates, generate significantly higher revenue, and
                            improve customer retention by 42%.
                        </p></details>
                        <br>
                        <a class="btn focus-ring" href="/mobile-applications/">Read More...</a>
                    </article>
                    
                </section>
                <!-- <div class="hero-cta services-cta">
                    <a class="btn focus-ring" href="/contacts/">GET A QUOTE</a>
                    <a class="btn secondary focus-ring" href="/contacts/">KNOW MORE</a>
                </div> -->
            </div>

            <!-- Testimonials -->
            <section class="testimonials-section home3d-ratings" aria-labelledby="testimonials-heading">
                <h2 id="testimonials-heading">What Our Clients Say</h2>
                <div class="testimonials-grid home3d-quotes">
                    <article class="testimonial-card"><?= tcHomeRatingStar(0) ?>
                        <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;
                        </div>
                        <blockquote>
                            <p>&ldquo;Terra Connect transformed our online presence. Their AI chatbot integration
                                increased customer engagement by 300%. Professional team with outstanding communication
                                throughout the project.&rdquo;</p>
                        </blockquote>
                        <footer><span class="home3d-rating-initials" aria-hidden="true">SJ</span><span class="home3d-rating-author"><strong>Sarah J.</strong>
                            <span class="testimonial-role">CEO, Tech Startup</span></span></footer>
                    </article>

                    <article class="testimonial-card"><?= tcHomeRatingStar(1) ?>
                        <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;
                        </div>
                        <blockquote>
                            <p>&ldquo;From concept to launch in 6 weeks. The team delivered exactly what we needed and
                                communicated every step of the way. Our new website loads 40% faster and converts
                                significantly better.&rdquo;</p>
                        </blockquote>
                        <footer><span class="home3d-rating-initials" aria-hidden="true">MC</span><span class="home3d-rating-author"><strong>Michael C.</strong>
                            <span class="testimonial-role">Founder, E-commerce Brand</span></span></footer>
                    </article>

                    <article class="testimonial-card"><?= tcHomeRatingStar(2) ?>
                        <div class="testimonial-stars" aria-label="5 out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;
                        </div>
                        <blockquote>
                            <p>&ldquo;Our mobile app now has 42% better retention rates. The development quality is
                                exceptional and the ongoing support keeps everything running smoothly.&rdquo;</p>
                        </blockquote>
                        <footer><span class="home3d-rating-initials" aria-hidden="true">ER</span><span class="home3d-rating-author"><strong>Emma R.</strong>
                            <span class="testimonial-role">Product Manager, FinTech Company</span></span></footer>
                    </article>
                    <div class="home3d-quote-controls"><button type="button" class="home3d-quote-prev focus-ring" aria-label="Previous testimonial">‹</button><span class="home3d-quote-status" role="status" aria-live="polite" aria-atomic="true">1 / 3</span><button type="button" class="home3d-quote-next focus-ring" aria-label="Next testimonial">›</button></div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261206-server-scenes-2" defer></script>
    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () {
                if (new URLSearchParams(window.location.search).has('flat') ||
                    window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                    (navigator.connection && navigator.connection.saveData)) return;
                function activateHome3d() {
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                        (navigator.connection && navigator.connection.saveData)) return;
                    var home3d = document.createElement('script');
                    home3d.src = '/scripts/home3d.min.js?v=20261206-server-scenes-2';
                    home3d.async = true;
                    document.body.appendChild(home3d);
                }
                // The static hero already has its final layout. Start the
                // decorative layer after load without an extra idle delay.
                activateHome3d();
            }, 0);
        }, { once: true });
    </script>

</body>

</html>
