<?php include __DIR__ . '/site-theme.php'; ?>
<?php include __DIR__ . '/schema.php'; ?>
<meta name="agent:instructions" content="Search public pages by keyword for Markdown results.">
<meta name="agent:endpoint" content="https://terraconnect.co.uk/.well-known/search?q={query}">
<meta name="agent:method" content="GET">
<meta name="agent:documentation" content="https://terraconnect.co.uk/agent/guide.md">
<script>
if (document.modelContext?.registerTool) {
    window.tcRegisterTool = (tool, options) => document.modelContext.registerTool(tool, options);
}
</script>
<?php if (function_exists('tc_agent_public_paths') && function_exists('tc_agent_company')): ?>
<?php
$tcWebCompany = array_intersect_key(tc_agent_company(), array_flip([
    'name', 'summary', 'email', 'telephone', 'location', 'openingHours', 'contactPage', 'quotePage',
]));
?>
<script src="/scripts/webmcp.min.js?v=20261225-1" defer
    data-paths="<?= htmlspecialchars(implode(' ', tc_agent_public_paths()), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
    data-company="<?= htmlspecialchars(json_encode($tcWebCompany, JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"></script>
<?php endif; ?>
<!-- Favicons / Manifest -->
<link rel="icon" type="image/png" href="/icon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/icon/favicon.svg" />
<link rel="shortcut icon" href="/icon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/icon/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="Terra Connect" />
<link rel="manifest" href="/icon/site.webmanifest" />
