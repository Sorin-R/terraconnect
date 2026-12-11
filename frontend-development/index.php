<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('frontend-development'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head>
    <!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

    <!-- Primary SEO -->
    <title<?= tc_cms_attrs('frontend-development.f0001', 'v1') ?>><?= tc_cms_content('frontend-development.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('frontend-development.f0002') ?>" <?= tc_cms_bindings(['content' => 'frontend-development.f0002']) ?>/>
    <meta name="keywords"
        content="front end web developer, frontend development London, web development UK, responsive web design, London web developers" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/frontend-development/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/frontend-development/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/frontend-development/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/frontend-development/" />
    <meta property="og:title" content="<?= tc_cms_attribute('frontend-development.f0003') ?>" <?= tc_cms_bindings(['content' => 'frontend-development.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('frontend-development.f0004') ?>" <?= tc_cms_bindings(['content' => 'frontend-development.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('frontend-development.f0005') ?>" <?= tc_cms_bindings(['content' => 'frontend-development.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('frontend-development.f0006') ?>" <?= tc_cms_bindings(['content' => 'frontend-development.f0006']) ?>/>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/index.min.css?v=20261211-carousel-smooth-loop-1" as="style" />

    <!-- Fonts / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261211-carousel-smooth-loop-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/frontend-development.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />

    <!-- Structured Data for Service Page -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Service",
        "name": "Frontend Development Services",
        "provider": {
            "@type": "Organization",
            "name": "Terra Connect Ltd",
            "url": "https://terraconnect.co.uk/",
            "logo": {
                "@type": "ImageObject",
                "url": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
                "width": 200,
                "height": 60
            }
        },
        "description": "Professional frontend development services including responsive web design, user interface development, and performance optimization.",
        "areaServed": "United Kingdom",
        "serviceType": "Web Development"
    }
    </script>

    <!-- Security (UPDATED CSP to allow GTM and other external resources) -->
    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://www.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://www.google-analytics.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com;
        ">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />

</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('frontend-development.f0007') ?>"<?= tc_cms_attrs('frontend-development.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0007']) ?>><?= tc_cms_content('frontend-development.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv" data-pp-step="1" data-pp-total="6" data-pp-next="/backend-development/|Back-End Development">
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('frontend-development.f0009', 'v1') ?>><?= tc_cms_content('frontend-development.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('frontend-development.f0010', 'v1') ?>><?= tc_cms_content('frontend-development.f0010', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('frontend-development.f0011') ?>"<?= tc_cms_attrs('frontend-development.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0011']) ?>><?= tc_cms_content('frontend-development.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('frontend-development.f0013') ?>"<?= tc_cms_attrs('frontend-development.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0013']) ?>><?= tc_cms_content('frontend-development.f0014', 'v1') ?></a>
                </div>
                <figure class="pp-art">
                    <img src="/images/img-webp/services/frontend-development.webp" srcset="/images/img-webp/services/frontend-development-720.webp 720w, /images/img-webp/services/frontend-development.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="A Terra Connect front-end developer builds a responsive website with HTML, CSS, JavaScript, React and TypeScript" fetchpriority="high" decoding="async" />
                    <figcaption>Service 01 &middot; Front-end development</figcaption>
                </figure>
            </section>

            <div class="content-container">
                <!-- Introduction -->
                <section class="content-section">
                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0015', 'v1') ?>><?= tc_cms_content('frontend-development.f0015', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0016', 'v1') ?>><?= tc_cms_content('frontend-development.f0016', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0017', 'v1') ?>><?= tc_cms_content('frontend-development.f0017', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0018', 'v1') ?>><?= tc_cms_content('frontend-development.f0018', 'v1') ?></p>
                    </div>
                </section>

                <!-- Front End Web Developer Services Image -->
                <section class="content-section">
                    <figure class="section-figure">
                        <img src="/images/img-webp/services/front-end-web-developer-services.webp" srcset="/images/img-webp/services/front-end-web-developer-services-800.webp 800w, /images/img-webp/services/front-end-web-developer-services.webp 1536w" sizes="(max-width: 900px) 100vw, 900px" width="1536" height="1024"
                             alt="<?= tc_cms_attribute('frontend-development.f0019') ?>"
                             title="Expert front end web developer building modern, fast-loading websites"
                             loading="lazy"
                             width="800" height="400"<?= tc_cms_bindings(['alt' => 'frontend-development.f0019']) ?>>
                        <figcaption<?= tc_cms_attrs('frontend-development.f0020', 'v1') ?>><?= tc_cms_content('frontend-development.f0020', 'v1') ?></figcaption>
                    </figure>
                </section>

                <!-- Why Your Business Needs a Strong Digital Partner -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('frontend-development.f0021', 'v1') ?>><?= tc_cms_content('frontend-development.f0021', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0022', 'v1') ?>><?= tc_cms_content('frontend-development.f0022', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0023', 'v1') ?>><?= tc_cms_content('frontend-development.f0023', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0024', 'v1') ?>><?= tc_cms_content('frontend-development.f0024', 'v1') ?></p>
                    </div>

                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('frontend-development.f0025', 'v1') ?>><?= tc_cms_content('frontend-development.f0025', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0026', 'v1') ?>><?= tc_cms_content('frontend-development.f0026', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0027', 'v1') ?>><?= tc_cms_content('frontend-development.f0027', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0028', 'v1') ?>><?= tc_cms_content('frontend-development.f0028', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0029', 'v1') ?>><?= tc_cms_content('frontend-development.f0029', 'v1') ?></li>
                    </ul>

                    <div class="highlight-box">
                        <h3<?= tc_cms_attrs('frontend-development.f0030', 'v1') ?>><?= tc_cms_content('frontend-development.f0030', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('frontend-development.f0031', 'v1') ?>><?= tc_cms_content('frontend-development.f0031', 'v1') ?></p>
                    </div>
                </section>

                <!-- Our Role as a Web Development Leader -->
                <section class="content-section" id="our-approach">
                    <h2 class="section-title"<?= tc_cms_attrs('frontend-development.f0032', 'v1') ?>><?= tc_cms_content('frontend-development.f0032', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0033', 'v1') ?>><?= tc_cms_content('frontend-development.f0033', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0034', 'v1') ?>><?= tc_cms_content('frontend-development.f0034', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0035', 'v1') ?>><?= tc_cms_content('frontend-development.f0035', 'v1') ?></p>
                    </div>

                    <div class="process-grid">
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <h3 class="step-title"<?= tc_cms_attrs('frontend-development.f0036', 'v1') ?>><?= tc_cms_content('frontend-development.f0036', 'v1') ?></h3>
                            <p class="step-description"<?= tc_cms_attrs('frontend-development.f0037', 'v1') ?>><?= tc_cms_content('frontend-development.f0037', 'v1') ?></p>
                        </div>

                        <div class="process-step">
                            <div class="step-number">2</div>
                            <h3 class="step-title"<?= tc_cms_attrs('frontend-development.f0038', 'v1') ?>><?= tc_cms_content('frontend-development.f0038', 'v1') ?></h3>
                            <p class="step-description"<?= tc_cms_attrs('frontend-development.f0039', 'v1') ?>><?= tc_cms_content('frontend-development.f0039', 'v1') ?></p>
                        </div>

                        <div class="process-step">
                            <div class="step-number">3</div>
                            <h3 class="step-title"<?= tc_cms_attrs('frontend-development.f0040', 'v1') ?>><?= tc_cms_content('frontend-development.f0040', 'v1') ?></h3>
                            <p class="step-description"<?= tc_cms_attrs('frontend-development.f0041', 'v1') ?>><?= tc_cms_content('frontend-development.f0041', 'v1') ?></p>
                        </div>

                        <div class="process-step">
                            <div class="step-number">4</div>
                            <h3 class="step-title"<?= tc_cms_attrs('frontend-development.f0042', 'v1') ?>><?= tc_cms_content('frontend-development.f0042', 'v1') ?></h3>
                            <p class="step-description"<?= tc_cms_attrs('frontend-development.f0043', 'v1') ?>><?= tc_cms_content('frontend-development.f0043', 'v1') ?></p>
                        </div>

                        <div class="process-step">
                            <div class="step-number">5</div>
                            <h3 class="step-title"<?= tc_cms_attrs('frontend-development.f0044', 'v1') ?>><?= tc_cms_content('frontend-development.f0044', 'v1') ?></h3>
                            <p class="step-description"<?= tc_cms_attrs('frontend-development.f0045', 'v1') ?>><?= tc_cms_content('frontend-development.f0045', 'v1') ?></p>
                        </div>
                    </div>

                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0046', 'v1') ?>><?= tc_cms_content('frontend-development.f0046', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0047', 'v1') ?>><?= tc_cms_content('frontend-development.f0047', 'v1') ?></p>
                    </div>
                </section>

                <!-- Building Beyond Expectations -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('frontend-development.f0048', 'v1') ?>><?= tc_cms_content('frontend-development.f0048', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0049', 'v1') ?>><?= tc_cms_content('frontend-development.f0049', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0050', 'v1') ?>><?= tc_cms_content('frontend-development.f0050', 'v1') ?></p>
                    </div>

                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('frontend-development.f0051', 'v1') ?>><?= tc_cms_content('frontend-development.f0051', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0052', 'v1') ?>><?= tc_cms_content('frontend-development.f0052', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0053', 'v1') ?>><?= tc_cms_content('frontend-development.f0053', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0054', 'v1') ?>><?= tc_cms_content('frontend-development.f0054', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0055', 'v1') ?>><?= tc_cms_content('frontend-development.f0055', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0056', 'v1') ?>><?= tc_cms_content('frontend-development.f0056', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0057', 'v1') ?>><?= tc_cms_content('frontend-development.f0057', 'v1') ?></li>
                    </ul>

                    <div class="highlight-box">
                        <h3<?= tc_cms_attrs('frontend-development.f0058', 'v1') ?>><?= tc_cms_content('frontend-development.f0058', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('frontend-development.f0059', 'v1') ?>><?= tc_cms_content('frontend-development.f0059', 'v1') ?></p>
                    </div>
                </section>

                <!-- Why Front End Web Developers Matter -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('frontend-development.f0060', 'v1') ?>><?= tc_cms_content('frontend-development.f0060', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('frontend-development.f0061', 'v1') ?>><?= tc_cms_content('frontend-development.f0061', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0062', 'v1') ?>><?= tc_cms_content('frontend-development.f0062', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0063', 'v1') ?>><?= tc_cms_content('frontend-development.f0063', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0064', 'v1') ?>><?= tc_cms_content('frontend-development.f0064', 'v1') ?></p>

                        <p<?= tc_cms_attrs('frontend-development.f0065', 'v1') ?>><?= tc_cms_content('frontend-development.f0065', 'v1') ?></p>
                    </div>
                </section>

                <!-- Call to Action -->
                <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('frontend'); ?>
                <section class="content-section cta-section">
                    <h2 class="section-title"<?= tc_cms_attrs('frontend-development.f0066', 'v1') ?>><?= tc_cms_content('frontend-development.f0066', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('frontend-development.f0067', 'v1') ?>><?= tc_cms_content('frontend-development.f0067', 'v1') ?></p>

                    <p<?= tc_cms_attrs('frontend-development.f0068', 'v1') ?>><?= tc_cms_content('frontend-development.f0068', 'v1') ?></p>

                    <p<?= tc_cms_attrs('frontend-development.f0069', 'v1') ?>><?= tc_cms_content('frontend-development.f0069', 'v1') ?></p>

                    <p<?= tc_cms_attrs('frontend-development.f0070', 'v1') ?>><?= tc_cms_content('frontend-development.f0070', 'v1') ?></p>

                    <div class="hero-cta">
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('frontend-development.f0071') ?>"<?= tc_cms_attrs('frontend-development.f0072', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0071']) ?>><?= tc_cms_content('frontend-development.f0072', 'v1') ?></a>
                        <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('frontend-development.f0073') ?>"<?= tc_cms_attrs('frontend-development.f0074', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0073']) ?>><?= tc_cms_content('frontend-development.f0074', 'v1') ?></a>
                    </div>
                </section>
            </div>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261211-carousel-smooth-loop-1" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261207-services-redesign-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261207-services-redesign-1" defer></script>

</body>

</html>