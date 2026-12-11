<?php
declare(strict_types=1);
function tc_cms_admin_top(string $title): void {
    tc_cms_private_headers();
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive"><title><?= tc_cms_escape($title) ?> — Terra Connect</title>
<link rel="stylesheet" href="/styles/cms-editor.min.css?v=20261211-carousel-smooth-loop-1"></head>
<body class="cms-admin"><main class="cms-admin-shell"><a class="cms-admin-brand" href="/">Terra<span>Connect</span></a>
<?php
}
function tc_cms_admin_bottom(): void { ?></main></body></html><?php }
