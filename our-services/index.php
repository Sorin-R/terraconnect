<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('our-services'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

    <title<?= tc_cms_attrs('our-services.f0001', 'v1') ?>><?= tc_cms_content('our-services.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('our-services.f0002') ?>" <?= tc_cms_bindings(['content' => 'our-services.f0002']) ?>/>
    <meta name="keywords"
        content="Terra Connect services, AI automation services, frontend development, backend development, mobile app development, software services" />

    <link rel="canonical" href="https://terraconnect.co.uk/our-services/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/our-services/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/our-services/" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/our-services/" />
    <meta property="og:title" content="<?= tc_cms_attribute('our-services.f0003') ?>" <?= tc_cms_bindings(['content' => 'our-services.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('our-services.f0004') ?>" <?= tc_cms_bindings(['content' => 'our-services.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('our-services.f0005') ?>" <?= tc_cms_bindings(['content' => 'our-services.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('our-services.f0006') ?>" <?= tc_cms_bindings(['content' => 'our-services.f0006']) ?>/>

    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <link rel="preload" href="/styles/index.min.css?v=20261208-slider-nav-centre-1" as="style" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <link rel="stylesheet" href="/styles/index.min.css?v=20261208-slider-nav-centre-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261208-slider-nav-centre-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/our-services.min.css?v=20261208-slider-nav-centre-1" />

    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://www.googletagmanager.com https://app.chatwoot.com https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://www.google-analytics.com https://app.chatwoot.com wss://app.chatwoot.com https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com https://app.chatwoot.com;
        " /></head>

<body>
    <a class="skip-link" href="<?= tc_cms_attribute('our-services.f0007') ?>"<?= tc_cms_attrs('our-services.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0007']) ?>><?= tc_cms_content('our-services.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <section class="hero" aria-labelledby="services-heading">
                <div class="hero-text">
                    <h1 id="services-heading" class="hero-h1"<?= tc_cms_attrs('our-services.f0009', 'v1') ?>><?= tc_cms_content('our-services.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('our-services.f0010', 'v1') ?>><?= tc_cms_content('our-services.f0010', 'v1') ?></p>
                </div>
            </section>

            <section class="services-wrap" aria-label="Service links hub">
                <div class="services-intro"><span<?= tc_cms_attrs('our-services.f0011', 'v1') ?>><?= tc_cms_content('our-services.f0011', 'v1') ?></span></div>

                <h2 class="services-section-title"<?= tc_cms_attrs('our-services.f0012', 'v1') ?>><?= tc_cms_content('our-services.f0012', 'v1') ?></h2>
                <div class="services-grid">
                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0013', 'v1') ?>><?= tc_cms_content('our-services.f0013', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0014', 'v1') ?>><?= tc_cms_content('our-services.f0014', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0015', 'v1') ?>><?= tc_cms_content('our-services.f0015', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0016') ?>"<?= tc_cms_attrs('our-services.f0017', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0016']) ?>><?= tc_cms_content('our-services.f0017', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0018', 'v1') ?>><?= tc_cms_content('our-services.f0018', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0019', 'v1') ?>><?= tc_cms_content('our-services.f0019', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0020', 'v1') ?>><?= tc_cms_content('our-services.f0020', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0021') ?>"<?= tc_cms_attrs('our-services.f0022', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0021']) ?>><?= tc_cms_content('our-services.f0022', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0023', 'v1') ?>><?= tc_cms_content('our-services.f0023', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0024', 'v1') ?>><?= tc_cms_content('our-services.f0024', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0025', 'v1') ?>><?= tc_cms_content('our-services.f0025', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0026') ?>"<?= tc_cms_attrs('our-services.f0027', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0026']) ?>><?= tc_cms_content('our-services.f0027', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0028', 'v1') ?>><?= tc_cms_content('our-services.f0028', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0029', 'v1') ?>><?= tc_cms_content('our-services.f0029', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0030', 'v1') ?>><?= tc_cms_content('our-services.f0030', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0031') ?>"<?= tc_cms_attrs('our-services.f0032', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0031']) ?>><?= tc_cms_content('our-services.f0032', 'v1') ?></a></div>
                    </article>
                </div>

                <h2 class="services-section-title"<?= tc_cms_attrs('our-services.f0033', 'v1') ?>><?= tc_cms_content('our-services.f0033', 'v1') ?></h2>
                <div class="services-grid">
                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0034', 'v1') ?>><?= tc_cms_content('our-services.f0034', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0035', 'v1') ?>><?= tc_cms_content('our-services.f0035', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0036', 'v1') ?>><?= tc_cms_content('our-services.f0036', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0037') ?>"<?= tc_cms_attrs('our-services.f0038', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0037']) ?>><?= tc_cms_content('our-services.f0038', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0039', 'v1') ?>><?= tc_cms_content('our-services.f0039', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0040', 'v1') ?>><?= tc_cms_content('our-services.f0040', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0041', 'v1') ?>><?= tc_cms_content('our-services.f0041', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0042') ?>"<?= tc_cms_attrs('our-services.f0043', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0042']) ?>><?= tc_cms_content('our-services.f0043', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0044', 'v1') ?>><?= tc_cms_content('our-services.f0044', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0045', 'v1') ?>><?= tc_cms_content('our-services.f0045', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0046', 'v1') ?>><?= tc_cms_content('our-services.f0046', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0047') ?>"<?= tc_cms_attrs('our-services.f0048', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0047']) ?>><?= tc_cms_content('our-services.f0048', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0049', 'v1') ?>><?= tc_cms_content('our-services.f0049', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0050', 'v1') ?>><?= tc_cms_content('our-services.f0050', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0051', 'v1') ?>><?= tc_cms_content('our-services.f0051', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0052') ?>"<?= tc_cms_attrs('our-services.f0053', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0052']) ?>><?= tc_cms_content('our-services.f0053', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0054', 'v1') ?>><?= tc_cms_content('our-services.f0054', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0055', 'v1') ?>><?= tc_cms_content('our-services.f0055', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0056', 'v1') ?>><?= tc_cms_content('our-services.f0056', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0057') ?>"<?= tc_cms_attrs('our-services.f0058', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0057']) ?>><?= tc_cms_content('our-services.f0058', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0059', 'v1') ?>><?= tc_cms_content('our-services.f0059', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0060', 'v1') ?>><?= tc_cms_content('our-services.f0060', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0061', 'v1') ?>><?= tc_cms_content('our-services.f0061', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0062') ?>"<?= tc_cms_attrs('our-services.f0063', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0062']) ?>><?= tc_cms_content('our-services.f0063', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0064', 'v1') ?>><?= tc_cms_content('our-services.f0064', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0065', 'v1') ?>><?= tc_cms_content('our-services.f0065', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0066', 'v1') ?>><?= tc_cms_content('our-services.f0066', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0067') ?>"<?= tc_cms_attrs('our-services.f0068', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0067']) ?>><?= tc_cms_content('our-services.f0068', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0069', 'v1') ?>><?= tc_cms_content('our-services.f0069', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0070', 'v1') ?>><?= tc_cms_content('our-services.f0070', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0071', 'v1') ?>><?= tc_cms_content('our-services.f0071', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0072') ?>"<?= tc_cms_attrs('our-services.f0073', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0072']) ?>><?= tc_cms_content('our-services.f0073', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0074', 'v1') ?>><?= tc_cms_content('our-services.f0074', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0075', 'v1') ?>><?= tc_cms_content('our-services.f0075', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0076', 'v1') ?>><?= tc_cms_content('our-services.f0076', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0077') ?>"<?= tc_cms_attrs('our-services.f0078', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0077']) ?>><?= tc_cms_content('our-services.f0078', 'v1') ?></a></div>
                    </article>

                    <article class="service-card">
                        <h3<?= tc_cms_attrs('our-services.f0079', 'v1') ?>><?= tc_cms_content('our-services.f0079', 'v1') ?></h3>
                        <p<?= tc_cms_attrs('our-services.f0080', 'v1') ?>><?= tc_cms_content('our-services.f0080', 'v1') ?></p>
                        <div class="service-meta"><span class="service-badge live"<?= tc_cms_attrs('our-services.f0081', 'v1') ?>><?= tc_cms_content('our-services.f0081', 'v1') ?></span></div>
                        <div class="service-actions"><a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0082') ?>"<?= tc_cms_attrs('our-services.f0083', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0082']) ?>><?= tc_cms_content('our-services.f0083', 'v1') ?></a></div>
                    </article>
                </div>

                <section class="services-cta" aria-label="Services call to action">
                    <p<?= tc_cms_attrs('our-services.f0084', 'v1') ?>><?= tc_cms_content('our-services.f0084', 'v1') ?></p>
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('our-services.f0085') ?>"<?= tc_cms_attrs('our-services.f0086', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0085']) ?>><?= tc_cms_content('our-services.f0086', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('our-services.f0087') ?>"<?= tc_cms_attrs('our-services.f0088', 'v1') ?><?= tc_cms_bindings(['href' => 'our-services.f0087']) ?>><?= tc_cms_content('our-services.f0088', 'v1') ?></a>
                </section>
            </section>
        </main>

        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261208-slider-nav-centre-1"></script>
</body>

</html>
