<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('get-a-quote'); ?>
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
    <title<?= tc_cms_attrs('get-a-quote.f0001', 'v1') ?>><?= tc_cms_content('get-a-quote.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('get-a-quote.f0002') ?>" <?= tc_cms_bindings(['content' => 'get-a-quote.f0002']) ?>/>
    <meta name="keywords"
        content="get a quote, AI development quote, web development pricing, app development cost, London AI agency quote, project estimation" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/get-a-quote/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/get-a-quote/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/get-a-quote/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/get-a-quote/" />
    <meta property="og:title" content="<?= tc_cms_attribute('get-a-quote.f0003') ?>" <?= tc_cms_bindings(['content' => 'get-a-quote.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('get-a-quote.f0004') ?>" <?= tc_cms_bindings(['content' => 'get-a-quote.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('get-a-quote.f0005') ?>" <?= tc_cms_bindings(['content' => 'get-a-quote.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('get-a-quote.f0006') ?>" <?= tc_cms_bindings(['content' => 'get-a-quote.f0006']) ?>/>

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

    <link rel="stylesheet" href="/styles/pages/get-a-quote.min.css?v=20261211-carousel-smooth-loop-1" />

    <!-- Structured Data for ContactPage -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ContactPage",
            "name": "Get a Quote",
            "description": "Get a free quote for AI development services from Terra Connect. Request pricing for web development, AI chatbots, app development, and automation solutions.",
            "url": "https://terraconnect.co.uk/get-a-quote/",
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
    <a class="skip-link" href="<?= tc_cms_attribute('get-a-quote.f0007') ?>"<?= tc_cms_attrs('get-a-quote.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'get-a-quote.f0007']) ?>><?= tc_cms_content('get-a-quote.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>
        <main id="main">
            <!-- Contact Form -->
            <section class="contact-section get-a-quote-contact-section">
                <div class="form-section">
                    <h1 id="contact-form-title" class="section-title"<?= tc_cms_attrs('get-a-quote.f0009', 'v1') ?>><?= tc_cms_content('get-a-quote.f0009', 'v1') ?></h1>
                    <p class="quote-intro"<?= tc_cms_attrs('get-a-quote.f0038', 'v1') ?>><?= tc_cms_content('get-a-quote.f0038', 'v1') ?></p>
                    <ul class="quote-points">
                        <li<?= tc_cms_attrs('get-a-quote.f0039', 'v1') ?>><?= tc_cms_content('get-a-quote.f0039', 'v1') ?></li>
                        <li<?= tc_cms_attrs('get-a-quote.f0040', 'v1') ?>><?= tc_cms_content('get-a-quote.f0040', 'v1') ?></li>
                        <li<?= tc_cms_attrs('get-a-quote.f0041', 'v1') ?>><?= tc_cms_content('get-a-quote.f0041', 'v1') ?></li>
                        <li<?= tc_cms_attrs('get-a-quote.f0042', 'v1') ?>><?= tc_cms_content('get-a-quote.f0042', 'v1') ?></li>
                    </ul>
                    <p class="quote-book">Prefer to talk it through first? <?= tc_booking_button('quote-book-link') ?></p>
                    <form id="quote-form" class="contact-form" action="#" method="POST" aria-labelledby="contact-form-title"
                        data-emailjs-service="service_pkq52m8" data-emailjs-template="template_dlwb3sa"
                        data-emailjs-public-key="2eh_xiMVFCJY4U9yP"
                        data-success-message="Quote request sent. We will get back to you soon.">
                        <input type="hidden" name="formType" value="Quote request">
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
                                <label for="firstName"<?= tc_cms_attrs('get-a-quote.f0010', 'v1') ?>><?= tc_cms_content('get-a-quote.f0010', 'v1') ?></label>
                                <input type="text" id="firstName" name="firstName" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="lastName"<?= tc_cms_attrs('get-a-quote.f0011', 'v1') ?>><?= tc_cms_content('get-a-quote.f0011', 'v1') ?></label>
                                <input type="text" id="lastName" name="lastName" required aria-required="true">
                            </div>
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="email"<?= tc_cms_attrs('get-a-quote.f0012', 'v1') ?>><?= tc_cms_content('get-a-quote.f0012', 'v1') ?></label>
                                <input type="email" id="email" name="email" required aria-required="true">
                            </div>
                            <div class="form-group">
                                <label for="phone"<?= tc_cms_attrs('get-a-quote.f0013', 'v1') ?>><?= tc_cms_content('get-a-quote.f0013', 'v1') ?></label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company"<?= tc_cms_attrs('get-a-quote.f0014', 'v1') ?>><?= tc_cms_content('get-a-quote.f0014', 'v1') ?></label>
                            <input type="text" id="company" name="company">
                        </div>

                        <div class="form-group">
                            <label for="service"<?= tc_cms_attrs('get-a-quote.f0015', 'v1') ?>><?= tc_cms_content('get-a-quote.f0015', 'v1') ?></label>
                            <select id="service" name="service">
                                <option value=""<?= tc_cms_attrs('get-a-quote.f0016', 'v1') ?>><?= tc_cms_content('get-a-quote.f0016', 'v1') ?></option>
                                <option value="ai-chatbots"<?= tc_cms_attrs('get-a-quote.f0017', 'v1') ?>><?= tc_cms_content('get-a-quote.f0017', 'v1') ?></option>
                                <option value="web-development"<?= tc_cms_attrs('get-a-quote.f0018', 'v1') ?>><?= tc_cms_content('get-a-quote.f0018', 'v1') ?></option>
                                <option value="app-development"<?= tc_cms_attrs('get-a-quote.f0019', 'v1') ?>><?= tc_cms_content('get-a-quote.f0019', 'v1') ?></option>
                                <option value="backend-systems"<?= tc_cms_attrs('get-a-quote.f0020', 'v1') ?>><?= tc_cms_content('get-a-quote.f0020', 'v1') ?></option>
                                <option value="ai-integration"<?= tc_cms_attrs('get-a-quote.f0021', 'v1') ?>><?= tc_cms_content('get-a-quote.f0021', 'v1') ?></option>
                                <option value="consultation"<?= tc_cms_attrs('get-a-quote.f0022', 'v1') ?>><?= tc_cms_content('get-a-quote.f0022', 'v1') ?></option>
                                <option value="other"<?= tc_cms_attrs('get-a-quote.f0023', 'v1') ?>><?= tc_cms_content('get-a-quote.f0023', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="budget"<?= tc_cms_attrs('get-a-quote.f0024', 'v1') ?>><?= tc_cms_content('get-a-quote.f0024', 'v1') ?></label>
                            <select id="budget" name="budget">
                                <option value=""<?= tc_cms_attrs('get-a-quote.f0025', 'v1') ?>><?= tc_cms_content('get-a-quote.f0025', 'v1') ?></option>
                                <option value="under-5k"<?= tc_cms_attrs('get-a-quote.f0026', 'v1') ?>><?= tc_cms_content('get-a-quote.f0026', 'v1') ?></option>
                                <option value="5k-15k">£5,000 - £15,000</option>
                                <option value="15k-40k">£15,000 - £40,000</option>
                                <option value="40k-100k">£40,000 - £100,000</option>
                                <option value="over-100k"<?= tc_cms_attrs('get-a-quote.f0043', 'v1') ?>><?= tc_cms_content('get-a-quote.f0043', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="timeline"<?= tc_cms_attrs('get-a-quote.f0028', 'v1') ?>><?= tc_cms_content('get-a-quote.f0028', 'v1') ?></label>
                            <select id="timeline" name="timeline">
                                <option value=""<?= tc_cms_attrs('get-a-quote.f0029', 'v1') ?>><?= tc_cms_content('get-a-quote.f0029', 'v1') ?></option>
                                <option value="asap"<?= tc_cms_attrs('get-a-quote.f0030', 'v1') ?>><?= tc_cms_content('get-a-quote.f0030', 'v1') ?></option>
                                <option value="1-month"<?= tc_cms_attrs('get-a-quote.f0031', 'v1') ?>><?= tc_cms_content('get-a-quote.f0031', 'v1') ?></option>
                                <option value="2-3-months"<?= tc_cms_attrs('get-a-quote.f0032', 'v1') ?>><?= tc_cms_content('get-a-quote.f0032', 'v1') ?></option>
                                <option value="3-6-months"<?= tc_cms_attrs('get-a-quote.f0033', 'v1') ?>><?= tc_cms_content('get-a-quote.f0033', 'v1') ?></option>
                                <option value="6-months-plus"<?= tc_cms_attrs('get-a-quote.f0034', 'v1') ?>><?= tc_cms_content('get-a-quote.f0034', 'v1') ?></option>
                                <option value="flexible"<?= tc_cms_attrs('get-a-quote.f0035', 'v1') ?>><?= tc_cms_content('get-a-quote.f0035', 'v1') ?></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message"<?= tc_cms_attrs('get-a-quote.f0036', 'v1') ?>><?= tc_cms_content('get-a-quote.f0036', 'v1') ?></label>
                            <textarea id="message" name="message" required aria-required="true"
                                placeholder="Please describe your project requirements, goals, and any specific features you need..."></textarea>
                        </div>

                        <div class="form-submit">
                            <button type="submit" class="btn focus-ring"<?= tc_cms_attrs('get-a-quote.f0037', 'v1') ?>><?= tc_cms_content('get-a-quote.f0037', 'v1') ?></button>
                        </div>
                        <p class="form-status" role="status" aria-live="polite"></p>
                        <p class="quote-privacy"<?= tc_cms_attrs('get-a-quote.f0044', 'v1') ?>><?= tc_cms_content('get-a-quote.f0044', 'v1') ?></p>
                    </form>
                </div>
            </section>


            <section class="quote-next" aria-labelledby="quote-next-title">
                <h2 id="quote-next-title"<?= tc_cms_attrs('get-a-quote.f0045', 'v1') ?>><?= tc_cms_content('get-a-quote.f0045', 'v1') ?></h2>
                <ol class="quote-steps">
                    <li<?= tc_cms_attrs('get-a-quote.f0046', 'v1') ?>><?= tc_cms_content('get-a-quote.f0046', 'v1') ?></li>
                    <li<?= tc_cms_attrs('get-a-quote.f0047', 'v1') ?>><?= tc_cms_content('get-a-quote.f0047', 'v1') ?></li>
                    <li<?= tc_cms_attrs('get-a-quote.f0048', 'v1') ?>><?= tc_cms_content('get-a-quote.f0048', 'v1') ?></li>
                </ol>
                <p<?= tc_cms_attrs('get-a-quote.f0049', 'v1') ?>><?= tc_cms_content('get-a-quote.f0049', 'v1') ?></p>
            </section>

        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js" defer></script>
    <script src="/scripts/scripts.min.js?v=20261211-carousel-smooth-loop-1" defer></script>

</body>

</html>
