<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('about-us'); ?>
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
    <title<?= tc_cms_attrs('about-us.f0001', 'v1') ?>><?= tc_cms_content('about-us.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('about-us.f0002') ?>" <?= tc_cms_bindings(['content' => 'about-us.f0002']) ?>/>
    <meta name="keywords"
        content="AI agency London, about us, web development London, app development, our story, our team, company values" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/about-us/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/about-us/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/about-us/" />

    <!-- Open Graph / Twitter - FIXED (Added proper og:title and og:description) -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/about-us/" />
    <meta property="og:title" content="<?= tc_cms_attribute('about-us.f0003') ?>" <?= tc_cms_bindings(['content' => 'about-us.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('about-us.f0004') ?>" <?= tc_cms_bindings(['content' => 'about-us.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('about-us.f0005') ?>" <?= tc_cms_bindings(['content' => 'about-us.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('about-us.f0006') ?>" <?= tc_cms_bindings(['content' => 'about-us.f0006']) ?>/>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/index.min.css?v=20261207-header-background-1" as="style" />

    <!-- Fonts / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261207-header-background-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261207-header-background-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/about-us.min.css?v=20261207-header-background-1" />

    <!-- Structured Data - FIXED (Removed extra bracket) -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "AboutPage",
            "name": "About Terra Connect",
            "description": "Learn about Terra Connect, London's premier AI agency. Discover our story, mission, and the team behind innovative web & app development solutions.",
            "url": "https://terraconnect.co.uk/about-us/",
            "publisher": {
                "@type": "Organization",
                "name": "Terra Connect Ltd",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://terraconnect.co.uk/images/img-png/logo/logo.png",
                    "width": 200,
                    "height": 60
                }
            }
        }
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
    <a class="skip-link" href="<?= tc_cms_attribute('about-us.f0007') ?>"<?= tc_cms_attrs('about-us.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0007']) ?>><?= tc_cms_content('about-us.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('about-us.f0009', 'v1') ?>><?= tc_cms_content('about-us.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('about-us.f0010', 'v1') ?>><?= tc_cms_content('about-us.f0010', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('about-us.f0011') ?>"<?= tc_cms_attrs('about-us.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0011']) ?>><?= tc_cms_content('about-us.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('about-us.f0013') ?>"<?= tc_cms_attrs('about-us.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0013']) ?>><?= tc_cms_content('about-us.f0014', 'v1') ?></a>
                </div>
            </section>

            <!-- Our Story -->
            <section class="about-section" id="our-story">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0015', 'v1') ?>><?= tc_cms_content('about-us.f0015', 'v1') ?></h2>
                <div class="section-content">
                    <p<?= tc_cms_attrs('about-us.f0016', 'v1') ?>><?= tc_cms_content('about-us.f0016', 'v1') ?></p>

                    <p<?= tc_cms_attrs('about-us.f0017', 'v1') ?>><?= tc_cms_content('about-us.f0017', 'v1') ?></p>

                    <p<?= tc_cms_attrs('about-us.f0018', 'v1') ?>><?= tc_cms_content('about-us.f0018', 'v1') ?></p>
                </div>

                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label"<?= tc_cms_attrs('about-us.f0019', 'v1') ?>><?= tc_cms_content('about-us.f0019', 'v1') ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">30+</span>
                        <span class="stat-label"<?= tc_cms_attrs('about-us.f0020', 'v1') ?>><?= tc_cms_content('about-us.f0020', 'v1') ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">5+</span>
                        <span class="stat-label"<?= tc_cms_attrs('about-us.f0021', 'v1') ?>><?= tc_cms_content('about-us.f0021', 'v1') ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label"<?= tc_cms_attrs('about-us.f0022', 'v1') ?>><?= tc_cms_content('about-us.f0022', 'v1') ?></span>
                    </div>
                </div>
            </section>

            <!-- Our Mission -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0023', 'v1') ?>><?= tc_cms_content('about-us.f0023', 'v1') ?></h2>
                <div class="section-content">
                    <p<?= tc_cms_attrs('about-us.f0024', 'v1') ?>><?= tc_cms_content('about-us.f0024', 'v1') ?></p>

                    <p<?= tc_cms_attrs('about-us.f0025', 'v1') ?>><?= tc_cms_content('about-us.f0025', 'v1') ?></p>
                </div>
            </section>

            <!-- Our Values -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0026', 'v1') ?>><?= tc_cms_content('about-us.f0026', 'v1') ?></h2>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0027', 'v1') ?>><?= tc_cms_content('about-us.f0027', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0028', 'v1') ?>><?= tc_cms_content('about-us.f0028', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0029', 'v1') ?>><?= tc_cms_content('about-us.f0029', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0030', 'v1') ?>><?= tc_cms_content('about-us.f0030', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0031', 'v1') ?>><?= tc_cms_content('about-us.f0031', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0032', 'v1') ?>><?= tc_cms_content('about-us.f0032', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-rocket" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0033', 'v1') ?>><?= tc_cms_content('about-us.f0033', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0034', 'v1') ?>><?= tc_cms_content('about-us.f0034', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0035', 'v1') ?>><?= tc_cms_content('about-us.f0035', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0036', 'v1') ?>><?= tc_cms_content('about-us.f0036', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0037', 'v1') ?>><?= tc_cms_content('about-us.f0037', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0038', 'v1') ?>><?= tc_cms_content('about-us.f0038', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Our Team -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0039', 'v1') ?>><?= tc_cms_content('about-us.f0039', 'v1') ?></h2>
                <div class="section-content">
                    <p<?= tc_cms_attrs('about-us.f0040', 'v1') ?>><?= tc_cms_content('about-us.f0040', 'v1') ?></p>
                </div>

                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-avatar">
                            <i class="fas fa-user" aria-hidden="true"></i>
                        </div>
                        <h3 class="member-name"<?= tc_cms_attrs('about-us.f0041', 'v1') ?>><?= tc_cms_content('about-us.f0041', 'v1') ?></h3>
                        <p class="member-role"<?= tc_cms_attrs('about-us.f0042', 'v1') ?>><?= tc_cms_content('about-us.f0042', 'v1') ?></p>
                        <p class="member-bio"<?= tc_cms_attrs('about-us.f0043', 'v1') ?>><?= tc_cms_content('about-us.f0043', 'v1') ?></p>
                    </div>

                    <div class="team-member">
                        <div class="member-avatar">
                            <i class="fas fa-code" aria-hidden="true"></i>
                        </div>
                        <h3 class="member-name"<?= tc_cms_attrs('about-us.f0044', 'v1') ?>><?= tc_cms_content('about-us.f0044', 'v1') ?></h3>
                        <p class="member-role"<?= tc_cms_attrs('about-us.f0045', 'v1') ?>><?= tc_cms_content('about-us.f0045', 'v1') ?></p>
                        <p class="member-bio"<?= tc_cms_attrs('about-us.f0046', 'v1') ?>><?= tc_cms_content('about-us.f0046', 'v1') ?></p>
                    </div>

                    <div class="team-member">
                        <div class="member-avatar">
                            <i class="fas fa-brain" aria-hidden="true"></i>
                        </div>
                        <h3 class="member-name"<?= tc_cms_attrs('about-us.f0047', 'v1') ?>><?= tc_cms_content('about-us.f0047', 'v1') ?></h3>
                        <p class="member-role"<?= tc_cms_attrs('about-us.f0048', 'v1') ?>><?= tc_cms_content('about-us.f0048', 'v1') ?></p>
                        <p class="member-bio"<?= tc_cms_attrs('about-us.f0049', 'v1') ?>><?= tc_cms_content('about-us.f0049', 'v1') ?></p>
                    </div>

                    <div class="team-member">
                        <div class="member-avatar">
                            <i class="fas fa-palette" aria-hidden="true"></i>
                        </div>
                        <h3 class="member-name"<?= tc_cms_attrs('about-us.f0050', 'v1') ?>><?= tc_cms_content('about-us.f0050', 'v1') ?></h3>
                        <p class="member-role"<?= tc_cms_attrs('about-us.f0051', 'v1') ?>><?= tc_cms_content('about-us.f0051', 'v1') ?></p>
                        <p class="member-bio"<?= tc_cms_attrs('about-us.f0052', 'v1') ?>><?= tc_cms_content('about-us.f0052', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Why Choose Us -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0053', 'v1') ?>><?= tc_cms_content('about-us.f0053', 'v1') ?></h2>
                <div class="section-content">
                    <p<?= tc_cms_attrs('about-us.f0054', 'v1') ?>><?= tc_cms_content('about-us.f0054', 'v1') ?></p>
                </div>

                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-robot" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0055', 'v1') ?>><?= tc_cms_content('about-us.f0055', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0056', 'v1') ?>><?= tc_cms_content('about-us.f0056', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0057', 'v1') ?>><?= tc_cms_content('about-us.f0057', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0058', 'v1') ?>><?= tc_cms_content('about-us.f0058', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-tools" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0059', 'v1') ?>><?= tc_cms_content('about-us.f0059', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0060', 'v1') ?>><?= tc_cms_content('about-us.f0060', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-chart-line" aria-hidden="true"></i>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0061', 'v1') ?>><?= tc_cms_content('about-us.f0061', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0062', 'v1') ?>><?= tc_cms_content('about-us.f0062', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Our Approach -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0063', 'v1') ?>><?= tc_cms_content('about-us.f0063', 'v1') ?></h2>
                <div class="section-content">
                    <p<?= tc_cms_attrs('about-us.f0064', 'v1') ?>><?= tc_cms_content('about-us.f0064', 'v1') ?></p>
                </div>

                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">1</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0065', 'v1') ?>><?= tc_cms_content('about-us.f0065', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0066', 'v1') ?>><?= tc_cms_content('about-us.f0066', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">2</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0067', 'v1') ?>><?= tc_cms_content('about-us.f0067', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0068', 'v1') ?>><?= tc_cms_content('about-us.f0068', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">3</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0069', 'v1') ?>><?= tc_cms_content('about-us.f0069', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0070', 'v1') ?>><?= tc_cms_content('about-us.f0070', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">4</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0071', 'v1') ?>><?= tc_cms_content('about-us.f0071', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0072', 'v1') ?>><?= tc_cms_content('about-us.f0072', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">5</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0073', 'v1') ?>><?= tc_cms_content('about-us.f0073', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0074', 'v1') ?>><?= tc_cms_content('about-us.f0074', 'v1') ?></p>
                    </div>

                    <div class="value-card">
                        <div class="value-icon">
                            <span class="inline-style-1">6</span>
                        </div>
                        <h3 class="value-title"<?= tc_cms_attrs('about-us.f0075', 'v1') ?>><?= tc_cms_content('about-us.f0075', 'v1') ?></h3>
                        <p class="value-description"<?= tc_cms_attrs('about-us.f0076', 'v1') ?>><?= tc_cms_content('about-us.f0076', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="about-section">
                <h2 class="section-title"<?= tc_cms_attrs('about-us.f0077', 'v1') ?>><?= tc_cms_content('about-us.f0077', 'v1') ?></h2>
                <div class="section-content inline-style-2">
                    <p class="inline-style-3"<?= tc_cms_attrs('about-us.f0078', 'v1') ?>><?= tc_cms_content('about-us.f0078', 'v1') ?></p>

                    <p class="inline-style-4"<?= tc_cms_attrs('about-us.f0079', 'v1') ?>><?= tc_cms_content('about-us.f0079', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('about-us.f0080') ?>"<?= tc_cms_attrs('about-us.f0081', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0080']) ?>><?= tc_cms_content('about-us.f0081', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('about-us.f0082') ?>"<?= tc_cms_attrs('about-us.f0083', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0082']) ?>><?= tc_cms_content('about-us.f0083', 'v1') ?></a>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261207-header-background-1" defer></script>

</body>

</html>
