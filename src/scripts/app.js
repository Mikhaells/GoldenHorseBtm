(function () {
    var root = document.documentElement;
    var STORAGE_KEY = 'goldenhorse-theme';

    function currentTheme() {
        var stored = localStorage.getItem(STORAGE_KEY);
        if (stored === 'light' || stored === 'dark') return stored;
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function syncToggleIcon(theme) {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
            var iconDark = btn.querySelector('[data-theme-icon="dark"]');
            var iconLight = btn.querySelector('[data-theme-icon="light"]');
            if (iconDark) iconDark.classList.toggle('hidden', theme !== 'dark');
            if (iconLight) iconLight.classList.toggle('hidden', theme !== 'light');
        });
    }

    function applyTheme(theme, persist) {
        root.classList.toggle('dark', theme === 'dark');
        syncToggleIcon(theme);
        if (persist) {
            try {
                localStorage.setItem(STORAGE_KEY, theme);
            } catch (e) {}
        }
    }

    function initTheme() {
        var theme = currentTheme();
        applyTheme(theme, false);

        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var next = root.classList.contains('dark') ? 'light' : 'dark';
                applyTheme(next, true);
            });
        });
    }

    initTheme();

    var navbar = document.getElementById('site-nav');
    if (!navbar) return;

    var toggle = navbar.querySelector('[data-nav-toggle]');
    var panel = document.getElementById('mobile-menu');
    var navIsOpen = function () { return false; };

    if (toggle && panel) {
        var iconOpen = toggle.querySelector('[data-nav-icon="open"]');
        var iconClose = toggle.querySelector('[data-nav-icon="close"]');

        var setOpen = function (open) {
            panel.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
            if (iconOpen) iconOpen.classList.toggle('hidden', open);
            if (iconClose) iconClose.classList.toggle('hidden', !open);
        };

        navIsOpen = function () { return !panel.classList.contains('hidden'); };

        toggle.addEventListener('click', function () {
            setOpen(panel.classList.contains('hidden'));
        });

        panel.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setOpen(false);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && navIsOpen()) {
                setOpen(false);
                toggle.focus();
            }
        });

        var desktop = window.matchMedia('(min-width: 768px)');
        desktop.addEventListener('change', function (event) {
            if (event.matches) setOpen(false);
        });
    }

    var THRESHOLD = 8;
    var lastY = window.scrollY;

    function sync() {
        var y = window.scrollY;

        if (navIsOpen()) {
            navbar.classList.remove('is-hidden');
            lastY = y;
            return;
        }

        var docH = document.documentElement.scrollHeight;
        var vh = window.innerHeight;
        var atTop = y <= 12;
        var nearBottom = y + vh >= docH - 2;
        var noScroll = docH <= vh;
        var goingDown = y > lastY;

        if (Math.abs(y - lastY) > THRESHOLD || atTop || noScroll) {
            if (atTop || noScroll) {
                navbar.classList.remove('is-hidden');
            } else {
                navbar.classList.toggle('is-hidden', goingDown && !nearBottom);
            }
        }

        lastY = y;
    }

    window.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    window.addEventListener('load', sync);
    requestAnimationFrame(sync);
})();
