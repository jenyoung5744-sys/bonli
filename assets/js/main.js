(function () {
    'use strict';

    // ---- Mobile menu toggle ----
    var menuToggle = document.querySelector('.menu-toggle');
    var primaryNav = document.querySelector('.primary-nav');

    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = primaryNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            menuToggle.setAttribute('aria-label', isOpen ? '메뉴 닫기' : '메뉴 열기');
        });
    }

    // ---- Nav item toggle (mega dropdown on click, for touch/keyboard + mobile accordion) ----
    var navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            var item = link.closest('.nav-item');
            var wasOpen = item.classList.contains('is-open');

            document.querySelectorAll('.nav-item.is-open').forEach(function (openItem) {
                if (openItem !== item) {
                    openItem.classList.remove('is-open');
                    openItem.querySelector('.nav-link').setAttribute('aria-expanded', 'false');
                }
            });

            item.classList.toggle('is-open', !wasOpen);
            link.setAttribute('aria-expanded', wasOpen ? 'false' : 'true');
        });
    });

    // ---- Hero carousel ----
    var track = document.getElementById('hero-track');
    var dots = document.querySelectorAll('.hero-dot');
    var slides = track ? track.querySelectorAll('.hero-slide') : [];
    var currentIndex = 0;
    var autoplayTimer = null;

    function goToSlide(index) {
        if (!track || !slides.length) return;
        currentIndex = (index + slides.length) % slides.length;
        track.style.transform = 'translateX(-' + (currentIndex * 100) + '%)';

        slides.forEach(function (slide, i) {
            slide.classList.toggle('is-active', i === currentIndex);
        });
        dots.forEach(function (dot, i) {
            dot.classList.toggle('is-active', i === currentIndex);
        });
    }

    function startAutoplay() {
        stopAutoplay();
        autoplayTimer = window.setInterval(function () {
            goToSlide(currentIndex + 1);
        }, 6000);
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            window.clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    if (track && slides.length > 1) {
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                goToSlide(parseInt(dot.dataset.slideIndex, 10));
                startAutoplay();
            });
        });

        var prevBtn = document.getElementById('hero-prev');
        var nextBtn = document.getElementById('hero-next');

        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                goToSlide(currentIndex - 1);
                startAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                goToSlide(currentIndex + 1);
                startAutoplay();
            });
        }

        var hero = document.querySelector('.hero');
        hero.addEventListener('mouseenter', stopAutoplay);
        hero.addEventListener('mouseleave', startAutoplay);

        startAutoplay();
    }

    // ---- Scroll-to-top floating button ----
    var scrollTopBtn = document.getElementById('scroll-top-btn');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function () {
            scrollTopBtn.classList.toggle('is-visible', window.scrollY > 480);
        });

        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
})();
