<?php include __DIR__ . '/site-theme.php'; ?>
<?php include __DIR__ . '/page-loader.php'; ?>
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
<script src="/scripts/webmcp.js?v=20261221-search" defer></script>
<!-- Favicons / Manifest -->
<link rel="icon" type="image/png" href="/icon/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/icon/favicon.svg" />
<link rel="shortcut icon" href="/icon/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/icon/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="MyWebSite" />
<link rel="manifest" href="/icon/site.webmanifest" />
