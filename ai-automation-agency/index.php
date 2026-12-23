<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('ai-automation-agency'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->

    <!-- More specific keywords based on content -->
    <meta name="keywords" content="AI automation agency, AI chatbots, AI marketing strategies, business automation, 
        digital transformation, AI agents, marketing automation, UK AI agency, London AI automation" />

    <!-- Primary SEO -->
    <title<?= tc_cms_attrs('ai-automation-agency.f0001', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0001', 'v1') ?></title>
    <meta name="description" content="<?= tc_cms_attribute('ai-automation-agency.f0002') ?>" <?= tc_cms_bindings(['content' => 'ai-automation-agency.f0002']) ?>/>

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/ai-automation-agency/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/ai-automation-agency/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/ai-automation-agency/" />

    <!-- Open Graph / Twitter - FIXED -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/ai-automation-agency/" />
    <meta property="og:title" content="<?= tc_cms_attribute('ai-automation-agency.f0003') ?>" <?= tc_cms_bindings(['content' => 'ai-automation-agency.f0003']) ?>/>
    <meta property="og:description" content="<?= tc_cms_attribute('ai-automation-agency.f0004') ?>" <?= tc_cms_bindings(['content' => 'ai-automation-agency.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <?php tc_social_card('/images/img-webp/services/ai-automation.webp', 'AI automation connecting CRM, email and business applications'); ?>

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

    <link rel="stylesheet" href="/styles/pages/ai-automation-agency.min.css?v=20261214-less-smog" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261214-less-smog" />

    <!-- Structured Data: Service -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "AI automation agency services",
            "serviceType": "AI automation",
            "url": "https://terraconnect.co.uk/ai-automation-agency/",
            "description": "AI agents, chatbots and automated workflows for UK businesses, built around your own knowledge and connected to the tools you already use.",
            "provider": {
                "@type": "Organization",
                "name": "Terra Connect Ltd",
                "url": "https://terraconnect.co.uk/"
            },
            "areaServed": [
                { "@type": "City", "name": "London" },
                { "@type": "Country", "name": "United Kingdom" }
            ],
            "offers": {
                "@type": "Offer",
                "priceCurrency": "GBP",
                "priceSpecification": {
                    "@type": "PriceSpecification",
                    "minPrice": 250,
                    "priceCurrency": "GBP"
                }
            }
        }
    </script>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/service-page.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>

    <!-- Security (UPDATED CSP to allow GTM and other external resources) -->
    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://*.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com https://cdn.jsdelivr.net 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com https://api.emailjs.com;
        frame-src https://www.google.com;
        ">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />

    <script src="/scripts/project-planner.js?v=20261223-1" defer></script>
    <link rel="stylesheet" href="/styles/project-planner.css?v=20261223-1" />
</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('ai-automation-agency.f0007') ?>"<?= tc_cms_attrs('ai-automation-agency.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0007']) ?>><?= tc_cms_content('ai-automation-agency.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>
        <main id="main" class="sv" data-pp-step="4" data-pp-total="6" data-pp-prev="/mobile-applications/|Mobile Applications" data-pp-next="/ai-workflow-automation/|AI Workflow Automation">
            <!-- Hero -->
            <section class="hero" data-hero-zoom aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('ai-automation-agency.f0009', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0009', 'v1') ?></h1>
                    <div class="hero-p-background">
                        <p class="hero-p"<?= tc_cms_attrs('ai-automation-agency.f0010', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0010', 'v1') ?></p>
                    </div>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('ai-automation-agency.f0011') ?>"<?= tc_cms_attrs('ai-automation-agency.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0011']) ?>><?= tc_cms_content('ai-automation-agency.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('ai-automation-agency.f0013') ?>"<?= tc_cms_attrs('ai-automation-agency.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0013']) ?>><?= tc_cms_content('ai-automation-agency.f0014', 'v1') ?></a>
                </div>
                <figure class="pp-art">
                    <img src="/images/img-webp/services/ai-automation.webp" srcset="/images/img-webp/services/ai-automation-720.webp 720w, /images/img-webp/services/ai-automation.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="<?= tc_cms_attribute('ai-automation-agency.f0238') ?>" fetchpriority="high" decoding="async" <?= tc_cms_bindings(['alt' => 'ai-automation-agency.f0238']) ?>/>
                    <figcaption<?= tc_cms_attrs('ai-automation-agency.f0239', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0239', 'v1') ?></figcaption>
                </figure>
            </section>
            <div class="content-container">

            <section class="content-section" id="what-we-automate" aria-labelledby="heading-automate">
                <h2 class="section-title" id="heading-automate"<?= tc_cms_attrs('ai-automation-agency.f0240', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0240', 'v1') ?></h2>
                <p<?= tc_cms_attrs('ai-automation-agency.f0241', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0241', 'v1') ?></p>
                <div class="sv-cards">
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0242') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0242']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0243', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0243', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0244', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0244', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0245') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0245']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0246', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0246', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0247', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0247', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0248') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0248']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0249', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0249', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0250', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0250', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0251') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0251']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0252', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0252', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0253', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0253', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0254') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0254']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0255', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0255', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0256', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0256', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0257') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0257']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0258', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0258', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0259', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0259', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0260') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0260']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0261', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0261', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0262', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0262', 'v1') ?></p></a>
                    <a class="sv-card" href="<?= tc_cms_attribute('ai-automation-agency.f0263') ?>"<?= tc_cms_bindings(['href' => 'ai-automation-agency.f0263']) ?>><h3<?= tc_cms_attrs('ai-automation-agency.f0264', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0264', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0265', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0265', 'v1') ?></p></a>
                </div>
                <aside class="highlight-box" aria-label="Where to start">
                    <p<?= tc_cms_attrs('ai-automation-agency.f0266', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0266', 'v1') ?></p>
                </aside>
            </section>

            <section class="content-section" id="jobs" aria-labelledby="heading-jobs">
                <h2 class="section-title" id="heading-jobs"<?= tc_cms_attrs('ai-automation-agency.f0267', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0267', 'v1') ?></h2>
                <p<?= tc_cms_attrs('ai-automation-agency.f0268', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0268', 'v1') ?></p>
                <ul class="feature-list">
                    <li<?= tc_cms_attrs('ai-automation-agency.f0269', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0269', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0270', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0270', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0271', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0271', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0272', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0272', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0273', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0273', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0274', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0274', 'v1') ?></li>
                </ul>
            </section>

                <section class="content-section tc-reference" id="enquiry-example">
                    <h2 class="section-title">What could an enquiry workflow save?</h2>
                    <p class="section-content">Suppose a team receives 600 enquiries a month. Checking each one takes seven minutes. With a draft and suggested routing, a person spends two minutes checking each result. The difference is 50 hours a month.</p>
                    <p class="section-content">At £24 per staff hour those hours are worth £1,200. Subtract £150 for monthly running costs and £3,000 for setup, and the first year releases £9,600 of net time value. These are hypothetical inputs. If checks take five minutes instead, that figure falls to £960.</p>
                    <p class="section-content">Try both scenarios below. For an actual pilot, record exceptions separately and use the <a href="/services/ai-consulting-strategy/#pilot-scorecard">pilot scorecard</a> before expanding the workflow.</p>
                </section>

                <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/project-planner.php'; tc_planner('automation'); ?>

            <section class="content-section" id="process" aria-labelledby="heading-process">
                <h2 class="section-title" id="heading-process"<?= tc_cms_attrs('ai-automation-agency.f0275', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0275', 'v1') ?></h2>
                <div class="sv-cards sv-cards-3">
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0276', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0276', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0277', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0277', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0278') ?>"<?= tc_cms_attrs('ai-automation-agency.f0279', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0278']) ?>><?= tc_cms_content('ai-automation-agency.f0279', 'v1') ?></a></div>
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0280', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0280', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0281', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0281', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0282') ?>"<?= tc_cms_attrs('ai-automation-agency.f0283', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0282']) ?>><?= tc_cms_content('ai-automation-agency.f0283', 'v1') ?></a></div>
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0284', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0284', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0285', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0285', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0286') ?>"<?= tc_cms_attrs('ai-automation-agency.f0287', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0286']) ?>><?= tc_cms_content('ai-automation-agency.f0287', 'v1') ?></a></div>
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0288', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0288', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0289', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0289', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0290') ?>"<?= tc_cms_attrs('ai-automation-agency.f0291', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0290']) ?>><?= tc_cms_content('ai-automation-agency.f0291', 'v1') ?></a></div>
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0292', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0292', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0293', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0293', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0294') ?>"<?= tc_cms_attrs('ai-automation-agency.f0295', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0294']) ?>><?= tc_cms_content('ai-automation-agency.f0295', 'v1') ?></a></div>
                    <div class="sv-card"><h3<?= tc_cms_attrs('ai-automation-agency.f0296', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0296', 'v1') ?></h3><p<?= tc_cms_attrs('ai-automation-agency.f0297', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0297', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('ai-automation-agency.f0298') ?>"<?= tc_cms_attrs('ai-automation-agency.f0299', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0298']) ?>><?= tc_cms_content('ai-automation-agency.f0299', 'v1') ?></a></div>
                </div>
            </section>

            <section class="content-section" id="safety" aria-labelledby="heading-safety">
                <h2 class="section-title" id="heading-safety"<?= tc_cms_attrs('ai-automation-agency.f0300', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0300', 'v1') ?></h2>
                <ul class="feature-list">
                    <li<?= tc_cms_attrs('ai-automation-agency.f0301', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0301', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0302', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0302', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0303', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0303', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0304', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0304', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0305', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0305', 'v1') ?></li>
                </ul>
            </section>

            <section class="content-section" id="compare" aria-labelledby="heading-compare">
                <h2 class="section-title" id="heading-compare"<?= tc_cms_attrs('ai-automation-agency.f0306', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0306', 'v1') ?></h2>
                <div class="comparison-table">
                    <table>
                        <thead>
                            <tr><th scope="col"<?= tc_cms_attrs('ai-automation-agency.f0307', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0307', 'v1') ?></th><th scope="col"<?= tc_cms_attrs('ai-automation-agency.f0308', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0308', 'v1') ?></th><th scope="col"<?= tc_cms_attrs('ai-automation-agency.f0309', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0309', 'v1') ?></th><th scope="col"<?= tc_cms_attrs('ai-automation-agency.f0310', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0310', 'v1') ?></th></tr>
                        </thead>
                        <tbody>
                            <tr><th scope="row"<?= tc_cms_attrs('ai-automation-agency.f0311', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0311', 'v1') ?></th><td<?= tc_cms_attrs('ai-automation-agency.f0312', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0312', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0313', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0313', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0314', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0314', 'v1') ?></td></tr>
                            <tr><th scope="row"<?= tc_cms_attrs('ai-automation-agency.f0315', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0315', 'v1') ?></th><td<?= tc_cms_attrs('ai-automation-agency.f0316', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0316', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0317', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0317', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0318', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0318', 'v1') ?></td></tr>
                            <tr><th scope="row"<?= tc_cms_attrs('ai-automation-agency.f0319', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0319', 'v1') ?></th><td<?= tc_cms_attrs('ai-automation-agency.f0320', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0320', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0321', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0321', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0322', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0322', 'v1') ?></td></tr>
                            <tr><th scope="row"<?= tc_cms_attrs('ai-automation-agency.f0323', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0323', 'v1') ?></th><td<?= tc_cms_attrs('ai-automation-agency.f0324', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0324', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0325', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0325', 'v1') ?></td><td<?= tc_cms_attrs('ai-automation-agency.f0326', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0326', 'v1') ?></td></tr>
                        </tbody>
                    </table>
                </div>
                <p<?= tc_cms_attrs('ai-automation-agency.f0327', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0327', 'v1') ?></p>
            </section>

            <section class="content-section" id="marketing" aria-labelledby="heading-marketing">
                <h2 class="section-title" id="heading-marketing"<?= tc_cms_attrs('ai-automation-agency.f0328', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0328', 'v1') ?></h2>
                <p<?= tc_cms_attrs('ai-automation-agency.f0329', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0329', 'v1') ?></p>
            </section>

            <section class="content-section" id="faq" aria-labelledby="faq-heading">
                <h2 class="section-title" id="faq-heading"<?= tc_cms_attrs('ai-automation-agency.f0330', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0330', 'v1') ?></h2>
                <div class="sv-faq"><?php tc_sv_faq_start(); ?><details><summary<?= tc_cms_attrs('ai-automation-agency.f0331', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0331', 'v1') ?></summary><div><p<?= tc_cms_attrs('ai-automation-agency.f0332', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0332', 'v1') ?></p></div></details>
<details><summary<?= tc_cms_attrs('ai-automation-agency.f0333', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0333', 'v1') ?></summary><div><p<?= tc_cms_attrs('ai-automation-agency.f0334', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0334', 'v1') ?></p></div></details>
<details><summary<?= tc_cms_attrs('ai-automation-agency.f0335', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0335', 'v1') ?></summary><div><p<?= tc_cms_attrs('ai-automation-agency.f0336', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0336', 'v1') ?></p></div></details>
<details><summary<?= tc_cms_attrs('ai-automation-agency.f0337', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0337', 'v1') ?></summary><div><p<?= tc_cms_attrs('ai-automation-agency.f0338', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0338', 'v1') ?></p></div></details>
<details><summary<?= tc_cms_attrs('ai-automation-agency.f0339', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0339', 'v1') ?></summary><div><p<?= tc_cms_attrs('ai-automation-agency.f0340', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0340', 'v1') ?></p></div></details><?php tc_sv_faq_end(); ?></div>
            </section>

            <!-- Contact Form -->
            <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('ai-automation', false); ?>
            <section class="content-section cta-section" aria-labelledby="closing-heading">
                <h2 class="section-title" id="closing-heading"<?= tc_cms_attrs('ai-automation-agency.f0341', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0341', 'v1') ?></h2>
                <p<?= tc_cms_attrs('ai-automation-agency.f0342', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0342', 'v1') ?></p>
                <div class="hero-cta"><a class="btn focus-ring" href="<?= tc_cms_attribute('ai-automation-agency.f0343') ?>"<?= tc_cms_attrs('ai-automation-agency.f0344', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0343']) ?>><?= tc_cms_content('ai-automation-agency.f0344', 'v1') ?></a> <?= tc_booking_button() ?></div>
            </section>
            <section class="contact-section">
                <div class="form-section">
                    <h2 id="contact-form-title" class="section-title"<?= tc_cms_attrs('ai-automation-agency.f0209', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0209', 'v1') ?></h2>
                    <form id="ai-automation-form" class="contact-form" action="#" method="POST"
                        aria-labelledby="contact-form-title" data-emailjs-service="service_pkq52m8"
                        data-emailjs-template="template_dlwb3sa" data-emailjs-public-key="2eh_xiMVFCJY4U9yP"
                        data-success-message="Message sent. We will get back to you soon.">
                        <input type="hidden" name="formType" value="AI automation enquiry">
                        <input type="hidden" name="subject" value="">
                        <input type="hidden" name="title" value="">
                        <input type="hidden" name="name" value="">
                        <input type="hidden" name="from_name" value="">
                        <input type="hidden" name="reply_to" value="">
                        <input type="hidden" name="time" value="">
                        <input type="hidden" name="pageUrl" value="">
                        <input type="hidden" name="submittedAt" value="">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="firstName"<?= tc_cms_attrs('ai-automation-agency.f0210', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0210', 'v1') ?></label>
                                <input type="text" id="firstName" name="firstName" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="lastName"<?= tc_cms_attrs('ai-automation-agency.f0211', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0211', 'v1') ?></label>
                                <input type="text" id="lastName" name="lastName" required aria-required="true">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="email"<?= tc_cms_attrs('ai-automation-agency.f0212', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0212', 'v1') ?></label>
                                <input type="email" id="email" name="email" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="phone"<?= tc_cms_attrs('ai-automation-agency.f0213', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0213', 'v1') ?></label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company"<?= tc_cms_attrs('ai-automation-agency.f0214', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0214', 'v1') ?></label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-group">
                            <label for="service"<?= tc_cms_attrs('ai-automation-agency.f0215', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0215', 'v1') ?></label>
                            <select id="service" name="service">
                                <option value=""<?= tc_cms_attrs('ai-automation-agency.f0216', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0216', 'v1') ?></option>
                                <option value="ai-chatbots"<?= tc_cms_attrs('ai-automation-agency.f0217', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0217', 'v1') ?></option>
                                <option value="web-development"<?= tc_cms_attrs('ai-automation-agency.f0218', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0218', 'v1') ?></option>
                                <option value="app-development"<?= tc_cms_attrs('ai-automation-agency.f0219', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0219', 'v1') ?></option>
                                <option value="backend-systems"<?= tc_cms_attrs('ai-automation-agency.f0220', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0220', 'v1') ?></option>
                                <option value="ai-integration"<?= tc_cms_attrs('ai-automation-agency.f0221', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0221', 'v1') ?></option>
                                <option value="consultation"<?= tc_cms_attrs('ai-automation-agency.f0222', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0222', 'v1') ?></option>
                                <option value="other"<?= tc_cms_attrs('ai-automation-agency.f0223', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0223', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="budget"<?= tc_cms_attrs('ai-automation-agency.f0224', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0224', 'v1') ?></label>
                            <select id="budget" name="budget">
                                <option value=""<?= tc_cms_attrs('ai-automation-agency.f0225', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0225', 'v1') ?></option>
                                <option value="under-5k"<?= tc_cms_attrs('ai-automation-agency.f0226', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0226', 'v1') ?></option>
                                <option value="5k-15k">£5,000 - £15,000</option>
                                <option value="15k-30k">£15,000 - £30,000</option>
                                <option value="30k-50k">£30,000 - £50,000</option>
                                <option value="over-50k"<?= tc_cms_attrs('ai-automation-agency.f0227', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0227', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="timeline"<?= tc_cms_attrs('ai-automation-agency.f0228', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0228', 'v1') ?></label>
                            <select id="timeline" name="timeline">
                                <option value=""<?= tc_cms_attrs('ai-automation-agency.f0229', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0229', 'v1') ?></option>
                                <option value="asap"<?= tc_cms_attrs('ai-automation-agency.f0230', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0230', 'v1') ?></option>
                                <option value="1-month"<?= tc_cms_attrs('ai-automation-agency.f0231', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0231', 'v1') ?></option>
                                <option value="2-3-months"<?= tc_cms_attrs('ai-automation-agency.f0232', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0232', 'v1') ?></option>
                                <option value="3-6-months"<?= tc_cms_attrs('ai-automation-agency.f0233', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0233', 'v1') ?></option>
                                <option value="6-months-plus"<?= tc_cms_attrs('ai-automation-agency.f0234', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0234', 'v1') ?></option>
                                <option value="flexible"<?= tc_cms_attrs('ai-automation-agency.f0235', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0235', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message"<?= tc_cms_attrs('ai-automation-agency.f0236', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0236', 'v1') ?></label>
                            <textarea id="message" name="message" required aria-required="true"
                                placeholder="Please describe your project requirements, goals, and any specific features you need..."></textarea>
                        </div>

                        <div class="form-submit">
                            <button type="submit" class="btn focus-ring"<?= tc_cms_attrs('ai-automation-agency.f0237', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0237', 'v1') ?></button>
                        </div>
                        <p class="form-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </section>
            </div>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js" defer></script>
    <script src="/scripts/scripts.min.js?v=20261214-less-smog" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261212-scroll-fix-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261221-vitals" defer></script>

</body>

</html>
