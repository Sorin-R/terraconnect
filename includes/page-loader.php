<?php
/*
 * Page loader. Included from favicon.php, so every public page gets it in <head>.
 * Drawn with pseudo-elements on <html>, so it covers the page before <body>
 * is parsed and needs no markup or extra request. It only appears when
 * JavaScript runs (the script adds html.tc-loading), and it always clears:
 * on window load, on back/forward cache restore, or after a 5 second cap.
 */
?>
<style id="tc-page-loader-css">
html.tc-loading::before,
html.tc-loading::after {
    content: '';
    position: fixed;
    z-index: 2147483000;
    pointer-events: none;
    transition: opacity .45s ease, visibility 0s linear .45s;
}
html.tc-loading::before {
    inset: 0;
    background:
        url('/images/img-svg/logo.svg?v=20261205-vector2') center calc(50% - 18px) / min(260px, 62vw) auto no-repeat,
        radial-gradient(circle at 50% 46%, rgba(70, 87, 237, .32), rgba(61, 52, 139, .14) 34%, transparent 62%),
        #050517;
    animation: tc-loader-breathe 1.8s ease-in-out infinite;
}
html.tc-loading::after {
    left: 50%;
    top: calc(50% + min(260px, 62vw) * .125 + 6px);
    width: min(180px, 44vw);
    height: 3px;
    margin-left: calc(min(180px, 44vw) / -2);
    border-radius: 3px;
    background:
        linear-gradient(90deg, transparent, #7678ED 30%, #F7B801 50%, #7678ED 70%, transparent) 0 0 / 50% 100% no-repeat,
        rgba(251, 250, 255, .12);
    animation: tc-loader-sweep 1.15s cubic-bezier(.45, 0, .55, 1) infinite;
}
html.tc-loaded::before,
html.tc-loaded::after {
    opacity: 0;
    visibility: hidden;
}
@keyframes tc-loader-breathe {
    0%, 100% { background-size: min(260px, 62vw) auto, 100% 100%, auto; }
    50% { background-size: min(272px, 65vw) auto, 100% 100%, auto; }
}
@keyframes tc-loader-sweep {
    0% { background-position: -100% 0, 0 0; }
    100% { background-position: 200% 0, 0 0; }
}
@media (prefers-reduced-motion: reduce) {
    html.tc-loading::before { animation: none; }
    html.tc-loading::after { animation: none; background-position: 50% 0, 0 0; }
}
@media print {
    html.tc-loading::before,
    html.tc-loading::after { display: none; }
}
</style>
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
