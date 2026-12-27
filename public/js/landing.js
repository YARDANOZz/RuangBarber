(function () {
    'use strict';

    const nav = document.getElementById('siteNav');
    const burger = document.getElementById('navBurger');
    const mobileMenu = document.getElementById('mobileMenu');

    function onScroll() {
        if (!nav) {
            return;
        }
        nav.classList.toggle('is-scrolled', window.scrollY > 40);
    }

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    if (burger && mobileMenu && nav) {
        function closeMenu() {
            mobileMenu.classList.remove('open');
            nav.classList.remove('menu-open');
            burger.setAttribute('aria-expanded', 'false');
            burger.innerHTML = '<i class="bi bi-list"></i>';
            onScroll();
        }

        burger.addEventListener('click', function () {
            const open = !mobileMenu.classList.contains('open');
            mobileMenu.classList.toggle('open', open);
            nav.classList.toggle('menu-open', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            burger.innerHTML = '<i class="bi ' + (open ? 'bi-x-lg' : 'bi-list') + '"></i>';
        });

        mobileMenu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
    }

    // Gallery lightbox
    const galleryButtons = Array.from(document.querySelectorAll('[data-lightbox]'));
    const lightbox = document.getElementById('lightbox');

    if (lightbox && galleryButtons.length) {
        const image = lightbox.querySelector('[data-lightbox-img]');
        const caption = lightbox.querySelector('[data-lightbox-caption]');
        let current = 0;

        function render(index) {
            current = (index + galleryButtons.length) % galleryButtons.length;
            const btn = galleryButtons[current];
            image.src = btn.dataset.lightbox;
            image.alt = btn.dataset.lightboxCaption || 'Galeri Ruang Barber';
            caption.textContent = btn.dataset.lightboxCaption || '';
        }

        function openLightbox(index) {
            render(index);
            lightbox.classList.add('open');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            lightbox.classList.remove('open');
            document.body.style.overflow = '';
        }

        galleryButtons.forEach(function (btn, index) {
            btn.addEventListener('click', function () {
                openLightbox(index);
            });
        });

        const closeBtn = lightbox.querySelector('[data-lightbox-close]');
        const prevBtn = lightbox.querySelector('[data-lightbox-prev]');
        const nextBtn = lightbox.querySelector('[data-lightbox-next]');

        if (closeBtn) {
            closeBtn.addEventListener('click', closeLightbox);
        }
        if (prevBtn) {
            prevBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                render(current - 1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                render(current + 1);
            });
        }

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!lightbox.classList.contains('open')) {
                return;
            }

            if (event.key === 'Escape') {
                closeLightbox();
            } else if (event.key === 'ArrowLeft') {
                render(current - 1);
            } else if (event.key === 'ArrowRight') {
                render(current + 1);
            }
        });
    }

    // Scroll reveal
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach(function (el) {
            observer.observe(el);
        });
    } else {
        revealEls.forEach(function (el) {
            el.classList.add('is-visible');
        });
    }
})();
