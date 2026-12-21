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
    // Each row describes the five existing budget bands in order. Keep amounts in TC_PRICE_TIERS.
    return [
        'ai-consulting' => ['AI consulting', 'an AI consulting engagement', [
            'A workshop to choose one process worth testing',
            'Interviews with a team, a shortlist of use cases and a pilot plan',
            'A working pilot with an evaluation against your current process',
            'Trials across departments with training and a rollout plan',
            'An organisation-wide programme with ongoing evaluation and governance',
        ]],
        'ai-chatbot' => ['AI chatbot development', 'an AI chatbot', [
            'A website chatbot that answers common questions from your existing FAQs',
            'Lead capture, staff handover and a connection to your CRM',
            'A booking assistant across your website, WhatsApp and email',
            'A support assistant connected to order and account systems',
            'A multilingual service with access controls, monitoring and support agreements',
        ]],
        'ai-automation' => ['AI automation', 'an AI automation project', [
            'A single step such as sorting incoming enquiries by topic',
            'Extracting enquiry details, drafting replies and routing them for approval',
            'An assistant that checks your CRM and prepares follow-up tasks',
            'Shared workflows for sales, operations and support with audit logs',
            'Multiple business units with separate permissions, evaluations and controls',
        ]],
        'ai-workflow' => ['workflow automation', 'a workflow automation project', [
            'Sending a form submission to a spreadsheet with an email alert',
            'Validating leads, removing duplicates and assigning follow-ups',
            'A multi-step approval process with reminders and exception handling',
            'Linked workflows with retry queues and a dashboard for failed runs',
            'A shared automation platform with change controls and recovery procedures',
        ]],
        'marketing-automation' => ['marketing automation', 'a marketing automation setup', [
            'A welcome sequence for a single sign-up form',
            'Segmented campaigns with CRM events and suppression rules',
            'Email and SMS journeys with conversion tracking across channels',
            'Multiple brands with shared contact preferences and revenue reporting',
            'A multi-market platform with data warehouse integration and regional controls',
        ]],
        'back-office' => ['back-office AI agents', 'a back-office AI agent', [
            'A prototype that classifies one type of incoming document',
            'An inbox assistant that extracts order details for staff review',
            'Routing approved requests into your CRM and finance tools',
            'Multiple queues with escalation rules and traceable approvals',
            'A shared processing service with access controls across business units',
        ]],
        'customer-support' => ['AI customer support', 'a support assistant', [
            'An FAQ assistant that passes unanswered questions to a person',
            'A receptionist that collects booking requests and creates tickets',
            'Live calendar availability, booking confirmation and ticket updates',
            'An assistant that checks order status across several support channels',
            'Multilingual support with regional policies and quality monitoring',
        ]],
        'knowledge-crm' => ['AI knowledge bases and CRM', 'a knowledge base and CRM', [
            'Search across a small collection of approved documents',
            'A searchable staff guide with links to source documents',
            'Answers based on customer records and permission-aware document search',
            'A custom CRM with data migration, record matching and team permissions',
            'A governed knowledge platform across departments and data sources',
        ]],
        'operations' => ['operations automation', 'an operations workflow', [
            'An alert for a delayed job or missing order detail',
            'A job tracker that updates staff when an order changes',
            'Synchronising orders, stock and dispatch with exception handling',
            'Multi-site scheduling with capacity checks and manual overrides',
            'An operations platform across sites with recovery and reconciliation tools',
        ]],
        'outreach' => ['AI outreach automation', 'an outreach workflow', [
            'A draft follow-up for staff to review after a sales call',
            'A review queue with CRM context and duplicate-contact checks',
            'Account research and draft sequences with approval and opt-out controls',
            'Multiple sales teams with territory rules and campaign reporting',
            'An outreach platform with regional permissions and central audit records',
        ]],
        'readiness' => ['AI readiness assessment', 'an AI readiness audit', [
            'A focused review of one process and the data it needs',
            'Team interviews, a data inventory and a prioritised pilot brief',
            'A departmental assessment with integration mapping and pilot testing',
            'Multi-team discovery with a cost model and phased implementation plan',
            'A wider transformation programme including pilots and ongoing oversight',
        ]],
        'cross-app' => ['cross-app automation', 'a cross-app automation', [
            'Passing a new form enquiry into one team tool',
            'Connecting your CRM to task management with duplicate checks',
            'Coordinating updates across sales, billing and support with approvals',
            'Two-way synchronisation with conflict handling and replay tools',
            'Shared integration infrastructure with versioned APIs and monitoring',
        ]],
        'integration' => ['custom AI integration', 'an AI integration', [
            'Testing one model against a sample of approved content',
            'Connecting an internal tool to one model with a review screen',
            'Document retrieval and structured output inside your existing application',
            'Routing requests between providers with cost controls and fallback rules',
            'A shared AI gateway with tenant isolation, evaluations and usage reporting',
        ]],
        'web-app' => ['web app development', 'a web app', [
            'A clickable prototype of one browser-based task',
            'A small web app with accounts and a database',
            'A customer portal with payments and an admin dashboard',
            'A subscription product with team roles and connected services',
            'A multi-tenant platform with dedicated infrastructure and monitoring',
        ]],
        'custom-software' => ['custom software development', 'custom software', [
            'A small utility to replace one spreadsheet calculation',
            'A bespoke internal tool with a shared database',
            'A business system with approvals, reports and a data import',
            'Replacing a legacy system in stages while keeping records in sync',
            'A multi-site rollout with complex migration and long-term support',
        ]],
        'ecommerce' => ['ecommerce development', 'an online shop', [
            'Setting up a small Shopify or WooCommerce shop',
            'A branded shop with a product catalogue and payments',
            'A custom storefront with stock and shipping rules',
            'A large catalogue with supplier feeds or a multi-vendor marketplace',
            'A multi-region store with warehouse integration and high-volume checkout',
        ]],
        'frontend' => ['front-end development', 'a front-end project', [
            'A responsive landing page or a targeted layout fix',
            'A set of reusable components for a small website',
            'An interactive dashboard connected to your existing API',
            'A design system and accessible components across several products',
            'A phased rebuild of a large interface across multiple brands',
        ]],
        'backend' => ['back-end development', 'a back-end project', [
            'A small API change or a database query fix',
            'An API with sign-in and a database for one app',
            'Several integrations with admin tools and permissions',
            'Background queues, caching and monitoring for busy services',
            'A distributed system with failover and data recovery testing',
        ]],
        'mobile' => ['mobile app development', 'a mobile app', [
            'A prototype to test the main screens on a phone',
            'A first release with sign-in and one core customer journey',
            'A booking or shopping app with payments and an admin panel',
            'A product with offline sync, notifications and multiple user roles',
            'A large mobile platform with complex integrations and release management',
        ]],
        'ios' => ['iOS app development', 'an iOS app', [
            'A SwiftUI prototype for one iPhone interaction',
            'An iPhone app with sign-in and a TestFlight build',
            'An App Store release with Apple Pay and push notifications',
            'An iPhone and iPad product with offline data and device integrations',
            'A suite of native apps with shared Swift packages and automated releases',
        ]],
        'android' => ['Android app development', 'an Android app', [
            'A Kotlin prototype for one Android screen flow',
            'An Android MVP with account access and internal Play testing',
            'A Play Store release with notifications and payment integration',
            'An offline field app tested across phones, tablets and scanners',
            'A managed device fleet with custom hardware and phased releases',
        ]],
        'react-native' => ['React Native app development', 'a React Native app', [
            'A React Native screen or a proof of concept for one device feature',
            'A shared JavaScript codebase for the main iOS and Android journey',
            'A two-store release with payments and native notifications',
            'Custom native modules and offline sync for a complex product',
            'A shared React Native platform supporting several branded apps',
        ]],
        'cross-platform' => ['cross-platform app development', 'a cross-platform app', [
            'Testing the same interaction on iOS and Android',
            'A shared mobile prototype with one connected workflow',
            'A shared app with device-specific layouts and store submissions',
            'A product spanning mobile and tablet with platform-specific integrations',
            'Multiple apps with shared libraries, automated device testing and releases',
        ]],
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
    $costs = [
        'ai-workflow' => ['how often the workflow runs and how many steps need human approval', 'Automation platforms can charge per run. Allow for failed runs and changes to connected APIs.', 'the starting trigger, the apps you use and the monthly number of runs'],
        'marketing-automation' => ['audience size, the number of campaigns and consent rules across channels', 'Email and SMS costs depend on list size and send volume. CRM subscriptions may be separate.', 'your contact count, monthly sends and current marketing tools'],
        'frontend' => ['the number of layouts, interactions and devices to test', 'Budget for browser testing and design changes. Hosting costs depend on where the site runs.', 'your designs or current site, key page layouts and supported devices'],
        'backend' => ['data volume, external APIs, permissions and recovery requirements', 'Database storage, backups and monitoring vary with traffic and retention periods.', 'the systems to connect, expected traffic and how much data needs moving'],
    ];
    [$drivers, $running, $brief] = $costs[$key] ?? ['the features and integrations you need', 'Allow for hosting, provider fees and maintenance.', 'your goals, existing systems and timeline'];
    $faq = [
        ['How much does ' . $name . ' cost in the UK?',
         'Our ' . $name . ' projects start from ' . $from . '. As a guide, small projects cost ' . tc_price(TC_PRICE_TIERS[1][1]) . ' to ' . tc_price(TC_PRICE_TIERS[2][1]) . ', medium projects ' . tc_price(TC_PRICE_TIERS[2][1]) . ' to ' . tc_price(TC_PRICE_TIERS[3][1]) . ', and large projects ' . tc_price(TC_PRICE_TIERS[3][1]) . ' to ' . tc_price(TC_PRICE_TIERS[4][1]) . '. Very large or enterprise work starts at ' . tc_price(TC_PRICE_TIERS[4][1]) . '.'],
        ['What affects the price of ' . $thing . '?',
         'We estimate the work based on ' . $drivers . '. We confirm the scope with you before work begins.'],
        ['What ongoing costs should I budget for with ' . $name . '?', $running],
        ['How do I get a quote for ' . $name . '?',
         'Use the quote form to tell us about ' . $brief . '. We will review these details and send a proposal with the scope, timeline and price.'],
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
    <p class="tc-pricing-lead">Prices start at <strong><?= $from ?></strong> for a small, clearly defined task. Compare these examples to see how the scope changes with your budget.</p>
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
