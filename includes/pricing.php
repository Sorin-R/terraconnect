<?php
/*
 * "From" prices and a cost FAQ for service pages, based on Terra Connect's
 * project price guide. Usage, before a page's final call to action:
 *   <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/includes/pricing.php'; tc_pricing_section('web-app'); ?>
 * Pass false as the second argument on pages that already have their own FAQ.
 * Edit prices in TC_PRICE_TIERS only; every page reads from there.
 */

const TC_PRICE_TIERS = [
    ['Economic', 250, 5000],
    ['Small', 5000, 15000],
    ['Medium', 15000, 40000],
    ['Large', 40000, 100000],
    ['Very large', 100000, null],
];

function tc_pricing_services(): array {
    $app = ['A simple app or prototype with a few screens', 'An MVP with sign-in, a database and core features', 'A full app with payments, admin panel and integrations', 'A complex product with many user roles and real-time features', 'An enterprise platform with high scale and compliance needs'];
    $web = ['A landing page, small website or quick fix', 'A business website or a simple web tool', 'A custom web app or customer portal', 'A SaaS platform or a complex dashboard', 'An enterprise system with many integrations'];
    $ai = ['One chatbot or one automated workflow', 'A set of connected automations or an AI assistant on your data', 'AI agents linked to your CRM, email and internal tools', 'Company-wide AI automation across several teams', 'An enterprise AI programme with custom models and governance'];
    return [
        'ai-consulting' => ['AI consulting', 'AI consulting', $ai],
        'ai-chatbot' => ['AI chatbot development', 'an AI chatbot', ['A website chatbot that answers FAQs from your own content', 'A chatbot with lead capture, handover to staff and CRM sync', 'A multi-channel assistant (website, WhatsApp, email) with bookings', 'A customer service AI linked to orders, accounts and several systems', 'An enterprise assistant with custom models, governance and SLAs']],
        'ai-automation' => ['AI automation', 'an AI automation project', $ai],
        'ai-workflow' => ['workflow automation', 'a workflow automation project', $ai],
        'marketing-automation' => ['marketing automation', 'a marketing automation setup', $ai],
        'web-app' => ['web app development', 'a web app', $web],
        'custom-software' => ['custom software development', 'custom software', $web],
        'ecommerce' => ['ecommerce development', 'an online shop', ['Setting up a simple shop on Shopify or WooCommerce', 'A branded shop with custom design and payments', 'A custom store with integrations, stock and shipping rules', 'A large catalogue or multi-vendor marketplace', 'An enterprise ecommerce platform']],
        'frontend' => ['front-end development', 'a front-end project', $web],
        'backend' => ['back-end development', 'a back-end project', ['A small API or a database fix', 'An API with sign-in and a database for one app', 'A back end with several integrations and admin tools', 'A scalable platform with queues, caching and monitoring', 'An enterprise back end with high availability needs']],
        'mobile' => ['mobile app development', 'a mobile app', $app],
        'ios' => ['iOS app development', 'an iOS app', $app],
        'android' => ['Android app development', 'an Android app', $app],
        'react-native' => ['React Native app development', 'a React Native app', $app],
        'cross-platform' => ['cross-platform app development', 'a cross-platform app', $app],
    ];
}

function tc_price(int $amount): string {
    return $amount >= 1000 ? '£' . rtrim(rtrim(number_format($amount / 1000, 1), '0'), '.') . 'k' : '£' . $amount;
}

function tc_pricing_section(string $key, bool $withFaq = true, ?string $pricingTopic = null): void {
    $service = tc_pricing_services()[$key] ?? null;
    if (!$service) return;
    [$name, $thing, $examples] = $service;
    $from = tc_price(TC_PRICE_TIERS[0][1]);
    $faq = [
        ['How much does ' . $name . ' cost in the UK?',
         'Our ' . $name . ' projects start from ' . $from . '. Most small projects cost ' . tc_price(5000) . ' to ' . tc_price(15000) . ', medium projects ' . tc_price(15000) . ' to ' . tc_price(40000) . ', and large projects ' . tc_price(40000) . ' to ' . tc_price(100000) . '. Very large or enterprise work starts at ' . tc_price(100000) . '.'],
        ['What affects the price of ' . $thing . '?',
         'The main factors are the number of features and screens, the integrations you need (payments, CRM, APIs), how custom the design is, your timeline, and any security or compliance requirements. We agree the scope with you before any work starts.'],
        ['Are there ongoing costs after launch?',
         'Usually yes. Expect hosting, third-party services such as payment or AI providers, and optional support and maintenance for updates, monitoring and new features. We list these in your quote, so there are no surprises.'],
        ['How do I get an exact price?',
         'Tell us what you need through the quote form or book a free consultation. We review your goals and send a clear proposal with scope, timeline and price.'],
    ];
    static $styled = false;
    if (!$styled) {
        $styled = true; ?>
<style id="tc-pricing-css">
.tc-pricing{width:min(1200px,92%);margin:48px auto;color:var(--tc-text,#fbfaff)}
.tc-pricing{text-align:left}
section.tc-pricing h2,section.tc-pricing h3,section.tc-pricing p,section.tc-pricing summary{opacity:1!important;filter:none!important;transform:none!important;text-align:left!important}
section.tc-pricing h2,section.tc-pricing .tc-faq h3{font-size:clamp(1.6rem,3vw,2.2rem);margin:0 0 10px;color:#fbfaff!important;-webkit-text-fill-color:#fbfaff;background:none}
section.tc-pricing .tc-pricing-lead{margin:0 0 24px;color:#dcdbf3!important;max-width:760px}
.tc-pricing-lead strong{color:var(--tc-yellow,#f7b801)}
.tc-tiers{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin:0;padding:0;list-style:none}
.tc-tier{border:1px solid rgba(118,120,237,.35);border-radius:16px;padding:18px;background:rgba(10,12,40,.55)}
.tc-tier h3{margin:0 0 4px;font-size:1rem;color:var(--tc-lavender,#7678ed)}
.tc-tier-price{margin:0 0 8px;font-size:1.35rem;font-weight:700}
.tc-tier p:last-child{margin:0;font-size:.95rem;line-height:1.5;color:var(--tc-muted,#c9c8e8)}
.tc-pricing-note{margin:16px 0 0;font-size:.9rem;color:var(--tc-muted,#c9c8e8)}
.tc-pricing-note a,.tc-faq a{color:var(--tc-yellow,#f7b801)}
.tc-faq{margin-top:36px}
.tc-faq details{border-bottom:1px solid rgba(118,120,237,.3);padding:14px 0}
.tc-faq summary{cursor:pointer;font-weight:600;font-size:1.05rem;list-style-position:outside}
.tc-faq details p{margin:10px 0 0;line-height:1.6;color:var(--tc-muted,#c9c8e8)}
</style>
<?php } ?>
<section class="tc-pricing" aria-labelledby="tc-pricing-<?= $key ?>">
    <h2 id="tc-pricing-<?= $key ?>">How much does <?= htmlspecialchars($pricingTopic ?? $name) ?> cost?</h2>
    <p class="tc-pricing-lead">Projects start from <strong><?= $from ?></strong>. The price depends on the size of the project. Here is a guide to what each budget usually covers.</p>
    <ul class="tc-tiers">
<?php foreach (TC_PRICE_TIERS as $i => [$tier, $min, $max]): ?>
        <li class="tc-tier">
            <h3><?= $tier ?></h3>
            <p class="tc-tier-price"><?= $max === null ? tc_price($min) . '+' : tc_price($min) . '–' . tc_price($max) ?></p>
            <p><?= htmlspecialchars($examples[$i]) ?></p>
        </li>
<?php endforeach; ?>
    </ul>
    <p class="tc-pricing-note">Guide prices only. Your exact price comes in a written proposal after a free consultation. <a href="/get-a-quote/">Get a quote</a> or call <a href="tel:+447537988738">07537 988738</a>.</p>
<?php if ($withFaq): ?>
    <div class="tc-faq">
        <h3>Questions about <?= htmlspecialchars($name) ?> costs</h3>
<?php foreach ($faq as [$q, $a]): ?>
        <details>
            <summary><?= htmlspecialchars($q) ?></summary>
            <p><?= htmlspecialchars($a) ?></p>
        </details>
<?php endforeach; ?>
    </div>
    <script type="application/ld+json"><?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(static fn($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]], $faq),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
<?php endif; ?>
</section>
<?php
}
