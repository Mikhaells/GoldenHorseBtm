(function () {
    var revealItems = document.querySelectorAll('[data-reveal]');
    if (revealItems.length && document.documentElement.classList.contains('motion-ready')) {
        document.querySelectorAll('[data-stagger]').forEach(function (group) {
            var step = parseInt(group.getAttribute('data-stagger'), 10) || 85;
            group.querySelectorAll(':scope > [data-reveal]').forEach(function (item, index) {
                item.style.setProperty('--reveal-delay', Math.min(index * step, 600) + 'ms');
            });
        });

        var revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -12% 0px' });

        revealItems.forEach(function (item) {
            revealObserver.observe(item);
        });
    }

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
