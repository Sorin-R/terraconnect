<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('backend-development'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

    <!-- Primary SEO -->
    <title<?= tc_cms_attrs('backend-development.f0001', 'v1') ?>><?= tc_cms_content('backend-development.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('backend-development.f0002') ?>" <?= tc_cms_bindings(['content' => 'backend-development.f0002']) ?>/>
    <meta name="keywords"
        content="backend development London, API development UK, database design, server architecture, London backend developers, UK software development" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/backend-development/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/backend-development/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/backend-development/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/backend-development/" />
    <meta property="og:title" content="<?= tc_cms_attribute('backend-development.f0003') ?>" <?= tc_cms_bindings(['content' => 'backend-development.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('backend-development.f0004') ?>" <?= tc_cms_bindings(['content' => 'backend-development.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <?php tc_social_card('/images/img-webp/services/backend-development.webp', 'A developer building back-end systems'); ?>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/index.min.css?v=20261214-less-smog" as="style" />

    <!-- Fonts / Icons -->
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261214-less-smog" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261214-less-smog" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/backend-development.min.css?v=20261214-less-smog" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261214-less-smog" />

    <!-- Structured Data for Service Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "Backend Development Services",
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
            "description": "Custom backend development services in London: APIs, databases, integrations, sign-in and payments, admin tools and support for UK businesses.",
            "url": "https://terraconnect.co.uk/backend-development/",
            "areaServed": [
                { "@type": "City", "name": "London" },
                { "@type": "Country", "name": "United Kingdom" }
            ],
            "offers": {
                "@type": "Offer",
                "priceCurrency": "GBP",
                "priceSpecification": { "@type": "PriceSpecification", "minPrice": 250, "priceCurrency": "GBP" }
            },
            "serviceType": "Backend Development"
        }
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
    <a class="skip-link" href="<?= tc_cms_attribute('backend-development.f0007') ?>"<?= tc_cms_attrs('backend-development.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0007']) ?>><?= tc_cms_content('backend-development.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv" data-pp-step="2" data-pp-total="6" data-pp-prev="/frontend-development/|Front-End Development" data-pp-next="/mobile-applications/|Mobile Applications">
            <!-- Hero -->
            <section class="hero" data-hero-zoom aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('backend-development.f0009', 'v1') ?>><?= tc_cms_content('backend-development.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('backend-development.f0010', 'v1') ?>><?= tc_cms_content('backend-development.f0010', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('backend-development.f0011') ?>"<?= tc_cms_attrs('backend-development.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0011']) ?>><?= tc_cms_content('backend-development.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('backend-development.f0013') ?>"<?= tc_cms_attrs('backend-development.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0013']) ?>><?= tc_cms_content('backend-development.f0014', 'v1') ?></a>
                </div>
                <figure class="pp-art">
                    <img src="/images/img-webp/services/backend-development.webp" srcset="/images/img-webp/services/backend-development-720.webp 720w, /images/img-webp/services/backend-development.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="<?= tc_cms_attribute('backend-development.f0089') ?>" fetchpriority="high" decoding="async" <?= tc_cms_bindings(['alt' => 'backend-development.f0089']) ?>/>
                    <figcaption<?= tc_cms_attrs('backend-development.f0090', 'v1') ?>><?= tc_cms_content('backend-development.f0090', 'v1') ?></figcaption>
                </figure>
            </section>

            <div class="content-container">
                <section class="content-section" id="what-we-build" aria-labelledby="heading-build">
                    <h2 class="section-title" id="heading-build"<?= tc_cms_attrs('backend-development.f0091', 'v1') ?>><?= tc_cms_content('backend-development.f0091', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0092', 'v1') ?>><?= tc_cms_content('backend-development.f0092', 'v1') ?></p>
                    <div class="sv-cards sv-cards-3">
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0093', 'v1') ?>><?= tc_cms_content('backend-development.f0093', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0094', 'v1') ?>><?= tc_cms_content('backend-development.f0094', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0095', 'v1') ?>><?= tc_cms_content('backend-development.f0095', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0096', 'v1') ?>><?= tc_cms_content('backend-development.f0096', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0097', 'v1') ?>><?= tc_cms_content('backend-development.f0097', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0098', 'v1') ?>><?= tc_cms_content('backend-development.f0098', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0099', 'v1') ?>><?= tc_cms_content('backend-development.f0099', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0100', 'v1') ?>><?= tc_cms_content('backend-development.f0100', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0101', 'v1') ?>><?= tc_cms_content('backend-development.f0101', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0102', 'v1') ?>><?= tc_cms_content('backend-development.f0102', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0103', 'v1') ?>><?= tc_cms_content('backend-development.f0103', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0104', 'v1') ?>><?= tc_cms_content('backend-development.f0104', 'v1') ?></p></div>
                    </div>
                </section>

                <section class="content-section tc-reference" id="api-brief">
                    <h2 class="section-title">What should a backend development brief include?</h2>
                    <p class="section-content">Start with one event, such as a customer sending a quote request. Specify the fields you need, who can read them, what should happen if the same request arrives twice and how staff will spot a failed delivery.</p>
                    <p class="section-content"><strong>Example acceptance test.</strong> Send the same enquiry twice with the same reference while the inbox is offline. Once it reconnects, the sales team should see one enquiry, one confirmation and a record of the retry. Repeat with a different reference to check that a genuine second enquiry is kept.</p>
                    <p class="section-content">For a small project, connecting <a href="/terra-forms/">Terra Forms</a> to <a href="/terra-desk/">Terra Desk</a> may cover the intake step. A custom API becomes useful when staff also need live stock checks, account permissions or a connection to an existing order system. Try the <a href="/process/working-prototype/#booking-test">prototype test plan</a> before budgeting for a full build.</p>
                </section>

                <section class="content-section" id="existing-backend" aria-labelledby="heading-existing">
                    <h2 class="section-title" id="heading-existing"<?= tc_cms_attrs('backend-development.f0105', 'v1') ?>><?= tc_cms_content('backend-development.f0105', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0106', 'v1') ?>><?= tc_cms_content('backend-development.f0106', 'v1') ?></p>
                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('backend-development.f0107', 'v1') ?>><?= tc_cms_content('backend-development.f0107', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0108', 'v1') ?>><?= tc_cms_content('backend-development.f0108', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0109', 'v1') ?>><?= tc_cms_content('backend-development.f0109', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0110', 'v1') ?>><?= tc_cms_content('backend-development.f0110', 'v1') ?></li>
                    </ul>
                </section>

                <section class="content-section" id="technology" aria-labelledby="heading-tech">
                    <h2 class="section-title" id="heading-tech"<?= tc_cms_attrs('backend-development.f0111', 'v1') ?>><?= tc_cms_content('backend-development.f0111', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0112', 'v1') ?>><?= tc_cms_content('backend-development.f0112', 'v1') ?></p>
                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('backend-development.f0113', 'v1') ?>><?= tc_cms_content('backend-development.f0113', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0114', 'v1') ?>><?= tc_cms_content('backend-development.f0114', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0115', 'v1') ?>><?= tc_cms_content('backend-development.f0115', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0116', 'v1') ?>><?= tc_cms_content('backend-development.f0116', 'v1') ?></li>
                    </ul>
                    <p<?= tc_cms_attrs('backend-development.f0117', 'v1') ?>><?= tc_cms_content('backend-development.f0117', 'v1') ?></p>
                </section>

                <section class="content-section" id="security" aria-labelledby="heading-security">
                    <h2 class="section-title" id="heading-security"<?= tc_cms_attrs('backend-development.f0118', 'v1') ?>><?= tc_cms_content('backend-development.f0118', 'v1') ?></h2>
                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('backend-development.f0119', 'v1') ?>><?= tc_cms_content('backend-development.f0119', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0120', 'v1') ?>><?= tc_cms_content('backend-development.f0120', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0121', 'v1') ?>><?= tc_cms_content('backend-development.f0121', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0122', 'v1') ?>><?= tc_cms_content('backend-development.f0122', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0123', 'v1') ?>><?= tc_cms_content('backend-development.f0123', 'v1') ?></li>
                    </ul>
                    <p<?= tc_cms_attrs('backend-development.f0124', 'v1') ?>><?= tc_cms_content('backend-development.f0124', 'v1') ?></p>
                </section>

                <section class="content-section" id="example" aria-labelledby="heading-example">
                    <h2 class="section-title" id="heading-example"<?= tc_cms_attrs('backend-development.f0125', 'v1') ?>><?= tc_cms_content('backend-development.f0125', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0126', 'v1') ?>><?= tc_cms_content('backend-development.f0126', 'v1') ?></p>
                    <p<?= tc_cms_attrs('backend-development.f0127', 'v1') ?>><?= tc_cms_content('backend-development.f0127', 'v1') ?></p>
                </section>

                <section class="content-section" id="process" aria-labelledby="heading-process">
                    <h2 class="section-title" id="heading-process"<?= tc_cms_attrs('backend-development.f0128', 'v1') ?>><?= tc_cms_content('backend-development.f0128', 'v1') ?></h2>
                    <div class="sv-cards sv-cards-3">
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0129', 'v1') ?>><?= tc_cms_content('backend-development.f0129', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0130', 'v1') ?>><?= tc_cms_content('backend-development.f0130', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0131') ?>"<?= tc_cms_attrs('backend-development.f0132', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0131']) ?>><?= tc_cms_content('backend-development.f0132', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0133', 'v1') ?>><?= tc_cms_content('backend-development.f0133', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0134', 'v1') ?>><?= tc_cms_content('backend-development.f0134', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0135') ?>"<?= tc_cms_attrs('backend-development.f0136', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0135']) ?>><?= tc_cms_content('backend-development.f0136', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0137', 'v1') ?>><?= tc_cms_content('backend-development.f0137', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0138', 'v1') ?>><?= tc_cms_content('backend-development.f0138', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0139') ?>"<?= tc_cms_attrs('backend-development.f0140', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0139']) ?>><?= tc_cms_content('backend-development.f0140', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0141', 'v1') ?>><?= tc_cms_content('backend-development.f0141', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0142', 'v1') ?>><?= tc_cms_content('backend-development.f0142', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0143') ?>"<?= tc_cms_attrs('backend-development.f0144', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0143']) ?>><?= tc_cms_content('backend-development.f0144', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0145', 'v1') ?>><?= tc_cms_content('backend-development.f0145', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0146', 'v1') ?>><?= tc_cms_content('backend-development.f0146', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0147') ?>"<?= tc_cms_attrs('backend-development.f0148', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0147']) ?>><?= tc_cms_content('backend-development.f0148', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('backend-development.f0149', 'v1') ?>><?= tc_cms_content('backend-development.f0149', 'v1') ?></h3><p<?= tc_cms_attrs('backend-development.f0150', 'v1') ?>><?= tc_cms_content('backend-development.f0150', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('backend-development.f0151') ?>"<?= tc_cms_attrs('backend-development.f0152', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0151']) ?>><?= tc_cms_content('backend-development.f0152', 'v1') ?></a></div>
                    </div>
                </section>

                <section class="content-section" id="backend-vs-frontend" aria-labelledby="heading-vs">
                    <h2 class="section-title" id="heading-vs"<?= tc_cms_attrs('backend-development.f0153', 'v1') ?>><?= tc_cms_content('backend-development.f0153', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0154', 'v1') ?>><?= tc_cms_content('backend-development.f0154', 'v1') ?></p>
                </section>

                <!-- Final Thoughts & CTA -->
                <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('backend'); ?>
                <section class="content-section cta-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0081', 'v1') ?>><?= tc_cms_content('backend-development.f0081', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('backend-development.f0082', 'v1') ?>><?= tc_cms_content('backend-development.f0082', 'v1') ?></p>

                    <p<?= tc_cms_attrs('backend-development.f0083', 'v1') ?>><?= tc_cms_content('backend-development.f0083', 'v1') ?></p>

                    <p<?= tc_cms_attrs('backend-development.f0084', 'v1') ?>><?= tc_cms_content('backend-development.f0084', 'v1') ?></p>

                    <div class="hero-cta">
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('backend-development.f0085') ?>"<?= tc_cms_attrs('backend-development.f0086', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0085']) ?>><?= tc_cms_content('backend-development.f0086', 'v1') ?></a>
                        <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('backend-development.f0087') ?>"<?= tc_cms_attrs('backend-development.f0088', 'v1') ?><?= tc_cms_bindings(['href' => 'backend-development.f0087']) ?>><?= tc_cms_content('backend-development.f0088', 'v1') ?></a>
                    </div>
                </section>
            </div>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261214-less-smog" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261212-scroll-fix-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261221-vitals" defer></script>

</body>

</html>
