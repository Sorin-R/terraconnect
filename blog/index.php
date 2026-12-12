<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('blog'); ?>
<!DOCTYPE html>
<html lang="en-GB">

<head><meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <title<?= tc_cms_attrs('blog.f0001', 'v1') ?>><?= tc_cms_content('blog.f0001', 'v1') ?></title>
    <meta name="description" content="<?= tc_cms_attribute('blog.f0002') ?>" <?= tc_cms_bindings(['content' => 'blog.f0002']) ?>/>
    <meta name="keywords" content="AI guides for small business, AI chatbot guide, website guides, app development guides, Terra Connect blog" />

    <link rel="canonical" href="https://terraconnect.co.uk/blog/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/blog/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/blog/" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="https://terraconnect.co.uk/blog/" />
    <meta property="og:title" content="<?= tc_cms_attribute('blog.f0003') ?>" <?= tc_cms_bindings(['content' => 'blog.f0003']) ?>/>
    <meta property="og:description" content="<?= tc_cms_attribute('blog.f0004') ?>" <?= tc_cms_bindings(['content' => 'blog.f0004']) ?>/>
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-png/logo/logo.png" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?= tc_cms_attribute('blog.f0005') ?>" <?= tc_cms_bindings(['content' => 'blog.f0005']) ?>/>
    <meta name="twitter:description" content="<?= tc_cms_attribute('blog.f0006') ?>" <?= tc_cms_bindings(['content' => 'blog.f0006']) ?>/>

    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/service-page.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>

    <link rel="preload" href="/styles/index.min.css?v=20261212-smooth-scroll-1" as="style" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>
<link rel="stylesheet" href="/styles/index.min.css?v=20261212-smooth-scroll-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261212-smooth-scroll-1" media="(max-width: 1024px)" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261212-smooth-scroll-1" />
    <link rel="stylesheet" href="/styles/pages/blog.min.css?v=20261212-smooth-scroll-1" />

    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://*.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com;
        " />

    <script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "Blog",
            "name": "Terra Connect blog",
            "url": "https://terraconnect.co.uk/blog/",
            "publisher": {
                "@id": "https://terraconnect.co.uk/#organization"
            },
            "blogPost": [
                {
                    "@type": "BlogPosting",
                    "headline": "How Much Does an App Cost in the UK? (2026 Price Guide)",
                    "url": "https://terraconnect.co.uk/blog/how-much-does-an-app-cost-uk/",
                    "datePublished": "2026-12-10"
                },
                {
                    "@type": "BlogPosting",
                    "headline": "How to Add a Free AI Chat to Your Website (Step by Step)",
                    "url": "https://terraconnect.co.uk/blog/how-to-add-a-free-ai-chat-to-your-website/",
                    "datePublished": "2026-12-10"
                }
            ]
        }
    ]
}
    </script></head>

<body>
    <a class="skip-link" href="<?= tc_cms_attribute('blog.f0007') ?>"<?= tc_cms_attrs('blog.f0008', 'v1') ?><?= tc_cms_bindings(['href' => 'blog.f0007']) ?>><?= tc_cms_content('blog.f0008', 'v1') ?></a>

    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv blog">
            <section class="hero" aria-labelledby="blog-heading">
                <div class="hero-text">
                    <p class="pp-kicker"><span<?= tc_cms_attrs('blog.f0009', 'v1') ?>><?= tc_cms_content('blog.f0009', 'v1') ?></span></p>
                    <h1 id="blog-heading" class="hero-h1"<?= tc_cms_attrs('blog.f0010', 'v1') ?>><?= tc_cms_content('blog.f0010', 'v1') ?></h1>
                    <p class="hero-p"<?= tc_cms_attrs('blog.f0011', 'v1') ?>><?= tc_cms_content('blog.f0011', 'v1') ?></p>
                </div>
            </section>

            <div class="content-container">
                <section class="content-section" id="latest">
                    <h2 class="section-title"<?= tc_cms_attrs('blog.f0012', 'v1') ?>><?= tc_cms_content('blog.f0012', 'v1') ?></h2>
                    <div class="sv-cards sv-cards-3">
                        <a class="sv-card" href="<?= tc_cms_attribute('blog.f0025') ?>"<?= tc_cms_bindings(['href' => 'blog.f0025']) ?>>
                            <p class="blog-meta"><time datetime="2026-12-10"<?= tc_cms_attrs('blog.f0026', 'v1') ?>><?= tc_cms_content('blog.f0026', 'v1') ?></time><span<?= tc_cms_attrs('blog.f0027', 'v1') ?>><?= tc_cms_content('blog.f0027', 'v1') ?></span></p>
                            <h3<?= tc_cms_attrs('blog.f0028', 'v1') ?>><?= tc_cms_content('blog.f0028', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('blog.f0029', 'v1') ?>><?= tc_cms_content('blog.f0029', 'v1') ?></p>
                            <span class="sv-more"<?= tc_cms_attrs('blog.f0030', 'v1') ?>><?= tc_cms_content('blog.f0030', 'v1') ?></span>
                        </a>
                        <a class="sv-card" href="<?= tc_cms_attribute('blog.f0013') ?>"<?= tc_cms_bindings(['href' => 'blog.f0013']) ?>>
                            <p class="blog-meta"><time datetime="2026-12-10"<?= tc_cms_attrs('blog.f0014', 'v1') ?>><?= tc_cms_content('blog.f0014', 'v1') ?></time><span<?= tc_cms_attrs('blog.f0015', 'v1') ?>><?= tc_cms_content('blog.f0015', 'v1') ?></span></p>
                            <h3<?= tc_cms_attrs('blog.f0016', 'v1') ?>><?= tc_cms_content('blog.f0016', 'v1') ?></h3>
                            <p<?= tc_cms_attrs('blog.f0017', 'v1') ?>><?= tc_cms_content('blog.f0017', 'v1') ?></p>
                            <span class="sv-more"<?= tc_cms_attrs('blog.f0018', 'v1') ?>><?= tc_cms_content('blog.f0018', 'v1') ?></span>
                        </a>
                    </div>
                </section>

                <section class="content-section cta-section">
                    <h2 class="section-title"<?= tc_cms_attrs('blog.f0019', 'v1') ?>><?= tc_cms_content('blog.f0019', 'v1') ?></h2>
                    <p<?= tc_cms_attrs('blog.f0020', 'v1') ?>><?= tc_cms_content('blog.f0020', 'v1') ?></p>
                    <div class="hero-cta">
                        <a class="btn focus-ring" href="<?= tc_cms_attribute('blog.f0021') ?>"<?= tc_cms_attrs('blog.f0022', 'v1') ?><?= tc_cms_bindings(['href' => 'blog.f0021']) ?>><?= tc_cms_content('blog.f0022', 'v1') ?></a>
                        <a class="btn secondary focus-ring" href="<?= tc_cms_attribute('blog.f0023') ?>"<?= tc_cms_attrs('blog.f0024', 'v1') ?><?= tc_cms_bindings(['href' => 'blog.f0023']) ?>><?= tc_cms_content('blog.f0024', 'v1') ?></a>
                        <?= tc_booking_button() ?>
                    </div>
                </section>
            </div>
        </main>

        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261212-smooth-scroll-1" defer></script>
    <script src="/scripts/scroll-bright.min.js?v=20261212-smooth-scroll-1" defer></script>
</body>
</html>
