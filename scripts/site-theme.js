(function () {
    'use strict';

    const root = document.documentElement;
    const button = document.querySelector('.tc-theme-toggle');
    const themeColor = document.querySelector('meta[name="theme-color"]');
    const defaultColor = themeColor?.content;
    const key = 'tc-theme';

    function applyTheme(light) {
        if (light) root.dataset.theme = 'light';
        else delete root.dataset.theme;

        if (themeColor) themeColor.content = light ? '#f8f7f3' : defaultColor;
        if (button) {
            const label = light ? 'Switch to dark mode' : 'Switch to light mode';
            button.setAttribute('aria-label', label);
            button.title = label;
        }
    }

    function readPreference() {
        try {
            applyTheme(localStorage.getItem(key) === 'light');
        } catch (_) {
            applyTheme(root.dataset.theme === 'light');
        }
    }

    readPreference();
    if (button) {
        button.hidden = false;
        button.addEventListener('click', function () {
            const light = root.dataset.theme !== 'light';
            applyTheme(light);
            try {
                localStorage.setItem(key, light ? 'light' : 'dark');
            } catch (_) { /* The current page can still be switched. */ }
        });
    }

    window.addEventListener('storage', function (event) {
        if (event.key === key || event.key === null) readPreference();
    });
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) readPreference();
    });
})();
