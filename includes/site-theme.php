<link rel="preload" href="/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin />
<script>
    // Apply a saved preference before the first style calculation.
    try {
        if (localStorage.getItem('tc-theme') === 'light') {
            document.documentElement.dataset.theme = 'light';
        }
    } catch (_) { /* The default theme also works without storage. */ }
</script>
<link rel="stylesheet" href="/styles/site-theme.min.css?v=20261221-vitals" />
<script src="/scripts/site-theme.min.js?v=20261214-less-smog" defer></script>
<style>
main .tc-reference a{color:inherit;text-decoration:underline;text-underline-offset:3px}
main .tc-reference p+p{margin-top:1em}
</style>
<?php if (in_array(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), ['/free-tools/', '/blog/'], true)): ?>
<link rel="stylesheet" href="/styles/project-planner.css?v=20261223-1" />
<?php endif; ?>
