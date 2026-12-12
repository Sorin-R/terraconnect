<script>
    // Apply a saved preference before the first style calculation.
    try {
        if (localStorage.getItem('tc-theme') === 'light') {
            document.documentElement.dataset.theme = 'light';
        }
    } catch (_) { /* The default theme also works without storage. */ }
</script>
<link rel="stylesheet" href="/styles/site-theme.min.css?v=20261212-click-spark-2" />
<script src="/scripts/site-theme.min.js?v=20261212-click-spark-2" defer></script>
