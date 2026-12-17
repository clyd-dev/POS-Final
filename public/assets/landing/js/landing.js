(function () {
    'use strict';

    var header = document.getElementById('siteHeader');
    var toggle = document.getElementById('navToggle');
    var navLinks = document.getElementById('navLinks');

    // Mobile navigation
    if (toggle && navLinks) {
        var setMenuState = function (open) {
            navLinks.classList.toggle('open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.innerHTML = open
                ? '<i class="fas fa-xmark"></i>'
                : '<i class="fas fa-bars"></i>';
        };

        toggle.addEventListener('click', function () {
            setMenuState(!navLinks.classList.contains('open'));
        });

        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setMenuState(false);
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                setMenuState(false);
            }
        });

        document.addEventListener('click', function (event) {
            if (
                navLinks.classList.contains('open') &&
                !navLinks.contains(event.target) &&
                !toggle.contains(event.target)
            ) {
                setMenuState(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 1020) {
                setMenuState(false);
            }
        });
    }

    // Solid header after scrolling
    if (header) {
        var onScroll = function () {
            header.classList.toggle('scrolled', window.scrollY > 14);
        };

        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // Reveal-on-scroll animations.
    // The `js` class is added here (not in the HTML) so content stays visible
    // if this script fails to load.
    document.documentElement.classList.add('js');

    var reveals = document.querySelectorAll('.reveal');
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!('IntersectionObserver' in window) || reduceMotion) {
        reveals.forEach(function (el) {
            el.classList.add('visible');
        });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        reveals.forEach(function (el) {
            observer.observe(el);
        });
    }
})();
