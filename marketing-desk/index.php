<?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/cms/bootstrap.php'; tc_cms_boot('marketing-desk'); ?>
<?php
// Standalone tool page, like the other free tool pages. includes/schema.php adds
// the breadcrumb only for pages in the CMS catalogue, so print it here otherwise.
$mdTitle = 'Marketing Desk | Free AI Marketing Tool | Terra Connect';
$mdDescription = 'Marketing Desk is a free, open-source AI marketing assistant for your own computer or server. It plans your week, writes posts and publishes after you approve.';
$mdInCatalogue = isset(tc_cms_catalog()['pages']['marketing-desk']);
$mdImg = '/images/img-webp/marketing-desk/marketing-desk-';
?>
<!DOCTYPE html>
<html lang="en-GB">

<head><meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <title><?= tc_cms_escape($mdTitle) ?></title>
    <meta name="description" content="<?= tc_cms_escape($mdDescription) ?>" />

    <link rel="canonical" href="https://terraconnect.co.uk/marketing-desk/" />
    <link rel="alternate" hreflang="en-gb" href="https://terraconnect.co.uk/marketing-desk/" />
    <link rel="alternate" hreflang="x-default" href="https://terraconnect.co.uk/marketing-desk/" />

    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Terra Connect Ltd" />
    <meta property="og:locale" content="en_GB" />
    <meta property="og:title" content="<?= tc_cms_escape($mdTitle) ?>" />
    <meta property="og:description" content="<?= tc_cms_escape($mdDescription) ?>" />
    <meta property="og:url" content="https://terraconnect.co.uk/marketing-desk/" />
    <meta property="og:image" content="https://terraconnect.co.uk/images/img-webp/marketing-desk/marketing-desk-social.jpg" />
    <meta property="og:image:width" content="1440" />
    <meta property="og:image:height" content="900" />
    <meta property="og:image:alt" content="Marketing Desk weekly plan with three ideas and a draft post waiting for approval" />
    <?php tc_social_card('/images/img-webp/marketing-desk/marketing-desk-social.jpg', 'Marketing Desk weekly plan with three ideas and a draft post waiting for approval', $mdTitle, $mdDescription); ?>

    <meta name="theme-color" content="#4657ed" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="apple-mobile-web-app-status-bar-style" content="default" />
    <meta name="apple-mobile-web-app-title" content="Terra Connect" />

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/favicon.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/service-page.php'; ?>
    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/booking.php'; ?>

    <link rel="preload" as="image" type="image/webp" fetchpriority="high" href="<?= $mdImg ?>plan.webp" imagesrcset="<?= $mdImg ?>plan-720.webp 720w, <?= $mdImg ?>plan.webp 1440w" imagesizes="(max-width: 1024px) 92vw, 56vw" />
    <link rel="preload" href="/styles/index.min.css?v=20261225-1" as="style" />
    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/fontawesome-kit.php'; ?>
<link rel="stylesheet" href="/styles/index.min.css?v=20261225-1" />
    <link rel="stylesheet" href="/styles/mobile-index.min.css?v=20261225-1" media="(max-width: 1024px)" />
    <link rel="stylesheet" href="/styles/pages/service-editorial.min.css?v=20261207-services-redesign-1" />
    <link rel="stylesheet" href="/styles/pages/service-pages.min.css?v=20261225-1" />
    <link rel="stylesheet" href="/styles/pages/free-tools.min.css?v=20261225-1" />
    <link rel="stylesheet" href="/free-tools/tools-v1.css" />
    <link rel="stylesheet" href="/free-tools/directory-v2.css" />

    <meta http-equiv="Content-Security-Policy" content="
        default-src 'self';
        script-src 'self' https://*.googletagmanager.com https://chat.terraconnect.co.uk https://maps.googleapis.com https://kit.fontawesome.com 'unsafe-inline';
        style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com https://ka-f.fontawesome.com;
        img-src 'self' data: https:;
        connect-src 'self' https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com https://chat.terraconnect.co.uk wss://chat.terraconnect.co.uk https://stats.g.doubleclick.net https://ka-f.fontawesome.com;
        frame-src https://www.google.com;
        " />

    <script type="application/ld+json">{"@context":"https://schema.org","@type":"WebPage","name":"Marketing Desk","url":"https://terraconnect.co.uk/marketing-desk/","description":"A free, open-source AI marketing assistant that runs on your own computer or server. It plans your week, writes a version for each network, makes pictures and short videos, and publishes after you approve.","image":"https://terraconnect.co.uk/images/img-webp/marketing-desk/marketing-desk-social.jpg","publisher":{"@id":"https://terraconnect.co.uk/#organization"},"isAccessibleForFree":true,"inLanguage":"en-GB","about":{"@type":"SoftwareApplication","name":"Marketing Desk","softwareVersion":"0.1.2","applicationCategory":"BusinessApplication","operatingSystem":"Windows, macOS, Linux","license":"https://www.gnu.org/licenses/agpl-3.0.html","offers":{"@type":"Offer","price":"0","priceCurrency":"GBP"},"downloadUrl":"https://github.com/Sorin-R/Marketing-Desk/releases/latest","url":"https://terraconnect.co.uk/marketing-desk/"},"relatedLink":"https://github.com/Sorin-R/Marketing-Desk"}</script>
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"Is Marketing Desk free?","acceptedAnswer":{"@type":"Answer","text":"Yes. The app is free and open source under the AGPL-3.0 licence. Some AI providers and X charge for use of their services. A server has a monthly fee if you choose one."}},{"@type":"Question","name":"Does it publish without my approval?","acceptedAnswer":{"@type":"Answer","text":"No. The AI can write drafts, but it cannot approve or publish. A post goes out only after you approve it. If it changes after your approval, it waits for a new one."}},{"@type":"Question","name":"Do I need an AI key?","acceptedAnswer":{"@type":"Answer","text":"You need one of three things: your own key from an AI provider, a free local model with Ollama or LM Studio, or a ChatGPT Plus or Pro plan to sign in with."}},{"@type":"Question","name":"Where is my data?","acceptedAnswer":{"@type":"Answer","text":"On your own computer or server. There is no Terra Connect account and no tracking. The texts you ask the AI to write go to the AI provider you choose. With a local model they stay on your computer."}}]}</script>
<?php if (!$mdInCatalogue): ?>
    <script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","@id":"https://terraconnect.co.uk/marketing-desk/#breadcrumb","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://terraconnect.co.uk/"},{"@type":"ListItem","position":2,"name":"Free tools","item":"https://terraconnect.co.uk/free-tools/"},{"@type":"ListItem","position":3,"name":"Marketing Desk","item":"https://terraconnect.co.uk/marketing-desk/"}]}</script>
<?php endif; ?>
    <style>
        /* Same screenshot treatment as the Terra Desk page: level, full reading width. */
        #main .hero .pp-art { max-width: 100%; transform: none; transition: none; }
        #main .hero .pp-art::before { display: none; }
        #main .pp-art img, #main .md-shots img {
            display: block; width: 100%; height: auto; aspect-ratio: 1440 / 900; object-fit: contain;
            border-radius: 16px; border-width: 2px; box-shadow: 5px 6px 0 rgba(var(--tc-purple-rgb), .85);
        }
        #main .td-expand {
            color: var(--tc-yellow); text-decoration: underline; text-underline-offset: .22em;
            font-size: .875rem; font-weight: 600; line-height: 1.6;
            text-transform: none; letter-spacing: normal; white-space: nowrap; position: static;
        }
        #main .td-expand::after { content: ""; position: absolute; inset: 0; cursor: zoom-in; }
        #main .td-expand:focus-visible::after { outline: 3px solid var(--tc-yellow); outline-offset: 4px; }
        #main .pp-art figcaption {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;
            gap: 4px 16px; margin-top: 1rem; position: static;
        }
        #main .pp-art figcaption::before { display: none; }
        #main .md-shots figcaption { margin-top: .75rem; color: var(--pp-soft); font-size: .95rem; line-height: 1.5; }
        #main .md-shots { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); gap: 1.5rem; margin: 1.5rem 0 1rem; }
        #main .md-shots figure { margin: 0; }
        #main .md-list { margin: 0 0 1rem; padding-left: 1.25rem; }
        #main .md-list li { margin-bottom: .6rem; }
        @media (min-width: 1025px) {
            #main .hero:has(> .pp-art) {
                grid-template-columns: minmax(0, 44fr) minmax(0, 56fr);
                column-gap: clamp(24px, 3vw, 40px);
            }
            #main .hero-cta .btn { padding-inline: 14px !important; font-size: 1rem !important; min-width: 0 !important; }
        }
    </style>
</head>
<body>
    <a class="skip-link" href="#main">Skip to main content</a>
    <div class="background">
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

        <main id="main" class="sv ft tc-tool">
            <section class="hero" aria-labelledby="tool-name">
                <div class="hero-text">
                    <p class="pp-kicker"><a class="focus-ring" href="/free-tools/#tools">Free tools</a> / AI marketing</p>
                    <h1 class="hero-h1" id="tool-name">Marketing Desk</h1>
                    <p class="hero-p">A free, open-source AI marketing assistant that runs on your own computer or server. It plans your week, writes a version for each network, makes pictures and short videos, and publishes after you approve.</p>
                    <p class="sv-updated">Free and open source · AGPL-3.0 licence · Version 0.1.2, an early release</p>
                </div>
                <div class="hero-cta">
                    <a class="btn focus-ring" href="https://github.com/Sorin-R/Marketing-Desk/releases/latest">Download free</a>
                    <a class="btn secondary focus-ring" href="https://github.com/Sorin-R/Marketing-Desk">View on GitHub</a>
                </div>
                <figure class="pp-art">
                    <img src="<?= $mdImg ?>plan.webp" srcset="<?= $mdImg ?>plan-720.webp 720w, <?= $mdImg ?>plan.webp 1440w" sizes="(max-width: 1024px) 92vw, 56vw" width="1440" height="900" alt="Marketing Desk weekly plan: three ideas with their reasons, and a draft post for Facebook, Instagram and LinkedIn waiting for approval" fetchpriority="high" decoding="async" />
                    <figcaption>Weekly plan of an invented business <a class="td-expand" href="<?= $mdImg ?>plan.webp" target="_blank" rel="noopener" aria-label="View the weekly plan at full size in a new tab">View full size ↗</a></figcaption>
                </figure>
            </section>

            <div class="content-container">
                <section class="content-section tc-benefits" id="features">
                    <h2 class="section-title">What you can do with Marketing Desk</h2>
                    <div class="tc-features"><article><h3>Plan your week</h3><p>Get a weekly plan with ideas, the reasons for each and finished drafts.</p></article>
<article><h3>One post for every network</h3><p>Write one post. Each network gets its own text and settings.</p></article>
<article><h3>Approve every post yourself</h3><p>The AI cannot publish. A post goes out only after you approve it.</p></article>
<article><h3>Pictures and short videos</h3><p>Make pictures and short videos in your brand colours.</p></article>
<article><h3>One inbox for comments</h3><p>Answer comments and reviews from one inbox, with suggested answers.</p></article>
<article><h3>See what works</h3><p>See metrics for your channels and which posts work best.</p></article>
<article><h3>Follow competitors</h3><p>See changed prices, new offers, new pages and strong posts.</p></article>
<article><h3>Build small tools</h3><p>Ask in the chat for a small tool of your own. You try it first.</p></article>
<article><h3>Keep businesses apart</h3><p>Run several businesses, each strictly apart from the others.</p></article>
</div>
                    <div class="md-shots">
                        <figure>
                            <img src="<?= $mdImg ?>post-720.webp" srcset="<?= $mdImg ?>post-720.webp 720w, <?= $mdImg ?>post.webp 1440w" sizes="(max-width: 760px) 92vw, 46vw" width="1440" height="900" loading="lazy" decoding="async" alt="Editing a post: the text and settings for Instagram, a tab for each network and a ready check for each channel" />
                            <figcaption>One post with a tab for each network.</figcaption>
                        </figure>
                        <figure>
                            <img src="<?= $mdImg ?>inbox-720.webp" srcset="<?= $mdImg ?>inbox-720.webp 720w, <?= $mdImg ?>inbox.webp 1440w" sizes="(max-width: 760px) 92vw, 46vw" width="1440" height="900" loading="lazy" decoding="async" alt="Inbox with a Facebook comment from a customer who may want to buy, and an answer suggested by the AI" />
                            <figcaption>Comments in one inbox, with a suggested answer.</figcaption>
                        </figure>
                        <figure>
                            <img src="<?= $mdImg ?>metrics-720.webp" srcset="<?= $mdImg ?>metrics-720.webp 720w, <?= $mdImg ?>metrics.webp 1440w" sizes="(max-width: 760px) 92vw, 46vw" width="1440" height="900" loading="lazy" decoding="async" alt="Metrics page with views, responses and followers, a chart of views by week and a comparison of channels" />
                            <figcaption>Metrics for all channels.</figcaption>
                        </figure>
                        <figure>
                            <img src="<?= $mdImg ?>competitors-720.webp" srcset="<?= $mdImg ?>competitors-720.webp 720w, <?= $mdImg ?>competitors.webp 1440w" sizes="(max-width: 760px) 92vw, 46vw" width="1440" height="900" loading="lazy" decoding="async" alt="Competitors page with a lower price and two new offers from invented competitors, and ideas for what to do" />
                            <figcaption>What changed at competitors, with the proof.</figcaption>
                        </figure>
                        <figure>
                            <img src="<?= $mdImg ?>chat-720.webp" srcset="<?= $mdImg ?>chat-720.webp 720w, <?= $mdImg ?>chat.webp 1440w" sizes="(max-width: 760px) 92vw, 46vw" width="1440" height="900" loading="lazy" decoding="async" alt="Chat in which the assistant suggests three posts for next week and asks before writing them" />
                            <figcaption>Ask in the chat. Nothing goes out before you approve.</figcaption>
                        </figure>
                    </div>
                    <p>The pictures show an invented business with invented numbers.</p>
                    <div class="tc-resources">
                        <a href="https://github.com/Sorin-R/Marketing-Desk/raw/main/docs/video/marketing-desk.mp4">Watch the 2-minute video (MP4, 9 MB) <span aria-hidden="true">↗</span></a>
                        <a href="https://github.com/Sorin-R/Marketing-Desk/blob/main/docs/status.md">What works today <span aria-hidden="true">↗</span></a>
                    </div>
                </section>

                <section class="content-section" id="networks">
                    <h2 class="section-title">Networks</h2>
                    <p><strong>18 connections post by themselves:</strong> Facebook Pages, Instagram, Threads, LinkedIn profiles and company pages, YouTube, TikTok, Pinterest, X, Google Business Profile, Telegram, Discord, Slack, Bluesky, Mastodon, Pixelfed, WordPress and email.</p>
                    <p><strong>For more than 200 others,</strong> the app prepares the text and the files. You then press Publish on the network.</p>
                    <p>Many big networks need a free key of your own. The app shows you the steps.</p>
                    <p>This is an early release. Not every network has been tested with a real account yet. <a href="https://github.com/Sorin-R/Marketing-Desk/blob/main/docs/status.md">See what works today</a>.</p>
                </section>

                <section class="content-section" id="ai-models">
                    <h2 class="section-title">AI models</h2>
                    <p>Use Claude, OpenAI, Gemini, Mistral, DeepSeek, Qwen, OpenRouter and more with your own key. Or use free local models with Ollama or LM Studio.</p>
                    <p>If you pay for ChatGPT Plus or Pro, you can sign in and use your plan.</p>
                </section>

                <section class="content-section" id="installation" aria-labelledby="install-heading">
                    <h2 class="section-title" id="install-heading">What you need and how to install</h2>
                    <ul class="md-list">
                        <li><strong>Windows:</strong> download the ZIP, extract it and open <code>start.cmd</code>. Nothing else to install.</li>
                        <li><strong>Mac and Linux:</strong> install Node.js 24 or newer, then open <code>start.sh</code>.</li>
                        <li><strong>Server:</strong> you need a Linux server (2 GB of memory recommended) and a web address. Planned posts then go out while your computer is off. Read the <a href="https://github.com/Sorin-R/Marketing-Desk/blob/main/docs/server.md">server guide</a>.</li>
                        <li><strong>Updates:</strong> from version 0.1.2 the app tells you about new versions. On Windows, and on servers set up from the server package, it has an Update and restart button.</li>
                    </ul>
                    <p>The app is free. Some AI providers and X charge for use of their services. A server has a monthly fee.</p>
                    <div class="tc-resources">
                        <a href="https://github.com/Sorin-R/Marketing-Desk/releases/latest">Download free <span aria-hidden="true">↗</span></a>
                        <a href="https://github.com/Sorin-R/Marketing-Desk#install">Install steps on GitHub <span aria-hidden="true">↗</span></a>
                    </div>
                </section>

                <section class="content-section" id="privacy">
                    <h2 class="section-title">Privacy</h2>
                    <p>Your data stays on your own computer or server. There is no Terra Connect account and no tracking.</p>
                    <p>The texts you ask the AI to write go to the AI provider you choose. With a local model they stay on your computer.</p>
                </section>

                <section class="content-section" id="faq">
                    <h2 class="section-title">Questions about Marketing Desk</h2>
                    <div class="sv-faq">
                        <details>
                            <summary>Is Marketing Desk free?</summary>
                            <p>Yes. The app is free and open source under the AGPL-3.0 licence. Some AI providers and X charge for use of their services. A server has a monthly fee if you choose one.</p>
                        </details>
                        <details>
                            <summary>Does it publish without my approval?</summary>
                            <p>No. The AI can write drafts, but it cannot approve or publish. A post goes out only after you approve it. If it changes after your approval, it waits for a new one.</p>
                        </details>
                        <details>
                            <summary>Do I need an AI key?</summary>
                            <p>You need one of three things: your own key from an AI provider, a free local model with Ollama or LM Studio, or a ChatGPT Plus or Pro plan to sign in with.</p>
                        </details>
                        <details>
                            <summary>Where is my data?</summary>
                            <p>On your own computer or server. There is no Terra Connect account and no tracking. The texts you ask the AI to write go to the AI provider you choose. With a local model they stay on your computer.</p>
                        </details>
                    </div>
                </section>

                <nav class="tc-resources tc-bottom" aria-label="More free tools">
                    <a href="/free-tools/#tools">← All free tools</a>
                    <a href="/terra-forms/">Explore Terra Forms →</a>
                    <a href="/terra-desk/">Explore Terra Desk →</a>
                    <a href="/terra-chat/">Explore Terraconnect Chat →</a>
                </nav>
            </div>
        </main>
        <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
    </div>

    <script src="/scripts/scripts.min.js?v=20261225-1" defer></script>
</body>
</html>
