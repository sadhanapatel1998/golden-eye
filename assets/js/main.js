/**
 * Golden Eye - Core UI Initialization (Header scroll, Tooltips, Sliders, Lightbox)
 */
document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('geMainHeader');
    const scrollTopBtn = document.getElementById('geScrollTopBtn');

    // Sticky Header & Scroll-to-Top visibility
    const onScroll = () => {
        const y = window.scrollY || window.pageYOffset;
        if (header) {
            header.classList.toggle('is-scrolled', y > 40);
        }
        if (scrollTopBtn) {
            scrollTopBtn.classList.toggle('visible', y > 420);
        }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (scrollTopBtn) {
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Bootstrap Tooltips
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new bootstrap.Tooltip(el);
        });
    }

    // Hero Swiper
    if (typeof Swiper !== 'undefined' && document.getElementById('geHeroSwiper')) {
        const counterEl = document.getElementById('geHeroCounter');
        const progressEl = document.getElementById('geHeroProgressBar');

        const heroSwiper = new Swiper('#geHeroSwiper', {
            loop: true,
            speed: 850,
            effect: 'fade',
            fadeEffect: { crossFade: true },
            autoplay: {
                delay: 5500,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.ge-hero-next',
                prevEl: '.ge-hero-prev',
            },
            on: {
                slideChange(swiper) {
                    const idx = (swiper.realIndex ?? 0) + 1;
                    const total = 3;
                    if (counterEl) {
                        counterEl.textContent = `0${idx} / 0${total}`;
                    }
                    if (progressEl) {
                        progressEl.style.width = `${(idx / total) * 100}%`;
                    }
                },
            },
        });
    }

    // Frame Shapes Swiper
    if (typeof Swiper !== 'undefined' && document.getElementById('geShapesSwiper')) {
        new Swiper('#geShapesSwiper', {
            slidesPerView: 1.4,
            spaceBetween: 16,
            loop: true,
            navigation: {
                nextEl: '.ge-shape-next',
                prevEl: '.ge-shape-prev',
            },
            breakpoints: {
                576: { slidesPerView: 2.3, spaceBetween: 18 },
                768: { slidesPerView: 3.2, spaceBetween: 20 },
                1024: { slidesPerView: 4.5, spaceBetween: 22 },
                1280: { slidesPerView: 5.5, spaceBetween: 24 },
            },
        });
    }

    // GLightbox Gallery
    if (typeof GLightbox !== 'undefined') {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
        });
    }
});
