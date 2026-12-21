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
