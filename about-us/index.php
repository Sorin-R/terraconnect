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
    <link rel="preload" href="/styles/index.min.css?v=20261211-carousel-smooth-loop-1" as="style" />

    <!-- Fonts / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261211-carousel-smooth-loop-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261211-carousel-smooth-loop-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/about-us.min.css?v=20261211-carousel-smooth-loop-1" />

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
    <a class="skip-link" href="<?= tc_cms_attribute('about-us.f0007') ?>"<?= tc_cms_attrs('about-us.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0007']) ?>><?= tc_cms_content('about-us.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="ab">
            <!-- Hero: editorial split, no centred banner -->
            <section class="ab-hero" aria-labelledby="hero-heading">
                <div class="ab-wrap">
                    <p class="ab-coords" aria-hidden="true"><span class="ab-coords__pin"></span>London, UK <span class="ab-coords__sep">/</span> 51.5072&deg;&nbsp;N, 0.1276&deg;&nbsp;W</p>

                    <div class="ab-hero__grid">
                        <div class="ab-hero__headline">
                            <h1 id="hero-heading" class="ab-hero__title"<?= tc_cms_attrs('about-us.f0009', 'v1') ?>><?= tc_cms_content('about-us.f0009', 'v1') ?></h1>
                            <svg class="ab-scribble" viewBox="0 0 420 28" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                                <path d="M3 19c46-9 93-13 141-12 37 1 61 6 98 5 56-2 111-10 175-6" />
                                <path d="M58 24c58-6 118-7 178-4 41 2 82 1 128-4" />
                            </svg>
                        </div>

                        <div class="ab-hero__aside">
                            <p class="ab-hero__lede"<?= tc_cms_attrs('about-us.f0010', 'v1') ?>><?= tc_cms_content('about-us.f0010', 'v1') ?></p>
                            <div class="ab-actions">
                                <a class="btn focus-ring" href="<?= tc_cms_attribute('about-us.f0011') ?>"<?= tc_cms_attrs('about-us.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0011']) ?>><?= tc_cms_content('about-us.f0012', 'v1') ?></a>
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('about-us.f0013') ?>"<?= tc_cms_attrs('about-us.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0013']) ?>><?= tc_cms_content('about-us.f0014', 'v1') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 01 Our Story -->
            <section class="ab-sec" id="our-story" aria-labelledby="ab-story-title">
                <div class="ab-wrap ab-split">
                    <div class="ab-sec__head">
                        <span class="ab-num" aria-hidden="true">01</span>
                        <h2 id="ab-story-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0015', 'v1') ?>><?= tc_cms_content('about-us.f0015', 'v1') ?></h2>
                    </div>
                    <div class="ab-prose ab-prose--dropcap">
                        <p<?= tc_cms_attrs('about-us.f0016', 'v1') ?>><?= tc_cms_content('about-us.f0016', 'v1') ?></p>

                        <p<?= tc_cms_attrs('about-us.f0017', 'v1') ?>><?= tc_cms_content('about-us.f0017', 'v1') ?></p>

                        <p<?= tc_cms_attrs('about-us.f0018', 'v1') ?>><?= tc_cms_content('about-us.f0018', 'v1') ?></p>
                    </div>
                </div>

                <div class="ab-wrap">
                    <div class="ab-ledger">
                        <div class="ab-ledger__item">
                            <span class="ab-ledger__num">50+</span>
                            <span class="ab-ledger__label"<?= tc_cms_attrs('about-us.f0019', 'v1') ?>><?= tc_cms_content('about-us.f0019', 'v1') ?></span>
                        </div>
                        <div class="ab-ledger__item">
                            <span class="ab-ledger__num">100%</span>
                            <span class="ab-ledger__label"<?= tc_cms_attrs('about-us.f0020', 'v1') ?>><?= tc_cms_content('about-us.f0020', 'v1') ?></span>
                        </div>
                        <div class="ab-ledger__item">
                            <span class="ab-ledger__num">6+</span>
                            <span class="ab-ledger__label"<?= tc_cms_attrs('about-us.f0021', 'v1') ?>><?= tc_cms_content('about-us.f0021', 'v1') ?></span>
                        </div>
                        <div class="ab-ledger__item">
                            <span class="ab-ledger__num">24/7</span>
                            <span class="ab-ledger__label"<?= tc_cms_attrs('about-us.f0022', 'v1') ?>><?= tc_cms_content('about-us.f0022', 'v1') ?></span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 02 Our Mission: a statement, not a card -->
            <section class="ab-sec ab-mission" aria-labelledby="ab-mission-title">
                <div class="ab-wrap">
                    <div class="ab-sec__head ab-sec__head--row">
                        <span class="ab-num" aria-hidden="true">02</span>
                        <h2 id="ab-mission-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0023', 'v1') ?>><?= tc_cms_content('about-us.f0023', 'v1') ?></h2>
                    </div>
                    <div class="ab-mission__body">
                        <span class="ab-mission__mark" aria-hidden="true">&ldquo;</span>
                        <p class="ab-statement"<?= tc_cms_attrs('about-us.f0024', 'v1') ?>><?= tc_cms_content('about-us.f0024', 'v1') ?></p>
                        <p class="ab-mission__note"<?= tc_cms_attrs('about-us.f0025', 'v1') ?>><?= tc_cms_content('about-us.f0025', 'v1') ?></p>
                    </div>
                </div>
            </section>

            <!-- 03 Our Values: a numbered index -->
            <section class="ab-sec" aria-labelledby="ab-values-title">
                <div class="ab-wrap">
                    <div class="ab-sec__head ab-sec__head--row">
                        <span class="ab-num" aria-hidden="true">03</span>
                        <h2 id="ab-values-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0026', 'v1') ?>><?= tc_cms_content('about-us.f0026', 'v1') ?></h2>
                    </div>
                    <ol class="ab-index">
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0027', 'v1') ?>><?= tc_cms_content('about-us.f0027', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0028', 'v1') ?>><?= tc_cms_content('about-us.f0028', 'v1') ?></p>
                        </li>
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0029', 'v1') ?>><?= tc_cms_content('about-us.f0029', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0030', 'v1') ?>><?= tc_cms_content('about-us.f0030', 'v1') ?></p>
                        </li>
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0031', 'v1') ?>><?= tc_cms_content('about-us.f0031', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0032', 'v1') ?>><?= tc_cms_content('about-us.f0032', 'v1') ?></p>
                        </li>
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0033', 'v1') ?>><?= tc_cms_content('about-us.f0033', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0034', 'v1') ?>><?= tc_cms_content('about-us.f0034', 'v1') ?></p>
                        </li>
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0035', 'v1') ?>><?= tc_cms_content('about-us.f0035', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0036', 'v1') ?>><?= tc_cms_content('about-us.f0036', 'v1') ?></p>
                        </li>
                        <li class="ab-index__item">
                            <h3 class="ab-index__title"<?= tc_cms_attrs('about-us.f0037', 'v1') ?>><?= tc_cms_content('about-us.f0037', 'v1') ?></h3>
                            <p class="ab-index__text"<?= tc_cms_attrs('about-us.f0038', 'v1') ?>><?= tc_cms_content('about-us.f0038', 'v1') ?></p>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- 04 Team: founder note + crew roster -->
            <section class="ab-sec" aria-labelledby="ab-team-title">
                <div class="ab-wrap ab-split">
                    <div class="ab-sec__head">
                        <span class="ab-num" aria-hidden="true">04</span>
                        <h2 id="ab-team-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0039', 'v1') ?>><?= tc_cms_content('about-us.f0039', 'v1') ?></h2>
                    </div>
                    <div class="ab-prose">
                        <p<?= tc_cms_attrs('about-us.f0040', 'v1') ?>><?= tc_cms_content('about-us.f0040', 'v1') ?></p>
                    </div>
                </div>

                <div class="ab-wrap ab-team">
                    <article class="ab-founder">
                        <div class="ab-founder__tag" aria-hidden="true">Founder&rsquo;s desk</div>
                        <div class="ab-founder__id">
                            <h3 class="ab-founder__name"<?= tc_cms_attrs('about-us.f0041', 'v1') ?>><?= tc_cms_content('about-us.f0041', 'v1') ?></h3>
                            <p class="ab-founder__role"<?= tc_cms_attrs('about-us.f0042', 'v1') ?>><?= tc_cms_content('about-us.f0042', 'v1') ?></p>
                        </div>
                        <p class="ab-founder__bio"<?= tc_cms_attrs('about-us.f0043', 'v1') ?>><?= tc_cms_content('about-us.f0043', 'v1') ?></p>
                    </article>

                    <div class="ab-crew">
                        <article class="ab-crew__item">
                            <h3 class="ab-crew__name"<?= tc_cms_attrs('about-us.f0044', 'v1') ?>><?= tc_cms_content('about-us.f0044', 'v1') ?></h3>
                            <p class="ab-crew__role"<?= tc_cms_attrs('about-us.f0045', 'v1') ?>><?= tc_cms_content('about-us.f0045', 'v1') ?></p>
                            <p class="ab-crew__bio"<?= tc_cms_attrs('about-us.f0046', 'v1') ?>><?= tc_cms_content('about-us.f0046', 'v1') ?></p>
                        </article>
                        <article class="ab-crew__item">
                            <h3 class="ab-crew__name"<?= tc_cms_attrs('about-us.f0047', 'v1') ?>><?= tc_cms_content('about-us.f0047', 'v1') ?></h3>
                            <p class="ab-crew__role"<?= tc_cms_attrs('about-us.f0048', 'v1') ?>><?= tc_cms_content('about-us.f0048', 'v1') ?></p>
                            <p class="ab-crew__bio"<?= tc_cms_attrs('about-us.f0049', 'v1') ?>><?= tc_cms_content('about-us.f0049', 'v1') ?></p>
                        </article>
                        <article class="ab-crew__item">
                            <h3 class="ab-crew__name"<?= tc_cms_attrs('about-us.f0050', 'v1') ?>><?= tc_cms_content('about-us.f0050', 'v1') ?></h3>
                            <p class="ab-crew__role"<?= tc_cms_attrs('about-us.f0051', 'v1') ?>><?= tc_cms_content('about-us.f0051', 'v1') ?></p>
                            <p class="ab-crew__bio"<?= tc_cms_attrs('about-us.f0052', 'v1') ?>><?= tc_cms_content('about-us.f0052', 'v1') ?></p>
                        </article>
                    </div>
                </div>
            </section>

            <!-- 05 Why Choose Us: reasons as a ticked list -->
            <section class="ab-sec" aria-labelledby="ab-why-title">
                <div class="ab-wrap ab-split">
                    <div class="ab-sec__head">
                        <span class="ab-num" aria-hidden="true">05</span>
                        <h2 id="ab-why-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0053', 'v1') ?>><?= tc_cms_content('about-us.f0053', 'v1') ?></h2>
                        <p class="ab-sec__intro"<?= tc_cms_attrs('about-us.f0054', 'v1') ?>><?= tc_cms_content('about-us.f0054', 'v1') ?></p>
                    </div>
                    <ul class="ab-checks">
                        <li class="ab-checks__item">
                            <svg class="ab-tick" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M5 17c3 2 6 5 8 8 4-8 9-15 15-20" /></svg>
                            <div>
                                <h3 class="ab-checks__title"<?= tc_cms_attrs('about-us.f0055', 'v1') ?>><?= tc_cms_content('about-us.f0055', 'v1') ?></h3>
                                <p class="ab-checks__text"<?= tc_cms_attrs('about-us.f0056', 'v1') ?>><?= tc_cms_content('about-us.f0056', 'v1') ?></p>
                            </div>
                        </li>
                        <li class="ab-checks__item">
                            <svg class="ab-tick" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M5 16c3 3 5 6 7 9 5-9 10-15 16-21" /></svg>
                            <div>
                                <h3 class="ab-checks__title"<?= tc_cms_attrs('about-us.f0057', 'v1') ?>><?= tc_cms_content('about-us.f0057', 'v1') ?></h3>
                                <p class="ab-checks__text"<?= tc_cms_attrs('about-us.f0058', 'v1') ?>><?= tc_cms_content('about-us.f0058', 'v1') ?></p>
                            </div>
                        </li>
                        <li class="ab-checks__item">
                            <svg class="ab-tick" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M4 18c4 2 6 4 9 7 3-7 9-14 15-19" /></svg>
                            <div>
                                <h3 class="ab-checks__title"<?= tc_cms_attrs('about-us.f0059', 'v1') ?>><?= tc_cms_content('about-us.f0059', 'v1') ?></h3>
                                <p class="ab-checks__text"<?= tc_cms_attrs('about-us.f0060', 'v1') ?>><?= tc_cms_content('about-us.f0060', 'v1') ?></p>
                            </div>
                        </li>
                        <li class="ab-checks__item">
                            <svg class="ab-tick" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path d="M5 17c3 2 5 5 7 8 5-8 10-15 16-20" /></svg>
                            <div>
                                <h3 class="ab-checks__title"<?= tc_cms_attrs('about-us.f0061', 'v1') ?>><?= tc_cms_content('about-us.f0061', 'v1') ?></h3>
                                <p class="ab-checks__text"<?= tc_cms_attrs('about-us.f0062', 'v1') ?>><?= tc_cms_content('about-us.f0062', 'v1') ?></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <!-- 06 Approach: drawn as a route line with stops -->
            <section class="ab-sec" aria-labelledby="ab-approach-title">
                <div class="ab-wrap">
                    <div class="ab-sec__head ab-sec__head--row">
                        <span class="ab-num" aria-hidden="true">06</span>
                        <h2 id="ab-approach-title" class="ab-sec__title"<?= tc_cms_attrs('about-us.f0063', 'v1') ?>><?= tc_cms_content('about-us.f0063', 'v1') ?></h2>
                    </div>
                    <div class="ab-prose ab-prose--narrow">
                        <p<?= tc_cms_attrs('about-us.f0064', 'v1') ?>><?= tc_cms_content('about-us.f0064', 'v1') ?></p>
                    </div>

                    <ol class="ab-route">
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0065', 'v1') ?>><?= tc_cms_content('about-us.f0065', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0066', 'v1') ?>><?= tc_cms_content('about-us.f0066', 'v1') ?></p>
                        </li>
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0067', 'v1') ?>><?= tc_cms_content('about-us.f0067', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0068', 'v1') ?>><?= tc_cms_content('about-us.f0068', 'v1') ?></p>
                        </li>
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0069', 'v1') ?>><?= tc_cms_content('about-us.f0069', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0070', 'v1') ?>><?= tc_cms_content('about-us.f0070', 'v1') ?></p>
                        </li>
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0071', 'v1') ?>><?= tc_cms_content('about-us.f0071', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0072', 'v1') ?>><?= tc_cms_content('about-us.f0072', 'v1') ?></p>
                        </li>
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0073', 'v1') ?>><?= tc_cms_content('about-us.f0073', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0074', 'v1') ?>><?= tc_cms_content('about-us.f0074', 'v1') ?></p>
                        </li>
                        <li class="ab-route__stop">
                            <h3 class="ab-route__title"<?= tc_cms_attrs('about-us.f0075', 'v1') ?>><?= tc_cms_content('about-us.f0075', 'v1') ?></h3>
                            <p class="ab-route__text"<?= tc_cms_attrs('about-us.f0076', 'v1') ?>><?= tc_cms_content('about-us.f0076', 'v1') ?></p>
                        </li>
                    </ol>
                </div>
            </section>

            <!-- Closing call to action -->
            <section class="ab-sec ab-cta" aria-labelledby="ab-cta-title">
                <div class="ab-wrap">
                    <div class="ab-cta__card">
                        <h2 id="ab-cta-title" class="ab-cta__title"<?= tc_cms_attrs('about-us.f0077', 'v1') ?>><?= tc_cms_content('about-us.f0077', 'v1') ?></h2>
                        <div class="ab-cta__body">
                            <p class="ab-cta__lede"<?= tc_cms_attrs('about-us.f0078', 'v1') ?>><?= tc_cms_content('about-us.f0078', 'v1') ?></p>
                            <p class="ab-cta__note"<?= tc_cms_attrs('about-us.f0079', 'v1') ?>><?= tc_cms_content('about-us.f0079', 'v1') ?></p>
                            <div class="ab-actions">
                                <a class="btn focus-ring" href="<?= tc_cms_attribute('about-us.f0080') ?>"<?= tc_cms_attrs('about-us.f0081', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0080']) ?>><?= tc_cms_content('about-us.f0081', 'v1') ?></a>
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('about-us.f0082') ?>"<?= tc_cms_attrs('about-us.f0083', 'v1') ?><?= tc_cms_bindings(['href' => 'about-us.f0082']) ?>><?= tc_cms_content('about-us.f0083', 'v1') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261211-carousel-smooth-loop-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261207-about-redesign-4" defer></script>

</body>

</html>
