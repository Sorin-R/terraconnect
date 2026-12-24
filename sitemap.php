<?php
/*
 * Sitemap generated on request so <lastmod> always tracks real changes:
 * the newest of the page's source file (updated by each deploy) and the
 * page's last published CMS edit. Served at /sitemap.xml and
 * /sitemap_index.xml through .htaccess rewrites.
 */
declare(strict_types=1);
require_once __DIR__ . '/includes/cms/bootstrap.php';

const TC_SITEMAP_PAGES = [
    '/services/custom-ai-integration/' => ['monthly', '0.8'],
    '/services/ai-agents-back-office/' => ['monthly', '0.8'],
    '/services/ai-operations-automation/' => ['monthly', '0.8'],
    '/services/ai-outbound-marketing/' => ['monthly', '0.8'],
    '/services/ai-customer-support/' => ['monthly', '0.8'],
    '/services/ai-knowledge-base-crm/' => ['monthly', '0.8'],
    '/services/ai-readiness-audit/' => ['monthly', '0.8'],
    '/services/cross-app-agentic-automation/' => ['monthly', '0.8'],
    '/' => ['weekly', '1.0'],
    '/about-us/' => ['monthly', '0.9'],
    '/accessibility-statement/' => ['yearly', '0.3'],
    '/ai-automation-agency/' => ['monthly', '0.9'],
    '/ai-workflow-automation/' => ['monthly', '0.9'],
    '/anti-spam-policy/' => ['yearly', '0.3'],
    '/backend-development/' => ['monthly', '0.9'],
    '/cancellation-policy/' => ['yearly', '0.3'],
    '/complaints-policy/' => ['yearly', '0.3'],
    '/contacts/' => ['monthly', '0.9'],
    '/cookie-policy/' => ['yearly', '0.3'],
    '/data-processing-agreement/' => ['yearly', '0.3'],
    '/frontend-development/' => ['monthly', '0.9'],
    '/blog/' => ['weekly', '0.7'],
    '/blog/how-to-add-a-free-ai-chat-to-your-website/' => ['monthly', '0.7'],
    '/blog/how-much-does-an-app-cost-uk/' => ['monthly', '0.7'],
    '/free-tools/' => ['monthly', '0.8'],
    '/get-a-quote/' => ['monthly', '0.6'],
    '/intellectual-property-policy/' => ['yearly', '0.3'],
    '/marketing-automation-services/' => ['monthly', '0.9'],
    '/mobile-applications/' => ['monthly', '0.9'],
    '/our-services/' => ['monthly', '0.9'],
    '/portfolio/' => ['monthly', '0.9'],
    '/privacy-policy/' => ['yearly', '0.3'],
    '/process/agile-development/' => ['monthly', '0.7'],
    '/process/design-user-interface/' => ['monthly', '0.7'],
    '/process/initial-consultation/' => ['monthly', '0.9'],
    '/process/launch-product/' => ['monthly', '0.7'],
    '/process/optimal-solutions/' => ['monthly', '0.7'],
    '/process/quality-assurance/' => ['monthly', '0.7'],
    '/process/support-updates/' => ['monthly', '0.7'],
    '/process/working-prototype/' => ['monthly', '0.7'],
    '/security-policy/' => ['yearly', '0.3'],
    '/service-level-agreement/' => ['yearly', '0.3'],
    '/services/ai-consulting-strategy/' => ['monthly', '0.7'],
    '/services/ai-chatbot-development/' => ['monthly', '0.8'],
    '/ai-automation-checklist/' => ['monthly', '0.6'],
    '/services/android-app-development/' => ['monthly', '0.7'],
    '/services/cross-platform-app-development/' => ['monthly', '0.7'],
    '/services/custom-software-development/' => ['monthly', '0.7'],
    '/services/ecommerce-development/' => ['monthly', '0.7'],
    '/services/ios-app-development/' => ['monthly', '0.7'],
    '/services/react-native-app-development/' => ['monthly', '0.7'],
    '/services/web-app-development/' => ['monthly', '0.7'],
    '/services/3d-website-design/' => ['monthly', '0.7'],
    '/subprocessor-list/' => ['yearly', '0.3'],
    '/terms-of-service/' => ['yearly', '0.3'],
];

function tc_sitemap_cms_dates(): array {
    try {
        $dates = [];
        foreach (tc_cms_pdo()->query('SELECT scope, updated_at FROM tc_cms_documents') as $row) {
            $time = strtotime((string)$row['updated_at']);
            if ($time) $dates[$row['scope']] = $time;
        }
        return $dates;
    } catch (Throwable $error) {
        return [];
    }
}

$catalog = tc_cms_catalog()['pages'];
$byPath = [];
foreach ($catalog as $id => $page) $byPath[$page['path']] = $id;
$cms = tc_sitemap_cms_dates();
$globalEdit = 0;
foreach ($cms as $scope => $time) if (str_starts_with((string)$scope, 'global.')) $globalEdit = max($globalEdit, $time);

$entries = [];
$newest = 0;
foreach (TC_SITEMAP_PAGES as $path => [$changefreq, $priority]) {
    $file = __DIR__ . rtrim($path, '/') . '/index.php';
    if (!is_file($file)) continue;
    $scope = $byPath[$path] ?? '';
    $time = max((int)filemtime($file), $cms[$scope] ?? 0, $globalEdit);
    $newest = max($newest, $time);
    $entries[] = [$path, gmdate('Y-m-d', $time), $changefreq, $priority];
}

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: max-age=3600, public');
echo '<?xml version="1.0" encoding="utf-8"?>', "\n";
if (($_GET['index'] ?? '') === '1') {
    echo '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
    echo "  <sitemap>\n    <loc>https://terraconnect.co.uk/sitemap.xml</loc>\n    <lastmod>", gmdate('Y-m-d', $newest ?: time()), "</lastmod>\n  </sitemap>\n";
    echo "</sitemapindex>\n";
    exit;
}
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($entries as [$path, $lastmod, $changefreq, $priority]) {
    echo "  <url>\n    <loc>https://terraconnect.co.uk{$path}</loc>\n    <lastmod>{$lastmod}</lastmod>\n",
         "    <changefreq>{$changefreq}</changefreq>\n    <priority>{$priority}</priority>\n  </url>\n";
}
echo "</urlset>\n";
