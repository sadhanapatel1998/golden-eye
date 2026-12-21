/**
 * Golden Eye - Featured Tabs, Product Details Gallery, & Catalogue Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
    // Homepage Featured Category Tabs
    const tabButtons = document.querySelectorAll('[data-tab-filter]');
    const featuredCols = document.querySelectorAll('.ge-featured-col');

    if (tabButtons.length && featuredCols.length) {
        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                tabButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.dataset.tabFilter;
                featuredCols.forEach((col) => {
                    const cat = col.dataset.category;
                    const gender = col.dataset.gender;
                    const show =
                        filter === 'all' ||
                        filter === cat ||
                        filter === gender ||
                        ((filter === 'men' || filter === 'women') && gender === 'unisex');
                    col.classList.toggle('d-none', !show);
                });
            });
        });
    }

    // Product Details Thumbnail Switcher
    const mainImg = document.getElementById('geDetailMainImg');
    const mainLightboxLink = document.getElementById('geDetailLightboxLink');
    const thumbs = document.querySelectorAll('.ge-detail-thumb');

    if (mainImg && thumbs.length) {
        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                thumbs.forEach((t) => t.classList.remove('active'));
                thumb.classList.add('active');
                const src = thumb.dataset.fullSrc || thumb.src;
                mainImg.src = src;
                if (mainLightboxLink) {
                    mainLightboxLink.href = src;
                }
            });
        });
    }

    // Gallery Page Filter Pills
    const galleryFilterBtns = document.querySelectorAll('[data-gallery-filter]');
    const galleryCards = document.querySelectorAll('[data-gallery-cat]');
    if (galleryFilterBtns.length && galleryCards.length) {
        galleryFilterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                galleryFilterBtns.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const target = btn.dataset.galleryFilter;
                galleryCards.forEach((card) => {
                    const match = target === 'all' || card.dataset.galleryCat === target;
                    card.classList.toggle('d-none', !match);
                });
            });
        });
    }
});
