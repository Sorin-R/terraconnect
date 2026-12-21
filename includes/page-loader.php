<?php
// The shared theme stylesheet draws the loader before the body is parsed.
// Only enable it with JavaScript, with a five-second cap and a bfcache reset.
?>
<script>
(function () {
    var root = document.documentElement;
    if (root.classList.contains('tc-loading')) return;
    root.classList.add('tc-loading');
    var done = false;
    function finish() {
        if (done) return;
        done = true;
        root.classList.add('tc-loaded');
        setTimeout(function () {
            root.classList.remove('tc-loading', 'tc-loaded');
        }, 500);
    }
    if (document.readyState === 'complete') { finish(); return; }
    window.addEventListener('load', finish);
    window.addEventListener('pageshow', function (e) { if (e.persisted) finish(); });
    setTimeout(finish, 5000);
})();
</script>
