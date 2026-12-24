<?php if (in_array(parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), ['/free-tools/', '/blog/'], true)): ?>
<aside class="tc-tool-links" aria-label="Project planning">
    <h2><?= ($GLOBALS['tc_cms_page'] ?? '') === 'blog' ? 'Try the numbers behind our guides' : 'Free project planning calculators' ?></h2>
    <p>Adjust example figures in your browser to compare project scope, annual costs and time saved.</p>
    <a href="/ai-automation-agency/#automation-calculator">AI automation ROI calculator</a>
    <a href="/services/ai-chatbot-development/#chatbot-calculator">Chatbot savings calculator</a>
    <a href="/blog/how-much-does-an-app-cost-uk/#app-calculator">UK app cost calculator</a>
    <a href="/frontend-development/#website-calculator">Website budget calculator</a>
    <p>See how we tested <a href="/frontend-development/#performance-study">Terra Desk page speed</a> or compare <a href="/blog/how-to-add-a-free-ai-chat-to-your-website/#inbox-comparison">Terra Desk and Chatwoot</a>.</p>
</aside>
<?php endif; ?>
<div class="footer-background">
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <img src="/images/img-svg/logo.svg?v=20261205-vector2" alt="<?= tc_cms_attribute('global.footer.f0001') ?>" width="200" height="50" loading="lazy" <?= tc_cms_bindings(['alt' => 'global.footer.f0001']) ?>/>
                <p class="footer-tagline"<?= tc_cms_attrs('global.footer.f0002', 'v1') ?>><?= tc_cms_content('global.footer.f0002', 'v1') ?></p>
                <div class="footer-contact-info">
                    <p><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 512 512"><use href="/images/img-svg/site-icons.svg#mail"></use></svg> <a
                            href="<?= tc_cms_attribute('global.footer.f0003') ?>"<?= tc_cms_attrs('global.footer.f0004', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0003']) ?>><?= tc_cms_content('global.footer.f0004', 'v1') ?></a></p>
                    <p><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 384 512"><use href="/images/img-svg/site-icons.svg#location"></use></svg><span<?= tc_cms_attrs('global.footer.f0005', 'v1') ?>><?= tc_cms_content('global.footer.f0005', 'v1') ?></span></p>
                    <p><a class="tc-google-review" href="https://g.page/r/CUpqc3ZqBuNKEAI/review" target="_blank" rel="noopener noreferrer">Review Terra Connect on Google</a></p>
                </div>
                <div class="footer-social">
                    <a href="<?= tc_cms_attribute('global.footer.f0006') ?>" aria-label="Facebook" rel="noopener noreferrer"
                        target="_blank"<?= tc_cms_bindings(['href' => 'global.footer.f0006']) ?>><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 320 512"><use href="/images/img-svg/site-icons.svg#facebook"></use></svg></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0007') ?>" aria-label="LinkedIn"
                        rel="noopener noreferrer" target="_blank"<?= tc_cms_bindings(['href' => 'global.footer.f0007']) ?>><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 448 512"><use href="/images/img-svg/site-icons.svg#linkedin"></use></svg></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0008') ?>" aria-label="X" rel="noopener noreferrer"
                        target="_blank"<?= tc_cms_bindings(['href' => 'global.footer.f0008']) ?>><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 512 512"><use href="/images/img-svg/site-icons.svg#x"></use></svg></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0009') ?>" aria-label="Instagram"
                        rel="noopener noreferrer" target="_blank"<?= tc_cms_bindings(['href' => 'global.footer.f0009']) ?>><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 448 512"><use href="/images/img-svg/site-icons.svg#instagram"></use></svg></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0010') ?>" aria-label="Telegram" rel="noopener noreferrer"
                        target="_blank"<?= tc_cms_bindings(['href' => 'global.footer.f0010']) ?>><svg class="footer-icon" aria-hidden="true" focusable="false" viewBox="0 0 496 512"><use href="/images/img-svg/site-icons.svg#telegram"></use></svg></a>
                </div>
            </div>

            <div class="footer-column">
                <h3<?= tc_cms_attrs('global.footer.f0011', 'v1') ?>><?= tc_cms_content('global.footer.f0011', 'v1') ?></h3>
                <nav aria-label="Footer services">
                    <a href="<?= tc_cms_attribute('global.footer.f0076') ?>"<?= tc_cms_attrs('global.footer.f0077', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0076']) ?>><?= tc_cms_content('global.footer.f0077', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0012') ?>"<?= tc_cms_attrs('global.footer.f0013', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0012']) ?>><?= tc_cms_content('global.footer.f0013', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0014') ?>"<?= tc_cms_attrs('global.footer.f0015', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0014']) ?>><?= tc_cms_content('global.footer.f0015', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0016') ?>"<?= tc_cms_attrs('global.footer.f0017', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0016']) ?>><?= tc_cms_content('global.footer.f0017', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0018') ?>"<?= tc_cms_attrs('global.footer.f0019', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0018']) ?>><?= tc_cms_content('global.footer.f0019', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0020') ?>"<?= tc_cms_attrs('global.footer.f0021', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0020']) ?>><?= tc_cms_content('global.footer.f0021', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0022') ?>"<?= tc_cms_attrs('global.footer.f0023', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0022']) ?>><?= tc_cms_content('global.footer.f0023', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0024') ?>"<?= tc_cms_attrs('global.footer.f0025', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0024']) ?>><?= tc_cms_content('global.footer.f0025', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0070') ?>"<?= tc_cms_attrs('global.footer.f0071', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0070']) ?>><?= tc_cms_content('global.footer.f0071', 'v1') ?></a>
                </nav>
            </div>

            <div class="footer-column">
                <h3<?= tc_cms_attrs('global.footer.f0026', 'v1') ?>><?= tc_cms_content('global.footer.f0026', 'v1') ?></h3>
                <nav aria-label="Footer company">
                    <a href="<?= tc_cms_attribute('global.footer.f0027') ?>"<?= tc_cms_attrs('global.footer.f0028', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0027']) ?>><?= tc_cms_content('global.footer.f0028', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0029') ?>"<?= tc_cms_attrs('global.footer.f0030', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0029']) ?>><?= tc_cms_content('global.footer.f0030', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0031') ?>"<?= tc_cms_attrs('global.footer.f0032', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0031']) ?>><?= tc_cms_content('global.footer.f0032', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0033') ?>"<?= tc_cms_attrs('global.footer.f0034', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0033']) ?>><?= tc_cms_content('global.footer.f0034', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0035') ?>"<?= tc_cms_attrs('global.footer.f0036', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0035']) ?>><?= tc_cms_content('global.footer.f0036', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0037') ?>"<?= tc_cms_attrs('global.footer.f0038', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0037']) ?>><?= tc_cms_content('global.footer.f0038', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0072') ?>"<?= tc_cms_attrs('global.footer.f0073', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0072']) ?>><?= tc_cms_content('global.footer.f0073', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0074') ?>"<?= tc_cms_attrs('global.footer.f0075', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0074']) ?>><?= tc_cms_content('global.footer.f0075', 'v1') ?></a>
                </nav>
            </div>

            <div class="footer-column">
                <h3<?= tc_cms_attrs('global.footer.f0039', 'v1') ?>><?= tc_cms_content('global.footer.f0039', 'v1') ?></h3>
                <nav aria-label="Footer legal">
                    <a href="<?= tc_cms_attribute('global.footer.f0040') ?>"<?= tc_cms_attrs('global.footer.f0041', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0040']) ?>><?= tc_cms_content('global.footer.f0041', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0042') ?>"<?= tc_cms_attrs('global.footer.f0043', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0042']) ?>><?= tc_cms_content('global.footer.f0043', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0044') ?>"<?= tc_cms_attrs('global.footer.f0045', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0044']) ?>><?= tc_cms_content('global.footer.f0045', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0046') ?>"<?= tc_cms_attrs('global.footer.f0047', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0046']) ?>><?= tc_cms_content('global.footer.f0047', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0048') ?>"<?= tc_cms_attrs('global.footer.f0049', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0048']) ?>><?= tc_cms_content('global.footer.f0049', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0050') ?>"<?= tc_cms_attrs('global.footer.f0051', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0050']) ?>><?= tc_cms_content('global.footer.f0051', 'v1') ?></a>
                    <a href="<?= tc_cms_attribute('global.footer.f0052') ?>"<?= tc_cms_attrs('global.footer.f0053', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0052']) ?>><?= tc_cms_content('global.footer.f0053', 'v1') ?></a>
                </nav>
            </div>
        </div>

        <div class="footer-policy-links">
            <a href="<?= tc_cms_attribute('global.footer.f0054') ?>"<?= tc_cms_attrs('global.footer.f0055', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0054']) ?>><?= tc_cms_content('global.footer.f0055', 'v1') ?></a>
            <span class="footer-policy-separator">&bull;</span>
            <a href="<?= tc_cms_attribute('global.footer.f0056') ?>"<?= tc_cms_attrs('global.footer.f0057', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0056']) ?>><?= tc_cms_content('global.footer.f0057', 'v1') ?></a>
            <span class="footer-policy-separator">&bull;</span>
            <a href="<?= tc_cms_attribute('global.footer.f0058') ?>"<?= tc_cms_attrs('global.footer.f0059', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0058']) ?>><?= tc_cms_content('global.footer.f0059', 'v1') ?></a>
            <span class="footer-policy-separator">&bull;</span>
            <a href="<?= tc_cms_attribute('global.footer.f0060') ?>"<?= tc_cms_attrs('global.footer.f0061', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0060']) ?>><?= tc_cms_content('global.footer.f0061', 'v1') ?></a>
            <span class="footer-policy-separator">&bull;</span>
            <a href="<?= tc_cms_attribute('global.footer.f0062') ?>"<?= tc_cms_attrs('global.footer.f0063', 'v1') ?><?= tc_cms_bindings(['href' => 'global.footer.f0062']) ?>><?= tc_cms_content('global.footer.f0063', 'v1') ?></a>
        </div>
        <div class="copyright">
            <p<?= tc_cms_attrs('global.footer.f0064', 'v1') ?>><?= tc_cms_content('global.footer.f0064', 'v1') ?></p>
            <p<?= tc_cms_attrs('global.footer.f0065', 'v1') ?>><?= tc_cms_content('global.footer.f0065', 'v1') ?></p>
        </div>
    </footer>
</div>

<!-- Initial consent markup is available before the deferred site script.
     Keep the copy aligned with buildCookieBanner's standalone-page fallback. -->
<div id="cookieConsent" class="cookie-consent" role="dialog" aria-label="Cookie consent" style="display: none">
    <div class="cookie-consent-content">
        <p<?= tc_cms_attrs('global.footer.f0067', 'v1') ?>><?= tc_cms_content('global.footer.f0067', 'v1') ?></p>
        <div class="cookie-consent-buttons">
            <button id="cookieAccept" class="btn cookie-btn-accept" type="button"<?= tc_cms_attrs('global.footer.f0068', 'v1') ?>><?= tc_cms_content('global.footer.f0068', 'v1') ?></button>
            <button id="cookieDecline" class="btn cookie-btn-decline" type="button"<?= tc_cms_attrs('global.footer.f0069', 'v1') ?>><?= tc_cms_content('global.footer.f0069', 'v1') ?></button>
        </div>
    </div>
</div>
<script>
(function () {
    var stored = /(?:^|;\s*)tc_cookie_consent=(accepted|declined)(?:;|$)/.test(document.cookie);
    if (!stored) {
        try {
            var legacy = localStorage.getItem('tc_cookie_consent');
            stored = legacy === 'accepted' || legacy === 'declined';
        } catch (_) {}
    }
    if (!stored) document.getElementById('cookieConsent').style.display = 'flex';
})();
</script>
<!-- Live chat: Terraconnect Chat (chat.terraconnect.co.uk), replaces Chatwoot -->
<script src="https://chat.terraconnect.co.uk/widget.js" fetchpriority="low" data-site="tc_4H0LRYjDY-n4a6nv" async></script>
