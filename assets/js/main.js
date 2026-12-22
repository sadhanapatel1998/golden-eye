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

    // Interactive Try-On Hero Slider & Model Face Overlay
    if (typeof Swiper !== 'undefined' && document.getElementById('geTryOnSwiper')) {
        new Swiper('#geTryOnSwiper', {
            slidesPerView: 2.1,
            spaceBetween: 10,
            navigation: {
                nextEl: '.ge-tryon-next',
                prevEl: '.ge-tryon-prev',
            },
            breakpoints: {
                576: { slidesPerView: 3, spaceBetween: 12 },
                992: { slidesPerView: 3.3, spaceBetween: 12 },
                1200: { slidesPerView: 4, spaceBetween: 12 },
            },
        });
    }

    const tryOnCards = document.querySelectorAll('.ge-tryon-card');
    const overlayWrap = document.getElementById('geTryOnOverlayWrap');
    const overlayImg = document.getElementById('geTryOnOverlayImg');
    const activeName = document.getElementById('geTryOnActiveName');
    const activeShape = document.getElementById('geTryOnActiveShape');
    const detailLink = document.getElementById('geTryOnDetailLink');
    const enquireBtn = document.getElementById('geTryOnEnquireBtn');
    const kickerEl = document.getElementById('geHeroTaglineKicker');
    const titleEl = document.getElementById('geHeroTaglineTitle');
    const subEl = document.getElementById('geHeroTaglineSub');

    if (tryOnCards.length && overlayImg) {
        const selectTryOnFrame = (card) => {
            tryOnCards.forEach((c) => c.classList.remove('active'));
            card.classList.add('active');

            const d = card.dataset;
            if (overlayWrap && overlayImg.getAttribute('src') !== d.frameSvg) {
                overlayWrap.classList.add('is-swapping');
                setTimeout(() => {
                    overlayImg.src = d.frameSvg;
                    overlayImg.alt = `${d.frameName} on model`;
                    overlayWrap.classList.remove('is-swapping');
                }, 130);
            }

            if (activeName) activeName.textContent = d.frameName || '';
            if (activeShape) activeShape.textContent = `${d.frameShape || ''} Silhouette`;
            if (detailLink && d.frameSlug) detailLink.href = `product-details.php?slug=${encodeURIComponent(d.frameSlug)}`;

            if (kickerEl) kickerEl.textContent = d.frameKicker || '';
            if (titleEl && d.frameHeadline) titleEl.innerHTML = d.frameHeadline;
            if (subEl) subEl.textContent = d.frameTagline || '';

            if (enquireBtn) {
                enquireBtn.dataset.productId = d.frameId || '';
                enquireBtn.dataset.productName = d.frameName || '';
                enquireBtn.dataset.productImage = d.frameImg || '';
            }
        };

        tryOnCards.forEach((card) => {
            card.addEventListener('mouseenter', () => selectTryOnFrame(card));
            card.addEventListener('click', () => selectTryOnFrame(card));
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
