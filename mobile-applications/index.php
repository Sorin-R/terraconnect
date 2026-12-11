<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('mobile-applications'); ?>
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

    <!-- More specific keywords based on content -->
    <meta name="keywords" content="mobile app development, iOS app development, Android app development,
        cross-platform mobile apps, mobile application development London, UK app developers, React Native, Flutter" />

    <!-- Primary SEO -->
    <title<?= tc_cms_attrs('mobile-applications.f0001', 'v1') ?>><?= tc_cms_content('mobile-applications.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('mobile-applications.f0002') ?>" <?= tc_cms_bindings(['content' => 'mobile-applications.f0002']) ?>/>

    <!-- Social & OG Tags -->
    <meta property="og:title" content="<?= tc_cms_attribute('mobile-applications.f0003') ?>" <?= tc_cms_bindings(['content' => 'mobile-applications.f0003']) ?>/>
    <meta property="og:description" content="<?= tc_cms_attribute('mobile-applications.f0004') ?>" <?= tc_cms_bindings(['content' => 'mobile-applications.f0004']) ?>/>
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/mobile-applications/" />
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/mobile-intro-placeholder.png" />

    <!-- Canonical URL -->
    <link rel="canonical" href="https://terraconnect.co.uk/mobile-applications/" />

    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVJkEZSMUkrQ6usznumpJZHc8y+WMpmWMvKbmksZLIylc9KIosN7aDMa2sTr7QvoQoP37FeO+KA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>
    <link rel="stylesheet" href="/styles/index.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/pages/mobile-applications.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>
</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('mobile-applications.f0005') ?>"<?= tc_cms_attrs('mobile-applications.f0006', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0005']) ?>><?= tc_cms_content('mobile-applications.f0006', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <!-- Main Content -->
        <main id="main" class="sv" data-pp-step="3" data-pp-total="6" data-pp-prev="/backend-development/|Back-End Development" data-pp-next="/ai-automation-agency/|AI &amp; Automation">
            <!-- Hero Section -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('mobile-applications.f0007', 'v1') ?>><?= tc_cms_content('mobile-applications.f0007', 'v1') ?></h1>
                    <div class="hero-p-background">
                        <p class="hero-p"<?= tc_cms_attrs('mobile-applications.f0008', 'v1') ?>><?= tc_cms_content('mobile-applications.f0008', 'v1') ?></p>
                    </div>
                </div>
                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('mobile-applications.f0009') ?>"<?= tc_cms_attrs('mobile-applications.f0010', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0009']) ?>><?= tc_cms_content('mobile-applications.f0010', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('mobile-applications.f0011') ?>"<?= tc_cms_attrs('mobile-applications.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0011']) ?>><?= tc_cms_content('mobile-applications.f0012', 'v1') ?></a>
                </div>
                <figure class="pp-art">
                    <img src="/images/img-webp/services/mobile-applications.webp" srcset="/images/img-webp/services/mobile-applications-720.webp 720w, /images/img-webp/services/mobile-applications.webp 1200w" sizes="(max-width: 1024px) 92vw, 560px" width="1200" height="800" alt="A Terra Connect developer designs an iOS and Android app, from interface to end-to-end delivery" fetchpriority="high" decoding="async" />
                    <figcaption>Service 03 &middot; Mobile applications</figcaption>
                </figure>
            </section>
            <div class="content-container">

            <!-- Introduction Section -->
            <section class="content-section">
                <div class="notes-section">
                    <h2<?= tc_cms_attrs('mobile-applications.f0013', 'v1') ?>><?= tc_cms_content('mobile-applications.f0013', 'v1') ?></h2>
                    <div class="image-container">
                        <img src="/images/img-webp/services/mobile-application-development-intro.webp" srcset="/images/img-webp/services/mobile-application-development-intro-800.webp 800w, /images/img-webp/services/mobile-application-development-intro.webp 1536w" sizes="(max-width: 900px) 100vw, 900px" width="1536" height="1024"
                            alt="<?= tc_cms_attribute('mobile-applications.f0014') ?>"
                            class="content-image" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0014']) ?>>
                    </div>
                    <p<?= tc_cms_attrs('mobile-applications.f0015', 'v1') ?>><?= tc_cms_content('mobile-applications.f0015', 'v1') ?></p>

                    <p<?= tc_cms_attrs('mobile-applications.f0016', 'v1') ?>><?= tc_cms_content('mobile-applications.f0016', 'v1') ?></p>

                    <p<?= tc_cms_attrs('mobile-applications.f0017', 'v1') ?>><?= tc_cms_content('mobile-applications.f0017', 'v1') ?></p>
                </div>
            </section>

            <!-- Mobile App Development Overview -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0018', 'v1') ?>><?= tc_cms_content('mobile-applications.f0018', 'v1') ?></h2>
                <div class="service-grid">
                    <div class="service-card">
                        <img src="/images/img-png/ios-dev-placeholder.png"
                            alt="<?= tc_cms_attribute('mobile-applications.f0019') ?>" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0019']) ?>>
                        <h3 class="service-title"<?= tc_cms_attrs('mobile-applications.f0020', 'v1') ?>><?= tc_cms_content('mobile-applications.f0020', 'v1') ?></h3>
                        <p class="service-description"<?= tc_cms_attrs('mobile-applications.f0021', 'v1') ?>><?= tc_cms_content('mobile-applications.f0021', 'v1') ?></p>
                    </div>
                    <div class="service-card">
                        <img src="/images/img-png/android-dev-placeholder.png"
                            alt="<?= tc_cms_attribute('mobile-applications.f0022') ?>" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0022']) ?>>
                        <h3 class="service-title"<?= tc_cms_attrs('mobile-applications.f0023', 'v1') ?>><?= tc_cms_content('mobile-applications.f0023', 'v1') ?></h3>
                        <p class="service-description"<?= tc_cms_attrs('mobile-applications.f0024', 'v1') ?>><?= tc_cms_content('mobile-applications.f0024', 'v1') ?></p>
                    </div>
                    <div class="service-card">
                        <img src="/images/img-png/cross-platform-placeholder.png"
                            alt="<?= tc_cms_attribute('mobile-applications.f0025') ?>"
                            loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0025']) ?>>
                        <h3 class="service-title"<?= tc_cms_attrs('mobile-applications.f0026', 'v1') ?>><?= tc_cms_content('mobile-applications.f0026', 'v1') ?></h3>
                        <p class="service-description"<?= tc_cms_attrs('mobile-applications.f0027', 'v1') ?>><?= tc_cms_content('mobile-applications.f0027', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Development Process Section -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0028', 'v1') ?>><?= tc_cms_content('mobile-applications.f0028', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0029', 'v1') ?>><?= tc_cms_content('mobile-applications.f0029', 'v1') ?></p>
                    <div class="image-container">
                        <img src="/images/img-webp/services/mobile-application-development-process.webp" srcset="/images/img-webp/services/mobile-application-development-process-800.webp 800w, /images/img-webp/services/mobile-application-development-process.webp 1600w" sizes="(max-width: 900px) 100vw, 900px" width="1600" height="533"
                            alt="<?= tc_cms_attribute('mobile-applications.f0030') ?>"
                            class="content-image" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0030']) ?>>
                    </div>

                    <h3<?= tc_cms_attrs('mobile-applications.f0031', 'v1') ?>><?= tc_cms_content('mobile-applications.f0031', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0032', 'v1') ?>><?= tc_cms_content('mobile-applications.f0032', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0033', 'v1') ?>><?= tc_cms_content('mobile-applications.f0033', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0034', 'v1') ?>><?= tc_cms_content('mobile-applications.f0034', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0035', 'v1') ?>><?= tc_cms_content('mobile-applications.f0035', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0036', 'v1') ?>><?= tc_cms_content('mobile-applications.f0036', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0037', 'v1') ?>><?= tc_cms_content('mobile-applications.f0037', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0038', 'v1') ?>><?= tc_cms_content('mobile-applications.f0038', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0039', 'v1') ?>><?= tc_cms_content('mobile-applications.f0039', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0040', 'v1') ?>><?= tc_cms_content('mobile-applications.f0040', 'v1') ?></p>
                </div>
            </section>

            <!-- Audio Content Section -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0041', 'v1') ?>><?= tc_cms_content('mobile-applications.f0041', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0042', 'v1') ?>><?= tc_cms_content('mobile-applications.f0042', 'v1') ?></p>
                    <audio controls class="inline-style-1">
                        <source src="/audio/article.mp3" type="audio/mpeg"><span<?= tc_cms_attrs('mobile-applications.f0043', 'v1') ?>><?= tc_cms_content('mobile-applications.f0043', 'v1') ?></span></audio>
                    <p<?= tc_cms_attrs('mobile-applications.f0044', 'v1') ?>><?= tc_cms_content('mobile-applications.f0044', 'v1') ?></p>
                </div>
            </section>

            <!-- Benefits Section -->
            <section class="benefits-section" id="benefits">
                <h2 class="section-title"<?= tc_cms_attrs('mobile-applications.f0045', 'v1') ?>><?= tc_cms_content('mobile-applications.f0045', 'v1') ?></h2>

                <div class="content-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0046', 'v1') ?>><?= tc_cms_content('mobile-applications.f0046', 'v1') ?></p>
                </div>

                <div class="benefits-grid">
                    <div class="benefit-card" id="increase-engagement">
                        <div class="benefit-counter" data-target="3" data-suffix="x">0</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('mobile-applications.f0047') ?>"<?= tc_cms_attrs('mobile-applications.f0048', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0047']) ?>><?= tc_cms_content('mobile-applications.f0048', 'v1') ?></a></div>
                        <div class="benefit-description"><strong<?= tc_cms_attrs('mobile-applications.f0049', 'v1') ?>><?= tc_cms_content('mobile-applications.f0049', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0050', 'v1') ?>><?= tc_cms_content('mobile-applications.f0050', 'v1') ?></span><br><span<?= tc_cms_attrs('mobile-applications.f0051', 'v1') ?>><?= tc_cms_content('mobile-applications.f0051', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0052', 'v1') ?>><?= tc_cms_content('mobile-applications.f0052', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0053', 'v1') ?>><?= tc_cms_content('mobile-applications.f0053', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0054', 'v1') ?>><?= tc_cms_content('mobile-applications.f0054', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0055', 'v1') ?>><?= tc_cms_content('mobile-applications.f0055', 'v1') ?></span></div>
                    </div>

                    <div class="benefit-card" id="boost-revenue">
                        <div class="benefit-counter" data-target="157" data-suffix="%">0</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('mobile-applications.f0056') ?>"<?= tc_cms_attrs('mobile-applications.f0057', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0056']) ?>><?= tc_cms_content('mobile-applications.f0057', 'v1') ?></a></div>
                        <div class="benefit-description"><strong<?= tc_cms_attrs('mobile-applications.f0058', 'v1') ?>><?= tc_cms_content('mobile-applications.f0058', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0059', 'v1') ?>><?= tc_cms_content('mobile-applications.f0059', 'v1') ?></span><br><span<?= tc_cms_attrs('mobile-applications.f0060', 'v1') ?>><?= tc_cms_content('mobile-applications.f0060', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0061', 'v1') ?>><?= tc_cms_content('mobile-applications.f0061', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0062', 'v1') ?>><?= tc_cms_content('mobile-applications.f0062', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0063', 'v1') ?>><?= tc_cms_content('mobile-applications.f0063', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0064', 'v1') ?>><?= tc_cms_content('mobile-applications.f0064', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0065', 'v1') ?>><?= tc_cms_content('mobile-applications.f0065', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0066', 'v1') ?>><?= tc_cms_content('mobile-applications.f0066', 'v1') ?></span><strong>13%</strong><span<?= tc_cms_attrs('mobile-applications.f0067', 'v1') ?>><?= tc_cms_content('mobile-applications.f0067', 'v1') ?></span></div>
                    </div>

                    <div class="benefit-card" id="improve-retention">
                        <div class="benefit-counter" data-target="42" data-suffix="%">0</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('mobile-applications.f0068') ?>"<?= tc_cms_attrs('mobile-applications.f0069', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0068']) ?>><?= tc_cms_content('mobile-applications.f0069', 'v1') ?></a></div>
                        <div class="benefit-description"><strong<?= tc_cms_attrs('mobile-applications.f0070', 'v1') ?>><?= tc_cms_content('mobile-applications.f0070', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0071', 'v1') ?>><?= tc_cms_content('mobile-applications.f0071', 'v1') ?></span><br><span<?= tc_cms_attrs('mobile-applications.f0072', 'v1') ?>><?= tc_cms_content('mobile-applications.f0072', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0073', 'v1') ?>><?= tc_cms_content('mobile-applications.f0073', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0074', 'v1') ?>><?= tc_cms_content('mobile-applications.f0074', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0075', 'v1') ?>><?= tc_cms_content('mobile-applications.f0075', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0076', 'v1') ?>><?= tc_cms_content('mobile-applications.f0076', 'v1') ?></span><strong>15-30%</strong><span<?= tc_cms_attrs('mobile-applications.f0077', 'v1') ?>><?= tc_cms_content('mobile-applications.f0077', 'v1') ?></span></div>
                    </div>

                    <div class="benefit-card" id="enhance-brand">
                        <div class="benefit-counter" data-target="94" data-suffix="%">0</div>
                        <div class="benefit-label"><a href="<?= tc_cms_attribute('mobile-applications.f0078') ?>"<?= tc_cms_attrs('mobile-applications.f0079', 'v1') ?><?= tc_cms_bindings(['href' => 'mobile-applications.f0078']) ?>><?= tc_cms_content('mobile-applications.f0079', 'v1') ?></a></div>
                        <div class="benefit-description"><strong<?= tc_cms_attrs('mobile-applications.f0080', 'v1') ?>><?= tc_cms_content('mobile-applications.f0080', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0081', 'v1') ?>><?= tc_cms_content('mobile-applications.f0081', 'v1') ?></span><br><span<?= tc_cms_attrs('mobile-applications.f0082', 'v1') ?>><?= tc_cms_content('mobile-applications.f0082', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0083', 'v1') ?>><?= tc_cms_content('mobile-applications.f0083', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0084', 'v1') ?>><?= tc_cms_content('mobile-applications.f0084', 'v1') ?></span><strong<?= tc_cms_attrs('mobile-applications.f0085', 'v1') ?>><?= tc_cms_content('mobile-applications.f0085', 'v1') ?></strong><span<?= tc_cms_attrs('mobile-applications.f0086', 'v1') ?>><?= tc_cms_content('mobile-applications.f0086', 'v1') ?></span></div>
                    </div>
                </div>
            </section>

            <!-- Our Mobile App Development Process -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0087', 'v1') ?>><?= tc_cms_content('mobile-applications.f0087', 'v1') ?></h2>
                <div class="notes-section">
                    <h3<?= tc_cms_attrs('mobile-applications.f0088', 'v1') ?>><?= tc_cms_content('mobile-applications.f0088', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0089', 'v1') ?>><?= tc_cms_content('mobile-applications.f0089', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0090', 'v1') ?>><?= tc_cms_content('mobile-applications.f0090', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0091', 'v1') ?>><?= tc_cms_content('mobile-applications.f0091', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0092', 'v1') ?>><?= tc_cms_content('mobile-applications.f0092', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0093', 'v1') ?>><?= tc_cms_content('mobile-applications.f0093', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0094', 'v1') ?>><?= tc_cms_content('mobile-applications.f0094', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0095', 'v1') ?>><?= tc_cms_content('mobile-applications.f0095', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0096', 'v1') ?>><?= tc_cms_content('mobile-applications.f0096', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0097', 'v1') ?>><?= tc_cms_content('mobile-applications.f0097', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0098', 'v1') ?>><?= tc_cms_content('mobile-applications.f0098', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0099', 'v1') ?>><?= tc_cms_content('mobile-applications.f0099', 'v1') ?></p>
                </div>
            </section>

            <!-- Technology Stack -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0100', 'v1') ?>><?= tc_cms_content('mobile-applications.f0100', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0101', 'v1') ?>><?= tc_cms_content('mobile-applications.f0101', 'v1') ?></p>
                    <div class="image-container">
                        <img src="/images/img-webp/services/mobile-application-development-tech-stack.webp" srcset="/images/img-webp/services/mobile-application-development-tech-stack-800.webp 800w, /images/img-webp/services/mobile-application-development-tech-stack.webp 1600w" sizes="(max-width: 900px) 100vw, 900px" width="1600" height="533"
                            alt="<?= tc_cms_attribute('mobile-applications.f0102') ?>"
                            class="content-image" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0102']) ?>>
                    </div>
                    <ul>
                        <li<?= tc_cms_attrs('mobile-applications.f0103', 'v1') ?>><?= tc_cms_content('mobile-applications.f0103', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0104', 'v1') ?>><?= tc_cms_content('mobile-applications.f0104', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0105', 'v1') ?>><?= tc_cms_content('mobile-applications.f0105', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0106', 'v1') ?>><?= tc_cms_content('mobile-applications.f0106', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0107', 'v1') ?>><?= tc_cms_content('mobile-applications.f0107', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0108', 'v1') ?>><?= tc_cms_content('mobile-applications.f0108', 'v1') ?></li>
                    </ul>
                </div>
            </section>

            <!-- Case Studies / Portfolio Highlight -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0109', 'v1') ?>><?= tc_cms_content('mobile-applications.f0109', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0110', 'v1') ?>><?= tc_cms_content('mobile-applications.f0110', 'v1') ?></p>
                    <ul>
                        <li<?= tc_cms_attrs('mobile-applications.f0111', 'v1') ?>><?= tc_cms_content('mobile-applications.f0111', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0112', 'v1') ?>><?= tc_cms_content('mobile-applications.f0112', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0113', 'v1') ?>><?= tc_cms_content('mobile-applications.f0113', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0114', 'v1') ?>><?= tc_cms_content('mobile-applications.f0114', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0115', 'v1') ?>><?= tc_cms_content('mobile-applications.f0115', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0116', 'v1') ?>><?= tc_cms_content('mobile-applications.f0116', 'v1') ?></li>
                    </ul>
                    <p<?= tc_cms_attrs('mobile-applications.f0117', 'v1') ?>><?= tc_cms_content('mobile-applications.f0117', 'v1') ?></p>
                </div>
            </section>

            <!-- Why Choose Terra Connect -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0118', 'v1') ?>><?= tc_cms_content('mobile-applications.f0118', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0119', 'v1') ?>><?= tc_cms_content('mobile-applications.f0119', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0120', 'v1') ?>><?= tc_cms_content('mobile-applications.f0120', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0121', 'v1') ?>><?= tc_cms_content('mobile-applications.f0121', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0122', 'v1') ?>><?= tc_cms_content('mobile-applications.f0122', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0123', 'v1') ?>><?= tc_cms_content('mobile-applications.f0123', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0124', 'v1') ?>><?= tc_cms_content('mobile-applications.f0124', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0125', 'v1') ?>><?= tc_cms_content('mobile-applications.f0125', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0126', 'v1') ?>><?= tc_cms_content('mobile-applications.f0126', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0127', 'v1') ?>><?= tc_cms_content('mobile-applications.f0127', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0128', 'v1') ?>><?= tc_cms_content('mobile-applications.f0128', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0129', 'v1') ?>><?= tc_cms_content('mobile-applications.f0129', 'v1') ?></p>
                </div>
            </section>

            <!-- Industries We Serve -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0130', 'v1') ?>><?= tc_cms_content('mobile-applications.f0130', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0131', 'v1') ?>><?= tc_cms_content('mobile-applications.f0131', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0132', 'v1') ?>><?= tc_cms_content('mobile-applications.f0132', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0133', 'v1') ?>><?= tc_cms_content('mobile-applications.f0133', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0134', 'v1') ?>><?= tc_cms_content('mobile-applications.f0134', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0135', 'v1') ?>><?= tc_cms_content('mobile-applications.f0135', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0136', 'v1') ?>><?= tc_cms_content('mobile-applications.f0136', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0137', 'v1') ?>><?= tc_cms_content('mobile-applications.f0137', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0138', 'v1') ?>><?= tc_cms_content('mobile-applications.f0138', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0139', 'v1') ?>><?= tc_cms_content('mobile-applications.f0139', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0140', 'v1') ?>><?= tc_cms_content('mobile-applications.f0140', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0141', 'v1') ?>><?= tc_cms_content('mobile-applications.f0141', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0142', 'v1') ?>><?= tc_cms_content('mobile-applications.f0142', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0143', 'v1') ?>><?= tc_cms_content('mobile-applications.f0143', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0144', 'v1') ?>><?= tc_cms_content('mobile-applications.f0144', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0145', 'v1') ?>><?= tc_cms_content('mobile-applications.f0145', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0146', 'v1') ?>><?= tc_cms_content('mobile-applications.f0146', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0147', 'v1') ?>><?= tc_cms_content('mobile-applications.f0147', 'v1') ?></p>
                </div>
            </section>

            <!-- App Store Optimization Services -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0148', 'v1') ?>><?= tc_cms_content('mobile-applications.f0148', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0149', 'v1') ?>><?= tc_cms_content('mobile-applications.f0149', 'v1') ?></p>
                    <div class="image-container">
                        <img src="/images/img-webp/services/mobile-application-development-aso.webp" srcset="/images/img-webp/services/mobile-application-development-aso-800.webp 800w, /images/img-webp/services/mobile-application-development-aso.webp 1600w" sizes="(max-width: 900px) 100vw, 900px" width="1600" height="800"
                            alt="<?= tc_cms_attribute('mobile-applications.f0150') ?>"
                            class="content-image" loading="lazy"<?= tc_cms_bindings(['alt' => 'mobile-applications.f0150']) ?>>
                    </div>

                    <h3<?= tc_cms_attrs('mobile-applications.f0151', 'v1') ?>><?= tc_cms_content('mobile-applications.f0151', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0152', 'v1') ?>><?= tc_cms_content('mobile-applications.f0152', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0153', 'v1') ?>><?= tc_cms_content('mobile-applications.f0153', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0154', 'v1') ?>><?= tc_cms_content('mobile-applications.f0154', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0155', 'v1') ?>><?= tc_cms_content('mobile-applications.f0155', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0156', 'v1') ?>><?= tc_cms_content('mobile-applications.f0156', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0157', 'v1') ?>><?= tc_cms_content('mobile-applications.f0157', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0158', 'v1') ?>><?= tc_cms_content('mobile-applications.f0158', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0159', 'v1') ?>><?= tc_cms_content('mobile-applications.f0159', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0160', 'v1') ?>><?= tc_cms_content('mobile-applications.f0160', 'v1') ?></p>
                </div>
            </section>

            <!-- Mobile App Development Costs & Timeline -->
            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0161', 'v1') ?>><?= tc_cms_content('mobile-applications.f0161', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0162', 'v1') ?>><?= tc_cms_content('mobile-applications.f0162', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0163', 'v1') ?>><?= tc_cms_content('mobile-applications.f0163', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0164', 'v1') ?>><?= tc_cms_content('mobile-applications.f0164', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0165', 'v1') ?>><?= tc_cms_content('mobile-applications.f0165', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0166', 'v1') ?>><?= tc_cms_content('mobile-applications.f0166', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0167', 'v1') ?>><?= tc_cms_content('mobile-applications.f0167', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0168', 'v1') ?>><?= tc_cms_content('mobile-applications.f0168', 'v1') ?></p>

                    <h3<?= tc_cms_attrs('mobile-applications.f0169', 'v1') ?>><?= tc_cms_content('mobile-applications.f0169', 'v1') ?></h3>
                    <p<?= tc_cms_attrs('mobile-applications.f0170', 'v1') ?>><?= tc_cms_content('mobile-applications.f0170', 'v1') ?></p>
                </div>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0171', 'v1') ?>><?= tc_cms_content('mobile-applications.f0171', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0172', 'v1') ?>><?= tc_cms_content('mobile-applications.f0172', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0173', 'v1') ?>><?= tc_cms_content('mobile-applications.f0173', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0174', 'v1') ?>><?= tc_cms_content('mobile-applications.f0174', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0175', 'v1') ?>><?= tc_cms_content('mobile-applications.f0175', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0176', 'v1') ?>><?= tc_cms_content('mobile-applications.f0176', 'v1') ?></p>
                </div>
            </section>

            <section class="content-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0177', 'v1') ?>><?= tc_cms_content('mobile-applications.f0177', 'v1') ?></h2>
                <div class="notes-section">
                    <p<?= tc_cms_attrs('mobile-applications.f0178', 'v1') ?>><?= tc_cms_content('mobile-applications.f0178', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0179', 'v1') ?>><?= tc_cms_content('mobile-applications.f0179', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0180', 'v1') ?>><?= tc_cms_content('mobile-applications.f0180', 'v1') ?></p>
                    <p<?= tc_cms_attrs('mobile-applications.f0181', 'v1') ?>><?= tc_cms_content('mobile-applications.f0181', 'v1') ?></p>
                    <ul>
                        <li<?= tc_cms_attrs('mobile-applications.f0182', 'v1') ?>><?= tc_cms_content('mobile-applications.f0182', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0183', 'v1') ?>><?= tc_cms_content('mobile-applications.f0183', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0184', 'v1') ?>><?= tc_cms_content('mobile-applications.f0184', 'v1') ?></li>
                        <li<?= tc_cms_attrs('mobile-applications.f0185', 'v1') ?>><?= tc_cms_content('mobile-applications.f0185', 'v1') ?></li>
                    </ul>
                </div>
            </section>

            <!-- FAQ Section -->
            <section class="faq-section">
                <h2<?= tc_cms_attrs('mobile-applications.f0186', 'v1') ?>><?= tc_cms_content('mobile-applications.f0186', 'v1') ?></h2>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0187', 'v1') ?>><?= tc_cms_content('mobile-applications.f0187', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0188', 'v1') ?>><?= tc_cms_content('mobile-applications.f0188', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0189', 'v1') ?>><?= tc_cms_content('mobile-applications.f0189', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0190', 'v1') ?>><?= tc_cms_content('mobile-applications.f0190', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0191', 'v1') ?>><?= tc_cms_content('mobile-applications.f0191', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0192', 'v1') ?>><?= tc_cms_content('mobile-applications.f0192', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0193', 'v1') ?>><?= tc_cms_content('mobile-applications.f0193', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0194', 'v1') ?>><?= tc_cms_content('mobile-applications.f0194', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0195', 'v1') ?>><?= tc_cms_content('mobile-applications.f0195', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0196', 'v1') ?>><?= tc_cms_content('mobile-applications.f0196', 'v1') ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question focus-ring" role="button" aria-expanded="false"><span<?= tc_cms_attrs('mobile-applications.f0197', 'v1') ?>><?= tc_cms_content('mobile-applications.f0197', 'v1') ?></span><span class="faq-icon">+</span>
                    </button>
                    <div class="faq-answer">
                        <p<?= tc_cms_attrs('mobile-applications.f0198', 'v1') ?>><?= tc_cms_content('mobile-applications.f0198', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- Contact Form -->
            <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('mobile', false); ?>
            <section class="contact-section">
                <div class="form-section">
                    <h2 id="contact-form-title" class="section-title"<?= tc_cms_attrs('mobile-applications.f0199', 'v1') ?>><?= tc_cms_content('mobile-applications.f0199', 'v1') ?></h2>
                    <form id="mobile-applications-form" class="contact-form" action="#" method="POST"
                        aria-labelledby="contact-form-title" data-emailjs-service="service_pkq52m8"
                        data-emailjs-template="template_dlwb3sa" data-emailjs-public-key="2eh_xiMVFCJY4U9yP"
                        data-success-message="Message sent. We will get back to you soon.">
                        <input type="hidden" name="formType" value="Mobile app enquiry">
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
                                <label for="firstName"<?= tc_cms_attrs('mobile-applications.f0200', 'v1') ?>><?= tc_cms_content('mobile-applications.f0200', 'v1') ?></label>
                                <input type="text" id="firstName" name="firstName" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="lastName"<?= tc_cms_attrs('mobile-applications.f0201', 'v1') ?>><?= tc_cms_content('mobile-applications.f0201', 'v1') ?></label>
                                <input type="text" id="lastName" name="lastName" required aria-required="true">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="email"<?= tc_cms_attrs('mobile-applications.f0202', 'v1') ?>><?= tc_cms_content('mobile-applications.f0202', 'v1') ?></label>
                                <input type="email" id="email" name="email" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="phone"<?= tc_cms_attrs('mobile-applications.f0203', 'v1') ?>><?= tc_cms_content('mobile-applications.f0203', 'v1') ?></label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company"<?= tc_cms_attrs('mobile-applications.f0204', 'v1') ?>><?= tc_cms_content('mobile-applications.f0204', 'v1') ?></label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-group">
                            <label for="service"<?= tc_cms_attrs('mobile-applications.f0205', 'v1') ?>><?= tc_cms_content('mobile-applications.f0205', 'v1') ?></label>
                            <select id="service" name="service">
                                <option value=""<?= tc_cms_attrs('mobile-applications.f0206', 'v1') ?>><?= tc_cms_content('mobile-applications.f0206', 'v1') ?></option>
                                <option value="ios-development"<?= tc_cms_attrs('mobile-applications.f0207', 'v1') ?>><?= tc_cms_content('mobile-applications.f0207', 'v1') ?></option>
                                <option value="android-development"<?= tc_cms_attrs('mobile-applications.f0208', 'v1') ?>><?= tc_cms_content('mobile-applications.f0208', 'v1') ?></option>
                                <option value="cross-platform"<?= tc_cms_attrs('mobile-applications.f0209', 'v1') ?>><?= tc_cms_content('mobile-applications.f0209', 'v1') ?></option>
                                <option value="app-maintenance"<?= tc_cms_attrs('mobile-applications.f0210', 'v1') ?>><?= tc_cms_content('mobile-applications.f0210', 'v1') ?></option>
                                <option value="consultation"<?= tc_cms_attrs('mobile-applications.f0211', 'v1') ?>><?= tc_cms_content('mobile-applications.f0211', 'v1') ?></option>
                                <option value="other"<?= tc_cms_attrs('mobile-applications.f0212', 'v1') ?>><?= tc_cms_content('mobile-applications.f0212', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="budget"<?= tc_cms_attrs('mobile-applications.f0213', 'v1') ?>><?= tc_cms_content('mobile-applications.f0213', 'v1') ?></label>
                            <select id="budget" name="budget">
                                <option value=""<?= tc_cms_attrs('mobile-applications.f0214', 'v1') ?>><?= tc_cms_content('mobile-applications.f0214', 'v1') ?></option>
                                <option value="under-5k"<?= tc_cms_attrs('mobile-applications.f0215', 'v1') ?>><?= tc_cms_content('mobile-applications.f0215', 'v1') ?></option>
                                <option value="5k-15k">£5,000 - £15,000</option>
                                <option value="15k-30k">£15,000 - £30,000</option>
                                <option value="30k-50k">£30,000 - £50,000</option>
                                <option value="over-50k"<?= tc_cms_attrs('mobile-applications.f0216', 'v1') ?>><?= tc_cms_content('mobile-applications.f0216', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="timeline"<?= tc_cms_attrs('mobile-applications.f0217', 'v1') ?>><?= tc_cms_content('mobile-applications.f0217', 'v1') ?></label>
                            <select id="timeline" name="timeline">
                                <option value=""<?= tc_cms_attrs('mobile-applications.f0218', 'v1') ?>><?= tc_cms_content('mobile-applications.f0218', 'v1') ?></option>
                                <option value="asap"<?= tc_cms_attrs('mobile-applications.f0219', 'v1') ?>><?= tc_cms_content('mobile-applications.f0219', 'v1') ?></option>
                                <option value="1-month"<?= tc_cms_attrs('mobile-applications.f0220', 'v1') ?>><?= tc_cms_content('mobile-applications.f0220', 'v1') ?></option>
                                <option value="2-3-months"<?= tc_cms_attrs('mobile-applications.f0221', 'v1') ?>><?= tc_cms_content('mobile-applications.f0221', 'v1') ?></option>
                                <option value="3-6-months"<?= tc_cms_attrs('mobile-applications.f0222', 'v1') ?>><?= tc_cms_content('mobile-applications.f0222', 'v1') ?></option>
                                <option value="6-months-plus"<?= tc_cms_attrs('mobile-applications.f0223', 'v1') ?>><?= tc_cms_content('mobile-applications.f0223', 'v1') ?></option>
                                <option value="flexible"<?= tc_cms_attrs('mobile-applications.f0224', 'v1') ?>><?= tc_cms_content('mobile-applications.f0224', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message"<?= tc_cms_attrs('mobile-applications.f0225', 'v1') ?>><?= tc_cms_content('mobile-applications.f0225', 'v1') ?></label>
                            <textarea id="message" name="message" required aria-required="true"
                                placeholder="Please describe your mobile app requirements, goals, and any specific features you need..."></textarea>
                        </div>

                        <div class="form-submit">
                            <button type="submit" class="btn focus-ring"<?= tc_cms_attrs('mobile-applications.f0226', 'v1') ?>><?= tc_cms_content('mobile-applications.f0226', 'v1') ?></button>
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
