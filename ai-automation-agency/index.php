<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('ai-automation-agency'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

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
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('ai-automation-agency.f0005') ?>" <?= tc_cms_bindings(['content' => 'ai-automation-agency.f0005']) ?>/>
    <meta name="twitter:description" content="<?= tc_cms_attribute('ai-automation-agency.f0006') ?>" <?= tc_cms_bindings(['content' => 'ai-automation-agency.f0006']) ?>/>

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

    <link rel="stylesheet" href="/styles/pages/ai-automation-agency.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />

    <!-- Structured Data for Article -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Article",
            "headline": "AI Automation Agency Guide: How AI Chatbots Drive Marketing Success",
            "description": "Discover how AI automation agencies use chatbots and AI marketing strategies to boost business efficiency by 85% and reduce costs by 60%.",
            "author": {
                "@type": "Person",
                "name": "S Rotaru"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Terra Connect Ltd",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
                    "width": 200,
                    "height": 60
                }
            },
            "datePublished": "2025-09-14",
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "https://terraconnect.co.uk/ai-automation-agency/"
            }
        }
    </script>

    <!-- Security (UPDATED CSP to allow GTM and other external resources) -->
    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://www.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com https://cdn.jsdelivr.net 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://www.google-analytics.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com https://api.emailjs.com;
        frame-src https://www.google.com;
        ">
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />

</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('ai-automation-agency.f0007') ?>"<?= tc_cms_attrs('ai-automation-agency.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0007']) ?>><?= tc_cms_content('ai-automation-agency.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>
        <main id="main" class="sv" data-pp-step="4" data-pp-total="6" data-pp-prev="/mobile-applications/|Mobile Applications" data-pp-next="/ai-workflow-automation/|AI Workflow Automation">
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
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
                    <img src="/images/img-webp/services/ai-automation.webp" srcset="/images/img-webp/services/ai-automation-720.webp 720w, /images/img-webp/services/ai-automation.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="A Terra Connect specialist connects CRM, email, Slack and financial systems through an AI automation hub" fetchpriority="high" decoding="async" />
                    <figcaption>Service 04 &middot; AI &amp; automation</figcaption>
                </figure>
            </section>
            <div class="content-container">

            <!-- Notes Section -->
            <section class="content-section">
                <div class="notes-section">
                    <p<?= tc_cms_attrs('ai-automation-agency.f0015', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0015', 'v1') ?></p>
                    <p><span<?= tc_cms_attrs('ai-automation-agency.f0016', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0016', 'v1') ?></span><time datetime="2023-09-14"<?= tc_cms_attrs('ai-automation-agency.f0017', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0017', 'v1') ?></time></p>
                </div>
            </section>

            <!-- Main Content -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0018', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0018', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0019', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0019', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0020', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0020', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0021', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0021', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0022', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0022', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0023', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0023', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0024', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0024', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0025', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0025', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0026', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0026', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0027', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0027', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0028', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0028', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0029', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0029', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0030', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0030', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0031', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0031', 'v1') ?></h3>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0032', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0032', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0033', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0033', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0034', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0034', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0035', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0035', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0036', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0036', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0037', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0037', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0038', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0038', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0039', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0039', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0040', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0040', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0041', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0041', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0042', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0042', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0043', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0043', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0044', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0044', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0045', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0045', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0046', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0046', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0047', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0047', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0048', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0048', 'v1') ?></p>
            </section>

            <!-- Benefits Section with Animated Counters -->
            <section class="benefits-section" id="benefits">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0049', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0049', 'v1') ?></h2>

                <div class="content-section">
                    <p<?= tc_cms_attrs('ai-automation-agency.f0050', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0050', 'v1') ?></p>

                    <p<?= tc_cms_attrs('ai-automation-agency.f0051', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0051', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('ai-automation-agency.f0052', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0052', 'v1') ?></h3>
                    <ul>
                        <li<?= tc_cms_attrs('ai-automation-agency.f0053', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0053', 'v1') ?></li>
                        <li<?= tc_cms_attrs('ai-automation-agency.f0054', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0054', 'v1') ?></li>
                        <li<?= tc_cms_attrs('ai-automation-agency.f0055', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0055', 'v1') ?></li>
                        <li<?= tc_cms_attrs('ai-automation-agency.f0056', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0056', 'v1') ?></li>
                    </ul>

                    <p<?= tc_cms_attrs('ai-automation-agency.f0057', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0057', 'v1') ?></p>

                    <p<?= tc_cms_attrs('ai-automation-agency.f0058', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0058', 'v1') ?></p>
                </div>

                <div class="benefits-grid">
                    <div class="benefit-card" id="increase-efficiency">
                        <div class="benefit-counter" data-target="85">0%</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('ai-automation-agency.f0059') ?>"<?= tc_cms_attrs('ai-automation-agency.f0060', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0059']) ?>><?= tc_cms_content('ai-automation-agency.f0060', 'v1') ?></a></div>
                        <div class="benefit-description"><span<?= tc_cms_attrs('ai-automation-agency.f0061', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0061', 'v1') ?></span></div>
                    </div>
                    <div class="benefit-card" id="reduce-costs">
                        <div class="benefit-counter" data-target="60">0%</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('ai-automation-agency.f0062') ?>"<?= tc_cms_attrs('ai-automation-agency.f0063', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0062']) ?>><?= tc_cms_content('ai-automation-agency.f0063', 'v1') ?></a></div>
                        <div class="benefit-description"><span<?= tc_cms_attrs('ai-automation-agency.f0064', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0064', 'v1') ?></span></div>
                    </div>
                    <div class="benefit-card" id="competitive-advantages">
                        <div class="benefit-counter" data-target="95">0%</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('ai-automation-agency.f0065') ?>"<?= tc_cms_attrs('ai-automation-agency.f0066', 'v1') ?><?= tc_cms_bindings(['href' => 'ai-automation-agency.f0065']) ?>><?= tc_cms_content('ai-automation-agency.f0066', 'v1') ?></a></div>
                        <div class="benefit-description"><span<?= tc_cms_attrs('ai-automation-agency.f0067', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0067', 'v1') ?></span></div>
                    </div>
                </div>
            </section>

            <section class="content-section">
                <h3<?= tc_cms_attrs('ai-automation-agency.f0068', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0068', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0069', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0069', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0070', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0070', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0071', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0071', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0072', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0072', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0073', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0073', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0074', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0074', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0075', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0075', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0076', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0076', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0077', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0077', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0078', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0078', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0079', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0079', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0080', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0080', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0081', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0081', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0082', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0082', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0083', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0083', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0084', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0084', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0085', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0085', 'v1') ?></h3>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0086', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0086', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0087', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0087', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0088', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0088', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0089', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0089', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0090', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0090', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0091', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0091', 'v1') ?></p>

                <h3 id="ai-chatbots"<?= tc_cms_attrs('ai-automation-agency.f0092', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0092', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0093', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0093', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0094', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0094', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0095', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0095', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0096', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0096', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0097', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0097', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0098', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0098', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0099', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0099', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0100', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0100', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0101', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0101', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0102', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0102', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0103', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0103', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0104', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0104', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0105', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0105', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0106', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0106', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0107', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0107', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0108', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0108', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0109', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0109', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0110', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0110', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0111', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0111', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0112', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0112', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0113', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0113', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0114', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0114', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0115', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0115', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0116', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0116', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0117', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0117', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0118', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0118', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0119', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0119', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0120', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0120', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0121', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0121', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0122', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0122', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0123', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0123', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0124', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0124', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0125', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0125', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0126', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0126', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0127', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0127', 'v1') ?></h3>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0128', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0128', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0129', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0129', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0130', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0130', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0131', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0131', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0132', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0132', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0133', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0133', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0134', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0134', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0135', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0135', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0136', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0136', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0137', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0137', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0138', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0138', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0139', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0139', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0140', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0140', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0141', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0141', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0142', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0142', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0143', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0143', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0144', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0144', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0145', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0145', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0146', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0146', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0147', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0147', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0148', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0148', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0149', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0149', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0150', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0150', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0151', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0151', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0152', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0152', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0153', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0153', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0154', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0154', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0155', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0155', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0156', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0156', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0157', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0157', 'v1') ?></h3>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0158', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0158', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0159', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0159', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0160', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0160', 'v1') ?></li>
                </ul>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0161', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0161', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0162', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0162', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0163', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0163', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0164', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0164', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0165', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0165', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0166', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0166', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0167', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0167', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0168', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0168', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0169', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0169', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0170', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0170', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0171', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0171', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0172', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0172', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0173', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0173', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0174', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0174', 'v1') ?></h3>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0175', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0175', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0176', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0176', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0177', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0177', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0178', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0178', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0179', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0179', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0180', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0180', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0181', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0181', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0182', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0182', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0183', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0183', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0184', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0184', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0185', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0185', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0186', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0186', 'v1') ?></p>

                <h3<?= tc_cms_attrs('ai-automation-agency.f0187', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0187', 'v1') ?></h3>

                <p<?= tc_cms_attrs('ai-automation-agency.f0188', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0188', 'v1') ?></p>

                <h4<?= tc_cms_attrs('ai-automation-agency.f0189', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0189', 'v1') ?></h4>
                <ul>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0190', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0190', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0191', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0191', 'v1') ?></li>
                    <li<?= tc_cms_attrs('ai-automation-agency.f0192', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0192', 'v1') ?></li>
                </ul>

                <p<?= tc_cms_attrs('ai-automation-agency.f0193', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0193', 'v1') ?></p>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0194', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0194', 'v1') ?></h2>

                <p<?= tc_cms_attrs('ai-automation-agency.f0195', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0195', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0196', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0196', 'v1') ?></p>

                <p<?= tc_cms_attrs('ai-automation-agency.f0197', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0197', 'v1') ?></p>
            </section>

            <!-- FAQ Section -->
            <section class="faq-section" id="faq">
                <h2<?= tc_cms_attrs('ai-automation-agency.f0198', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0198', 'v1') ?></h2>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('ai-automation-agency.f0199', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0199', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('ai-automation-agency.f0200', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0200', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('ai-automation-agency.f0201', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0201', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('ai-automation-agency.f0202', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0202', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('ai-automation-agency.f0203', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0203', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('ai-automation-agency.f0204', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0204', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('ai-automation-agency.f0205', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0205', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('ai-automation-agency.f0206', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0206', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('ai-automation-agency.f0207', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0207', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('ai-automation-agency.f0208', 'v1') ?>><?= tc_cms_content('ai-automation-agency.f0208', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Contact Form -->
            <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('ai-automation', false); ?>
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
    <script src="/scripts/scripts.min.js?v=20261211-carousel-smooth-loop-1" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261207-services-redesign-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261207-services-redesign-1" defer></script>

</body>

</html>
