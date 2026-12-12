<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('contacts'); ?>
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
    <title<?= tc_cms_attrs('contacts.f0001', 'v1') ?>><?= tc_cms_content('contacts.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('contacts.f0002') ?>" <?= tc_cms_bindings(['content' => 'contacts.f0002']) ?>/>
    <meta name="keywords"
        content="contact AI agency London, web development contact, app development UK, get a quote, London tech company" />

    <!-- Canonical / Hreflang - CORRECTED -->
    <link rel="canonical" href="https://terraconnect.co.uk/contacts/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/contacts/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/contacts/" />

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/contacts/" />
    <meta property="og:title" content="<?= tc_cms_attribute('contacts.f0003') ?>" <?= tc_cms_bindings(['content' => 'contacts.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('contacts.f0004') ?>" <?= tc_cms_bindings(['content' => 'contacts.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@terraconnect" />
    <meta name="twitter:creator" content="@terraconnect" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('contacts.f0005') ?>" <?= tc_cms_bindings(['content' => 'contacts.f0005']) ?>/>
    <meta name="twitter:description"
        content="<?= tc_cms_attribute('contacts.f0006') ?>" <?= tc_cms_bindings(['content' => 'contacts.f0006']) ?>/>

    <!-- App / Theme -->
    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <!-- Preload critical - CORRECTED PATH -->
    <link rel="preload" href="/styles/index.min.css?v=20261212-smooth-scroll-1" as="style" />

    <!-- Fonts / Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
media="print" onload="this.media='all'" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <!-- CSS -->
    <link rel="stylesheet" href="/styles/index.min.css?v=20261212-smooth-scroll-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261212-smooth-scroll-1" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/contacts.min.css?v=20261212-smooth-scroll-1" />

    <!-- Structured Data for Contact Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ContactPage",
            "name": "Contact Terra Connect",
            "description": "Get in touch with Terra Connect, a London studio building websites, apps, back-end systems and AI tools for UK businesses.",
            "url": "https://terraconnect.co.uk/contacts/",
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
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "Is the first call really free?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. The first call is 20 minutes on Zoom, Monday to Friday, and costs nothing. Pick a time with the Book a free call button at the top of this page."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you only work with businesses in London?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "No. We are based in London and work with businesses across the UK, by video call or in person in London."
                    }
                },
                {
                    "@type": "Question",
                    "name": "I only have an idea. Is it too early to get in touch?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "No. Plenty of projects start as a few sentences. We will help you work out what to build first and what can wait."
                    }
                },
                {
                    "@type": "Question",
                    "name": "How much does a project cost?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "It depends on what you need. A small website costs far less than a custom app with accounts and payments. Our guide to app costs in the UK gives realistic price ranges."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Do you offer IT support or help desk services?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "No. We build websites, apps, back-end systems and AI tools. We do not provide office IT support such as device repairs or Microsoft 365 admin."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can I call on a Saturday?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes, the phone line is open on Saturday from 10:00 to 16:00. Video calls and meetings are Monday to Friday only."
                    }
                }
            ]
        }
    </script>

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

</head>

<body>
    <!-- Skip link -->
    <a class="skip-link" href="<?= tc_cms_attribute('contacts.f0007') ?>"<?= tc_cms_attrs('contacts.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'contacts.f0007']) ?>><?= tc_cms_content('contacts.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <!-- Hero -->
            <section class="hero" aria-labelledby="hero-heading">
                <div class="hero-text">
                    <h1 id="hero-heading" class="hero-h1"<?= tc_cms_attrs('contacts.f0009', 'v1') ?>><?= tc_cms_content('contacts.f0009', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('contacts.f0010', 'v1') ?>><?= tc_cms_content('contacts.f0010', 'v1') ?></p>
                </div>

                <div class="hero-cta">
                    <a class="btn focus-ring" href="<?= tc_cms_attribute('contacts.f0011') ?>"<?= tc_cms_attrs('contacts.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'contacts.f0011']) ?>><?= tc_cms_content('contacts.f0012', 'v1') ?></a>
                    <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('contacts.f0013') ?>"<?= tc_cms_attrs('contacts.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'contacts.f0013']) ?>><?= tc_cms_content('contacts.f0014', 'v1') ?></a>
                    <?= tc_booking_button('btn secondary', 'Book a free call') ?>
                </div>
            </section>

            <div id="contact-details" class="contact-container">
                <!-- Contact Information -->
                <section class="contact-section">
                    <div class="contact-info-grid">
                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0015', 'v1') ?>><?= tc_cms_content('contacts.f0015', 'v1') ?></h3>
                            <div class="contact-details">
                                <p<?= tc_cms_attrs('contacts.f0016', 'v1') ?>><?= tc_cms_content('contacts.f0016', 'v1') ?></p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-envelope" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0017', 'v1') ?>><?= tc_cms_content('contacts.f0017', 'v1') ?></h3>
                            <div class="contact-details">
                                <p<?= tc_cms_attrs('contacts.f0018', 'v1') ?>><?= tc_cms_content('contacts.f0018', 'v1') ?></p>
                                <p<?= tc_cms_attrs('contacts.f0019', 'v1') ?>><?= tc_cms_content('contacts.f0019', 'v1') ?></p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-phone" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0020', 'v1') ?>><?= tc_cms_content('contacts.f0020', 'v1') ?></h3>
                            <div class="contact-details">
                                <p><a href="<?= tc_cms_attribute('contacts.f0021') ?>"<?= tc_cms_bindings(['href' => 'contacts.f0021']) ?>>+44 7537 988 738</a></p>
                                <p<?= tc_cms_attrs('contacts.f0022', 'v1') ?>><?= tc_cms_content('contacts.f0022', 'v1') ?></p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <div class="contact-icon">
                                <i class="fas fa-clock" aria-hidden="true"></i>
                            </div>
                            <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0023', 'v1') ?>><?= tc_cms_content('contacts.f0023', 'v1') ?></h3>
                            <div class="contact-details">
                                <p<?= tc_cms_attrs('contacts.f0024', 'v1') ?>><?= tc_cms_content('contacts.f0024', 'v1') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links">
                        <a href="<?= tc_cms_attribute('contacts.f0025') ?>" class="social-link"
                            aria-label="Follow us on Facebook" target="_blank" rel="noopener"<?= tc_cms_bindings(['href' => 'contacts.f0025']) ?>>
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="<?= tc_cms_attribute('contacts.f0026') ?>" class="social-link"
                            aria-label="Connect with us on LinkedIn" target="_blank" rel="noopener"<?= tc_cms_bindings(['href' => 'contacts.f0026']) ?>>
                            <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                        </a>
                        <a href="<?= tc_cms_attribute('contacts.f0027') ?>" class="social-link" aria-label="Follow us on Twitter"
                            target="_blank" rel="noopener"<?= tc_cms_bindings(['href' => 'contacts.f0027']) ?>>
                            <i class="fab fa-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="<?= tc_cms_attribute('contacts.f0028') ?>" class="social-link" aria-label="Send us an email"<?= tc_cms_bindings(['href' => 'contacts.f0028']) ?>>
                            <i class="fas fa-envelope" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>

                <!-- What happens next -->
                <section class="contact-section" aria-labelledby="next-steps-title">
                    <div class="form-section">
                        <h2 id="next-steps-title" class="section-title"<?= tc_cms_attrs('contacts.f0066', 'v1') ?>><?= tc_cms_content('contacts.f0066', 'v1') ?></h2>
                        <p class="contact-lead"<?= tc_cms_attrs('contacts.f0067', 'v1') ?>><?= tc_cms_content('contacts.f0067', 'v1') ?></p>
                        <ol class="contact-steps">
                            <li class="contact-card">
                                <span class="contact-step-no" aria-hidden="true">01</span>
                                <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0068', 'v1') ?>><?= tc_cms_content('contacts.f0068', 'v1') ?></h3>
                                <p class="contact-details"<?= tc_cms_attrs('contacts.f0069', 'v1') ?>><?= tc_cms_content('contacts.f0069', 'v1') ?></p>
                            </li>
                            <li class="contact-card">
                                <span class="contact-step-no" aria-hidden="true">02</span>
                                <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0070', 'v1') ?>><?= tc_cms_content('contacts.f0070', 'v1') ?></h3>
                                <p class="contact-details"<?= tc_cms_attrs('contacts.f0071', 'v1') ?>><?= tc_cms_content('contacts.f0071', 'v1') ?></p>
                            </li>
                            <li class="contact-card">
                                <span class="contact-step-no" aria-hidden="true">03</span>
                                <h3 class="contact-title"<?= tc_cms_attrs('contacts.f0072', 'v1') ?>><?= tc_cms_content('contacts.f0072', 'v1') ?></h3>
                                <p class="contact-details"<?= tc_cms_attrs('contacts.f0073', 'v1') ?>><?= tc_cms_content('contacts.f0073', 'v1') ?></p>
                            </li>
                        </ol>
                    </div>
                </section>
                <!-- Contact Form -->
                <section id="form" class="contact-section">
                    <div class="form-section">
                        <h2 id="contact-form-title" class="section-title"<?= tc_cms_attrs('contacts.f0029', 'v1') ?>><?= tc_cms_content('contacts.f0029', 'v1') ?></h2>
                        <p class="contact-lead"<?= tc_cms_attrs('contacts.f0074', 'v1') ?>><?= tc_cms_content('contacts.f0074', 'v1') ?></p>
                        <form id="contact-form" class="contact-form" action="#" method="POST"
                            aria-labelledby="contact-form-title" data-emailjs-service="service_pkq52m8"
                            data-emailjs-template="template_dlwb3sa" data-emailjs-public-key="2eh_xiMVFCJY4U9yP"
                            data-success-message="Message sent. We will get back to you soon.">
                            <input type="hidden" name="formType" value="Contact message">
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
                                    <label for="firstName"<?= tc_cms_attrs('contacts.f0030', 'v1') ?>><?= tc_cms_content('contacts.f0030', 'v1') ?></label>
                                    <input type="text" id="firstName" name="firstName" required aria-required="true">
                                </div>
                                <div class="form-group">
                                    <label for="lastName"<?= tc_cms_attrs('contacts.f0031', 'v1') ?>><?= tc_cms_content('contacts.f0031', 'v1') ?></label>
                                    <input type="text" id="lastName" name="lastName" required aria-required="true">
                                </div>
                            </div>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="email"<?= tc_cms_attrs('contacts.f0032', 'v1') ?>><?= tc_cms_content('contacts.f0032', 'v1') ?></label>
                                    <input type="email" id="email" name="email" required aria-required="true">
                                </div>
                                <div class="form-group">
                                    <label for="phone"<?= tc_cms_attrs('contacts.f0033', 'v1') ?>><?= tc_cms_content('contacts.f0033', 'v1') ?></label>
                                    <input type="tel" id="phone" name="phone">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="company"<?= tc_cms_attrs('contacts.f0034', 'v1') ?>><?= tc_cms_content('contacts.f0034', 'v1') ?></label>
                                <input type="text" id="company" name="company">
                            </div>

                            <div class="form-group">
                                <label for="service"<?= tc_cms_attrs('contacts.f0035', 'v1') ?>><?= tc_cms_content('contacts.f0035', 'v1') ?></label>
                                <select id="service" name="service">
                                    <option value=""<?= tc_cms_attrs('contacts.f0036', 'v1') ?>><?= tc_cms_content('contacts.f0036', 'v1') ?></option>
                                    <option value="ai-chatbots"<?= tc_cms_attrs('contacts.f0037', 'v1') ?>><?= tc_cms_content('contacts.f0037', 'v1') ?></option>
                                    <option value="web-development"<?= tc_cms_attrs('contacts.f0038', 'v1') ?>><?= tc_cms_content('contacts.f0038', 'v1') ?></option>
                                    <option value="app-development"<?= tc_cms_attrs('contacts.f0039', 'v1') ?>><?= tc_cms_content('contacts.f0039', 'v1') ?></option>
                                    <option value="backend-systems"<?= tc_cms_attrs('contacts.f0040', 'v1') ?>><?= tc_cms_content('contacts.f0040', 'v1') ?></option>
                                    <option value="ai-integration"<?= tc_cms_attrs('contacts.f0041', 'v1') ?>><?= tc_cms_content('contacts.f0041', 'v1') ?></option>
                                    <option value="consultation"<?= tc_cms_attrs('contacts.f0042', 'v1') ?>><?= tc_cms_content('contacts.f0042', 'v1') ?></option>
                                    <option value="other"<?= tc_cms_attrs('contacts.f0043', 'v1') ?>><?= tc_cms_content('contacts.f0043', 'v1') ?></option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="budget"<?= tc_cms_attrs('contacts.f0044', 'v1') ?>><?= tc_cms_content('contacts.f0044', 'v1') ?></label>
                                <select id="budget" name="budget">
                                    <option value=""<?= tc_cms_attrs('contacts.f0045', 'v1') ?>><?= tc_cms_content('contacts.f0045', 'v1') ?></option>
                                    <option value="under-5k"<?= tc_cms_attrs('contacts.f0046', 'v1') ?>><?= tc_cms_content('contacts.f0046', 'v1') ?></option>
                                    <option value="5k-15k">£5,000 - £15,000</option>
                                    <option value="15k-30k">£15,000 - £30,000</option>
                                    <option value="30k-50k">£30,000 - £50,000</option>
                                    <option value="over-50k"<?= tc_cms_attrs('contacts.f0047', 'v1') ?>><?= tc_cms_content('contacts.f0047', 'v1') ?></option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="timeline"<?= tc_cms_attrs('contacts.f0048', 'v1') ?>><?= tc_cms_content('contacts.f0048', 'v1') ?></label>
                                <select id="timeline" name="timeline">
                                    <option value=""<?= tc_cms_attrs('contacts.f0049', 'v1') ?>><?= tc_cms_content('contacts.f0049', 'v1') ?></option>
                                    <option value="asap"<?= tc_cms_attrs('contacts.f0050', 'v1') ?>><?= tc_cms_content('contacts.f0050', 'v1') ?></option>
                                    <option value="1-month"<?= tc_cms_attrs('contacts.f0051', 'v1') ?>><?= tc_cms_content('contacts.f0051', 'v1') ?></option>
                                    <option value="2-3-months"<?= tc_cms_attrs('contacts.f0052', 'v1') ?>><?= tc_cms_content('contacts.f0052', 'v1') ?></option>
                                    <option value="3-6-months"<?= tc_cms_attrs('contacts.f0053', 'v1') ?>><?= tc_cms_content('contacts.f0053', 'v1') ?></option>
                                    <option value="6-months-plus"<?= tc_cms_attrs('contacts.f0054', 'v1') ?>><?= tc_cms_content('contacts.f0054', 'v1') ?></option>
                                    <option value="flexible"<?= tc_cms_attrs('contacts.f0055', 'v1') ?>><?= tc_cms_content('contacts.f0055', 'v1') ?></option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message"<?= tc_cms_attrs('contacts.f0056', 'v1') ?>><?= tc_cms_content('contacts.f0056', 'v1') ?></label>
                                <textarea id="message" name="message" required aria-required="true"
                                    placeholder="What do you want to build, who is it for, and when do you need it?"></textarea>
                            </div>

                            <div class="form-submit">
                                <button type="submit" class="btn focus-ring"<?= tc_cms_attrs('contacts.f0057', 'v1') ?>><?= tc_cms_content('contacts.f0057', 'v1') ?></button>
                            </div>
                            <p class="form-status" role="status" aria-live="polite"></p>
                        </form>
                    </div>
                </section>

                <!-- Contact FAQ -->
                <section class="contact-section" aria-labelledby="contact-faq-title">
                    <div class="form-section">
                        <h2 id="contact-faq-title" class="section-title"<?= tc_cms_attrs('contacts.f0075', 'v1') ?>><?= tc_cms_content('contacts.f0075', 'v1') ?></h2>
                        <div class="contact-faq">
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0076', 'v1') ?>><?= tc_cms_content('contacts.f0076', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0077', 'v1') ?>><?= tc_cms_content('contacts.f0077', 'v1') ?></p>
                            </details>
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0078', 'v1') ?>><?= tc_cms_content('contacts.f0078', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0079', 'v1') ?>><?= tc_cms_content('contacts.f0079', 'v1') ?></p>
                            </details>
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0080', 'v1') ?>><?= tc_cms_content('contacts.f0080', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0081', 'v1') ?>><?= tc_cms_content('contacts.f0081', 'v1') ?></p>
                            </details>
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0082', 'v1') ?>><?= tc_cms_content('contacts.f0082', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0083', 'v1') ?>><?= tc_cms_content('contacts.f0083', 'v1') ?></p>
                            </details>
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0084', 'v1') ?>><?= tc_cms_content('contacts.f0084', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0085', 'v1') ?>><?= tc_cms_content('contacts.f0085', 'v1') ?></p>
                            </details>
                            <details>
                                <summary<?= tc_cms_attrs('contacts.f0086', 'v1') ?>><?= tc_cms_content('contacts.f0086', 'v1') ?></summary>
                                <p<?= tc_cms_attrs('contacts.f0087', 'v1') ?>><?= tc_cms_content('contacts.f0087', 'v1') ?></p>
                            </details>
                        </div>
                    </div>
                </section>
                <!-- Google Maps -->
                <section class="contact-section">
                    <div class="map-section">
                        <div class="map-container">
                            <iframe
                                src="https://www.google.com/maps?q=London,+United+Kingdom&amp;output=embed"
                                width="600" height="400" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Map of London, where Terra Connect is based" class="inline-style-1">
                            </iframe>
                        </div>
                    </div>
                </section>

                <!-- Why Choose Us CTA -->
                <section class="contact-section">
                    <div class="form-section inline-style-2">
                        <h2 class="section-title"<?= tc_cms_attrs('contacts.f0058', 'v1') ?>><?= tc_cms_content('contacts.f0058', 'v1') ?></h2>
                        <div
                            class="inline-style-3">
                            <p class="inline-style-4"<?= tc_cms_attrs('contacts.f0059', 'v1') ?>><?= tc_cms_content('contacts.f0059', 'v1') ?></p>

                            <p class="inline-style-4"<?= tc_cms_attrs('contacts.f0060', 'v1') ?>><?= tc_cms_content('contacts.f0060', 'v1') ?></p>

                            <p<?= tc_cms_attrs('contacts.f0061', 'v1') ?>><?= tc_cms_content('contacts.f0061', 'v1') ?></p>
                        </div>

                        <div class="inline-style-5">
                            <a class="btn focus-ring" href="<?= tc_cms_attribute('contacts.f0062') ?>"<?= tc_cms_attrs('contacts.f0063', 'v1') ?><?= tc_cms_bindings(['href' => 'contacts.f0062']) ?>><?= tc_cms_content('contacts.f0063', 'v1') ?></a>
                            <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('contacts.f0064') ?>"<?= tc_cms_attrs('contacts.f0065', 'v1') ?><?= tc_cms_bindings(['href' => 'contacts.f0064']) ?>><?= tc_cms_content('contacts.f0065', 'v1') ?></a>
                        </div>
                    </div>
                </section>
            </div>
        </main>

        <!-- Footer -->
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script>
        /* Hero zoom on scroll, same curve as the homepage hero (scripts/home3d.js). */
        (function () {
            var hero = document.querySelector('.hero');
            if (!hero || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            var ticking = false;
            function update() {
                ticking = false;
                var t = Math.max(0, window.scrollY) / 420;
                var zoom = (0.16 + 0.237 * Math.exp(-t * t)) / 0.397;
                hero.style.setProperty('--ct-zoom', zoom.toFixed(4));
            }
            window.addEventListener('scroll', function () {
                if (!ticking) { ticking = true; requestAnimationFrame(update); }
            }, { passive: true });
            update();
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js" defer></script>
    <script src="/scripts/scripts.min.js?v=20261212-smooth-scroll-1" defer></script>

</body>

</html>
