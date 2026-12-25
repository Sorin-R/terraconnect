<?php
// The shared theme stylesheet draws the loader before the body is parsed.
// Only enable it with JavaScript, with a five-second cap and a bfcache reset.
?>
<script>
(() => {
    const root = document.documentElement;
    if (document.readyState === 'complete' || root.classList.contains('tc-loading')) return;

    root.classList.add('tc-loading');
    const timer = setTimeout(finish, 5000);
    function finish() {
        clearTimeout(timer);
        window.removeEventListener('load', finish);
        window.removeEventListener('pageshow', finish);
        root.classList.add('tc-loaded');
        setTimeout(() => root.classList.remove('tc-loading', 'tc-loaded'), 500);
    }
    window.addEventListener('load', finish);
    window.addEventListener('pageshow', finish);
})();
</script>
