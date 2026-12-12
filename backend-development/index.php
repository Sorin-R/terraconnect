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
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('backend-development.f0005') ?>" <?= tc_cms_bindings(['content' => 'backend-development.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('backend-development.f0006') ?>" <?= tc_cms_bindings(['content' => 'backend-development.f0006']) ?>/>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/index.min.css?v=20261212-light-refresh-1" as="style" />

    <!-- Fonts / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261212-light-refresh-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261212-light-refresh-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/backend-development.min.css?v=20261212-light-refresh-1" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />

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
            "description": "Professional backend development services including server architecture, database design, API development, and system security.",
            "areaServed": "United Kingdom",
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
                    <img src="/images/img-webp/services/backend-development.webp" srcset="/images/img-webp/services/backend-development-720.webp 720w, /images/img-webp/services/backend-development.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="A Terra Connect developer builds secure, scalable backend systems with cloud, database and security layers" fetchpriority="high" decoding="async" />
                    <figcaption>Service 02 &middot; Back-end development</figcaption>
                </figure>
            </section>

            <div class="content-container">
                <!-- What Does Backend Mean -->
                <section class="content-section" id="what-is-backend">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0015', 'v1') ?>><?= tc_cms_content('backend-development.f0015', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0016', 'v1') ?>><?= tc_cms_content('backend-development.f0016', 'v1') ?></p>

                        <p<?= tc_cms_attrs('backend-development.f0017', 'v1') ?>><?= tc_cms_content('backend-development.f0017', 'v1') ?></p>

                        <p<?= tc_cms_attrs('backend-development.f0018', 'v1') ?>><?= tc_cms_content('backend-development.f0018', 'v1') ?></p>
                    </div>

                    <div class="analogy-box">
                        <h3<?= tc_cms_attrs('backend-development.f0019', 'v1') ?>><?= tc_cms_content('backend-development.f0019', 'v1') ?></h3>
                        <div class="analogy-grid">
                            <div class="analogy-item">
                                <h4<?= tc_cms_attrs('backend-development.f0020', 'v1') ?>><?= tc_cms_content('backend-development.f0020', 'v1') ?></h4>
                                <p<?= tc_cms_attrs('backend-development.f0021', 'v1') ?>><?= tc_cms_content('backend-development.f0021', 'v1') ?></p>
                            </div>
                            <div class="analogy-item">
                                <h4<?= tc_cms_attrs('backend-development.f0022', 'v1') ?>><?= tc_cms_content('backend-development.f0022', 'v1') ?></h4>
                                <p<?= tc_cms_attrs('backend-development.f0023', 'v1') ?>><?= tc_cms_content('backend-development.f0023', 'v1') ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0024', 'v1') ?>><?= tc_cms_content('backend-development.f0024', 'v1') ?></p>
                    </div>

                    <ul class="backend-features">
                        <li<?= tc_cms_attrs('backend-development.f0025', 'v1') ?>><?= tc_cms_content('backend-development.f0025', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0026', 'v1') ?>><?= tc_cms_content('backend-development.f0026', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0027', 'v1') ?>><?= tc_cms_content('backend-development.f0027', 'v1') ?></li>
                    </ul>
                </section>

                <!-- What We Can Do for You -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0028', 'v1') ?>><?= tc_cms_content('backend-development.f0028', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0029', 'v1') ?>><?= tc_cms_content('backend-development.f0029', 'v1') ?></p>
                    </div>

                    <div class="service-grid">
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-cogs" aria-hidden="true"></i>
                            </div>
                            <h3 class="service-title"<?= tc_cms_attrs('backend-development.f0030', 'v1') ?>><?= tc_cms_content('backend-development.f0030', 'v1') ?></h3>
                            <p class="service-description"<?= tc_cms_attrs('backend-development.f0031', 'v1') ?>><?= tc_cms_content('backend-development.f0031', 'v1') ?></p>
                        </div>

                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-database" aria-hidden="true"></i>
                            </div>
                            <h3 class="service-title"<?= tc_cms_attrs('backend-development.f0032', 'v1') ?>><?= tc_cms_content('backend-development.f0032', 'v1') ?></h3>
                            <p class="service-description"<?= tc_cms_attrs('backend-development.f0033', 'v1') ?>><?= tc_cms_content('backend-development.f0033', 'v1') ?></p>
                        </div>

                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-plug" aria-hidden="true"></i>
                            </div>
                            <h3 class="service-title"<?= tc_cms_attrs('backend-development.f0034', 'v1') ?>><?= tc_cms_content('backend-development.f0034', 'v1') ?></h3>
                            <p class="service-description"<?= tc_cms_attrs('backend-development.f0035', 'v1') ?>><?= tc_cms_content('backend-development.f0035', 'v1') ?></p>
                        </div>

                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            </div>
                            <h3 class="service-title"<?= tc_cms_attrs('backend-development.f0036', 'v1') ?>><?= tc_cms_content('backend-development.f0036', 'v1') ?></h3>
                            <p class="service-description"<?= tc_cms_attrs('backend-development.f0037', 'v1') ?>><?= tc_cms_content('backend-development.f0037', 'v1') ?></p>
                        </div>

                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-chart-line" aria-hidden="true"></i>
                            </div>
                            <h3 class="service-title"<?= tc_cms_attrs('backend-development.f0038', 'v1') ?>><?= tc_cms_content('backend-development.f0038', 'v1') ?></h3>
                            <p class="service-description"<?= tc_cms_attrs('backend-development.f0039', 'v1') ?>><?= tc_cms_content('backend-development.f0039', 'v1') ?></p>
                        </div>
                    </div>
                </section>

                <!-- Backend vs Frontend -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0040', 'v1') ?>><?= tc_cms_content('backend-development.f0040', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0041', 'v1') ?>><?= tc_cms_content('backend-development.f0041', 'v1') ?></p>
                        <p<?= tc_cms_attrs('backend-development.f0042', 'v1') ?>><?= tc_cms_content('backend-development.f0042', 'v1') ?></p>
                    </div>

                    <div class="comparison-table">
                        <table>
                            <thead>
                                <tr>
                                    <th<?= tc_cms_attrs('backend-development.f0043', 'v1') ?>><?= tc_cms_content('backend-development.f0043', 'v1') ?></th>
                                    <th<?= tc_cms_attrs('backend-development.f0044', 'v1') ?>><?= tc_cms_content('backend-development.f0044', 'v1') ?></th>
                                    <th<?= tc_cms_attrs('backend-development.f0045', 'v1') ?>><?= tc_cms_content('backend-development.f0045', 'v1') ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td<?= tc_cms_attrs('backend-development.f0046', 'v1') ?>><?= tc_cms_content('backend-development.f0046', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0047', 'v1') ?>><?= tc_cms_content('backend-development.f0047', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0048', 'v1') ?>><?= tc_cms_content('backend-development.f0048', 'v1') ?></td>
                                </tr>
                                <tr>
                                    <td<?= tc_cms_attrs('backend-development.f0049', 'v1') ?>><?= tc_cms_content('backend-development.f0049', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0050', 'v1') ?>><?= tc_cms_content('backend-development.f0050', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0051', 'v1') ?>><?= tc_cms_content('backend-development.f0051', 'v1') ?></td>
                                </tr>
                                <tr>
                                    <td<?= tc_cms_attrs('backend-development.f0052', 'v1') ?>><?= tc_cms_content('backend-development.f0052', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0053', 'v1') ?>><?= tc_cms_content('backend-development.f0053', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0054', 'v1') ?>><?= tc_cms_content('backend-development.f0054', 'v1') ?></td>
                                </tr>
                                <tr>
                                    <td<?= tc_cms_attrs('backend-development.f0055', 'v1') ?>><?= tc_cms_content('backend-development.f0055', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0056', 'v1') ?>><?= tc_cms_content('backend-development.f0056', 'v1') ?></td>
                                    <td<?= tc_cms_attrs('backend-development.f0057', 'v1') ?>><?= tc_cms_content('backend-development.f0057', 'v1') ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Backend for Frontend (BFF) -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0058', 'v1') ?>><?= tc_cms_content('backend-development.f0058', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0059', 'v1') ?>><?= tc_cms_content('backend-development.f0059', 'v1') ?></p>

                        <p<?= tc_cms_attrs('backend-development.f0060', 'v1') ?>><?= tc_cms_content('backend-development.f0060', 'v1') ?></p>
                    </div>

                    <div class="analogy-grid">
                        <div class="analogy-item">
                            <h4<?= tc_cms_attrs('backend-development.f0061', 'v1') ?>><?= tc_cms_content('backend-development.f0061', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0062', 'v1') ?>><?= tc_cms_content('backend-development.f0062', 'v1') ?></p>
                        </div>
                        <div class="analogy-item">
                            <h4<?= tc_cms_attrs('backend-development.f0063', 'v1') ?>><?= tc_cms_content('backend-development.f0063', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0064', 'v1') ?>><?= tc_cms_content('backend-development.f0064', 'v1') ?></p>
                        </div>
                    </div>

                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0065', 'v1') ?>><?= tc_cms_content('backend-development.f0065', 'v1') ?></p>
                    </div>
                </section>

                <!-- Real Examples -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0066', 'v1') ?>><?= tc_cms_content('backend-development.f0066', 'v1') ?></h2>
                    <div class="section-content">
                        <p<?= tc_cms_attrs('backend-development.f0067', 'v1') ?>><?= tc_cms_content('backend-development.f0067', 'v1') ?></p>
                    </div>

                    <div class="examples-grid">
                        <div class="example-item">
                            <h4<?= tc_cms_attrs('backend-development.f0068', 'v1') ?>><?= tc_cms_content('backend-development.f0068', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0069', 'v1') ?>><?= tc_cms_content('backend-development.f0069', 'v1') ?></p>
                        </div>
                        <div class="example-item">
                            <h4<?= tc_cms_attrs('backend-development.f0070', 'v1') ?>><?= tc_cms_content('backend-development.f0070', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0071', 'v1') ?>><?= tc_cms_content('backend-development.f0071', 'v1') ?></p>
                        </div>
                        <div class="example-item">
                            <h4<?= tc_cms_attrs('backend-development.f0072', 'v1') ?>><?= tc_cms_content('backend-development.f0072', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0073', 'v1') ?>><?= tc_cms_content('backend-development.f0073', 'v1') ?></p>
                        </div>
                        <div class="example-item">
                            <h4<?= tc_cms_attrs('backend-development.f0074', 'v1') ?>><?= tc_cms_content('backend-development.f0074', 'v1') ?></h4>
                            <p<?= tc_cms_attrs('backend-development.f0075', 'v1') ?>><?= tc_cms_content('backend-development.f0075', 'v1') ?></p>
                        </div>
                    </div>
                </section>

                <!-- Why Choose Us -->
                <section class="content-section">
                    <h2 class="section-title"<?= tc_cms_attrs('backend-development.f0076', 'v1') ?>><?= tc_cms_content('backend-development.f0076', 'v1') ?></h2>

                    <ul class="why-choose-list">
                        <li<?= tc_cms_attrs('backend-development.f0077', 'v1') ?>><?= tc_cms_content('backend-development.f0077', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0078', 'v1') ?>><?= tc_cms_content('backend-development.f0078', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0079', 'v1') ?>><?= tc_cms_content('backend-development.f0079', 'v1') ?></li>
                        <li<?= tc_cms_attrs('backend-development.f0080', 'v1') ?>><?= tc_cms_content('backend-development.f0080', 'v1') ?></li>
                    </ul>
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

    <script src="/scripts/scripts.min.js?v=20261212-light-refresh-1" defer></script>
    <script src="/scripts/process-pages.min.js?v=20261212-scroll-fix-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261212-scroll-fix-1" defer></script>

</body>

</html>
