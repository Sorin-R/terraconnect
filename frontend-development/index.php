<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('frontend-development'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head>
    <!-- Critical Meta -->
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- Preconnect / DNS Prefetch -->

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
    <?php tc_social_card('/images/img-webp/services/frontend-development.webp', 'A front-end developer working on a responsive website'); ?>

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

    <link rel="stylesheet" href="/styles/pages/frontend-development.min.css?v=20261214-less-smog" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261214-less-smog" />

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
        "description": "Front-end web development services in London: business websites, web app interfaces, online shop front ends, speed and accessibility for UK businesses.",
        "url": "https://terraconnect.co.uk/frontend-development/",
        "areaServed": [
            { "@type": "City", "name": "London" },
            { "@type": "Country", "name": "United Kingdom" }
        ],
        "offers": {
            "@type": "Offer",
            "priceCurrency": "GBP",
            "priceSpecification": { "@type": "PriceSpecification", "minPrice": 250, "priceCurrency": "GBP" }
        },
        "serviceType": "Web Development"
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

    <script src="/scripts/project-planner.js?v=20261223-1" defer></script>
    <link rel="stylesheet" href="/styles/project-planner.css?v=20261223-1" />
</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('frontend-development.f0007') ?>"<?= tc_cms_attrs('frontend-development.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0007']) ?>><?= tc_cms_content('frontend-development.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv" data-pp-step="1" data-pp-total="6" data-pp-next="/backend-development/|Back-End Development">
            <!-- Hero -->
            <section class="hero" data-hero-zoom aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('frontend-development.f0009', 'v1') ?>><?= tc_cms_content('frontend-development.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('frontend-development.f0010', 'v1') ?>><?= tc_cms_content('frontend-development.f0010', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('frontend-development.f0011') ?>"<?= tc_cms_attrs('frontend-development.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0011']) ?>><?= tc_cms_content('frontend-development.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('frontend-development.f0013') ?>"<?= tc_cms_attrs('frontend-development.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0013']) ?>><?= tc_cms_content('frontend-development.f0014', 'v1') ?></a>
                </div>
                <figure class="pp-art">
                    <img src="/images/img-webp/services/frontend-development.webp" srcset="/images/img-webp/services/frontend-development-720.webp 720w, /images/img-webp/services/frontend-development.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="<?= tc_cms_attribute('frontend-development.f0075') ?>" fetchpriority="high" decoding="async" <?= tc_cms_bindings(['alt' => 'frontend-development.f0075']) ?>/>
                    <figcaption<?= tc_cms_attrs('frontend-development.f0076', 'v1') ?>><?= tc_cms_content('frontend-development.f0076', 'v1') ?></figcaption>
                </figure>
            </section>

            <div class="content-container">
                <section class="content-section" id="what-we-build" aria-labelledby="heading-build">
                    <h2 class="section-title" id="heading-build"<?= tc_cms_attrs('frontend-development.f0077', 'v1') ?>><?= tc_cms_content('frontend-development.f0077', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('frontend-development.f0078', 'v1') ?>><?= tc_cms_content('frontend-development.f0078', 'v1') ?></p>
                    <div class="sv-cards sv-cards-3">
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0079', 'v1') ?>><?= tc_cms_content('frontend-development.f0079', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0080', 'v1') ?>><?= tc_cms_content('frontend-development.f0080', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0081', 'v1') ?>><?= tc_cms_content('frontend-development.f0081', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0082', 'v1') ?>><?= tc_cms_content('frontend-development.f0082', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0083', 'v1') ?>><?= tc_cms_content('frontend-development.f0083', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0084', 'v1') ?>><?= tc_cms_content('frontend-development.f0084', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0085', 'v1') ?>><?= tc_cms_content('frontend-development.f0085', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0086', 'v1') ?>><?= tc_cms_content('frontend-development.f0086', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0087', 'v1') ?>><?= tc_cms_content('frontend-development.f0087', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0088', 'v1') ?>><?= tc_cms_content('frontend-development.f0088', 'v1') ?></p></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0089', 'v1') ?>><?= tc_cms_content('frontend-development.f0089', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0090', 'v1') ?>><?= tc_cms_content('frontend-development.f0090', 'v1') ?></p></div>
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

                <section class="content-section" id="technology" aria-labelledby="heading-tech">
                    <h2 class="section-title" id="heading-tech"<?= tc_cms_attrs('frontend-development.f0091', 'v1') ?>><?= tc_cms_content('frontend-development.f0091', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('frontend-development.f0092', 'v1') ?>><?= tc_cms_content('frontend-development.f0092', 'v1') ?></p>
                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('frontend-development.f0093', 'v1') ?>><?= tc_cms_content('frontend-development.f0093', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0094', 'v1') ?>><?= tc_cms_content('frontend-development.f0094', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0095', 'v1') ?>><?= tc_cms_content('frontend-development.f0095', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0096', 'v1') ?>><?= tc_cms_content('frontend-development.f0096', 'v1') ?></li>
                    </ul>
                </section>

                <section class="content-section" id="standards" aria-labelledby="heading-standards">
                    <h2 class="section-title" id="heading-standards"<?= tc_cms_attrs('frontend-development.f0097', 'v1') ?>><?= tc_cms_content('frontend-development.f0097', 'v1') ?></h2>
                    <ul class="feature-list">
                        <li<?= tc_cms_attrs('frontend-development.f0098', 'v1') ?>><?= tc_cms_content('frontend-development.f0098', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0099', 'v1') ?>><?= tc_cms_content('frontend-development.f0099', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0100', 'v1') ?>><?= tc_cms_content('frontend-development.f0100', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0101', 'v1') ?>><?= tc_cms_content('frontend-development.f0101', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0102', 'v1') ?>><?= tc_cms_content('frontend-development.f0102', 'v1') ?></li>
                        <li<?= tc_cms_attrs('frontend-development.f0103', 'v1') ?>><?= tc_cms_content('frontend-development.f0103', 'v1') ?></li>
                    </ul>
                </section>

                <section class="content-section" id="example" aria-labelledby="heading-example">
                    <h2 class="section-title" id="heading-example"<?= tc_cms_attrs('frontend-development.f0104', 'v1') ?>><?= tc_cms_content('frontend-development.f0104', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('frontend-development.f0105', 'v1') ?>><?= tc_cms_content('frontend-development.f0105', 'v1') ?></p>
                    <p<?= tc_cms_attrs('frontend-development.f0106', 'v1') ?>><?= tc_cms_content('frontend-development.f0106', 'v1') ?></p>
                </section>

                <section class="content-section tc-reference" id="performance-study">
                    <h2 class="section-title">How a smaller screenshot changed Terra Desk loading time</h2>
                    <p class="section-content">On 21 December 2026 we tested the <a href="/terra-desk/">Terra Desk product page</a> with Google PageSpeed Insights. The large dashboard preview was the main visible element on mobile. The original PNG transferred about 943 KB. A WebP version at the same 1,440 × 920 dimensions transferred about 80 KB.</p>
                    <p class="section-content">We preloaded the WebP, kept the PNG as a fallback and reserved the correct aspect ratio before the image arrived. The browser could lay out the surrounding text without waiting for the screenshot to decode.</p>
                    <p class="section-content"><strong>Mobile.</strong> Largest Contentful Paint fell from 3.80 seconds to 1.77 seconds. The performance score rose from 89 to 99. Compare the <a rel="noopener" href="https://pagespeed.web.dev/analysis/https-terraconnect-co-uk-terra-desk/2pnsihvr59s86aes4q3svm?form_factor=mobile">original mobile test</a> with the <a rel="noopener" href="https://pagespeed.web.dev/analysis/https-terraconnect-co-uk-terra-desk/hpyh5zusyukbdd2nbh9gmf?form_factor=mobile">updated mobile test</a>.</p>
                    <p class="section-content"><strong>Desktop.</strong> Cumulative Layout Shift fell from 0.19 to 0.00. The score rose from 88 to 98. See the <a href="https://pagespeed.web.dev/analysis/https-terraconnect-co-uk-terra-desk/2pnsihvr59s86aes4q3svm?form_factor=desktop">original desktop test</a> and the <a href="https://pagespeed.web.dev/analysis/https-terraconnect-co-uk-terra-desk/hpyh5zusyukbdd2nbh9gmf?form_factor=desktop">updated desktop test</a>.</p>
                    <p class="section-content">These are individual lab runs on our own site. Test conditions and Lighthouse versions varied, so the comparison cannot isolate one change or predict a customer’s results. To repeat it, test the same URL on each device several times and compare median timings.</p>
                </section>

                <section class="content-section" id="process" aria-labelledby="heading-process">
                    <h2 class="section-title" id="heading-process"<?= tc_cms_attrs('frontend-development.f0107', 'v1') ?>><?= tc_cms_content('frontend-development.f0107', 'v1') ?></h2>
                    <div class="sv-cards sv-cards-3">
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0108', 'v1') ?>><?= tc_cms_content('frontend-development.f0108', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0109', 'v1') ?>><?= tc_cms_content('frontend-development.f0109', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0110') ?>"<?= tc_cms_attrs('frontend-development.f0111', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0110']) ?>><?= tc_cms_content('frontend-development.f0111', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0112', 'v1') ?>><?= tc_cms_content('frontend-development.f0112', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0113', 'v1') ?>><?= tc_cms_content('frontend-development.f0113', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0114') ?>"<?= tc_cms_attrs('frontend-development.f0115', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0114']) ?>><?= tc_cms_content('frontend-development.f0115', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0116', 'v1') ?>><?= tc_cms_content('frontend-development.f0116', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0117', 'v1') ?>><?= tc_cms_content('frontend-development.f0117', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0118') ?>"<?= tc_cms_attrs('frontend-development.f0119', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0118']) ?>><?= tc_cms_content('frontend-development.f0119', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0120', 'v1') ?>><?= tc_cms_content('frontend-development.f0120', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0121', 'v1') ?>><?= tc_cms_content('frontend-development.f0121', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0122') ?>"<?= tc_cms_attrs('frontend-development.f0123', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0122']) ?>><?= tc_cms_content('frontend-development.f0123', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0124', 'v1') ?>><?= tc_cms_content('frontend-development.f0124', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0125', 'v1') ?>><?= tc_cms_content('frontend-development.f0125', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0126') ?>"<?= tc_cms_attrs('frontend-development.f0127', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0126']) ?>><?= tc_cms_content('frontend-development.f0127', 'v1') ?></a></div>
                        <div class="sv-card"><h3<?= tc_cms_attrs('frontend-development.f0128', 'v1') ?>><?= tc_cms_content('frontend-development.f0128', 'v1') ?></h3><p<?= tc_cms_attrs('frontend-development.f0129', 'v1') ?>><?= tc_cms_content('frontend-development.f0129', 'v1') ?></p><a class="sv-more" href="<?= tc_cms_attribute('frontend-development.f0130') ?>"<?= tc_cms_attrs('frontend-development.f0131', 'v1') ?><?= tc_cms_bindings(['href' => 'frontend-development.f0130']) ?>><?= tc_cms_content('frontend-development.f0131', 'v1') ?></a></div>
                    </div>
                </section>

                <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/project-planner.php'; tc_planner('website'); ?>

                <section class="content-section" id="faq" aria-labelledby="heading-faq">
                    <h2 class="section-title" id="heading-faq"<?= tc_cms_attrs('frontend-development.f0132', 'v1') ?>><?= tc_cms_content('frontend-development.f0132', 'v1') ?></h2>
                    <div class="sv-faq">
                        <details>
                            <summary<?= tc_cms_attrs('frontend-development.f0133', 'v1') ?>><?= tc_cms_content('frontend-development.f0133', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('frontend-development.f0134', 'v1') ?>><?= tc_cms_content('frontend-development.f0134', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('frontend-development.f0135', 'v1') ?>><?= tc_cms_content('frontend-development.f0135', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('frontend-development.f0136', 'v1') ?>><?= tc_cms_content('frontend-development.f0136', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('frontend-development.f0137', 'v1') ?>><?= tc_cms_content('frontend-development.f0137', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('frontend-development.f0138', 'v1') ?>><?= tc_cms_content('frontend-development.f0138', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('frontend-development.f0139', 'v1') ?>><?= tc_cms_content('frontend-development.f0139', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('frontend-development.f0140', 'v1') ?>><?= tc_cms_content('frontend-development.f0140', 'v1') ?></p></div>
                        </details>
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

    <script src="/scripts/scripts.min.js?v=20261214-less-smog" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261212-scroll-fix-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261221-vitals" defer></script>

</body>

</html>