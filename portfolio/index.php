<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('portfolio'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <title<?= tc_cms_attrs('portfolio.f0001', 'v1') ?>><?= tc_cms_content('portfolio.f0001', 'v1') ?></title>
    <meta name="description"
        content="<?= tc_cms_attribute('portfolio.f0002') ?>" <?= tc_cms_bindings(['content' => 'portfolio.f0002']) ?>/>
    <meta name="keywords"
        content="Terra Connect portfolio, AI agency projects London, web development case studies, mobile app portfolio, backend development projects" />

    <link rel="canonical" href="https://terraconnect.co.uk/portfolio/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/portfolio/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/portfolio/" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/portfolio/" />
    <meta property="og:title" content="<?= tc_cms_attribute('portfolio.f0003') ?>" <?= tc_cms_bindings(['content' => 'portfolio.f0003']) ?>/>
    <meta property="og:description"
        content="<?= tc_cms_attribute('portfolio.f0004') ?>" <?= tc_cms_bindings(['content' => 'portfolio.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <?php tc_social_card(); ?>

    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>

    <link rel="preload" href="/styles/index.min.css?v=20261214-less-smog" as="style" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>

    <link rel="stylesheet" href="/styles/index.min.css?v=20261214-less-smog" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261214-less-smog" media="(max-width: 1024px)" />

    <link rel="stylesheet" href="/styles/pages/portfolio.min.css?v=20261214-less-smog" />

    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "Terra Connect Portfolio",
            "description": "Selected Terra Connect projects in AI, web development, backend engineering, and mobile applications.",
            "url": "https://terraconnect.co.uk/portfolio/",
            "publisher": {
                "@type": "Organization",
                "name": "Terra Connect Ltd",
                "url": "https://terraconnect.co.uk/"
            }
        }
    </script>

    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://*.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com;
        " />
    <meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin" />
    <style>
        .pf-enquiries { margin: clamp(44px,7vw,90px) 0; padding-top: 2.5rem; border-top: 1px solid var(--pf-rule) }
        .pf-enquiries > h2 { font-size: clamp(1.8rem,3.2vw,3rem); line-height: 1.15; letter-spacing: -.03em }
        .pf-enquiries > p { max-width: 76ch; margin: 1.4rem 0; line-height: 1.65; color: var(--tc-muted,#d9dcf0) }
        .pf-enquiries > p a { color: inherit; text-decoration: underline; text-underline-offset: .22em }
    </style>
</head>

<body>
    <a class="skip-link" href="<?= tc_cms_attribute('portfolio.f0007') ?>"<?= tc_cms_attrs('portfolio.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0007']) ?>><?= tc_cms_content('portfolio.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main">
            <section class="pf-hero" aria-labelledby="portfolio-heading">
                <div class="pf-wrap">
                    <p class="pf-eyebrow" aria-hidden="true"><span class="pf-eyebrow__dot"></span>Portfolio <span class="pf-eyebrow__sep">/</span> 06 projects</p>
                    <div class="pf-hero__grid">
                        <h1 id="portfolio-heading" class="pf-hero__title"<?= tc_cms_attrs('portfolio.f0009', 'v1') ?>><?= tc_cms_content('portfolio.f0009', 'v1') ?></h1>
                        <div class="pf-hero__aside">
                            <p class="pf-hero__lede"<?= tc_cms_attrs('portfolio.f0010', 'v1') ?>><?= tc_cms_content('portfolio.f0010', 'v1') ?></p>
                            <div class="pf-actions">
                                <a class="btn focus-ring" href="<?= tc_cms_attribute('portfolio.f0011') ?>"<?= tc_cms_attrs('portfolio.f0012', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0011']) ?>><?= tc_cms_content('portfolio.f0012', 'v1') ?></a>
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0013') ?>"<?= tc_cms_attrs('portfolio.f0014', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0013']) ?>><?= tc_cms_content('portfolio.f0014', 'v1') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="portfolio-wrap" aria-label="Portfolio projects">
                <div class="portfolio-intro">
                    <span class="pf-num" aria-hidden="true">01&ndash;06</span>
                    <span class="pf-intro__text"<?= tc_cms_attrs('portfolio.f0015', 'v1') ?>><?= tc_cms_content('portfolio.f0015', 'v1') ?></span>
                </div>
                <div class="portfolio-grid">
                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">01</span>
                            <span class="pf-card__type">Personal site</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/sorin.terraconnect.png" alt="<?= tc_cms_attribute('portfolio.f0016') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0016']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0017', 'v1') ?>><?= tc_cms_content('portfolio.f0017', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0018', 'v1') ?>><?= tc_cms_content('portfolio.f0018', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0019', 'v1') ?>><?= tc_cms_content('portfolio.f0019', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0020', 'v1') ?>><?= tc_cms_content('portfolio.f0020', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0021', 'v1') ?>><?= tc_cms_content('portfolio.f0021', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn focus-ring" href="<?= tc_cms_attribute('portfolio.f0022') ?>" target="_blank" rel="noopener noreferrer"<?= tc_cms_attrs('portfolio.f0023', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0022']) ?>><?= tc_cms_content('portfolio.f0023', 'v1') ?></a>
                            </div>
                        </div>
                    </article>

                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">02</span>
                            <span class="pf-card__type">WooCommerce demo</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/buy-zone.png" alt="<?= tc_cms_attribute('portfolio.f0024') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0024']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0025', 'v1') ?>><?= tc_cms_content('portfolio.f0025', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0026', 'v1') ?>><?= tc_cms_content('portfolio.f0026', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0027', 'v1') ?>><?= tc_cms_content('portfolio.f0027', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0028', 'v1') ?>><?= tc_cms_content('portfolio.f0028', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0029', 'v1') ?>><?= tc_cms_content('portfolio.f0029', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn focus-ring" href="<?= tc_cms_attribute('portfolio.f0030') ?>" target="_blank" rel="noopener noreferrer"<?= tc_cms_attrs('portfolio.f0031', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0030']) ?>><?= tc_cms_content('portfolio.f0031', 'v1') ?></a>
                            </div>
                        </div>
                    </article>

                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">03</span>
                            <span class="pf-card__type">Client project</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/gbone.png" alt="<?= tc_cms_attribute('portfolio.f0032') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0032']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0033', 'v1') ?>><?= tc_cms_content('portfolio.f0033', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0034', 'v1') ?>><?= tc_cms_content('portfolio.f0034', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0035', 'v1') ?>><?= tc_cms_content('portfolio.f0035', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0036', 'v1') ?>><?= tc_cms_content('portfolio.f0036', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0037', 'v1') ?>><?= tc_cms_content('portfolio.f0037', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0038') ?>"<?= tc_cms_attrs('portfolio.f0039', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0038']) ?>><?= tc_cms_content('portfolio.f0039', 'v1') ?></a>
                            </div>
                        </div>
                    </article>

                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">04</span>
                            <span class="pf-card__type">Web app</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/seo-tool.png" alt="<?= tc_cms_attribute('portfolio.f0040') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0040']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0041', 'v1') ?>><?= tc_cms_content('portfolio.f0041', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0042', 'v1') ?>><?= tc_cms_content('portfolio.f0042', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0043', 'v1') ?>><?= tc_cms_content('portfolio.f0043', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0044', 'v1') ?>><?= tc_cms_content('portfolio.f0044', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0045', 'v1') ?>><?= tc_cms_content('portfolio.f0045', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0046') ?>"<?= tc_cms_attrs('portfolio.f0047', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0046']) ?>><?= tc_cms_content('portfolio.f0047', 'v1') ?></a>
                            </div>
                        </div>
                    </article>

                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">05</span>
                            <span class="pf-card__type">Mobile app</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/app.png" alt="<?= tc_cms_attribute('portfolio.f0048') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0048']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0049', 'v1') ?>><?= tc_cms_content('portfolio.f0049', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0050', 'v1') ?>><?= tc_cms_content('portfolio.f0050', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0051', 'v1') ?>><?= tc_cms_content('portfolio.f0051', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0052', 'v1') ?>><?= tc_cms_content('portfolio.f0052', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0053', 'v1') ?>><?= tc_cms_content('portfolio.f0053', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0054') ?>"<?= tc_cms_attrs('portfolio.f0055', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0054']) ?>><?= tc_cms_content('portfolio.f0055', 'v1') ?></a>
                            </div>
                        </div>
                    </article>

                    <article class="portfolio-card">
                        <div class="pf-card__cover" aria-hidden="true">
                            <span class="pf-card__no">06</span>
                            <span class="pf-card__type">Event landing page</span>
                            <span class="pf-card__hint">Hover to preview</span>
                        </div>
                        <img src="/images/img-png/laptop.png" alt="<?= tc_cms_attribute('portfolio.f0056') ?>" loading="lazy" <?= tc_cms_bindings(['alt' => 'portfolio.f0056']) ?>/>
                        <div class="portfolio-content">
                            <h3<?= tc_cms_attrs('portfolio.f0057', 'v1') ?>><?= tc_cms_content('portfolio.f0057', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('portfolio.f0058', 'v1') ?>><?= tc_cms_content('portfolio.f0058', 'v1') ?></p>
                            <ul class="portfolio-tags">
                                <li<?= tc_cms_attrs('portfolio.f0059', 'v1') ?>><?= tc_cms_content('portfolio.f0059', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0060', 'v1') ?>><?= tc_cms_content('portfolio.f0060', 'v1') ?></li>
                                <li<?= tc_cms_attrs('portfolio.f0061', 'v1') ?>><?= tc_cms_content('portfolio.f0061', 'v1') ?></li>
                            </ul>
                            <div class="portfolio-actions">
                                <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0062') ?>"<?= tc_cms_attrs('portfolio.f0063', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0062']) ?>><?= tc_cms_content('portfolio.f0063', 'v1') ?></a>
                            </div>
                        </div>
                    </article>
                </div>

                <section class="pf-enquiries" id="enquiry-workflow" aria-labelledby="enquiry-heading">
                    <h2 id="enquiry-heading">How an enquiry reaches Terra Desk</h2>
                    <p>A visitor asks for a quote. The team needs the job details, the original message and a way to remember the next step. Here is how our own tools handle that task, with a fictional repair booking you can use to test the setup.</p>
                    <div class="tc-projects">
                        <article>
                            <h3>1. Collect the details</h3>
                            <p>In Terra Forms, ask which repair the visitor needs. If they choose an appliance, show a question about the model. Send the enquiry to email, Terra Desk or both.</p>
                            <a class="focus-ring" href="/terra-forms/">Explore Terra Forms</a>
                        </article>
                        <article>
                            <h3>2. Check the handover</h3>
                            <p>For visitors who prefer chat, try asking about a repair and then requesting a person. Check that the next person can see the original question without asking for it again.</p>
                            <a class="focus-ring" href="/terra-chat/">Try Terraconnect Chat</a>
                        </article>
                        <article>
                            <h3>3. Track the next step</h3>
                            <p>In Terra Desk, open a sample enquiry, record the follow-up and reopen the conversation. Check that a teammate can tell what was promised and when to reply.</p>
                            <a class="focus-ring" href="/terra-desk/docs/#inbox">Follow the sample enquiry</a>
                        </article>
                    </div>
                    <p><strong>When is email enough?</strong> A mailbox can be enough if one person handles every reply. If several people share quotes, test whether a colleague can pick up an open enquiry without messaging the original handler. <a href="/blog/how-to-install-terra-desk-with-docker/">Run the local Terra Desk trial</a> with sample data before connecting a real mailbox.</p>
                </section>

                <section class="portfolio-cta" aria-label="Portfolio call to action">
                    <div class="pf-cta__head">
                        <span class="pf-num" aria-hidden="true">Next</span>
                        <h2<?= tc_cms_attrs('portfolio.f0064', 'v1') ?>><?= tc_cms_content('portfolio.f0064', 'v1') ?></h2>
                    </div>
                    <div class="pf-cta__body">
                        <p<?= tc_cms_attrs('portfolio.f0065', 'v1') ?>><?= tc_cms_content('portfolio.f0065', 'v1') ?></p>
                        <div class="pf-actions">
                            <a class="btn focus-ring" href="<?= tc_cms_attribute('portfolio.f0066') ?>"<?= tc_cms_attrs('portfolio.f0067', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0066']) ?>><?= tc_cms_content('portfolio.f0067', 'v1') ?></a>
                            <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('portfolio.f0068') ?>"<?= tc_cms_attrs('portfolio.f0069', 'v1') ?><?= tc_cms_bindings(['href' => 'portfolio.f0068']) ?>><?= tc_cms_content('portfolio.f0069', 'v1') ?></a>
                        </div>
                    </div>
                </section>
            </section>
        </main>

        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261214-less-smog"></script>
</body>

</html>
