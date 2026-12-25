<?php
declare(strict_types=1);
/*
 * Site-wide structured data, printed in <head> from includes/favicon.php.
 * - BreadcrumbList on every public page except the homepage.
 * - Service on service pages that have no Service schema of their own.
 * Business details come from tc_agent_company() so they stay in one place.
 */
$tcSchemaPage = $GLOBALS['tc_cms_page'] ?? '';
$tcSchemaCatalog = function_exists('tc_cms_catalog') ? (tc_cms_catalog()['pages'] ?? []) : [];
$tcSchemaPath = $tcSchemaCatalog[$tcSchemaPage]['path'] ?? '';

if ($tcSchemaPath !== '' && $tcSchemaPath !== '/' && function_exists('tc_agent_company')) {
    $tcOrigin = 'https://terraconnect.co.uk';
    $tcSchemaNames = [
        '/services/custom-ai-integration/' => 'Custom AI integration',
        '/services/ai-agents-back-office/' => 'AI agents & back-office routing',
        '/services/ai-operations-automation/' => 'Workflow & operations automation',
        '/services/ai-outbound-marketing/' => 'Marketing & outbound growth',
        '/services/ai-customer-support/' => 'Customer support & reception',
        '/services/ai-knowledge-base-crm/' => 'Knowledge & all-in-one CRM',
        '/services/ai-readiness-audit/' => 'AI readiness audit',
        '/services/cross-app-agentic-automation/' => 'Cross-app automation',
        '/our-services/' => 'Our Services',
        '/services/ai-consulting-strategy/' => 'AI Consulting & Strategy',
        '/services/ai-chatbot-development/' => 'AI Chatbot Development',
        '/services/android-app-development/' => 'Android App Development',
        '/services/cross-platform-app-development/' => 'Cross-Platform App Development',
        '/services/custom-software-development/' => 'Custom Software Development',
        '/services/ecommerce-development/' => 'Ecommerce Development',
        '/services/ios-app-development/' => 'iOS App Development',
        '/services/react-native-app-development/' => 'React Native App Development',
        '/services/web-app-development/' => 'Web App Development',
        '/services/3d-website-design/' => '3D Website Design',
        '/mobile-applications/' => 'Mobile App Development',
        '/frontend-development/' => 'Front-End Development',
        '/backend-development/' => 'Back-End Development',
        '/ai-automation-agency/' => 'AI Automation Agency',
        '/ai-workflow-automation/' => 'AI Workflow Automation',
        '/marketing-automation-services/' => 'Marketing Automation',
    ];
    $tcSchemaName = static function (string $path) use ($tcSchemaNames, $tcSchemaCatalog): string {
        if (isset($tcSchemaNames[$path])) return $tcSchemaNames[$path];
        foreach ($tcSchemaCatalog as $page) {
            if ($page['path'] === $path) return trim(preg_split('/\s+[—|]\s+/u', $page['title'])[0]);
        }
        return ucwords(str_replace('-', ' ', trim(basename($path), '/')));
    };

    // Breadcrumb trail: Home > section overview > page.
    $tcCrumbs = [['Home', '/']];
    if (str_starts_with($tcSchemaPath, '/services/')) $tcCrumbs[] = ['Our Services', '/our-services/'];
    if (str_starts_with($tcSchemaPath, '/process/') && $tcSchemaPath !== '/process/initial-consultation/') {
        $tcCrumbs[] = ['How We Work', '/process/initial-consultation/'];
    }
    if (str_starts_with($tcSchemaPath, '/blog/') && $tcSchemaPath !== '/blog/') {
        $tcCrumbs[] = ['Blog', '/blog/'];
    }
    $tcCrumbs[] = [$tcSchemaName($tcSchemaPath), $tcSchemaPath];
    $tcItems = [];
    foreach ($tcCrumbs as $i => [$name, $path]) {
        $tcItems[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $name, 'item' => $tcOrigin . $path];
    }
    $tcGraph = [['@type' => 'BreadcrumbList', '@id' => $tcOrigin . $tcSchemaPath . '#breadcrumb', 'itemListElement' => $tcItems]];

    // Service schema for pages that have none of their own.
    $tcServiceDescriptions = [
        '/services/custom-ai-integration/' => 'Connect Codex and Claude to your business software with custom AI integration services in London and across the UK. Plan a controlled, practical implementation.',
        '/services/ai-agents-back-office/' => 'Build AI agents for back-office automation: triage requests, prepare documents and route work between your inbox, CRM and databases. London and UK delivery.',
        '/services/ai-operations-automation/' => 'Connect requests, checks and handovers with practical AI operations automation. Terra Connect designs business workflows for London and UK teams.',
        '/services/ai-outbound-marketing/' => 'Plan AI outbound marketing automation for research, lead qualification, reviewed outreach and CRM follow-up. A practical service for London and UK businesses.',
        '/services/ai-customer-support/' => 'Create an AI customer support assistant or receptionist for enquiries, FAQs and appointment requests. Built around your knowledge, systems and human handover.',
        '/services/ai-knowledge-base-crm/' => 'Bring company knowledge and customer records together with an AI knowledge base and custom CRM integration. Search, source-backed answers and clear follow-up.',
        '/services/ai-readiness-audit/' => 'An AI readiness audit of your workflows, data and software. Get prioritised opportunities, integration requirements and a practical implementation roadmap.',
        '/services/cross-app-agentic-automation/' => 'Connect business apps through scoped AI agents, APIs and reliable workflows. Automate cross-app handovers with approvals, error handling and clear ownership.',
        '/mobile-applications/' => 'Mobile application development for iOS and Android, with native and cross-platform expertise, from strategy and design to App Store launch and support.',
        '/services/ai-consulting-strategy/' => 'AI consulting for businesses that need clear roadmaps, use-case review and implementation planning, so they can adopt AI with less risk.',
        '/services/ai-chatbot-development/' => 'AI chatbot development for UK businesses: chatbots that answer customers from your own content, capture leads and hand conversations over to your team.',
        '/services/android-app-development/' => 'Android app development with clean Kotlin engineering for startups and teams, from strategy to Play Store release.',
        '/services/cross-platform-app-development/' => 'Cross-platform app development that delivers one product experience across iOS and Android without duplicating effort.',
        '/services/custom-software-development/' => 'Custom software development that replaces manual workflows with scalable, bespoke digital systems delivered in clear milestones.',
        '/services/ecommerce-development/' => 'Ecommerce development for Shopify, WooCommerce and custom stores: storefront design, checkout setup and launch.',
        '/services/ios-app-development/' => 'iOS app development with secure Swift engineering for startups and teams, from discovery to App Store launch.',
        '/services/react-native-app-development/' => 'React Native app development for fast, scalable iOS and Android products, planned, built, tested and supported by one team.',
        '/services/3d-website-design/' => 'Design and development of interactive 3D websites.',
        '/services/web-app-development/' => 'Web app development for SaaS platforms, dashboards and internal tools, planned, designed, built and launched in clear milestones.',
    ];
    if (isset($tcServiceDescriptions[$tcSchemaPath])) {
        $company = tc_agent_company();
        $tcGraph[] = [
            '@type' => 'Service',
            '@id' => $tcOrigin . $tcSchemaPath . '#service',
            'name' => $tcSchemaName($tcSchemaPath),
            'serviceType' => $tcSchemaName($tcSchemaPath),
            'description' => tc_cms_value($tcSchemaPage . '.f0002') ?: $tcServiceDescriptions[$tcSchemaPath],
            'url' => $tcOrigin . $tcSchemaPath,
            'areaServed' => [['@type' => 'City', 'name' => 'London'], ['@type' => 'Country', 'name' => 'United Kingdom']],
            'provider' => [
                '@type' => 'Organization',
                '@id' => $tcOrigin . '/#organization',
                'name' => $company['name'],
                'url' => $company['website'],
                'telephone' => $company['telephone'],
                'email' => $company['email'],
            ],
        ];
    }
    echo '<script type="application/ld+json">' .
        json_encode(['@context' => 'https://schema.org', '@graph' => $tcGraph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) .
        "</script>\n";
}
