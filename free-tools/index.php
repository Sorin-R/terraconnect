<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('free-tools'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />

    <title<?= tc_cms_attrs('free-tools.f0001', 'v1') ?>><?= tc_cms_content('free-tools.f0001', 'v1') ?></title>
    <meta name="description" content="<?= tc_cms_attribute('free-tools.f0002') ?>" <?= tc_cms_bindings(['content' => 'free-tools.f0002']) ?>/>
    <meta name="keywords" content="free AI chatbot for website, free live chat, self-hosted live chat, open source chat widget, AI customer support chat, Chatwoot alternative" />

    <link rel="canonical" href="https://terraconnect.co.uk/free-tools/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/free-tools/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/free-tools/" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/free-tools/" />
    <meta property="og:title" content="<?= tc_cms_attribute('free-tools.f0003') ?>" <?= tc_cms_bindings(['content' => 'free-tools.f0003']) ?>/>
    <meta property="og:description" content="<?= tc_cms_attribute('free-tools.f0004') ?>" <?= tc_cms_bindings(['content' => 'free-tools.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('free-tools.f0005') ?>" <?= tc_cms_bindings(['content' => 'free-tools.f0005']) ?>/>
    <meta name="twitter:description" content="<?= tc_cms_attribute('free-tools.f0006') ?>" <?= tc_cms_bindings(['content' => 'free-tools.f0006']) ?>/>

    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/service-page.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>

    <link rel="preload" href="/styles/index.min.css?v=20261210-free-tools-1" as="style" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>
<link rel="stylesheet" href="/styles/index.min.css?v=20261210-free-tools-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261210-free-tools-1" media="(max-width: 1024px)" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261210-free-tools-1" />
    <link rel="stylesheet" href="/styles/pages/free-tools.min.css?v=20261210-free-tools-1" />

    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://www.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com https://cdn.jsdelivr.net 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://www.google-analytics.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com https://api.emailjs.com;
        frame-src https://www.google.com;
        " />

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://terraconnect.co.uk/"},
                    {"@type": "ListItem", "position": 2, "name": "Free tools", "item": "https://terraconnect.co.uk/free-tools/"}
                ]
            },
            {
                "@type": "SoftwareApplication",
                "name": "Terraconnect Chat",
                "applicationCategory": "BusinessApplication",
                "applicationSubCategory": "Live chat and AI customer support",
                "operatingSystem": "Linux server (Ubuntu 22.04 or 24.04, Debian 12)",
                "description": "Free, self-hosted live chat for websites with an AI assistant that answers from your own knowledge base and hands over to a person when needed.",
                "url": "https://terraconnect.co.uk/free-tools/",
                "offers": {"@type": "Offer", "price": "0", "priceCurrency": "GBP"},
                "publisher": {"@id": "https://terraconnect.co.uk/#organization"}
            }
        ]
    }
    </script></head>

<body>
    <a class="skip-link" href="<?= tc_cms_attribute('free-tools.f0007') ?>"<?= tc_cms_attrs('free-tools.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'free-tools.f0007']) ?>><?= tc_cms_content('free-tools.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv ft">
            <section class="hero" aria-labelledby="ft-heading">
                <div class="hero-text">
                    <p class="pp-kicker"><span<?= tc_cms_attrs('free-tools.f0009', 'v1') ?>><?= tc_cms_content('free-tools.f0009', 'v1') ?></span></p>
                    <h1 id="ft-heading" class="hero-h1"<?= tc_cms_attrs('free-tools.f0010', 'v1') ?>><?= tc_cms_content('free-tools.f0010', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('free-tools.f0011', 'v1') ?>><?= tc_cms_content('free-tools.f0011', 'v1') ?></p>
                    <p class="sv-updated"<?= tc_cms_attrs('free-tools.f0012', 'v1') ?>><?= tc_cms_content('free-tools.f0012', 'v1') ?></p>
                </div>
                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('free-tools.f0013') ?>"<?= tc_cms_attrs('free-tools.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'free-tools.f0013']) ?>><?= tc_cms_content('free-tools.f0014', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('free-tools.f0015') ?>"<?= tc_cms_attrs('free-tools.f0016', 'v1') ?><?= tc_cms_bindings(['href' => 'free-tools.f0015']) ?>><?= tc_cms_content('free-tools.f0016', 'v1') ?></a>
                </div>
                <?php if (is_file($_SERVER['DOCUMENT_ROOT'] . '/images/img-webp/services/free-tools-hero.webp')): ?>
                <figure class="pp-art">
                    <?php tc_sv_image('free-tools-hero', 'Terraconnect Chat on a website and in the team inbox', 1200, 800, '(max-width: 1024px) 92vw, 560px', true); ?>
                </figure>
                <?php endif; ?>
            </section>

            <div class="content-container">
                <section class="content-section sv-facts-section" aria-label="Key facts">
                    <ul class="sv-facts">
                        <li><strong>£0</strong> <span<?= tc_cms_attrs('free-tools.f0017', 'v1') ?>><?= tc_cms_content('free-tools.f0017', 'v1') ?></span></li>
                        <li><strong<?= tc_cms_attrs('free-tools.f0018', 'v1') ?>><?= tc_cms_content('free-tools.f0018', 'v1') ?></strong> <span<?= tc_cms_attrs('free-tools.f0019', 'v1') ?>><?= tc_cms_content('free-tools.f0019', 'v1') ?></span></li>
                        <li><strong<?= tc_cms_attrs('free-tools.f0020', 'v1') ?>><?= tc_cms_content('free-tools.f0020', 'v1') ?></strong> <span<?= tc_cms_attrs('free-tools.f0021', 'v1') ?>><?= tc_cms_content('free-tools.f0021', 'v1') ?></span></li>
                        <li><strong<?= tc_cms_attrs('free-tools.f0022', 'v1') ?>><?= tc_cms_content('free-tools.f0022', 'v1') ?></strong> <span<?= tc_cms_attrs('free-tools.f0023', 'v1') ?>><?= tc_cms_content('free-tools.f0023', 'v1') ?></span></li>
                    </ul>
                </section>

                <section class="content-section" id="terraconnect-chat">
                    <p class="ft-label"<?= tc_cms_attrs('free-tools.f0024', 'v1') ?>><?= tc_cms_content('free-tools.f0024', 'v1') ?></p>
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0025', 'v1') ?>><?= tc_cms_content('free-tools.f0025', 'v1') ?></h2>
                    <div class="sv-answer">
                        <p<?= tc_cms_attrs('free-tools.f0026', 'v1') ?>><?= tc_cms_content('free-tools.f0026', 'v1') ?></p>
                    </div>
                    <p<?= tc_cms_attrs('free-tools.f0027', 'v1') ?>><?= tc_cms_content('free-tools.f0027', 'v1') ?></p>
                    <p<?= tc_cms_attrs('free-tools.f0028', 'v1') ?>><?= tc_cms_content('free-tools.f0028', 'v1') ?></p>
                </section>

                <section class="content-section" id="chat-features">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0029', 'v1') ?>><?= tc_cms_content('free-tools.f0029', 'v1') ?></h2>
                    <div class="sv-cards sv-cards-3">
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0030', 'v1') ?>><?= tc_cms_content('free-tools.f0030', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0031', 'v1') ?>><?= tc_cms_content('free-tools.f0031', 'v1') ?></p>
                        </div>
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0032', 'v1') ?>><?= tc_cms_content('free-tools.f0032', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0033', 'v1') ?>><?= tc_cms_content('free-tools.f0033', 'v1') ?></p>
                        </div>
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0034', 'v1') ?>><?= tc_cms_content('free-tools.f0034', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0035', 'v1') ?>><?= tc_cms_content('free-tools.f0035', 'v1') ?></p>
                        </div>
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0036', 'v1') ?>><?= tc_cms_content('free-tools.f0036', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0037', 'v1') ?>><?= tc_cms_content('free-tools.f0037', 'v1') ?></p>
                        </div>
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0038', 'v1') ?>><?= tc_cms_content('free-tools.f0038', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0039', 'v1') ?>><?= tc_cms_content('free-tools.f0039', 'v1') ?></p>
                        </div>
                        <div class="sv-card">
                            <h3<?= tc_cms_attrs('free-tools.f0040', 'v1') ?>><?= tc_cms_content('free-tools.f0040', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('free-tools.f0041', 'v1') ?>><?= tc_cms_content('free-tools.f0041', 'v1') ?></p>
                        </div>
                    </div>
                    <p<?= tc_cms_attrs('free-tools.f0042', 'v1') ?>><?= tc_cms_content('free-tools.f0042', 'v1') ?></p>
                </section>

                <section class="content-section" id="compare">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0043', 'v1') ?>><?= tc_cms_content('free-tools.f0043', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('free-tools.f0044', 'v1') ?>><?= tc_cms_content('free-tools.f0044', 'v1') ?></p>
                    <div class="comparison-table">
                        <table>
                            <thead><tr><th scope="col"></th><th scope="col"<?= tc_cms_attrs('free-tools.f0045', 'v1') ?>><?= tc_cms_content('free-tools.f0045', 'v1') ?></th><th scope="col"<?= tc_cms_attrs('free-tools.f0046', 'v1') ?>><?= tc_cms_content('free-tools.f0046', 'v1') ?></th></tr></thead>
                            <tbody>
                                <tr><th scope="row"<?= tc_cms_attrs('free-tools.f0047', 'v1') ?>><?= tc_cms_content('free-tools.f0047', 'v1') ?></th><td<?= tc_cms_attrs('free-tools.f0048', 'v1') ?>><?= tc_cms_content('free-tools.f0048', 'v1') ?></td><td<?= tc_cms_attrs('free-tools.f0049', 'v1') ?>><?= tc_cms_content('free-tools.f0049', 'v1') ?></td></tr>
                                <tr><th scope="row"<?= tc_cms_attrs('free-tools.f0050', 'v1') ?>><?= tc_cms_content('free-tools.f0050', 'v1') ?></th><td<?= tc_cms_attrs('free-tools.f0051', 'v1') ?>><?= tc_cms_content('free-tools.f0051', 'v1') ?></td><td<?= tc_cms_attrs('free-tools.f0052', 'v1') ?>><?= tc_cms_content('free-tools.f0052', 'v1') ?></td></tr>
                                <tr><th scope="row"<?= tc_cms_attrs('free-tools.f0053', 'v1') ?>><?= tc_cms_content('free-tools.f0053', 'v1') ?></th><td<?= tc_cms_attrs('free-tools.f0054', 'v1') ?>><?= tc_cms_content('free-tools.f0054', 'v1') ?></td><td<?= tc_cms_attrs('free-tools.f0055', 'v1') ?>><?= tc_cms_content('free-tools.f0055', 'v1') ?></td></tr>
                                <tr><th scope="row"<?= tc_cms_attrs('free-tools.f0056', 'v1') ?>><?= tc_cms_content('free-tools.f0056', 'v1') ?></th><td<?= tc_cms_attrs('free-tools.f0057', 'v1') ?>><?= tc_cms_content('free-tools.f0057', 'v1') ?></td><td<?= tc_cms_attrs('free-tools.f0058', 'v1') ?>><?= tc_cms_content('free-tools.f0058', 'v1') ?></td></tr>
                                <tr><th scope="row"<?= tc_cms_attrs('free-tools.f0059', 'v1') ?>><?= tc_cms_content('free-tools.f0059', 'v1') ?></th><td<?= tc_cms_attrs('free-tools.f0060', 'v1') ?>><?= tc_cms_content('free-tools.f0060', 'v1') ?></td><td<?= tc_cms_attrs('free-tools.f0061', 'v1') ?>><?= tc_cms_content('free-tools.f0061', 'v1') ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p<?= tc_cms_attrs('free-tools.f0062', 'v1') ?>><?= tc_cms_content('free-tools.f0062', 'v1') ?></p>
                </section>

                <section class="content-section" id="what-you-need">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0063', 'v1') ?>><?= tc_cms_content('free-tools.f0063', 'v1') ?></h2>
                    <ul class="ft-list">
                        <li<?= tc_cms_attrs('free-tools.f0064', 'v1') ?>><?= tc_cms_content('free-tools.f0064', 'v1') ?></li>
                        <li<?= tc_cms_attrs('free-tools.f0065', 'v1') ?>><?= tc_cms_content('free-tools.f0065', 'v1') ?></li>
                        <li<?= tc_cms_attrs('free-tools.f0066', 'v1') ?>><?= tc_cms_content('free-tools.f0066', 'v1') ?></li>
                        <li<?= tc_cms_attrs('free-tools.f0067', 'v1') ?>><?= tc_cms_content('free-tools.f0067', 'v1') ?></li>
                    </ul>
                    <p<?= tc_cms_attrs('free-tools.f0068', 'v1') ?>><?= tc_cms_content('free-tools.f0068', 'v1') ?></p>
                </section>

                <section class="content-section" id="faq">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0069', 'v1') ?>><?= tc_cms_content('free-tools.f0069', 'v1') ?></h2>
                    <?php tc_sv_faq_start(); ?>
                    <div class="sv-faq">
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0070', 'v1') ?>><?= tc_cms_content('free-tools.f0070', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0071', 'v1') ?>><?= tc_cms_content('free-tools.f0071', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0072', 'v1') ?>><?= tc_cms_content('free-tools.f0072', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0073', 'v1') ?>><?= tc_cms_content('free-tools.f0073', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0074', 'v1') ?>><?= tc_cms_content('free-tools.f0074', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0075', 'v1') ?>><?= tc_cms_content('free-tools.f0075', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0076', 'v1') ?>><?= tc_cms_content('free-tools.f0076', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0077', 'v1') ?>><?= tc_cms_content('free-tools.f0077', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0078', 'v1') ?>><?= tc_cms_content('free-tools.f0078', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0079', 'v1') ?>><?= tc_cms_content('free-tools.f0079', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0080', 'v1') ?>><?= tc_cms_content('free-tools.f0080', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0081', 'v1') ?>><?= tc_cms_content('free-tools.f0081', 'v1') ?></p></div>
                        </details>
                        <details>
                            <summary<?= tc_cms_attrs('free-tools.f0082', 'v1') ?>><?= tc_cms_content('free-tools.f0082', 'v1') ?></summary>
                            <div><p<?= tc_cms_attrs('free-tools.f0083', 'v1') ?>><?= tc_cms_content('free-tools.f0083', 'v1') ?></p></div>
                        </details>
                    </div>
                    <?php tc_sv_faq_end(); ?>
                </section>

                <section class="content-section ft-get" id="get-chat" aria-labelledby="get-chat-title">
                    <h2 class="section-title" id="get-chat-title"<?= tc_cms_attrs('free-tools.f0084', 'v1') ?>><?= tc_cms_content('free-tools.f0084', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('free-tools.f0085', 'v1') ?>><?= tc_cms_content('free-tools.f0085', 'v1') ?></p>
                    <form id="free-chat-form" class="contact-form" action="#" method="POST" aria-labelledby="get-chat-title"
                        data-emailjs-service="service_pkq52m8" data-emailjs-template="template_dlwb3sa"
                        data-emailjs-public-key="2eh_xiMVFCJY4U9yP"
                        data-success-message="Thanks! We'll email you Terraconnect Chat and the setup guide soon.">
                        <input type="hidden" name="formType" value="Free Terraconnect Chat request">
                        <input type="hidden" name="service" value="free-tool-terraconnect-chat">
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
                                <label for="firstName"<?= tc_cms_attrs('free-tools.f0086', 'v1') ?>><?= tc_cms_content('free-tools.f0086', 'v1') ?></label>
                                <input type="text" id="firstName" name="firstName" autocomplete="given-name" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="lastName"<?= tc_cms_attrs('free-tools.f0087', 'v1') ?>><?= tc_cms_content('free-tools.f0087', 'v1') ?></label>
                                <input type="text" id="lastName" name="lastName" autocomplete="family-name" required aria-required="true">
                            </div>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="email"<?= tc_cms_attrs('free-tools.f0088', 'v1') ?>><?= tc_cms_content('free-tools.f0088', 'v1') ?></label>
                                <input type="email" id="email" name="email" autocomplete="email" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="company"<?= tc_cms_attrs('free-tools.f0089', 'v1') ?>><?= tc_cms_content('free-tools.f0089', 'v1') ?></label>
                                <input type="text" id="company" name="company" placeholder="<?= tc_cms_attribute('free-tools.f0090') ?>"<?= tc_cms_bindings(['placeholder' => 'free-tools.f0090']) ?>>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="message"<?= tc_cms_attrs('free-tools.f0091', 'v1') ?>><?= tc_cms_content('free-tools.f0091', 'v1') ?></label>
                            <textarea id="message" name="message" placeholder="For example: how many websites, or whether you already have a server"></textarea>
                        </div>
                        <div class="form-submit">
                            <button type="submit" class="btn focus-ring"<?= tc_cms_attrs('free-tools.f0092', 'v1') ?>><?= tc_cms_content('free-tools.f0092', 'v1') ?></button>
                        </div>
                        <p class="form-status" role="status" aria-live="polite"></p>
                        <p class="ft-privacy"<?= tc_cms_attrs('free-tools.f0093', 'v1') ?>><?= tc_cms_content('free-tools.f0093', 'v1') ?></p>
                    </form>
                </section>

                <section class="content-section" id="more-tools">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0094', 'v1') ?>><?= tc_cms_content('free-tools.f0094', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('free-tools.f0095', 'v1') ?>><?= tc_cms_content('free-tools.f0095', 'v1') ?></p>
                </section>

                <section class="content-section cta-section">
                    <h2 class="section-title"<?= tc_cms_attrs('free-tools.f0096', 'v1') ?>><?= tc_cms_content('free-tools.f0096', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('free-tools.f0097', 'v1') ?>><?= tc_cms_content('free-tools.f0097', 'v1') ?></p>
                    <div class="hero-cta">
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('free-tools.f0098') ?>"<?= tc_cms_attrs('free-tools.f0099', 'v1') ?><?= tc_cms_bindings(['href' => 'free-tools.f0098']) ?>><?= tc_cms_content('free-tools.f0099', 'v1') ?></a>
                        <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('free-tools.f0100') ?>"<?= tc_cms_attrs('free-tools.f0101', 'v1') ?><?= tc_cms_bindings(['href' => 'free-tools.f0100']) ?>><?= tc_cms_content('free-tools.f0101', 'v1') ?></a>
                        <?= tc_booking_button() ?>
                    </div>
                </section>
            </div>
        </main>

        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js" defer></script>
    <script src="/scripts/scripts.min.js?v=20261210-free-tools-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261207-services-redesign-1" defer></script>
</body>
</html>
