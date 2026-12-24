<?php
$pageTitle = "GOLDEN EYE | A Signature Eyewear Boutique";
$metaDescription = "Golden Eye is a luxury eyewear and optical fashion boutique offering curated eyeglasses, designer sunglasses, and contact lenses by enquiry.";
$activePage = "home";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$featuredProducts = array_values(array_filter($products, static fn($p) => !empty($p['featured'])));

ob_start();
?>

<!-- SECTION 1: FULL-WIDTH LUXURY HERO BANNER SLIDER -->
<?php
$heroBanners = [
    [
        'desktop' => 'assets/images/hero/banner-1.jpg',
        'mobile'  => 'assets/images/hero/m-banner-1.jpg',
        'alt'     => 'Vision Meets Signature Style — Golden Eye',
    ],
    [
        'desktop' => 'assets/images/hero/banner-2.jpg',
        'mobile'  => 'assets/images/hero/m-banner-2.jpg',
        'alt'     => 'Golden Eye Eyeglasses Campaign',
    ],
    [
        'desktop' => 'assets/images/hero/banner-3.jpg',
        'mobile'  => 'assets/images/hero/m-banner-3.jpg',
        'alt'     => 'Golden Eye Sunglasses Campaign',
    ],
];
?>
<section class="ge-hero ge-banner-hero" aria-label="Featured Eyewear Campaigns">
    <div class="swiper ge-hero-swiper" id="geHeroSwiper">
        <div class="swiper-wrapper">
            <?php foreach ($heroBanners as $banner): ?>
                <div class="swiper-slide ge-banner-slide ge-banner-slide-graphic">
                    <picture class="d-block w-100">
                        <source media="(max-width: 767.98px)" srcset="<?= e($banner['mobile']); ?>">
                        <img src="<?= e($banner['desktop']); ?>" alt="<?= e($banner['alt']); ?>" class="ge-banner-img">
                    </picture>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Slider Controls -->
        <button type="button" class="ge-hero-nav-btn ge-hero-arrow-prev ge-hero-prev" aria-label="Previous slide">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" class="ge-hero-nav-btn ge-hero-arrow-next ge-hero-next" aria-label="Next slide">
            <i class="bi bi-chevron-right"></i>
        </button>
        <div class="swiper-pagination ge-hero-pagination"></div>
    </div>
</section>

<!-- SECTION 2: ANIMATED BRAND MARQUEE -->
<div class="ge-marquee-strip" aria-label="Golden Eye Highlights">
    <div class="ge-marquee-track">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <span class="ge-marquee-item">M3M URBANA PREMIUM, SECTOR 67 &bull; GURUGRAM &bull; SINCE 2019 &bull; FREE CERTIFIED EYE TEST &bull; GOLDEN EYE &bull;</span>
        <?php endfor; ?>
    </div>
</div>

<!-- SECTION 3: EXPLORE EYEWEAR CATEGORIES (4-Column Oval Capsule Showcase) -->
<section class="bg-white ge-capsule-section ge-reveal-section">
    <div class="ge-capsule-ambient" aria-hidden="true"></div>
    <div class="container-xl position-relative z-2">
        <div class="text-center mx-auto mb-5">
            <div class="ge-kicker-lined mb-2">
                <span class="ge-kicker-line"></span>
                <span class="ge-kicker">CURATED CATEGORIES</span>
                <span class="ge-kicker-line"></span>
            </div>
            <h2 class="ge-section-title mb-2">Your Style. Your <span class="ge-italic-plum">Perspective.</span></h2>
            <p class="text-muted mb-0">Explore our handpicked eyewear collections for every look, need, and occasion.</p>
        </div>

        <?php
        $capsuleCategories = [
            [
                'theme' => 'gold',
                'icon'  => 'bi-sun',
                'title' => 'Sunglasses',
                'sub'   => 'Polarized &amp; UV-protected for everyday style',
                'url'   => 'sunglasses.php',
                'img'   => file_exists(__DIR__ . '/assets/images/categories/sunglasses.jpg') ? 'assets/images/categories/sunglasses.jpg' : 'https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'theme' => 'plum',
                'icon'  => 'bi-eyeglasses',
                'title' => 'Eyeglasses',
                'sub'   => 'Lightweight, durable &amp; crafted for clarity',
                'url'   => 'eyeglasses.php',
                'img'   => file_exists(__DIR__ . '/assets/images/categories/eyeglasses.jpg') ? 'assets/images/categories/eyeglasses.jpg' : 'https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'theme' => 'gold',
                'icon'  => 'bi-droplet',
                'title' => 'Contact Lenses',
                'sub'   => 'All-day comfort with breathable hydration',
                'url'   => 'contact-lenses.php',
                'img'   => file_exists(__DIR__ . '/assets/images/categories/contact-lenses.jpg') ? 'assets/images/categories/contact-lenses.jpg' : 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'theme' => 'plum',
                'icon'  => 'bi-gem',
                'title' => 'Premium Collection',
                'sub'   => 'Designer frames for a bold &amp; refined look',
                'url'   => 'collections.php',
                'img'   => file_exists(__DIR__ . '/assets/images/categories/premium.jpg') ? 'assets/images/categories/premium.jpg' : 'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=900&q=80',
            ],
        ];
        ?>

        <div class="ge-capsule-grid">
            <?php foreach ($capsuleCategories as $cat): ?>
                <a href="<?= e($cat['url']); ?>" class="ge-capsule-card ge-capsule-<?= e($cat['theme']); ?> ge-stagger-item">
                    <div class="ge-capsule-media">
                        <img src="<?= e($cat['img']); ?>" alt="<?= e($cat['title']); ?>" loading="lazy">
                    </div>
                    <div class="ge-capsule-body">
                        <span class="ge-capsule-icon">
                            <i class="bi <?= e($cat['icon']); ?>"></i>
                        </span>
                        <h3 class="ge-capsule-title"><?= e($cat['title']); ?></h3>
                        <p class="ge-capsule-sub"><?= $cat['sub']; ?></p>
                        <span class="ge-capsule-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-right"></i>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 4: ABOUT GOLDEN EYE -->
<section class="ge-section-lavender ge-about-editorial ge-reveal-section">
    <div class="ge-bg-ghost-word" aria-hidden="true">ATELIER</div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ge-about-collage">
                    <div class="ge-about-arch-frame">
                        <img src="assets/images/about/about-img.jpg"
                            alt="Golden Eye Lifestyle Portrait" class="ge-about-photo-main" loading="lazy">
                    </div>
                    <img src="assets/images/resource/about-small.jpg"
                        alt="Handcrafted Eyewear Frame" class="ge-about-photo-overlap ge-float-anim" loading="lazy">
                    <div class="ge-about-badge">
                        <span class="ge-about-badge-icon"><i class="bi bi-stars"></i></span>
                        <div>
                            <span class="ge-kicker text-gold d-block" style="font-size: 0.65rem;">ATELIER STANDARD</span>
                            <strong class="text-white small">1-on-1 Frame Styling</strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ge-kicker">GURUGRAM'S TRUSTED EYEWEAR STORE &bull; SINCE 2019</span>
                <h1 class="ge-section-title mt-2">Eyewear That Speaks <span class="ge-italic-plum">Your Style.</span></h1>
                <p class="lead text-dark mb-3">
                    Serving Sector 67, Gurugram since 2019, Golden Eye is your destination at M3M Urbana Premium for authentic designer eyewear and personalized eye care.
                </p>
                <p class="text-muted mb-4">
                    From Tom Ford, Gucci, Prada, Versace, Ray-Ban, and Oakley to advanced prescription lenses, comfortable contact lenses, and a FREE eye test by our certified optometrist&mdash;everything is curated under one roof.
                </p>


                <div class="d-flex flex-wrap gap-3">
                    <a href="about.php" class="btn ge-btn-plum rounded-pill px-4 ge-magnetic">
                        Explore Our Story <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <button type="button" class="btn ge-btn-outline-plum rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="Private Salon Consultation">
                        Book a Consultation
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 5: FEATURED EYEWEAR COLLECTIONS -->
<section class="ge-section-ivory ge-reveal-section" id="featured-collections">
    <div class="container-xl">
        <div class="row align-items-end mb-4 g-3">
            <div class="col-lg-6">
                <span class="ge-kicker">FEATURED EDIT</span>
                <h2 class="ge-section-title mt-2">Curated to <span class="ge-italic-plum">Stand Out.</span></h2>
            </div>
            <div class="col-lg-6 d-flex justify-content-lg-end">
                <div class="ge-filter-tabs" role="tablist" aria-label="Filter Featured Eyewear">
                    <button type="button" class="ge-tab-btn active" data-tab-filter="all">All</button>
                    <button type="button" class="ge-tab-btn" data-tab-filter="eyeglasses">Eyeglasses</button>
                    <button type="button" class="ge-tab-btn" data-tab-filter="sunglasses">Sunglasses</button>
                    <button type="button" class="ge-tab-btn" data-tab-filter="men">Men</button>
                    <button type="button" class="ge-tab-btn" data-tab-filter="women">Women</button>
                </div>
            </div>
        </div>

        <div class="row g-4" id="geFeaturedGrid">
            <?php foreach ($featuredProducts as $product): ?>
                <div class="col-xl-3 col-lg-4 col-md-6 ge-featured-col" data-category="<?= e($product['category']); ?>"
                    data-gender="<?= e($product['gender']); ?>">
                    <?php include __DIR__ . '/includes/product-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="collections.php" class="btn ge-btn-outline-plum px-5">Explore Complete Catalogue</a>
        </div>
    </div>
</section>

<!-- SECTION 6: DESIGNER BRAND CAMPAIGN MOSAIC -->
<section class="ge-brand-mosaic-section ge-reveal-section">
    <div class="ge-brand-mosaic-bg" style="background-image: url('assets/images/products/ray-ban-crystal-grey-wayfarer.jpeg');" aria-hidden="true"></div>
    <div class="ge-brand-mosaic-overlay" aria-hidden="true"></div>
    <div class="container-xl position-relative z-2">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4 gap-3">
            <div>
                <span class="ge-kicker text-gold">AUTHENTIC DESIGNER HOUSES</span>
                <h2 class="ge-section-title text-white mt-2 mb-0">World-Class <span class="ge-italic-gold">Eyewear Brands.</span></h2>
            </div>
            <a href="brands.php" class="btn ge-btn-outline-gold rounded-pill px-4">All Designer Houses <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="ge-brand-mosaic-grid">
            <!-- Left Tall Spotlight Tile: Ray-Ban -->
            <a href="collections.php?brand=Ray-Ban" class="ge-mosaic-tile ge-mosaic-feature">
                <img src="assets/images/brand/ray-ban.jpg" alt="Ray-Ban Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-badge">FLAGSHIP ICON</span>
                    <div class="mt-auto">
                        <h3 class="ge-mosaic-feature-title">Ray-Ban</h3>
                        <p class="ge-mosaic-sub mb-3">Timeless Aviators, Wayfarers &amp; polarized sun classics curated at Sector 67.</p>
                        <span class="ge-mosaic-cta">Explore Ray-Ban <i class="bi bi-arrow-up-right ms-1"></i></span>
                    </div>
                </div>
            </a>

            <!-- Right 2x3 Grid -->
            <a href="collections.php?brand=Tom+Ford" class="ge-mosaic-tile">
                <img src="assets/images/brand/tom-ford.jpg" alt="Tom Ford Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">LUXURY COUTURE</span>
                    <h3 class="ge-mosaic-title">TOM FORD</h3>
                </div>
            </a>

            <a href="collections.php?brand=Gucci" class="ge-mosaic-tile">
                <img src="assets/images/brand/gucci.jpg" alt="Gucci Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">ITALIAN FASHION</span>
                    <h3 class="ge-mosaic-title">GUCCI</h3>
                </div>
            </a>

            <a href="collections.php?brand=Prada" class="ge-mosaic-tile">
                <img src="assets/images/brand/prada.jpg" alt="Prada Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">MILANESE CRAFT</span>
                    <h3 class="ge-mosaic-title">PRADA</h3>
                </div>
            </a>

            <a href="collections.php?brand=Versace" class="ge-mosaic-tile">
                <img src="assets/images/brand/versace.jpg" alt="Versace Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">STATEMENT GLAMOUR</span>
                    <h3 class="ge-mosaic-title">VERSACE</h3>
                </div>
            </a>

            <a href="collections.php?brand=Oakley" class="ge-mosaic-tile">
                <img src="assets/images/brand/oakley.jpg" alt="Oakley Eyewear" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">PERFORMANCE OPTICS</span>
                    <h3 class="ge-mosaic-title">OAKLEY</h3>
                </div>
            </a>

            <a href="brands.php" class="ge-mosaic-tile ge-mosaic-more">
                <img src="https://images.unsplash.com/photo-1547194444-a435dc9fc2aa?auto=format&fit=crop&w=800&q=80" alt="All Designer Brands at Golden Eye" loading="lazy">
                <div class="ge-mosaic-overlay">
                    <span class="ge-mosaic-tag">M3M URBANA PREMIUM</span>
                    <h3 class="ge-mosaic-title">&amp; MORE <i class="bi bi-arrow-up-right ms-1"></i></h3>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- SECTION 7: EXPLORE BY FRAME SHAPE -->
<section class="ge-section-white ge-reveal-section">
    <div class="container-xl">
        <div class="text-center mx-auto mb-5" style="max-width: 660px;">
            <div class="ge-kicker-lined mb-2">
                <span class="ge-kicker-line"></span>
                <span class="ge-kicker">SILHOUETTE GUIDE</span>
                <span class="ge-kicker-line"></span>
            </div>
            <h2 class="ge-section-title mb-2">Find Your Perfect <span class="ge-italic-plum">Frame.</span></h2>
            <p class="text-muted mb-0">Explore eight iconic eyewear silhouettes tailored to complement your face shape and personal style.</p>
        </div>

        <div class="ge-shapes-slider-wrap position-relative">
            <button type="button" class="ge-hero-nav-btn ge-shape-nav ge-shape-prev" aria-label="Previous frame shape">
                <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="ge-hero-nav-btn ge-shape-nav ge-shape-next" aria-label="Next frame shape">
                <i class="bi bi-chevron-right"></i>
            </button>

            <div class="swiper ge-shapes-swiper" id="geShapesSwiper">
                <div class="swiper-wrapper">
                    <?php foreach ($frameShapes as $idx => $shape):
                        $pngPath = 'assets/images/shapes/' . $shape['slug'] . '.png';
                        $shapeImg = file_exists(__DIR__ . '/' . $pngPath) ? $pngPath : $shape['svg'];
                        $shapeTheme = $idx % 2 === 0 ? 'gold' : 'plum';
                    ?>
                        <div class="swiper-slide">
                            <a href="collections.php?shape=<?= e($shape['slug']); ?>" class="ge-shape-card ge-shape-<?= e($shapeTheme); ?>">
                                <span class="ge-shape-num">0<?= $idx + 1; ?></span>
                                <div class="ge-shape-stage">
                                    <img src="<?= e($shapeImg); ?>" alt="<?= e($shape['name']); ?> eyewear frame" loading="lazy">
                                </div>
                                <h3 class="ge-shape-name"><?= e($shape['name']); ?></h3>
                                <p class="ge-shape-desc mb-3"><?= e($shape['desc']); ?></p>
                                <span class="ge-shape-pill">Explore <i class="bi bi-arrow-right ms-1"></i></span>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 8: FULL-WIDTH INTERACTIVE EDITORIAL TRIPTYCH (Men, Women & Children) -->
<section class="ge-split-gender" aria-label="Collections for Him, Her and Children">
    <a href="collections.php?gender=men" class="ge-split-panel">
        <img src="assets/images/about/men.jpg"
            alt="Men's Eyewear Collection" loading="lazy">
        <span class="ge-split-badge">01 &bull; MEN</span>
        <div class="ge-split-overlay">
            <span class="ge-kicker text-gold">ARCHITECTURAL EDGE</span>
            <h2 class="ge-split-title">For <span class="ge-italic-gold">Him</span></h2>
            <span class="ge-split-cta">Explore Men's Edit <i class="bi bi-arrow-right ms-2"></i></span>
        </div>
    </a>

    <a href="collections.php?gender=women" class="ge-split-panel">
        <img src="assets/images/about/women.jpg"
            alt="Women's Eyewear Collection" loading="lazy">
        <span class="ge-split-badge">02 &bull; WOMEN</span>
        <div class="ge-split-overlay">
            <span class="ge-kicker text-gold">COUTURE POISE</span>
            <h2 class="ge-split-title">For <span class="ge-italic-gold">Her</span></h2>
            <span class="ge-split-cta">Explore Women's Edit <i class="bi bi-arrow-right ms-2"></i></span>
        </div>
    </a>

    <a href="collections.php?gender=kids" class="ge-split-panel">
        <img src="assets/images/about/kid.jpg"
            alt="Children's Eyewear Collection" loading="lazy">
        <span class="ge-split-badge">03 &bull; CHILDREN</span>
        <div class="ge-split-overlay">
            <span class="ge-kicker text-gold">PLAYFUL PROTECTION</span>
            <h2 class="ge-split-title">For <span class="ge-italic-gold">Kids</span></h2>
            <span class="ge-split-cta">Explore Kids' Edit <i class="bi bi-arrow-right ms-2"></i></span>
        </div>
    </a>
</section>

<!-- SECTION 13: FREQUENTLY ASKED QUESTIONS -->
<section class="ge-faq-section ge-reveal-section">
    <div class="container-xl">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <span class="ge-kicker">CONCIERGE ANSWERS</span>
                <h2 class="ge-section-title mt-2">Frequently Asked <span class="ge-italic-plum">Questions.</span></h2>
                <p class="mb-4">Everything you need to know about our Sector 67 boutique, FREE certified eye test, designer brands, and custom lenses.</p>

                <div class="ge-faq-concierge-card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="ge-faq-concierge-icon"><i class="bi bi-chat-dots"></i></span>
                        <div>
                            <span class="ge-kicker text-gold d-block" style="font-size: 0.65rem;">GURUGRAM BOUTIQUE</span>
                            <strong class="text-white">Need Personal Assistance?</strong>
                        </div>
                    </div>
                    <p class=" opacity-75 mb-3">Visit us at M3M Urbana Premium, Sector 67 or speak directly with our optical stylists.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-sm ge-btn-gold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="FAQ Concierge Enquiry">
                            Ask a Question
                        </button>
                        <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm ge-btn-whatsapp-outline rounded-pill px-3">
                            <i class="bi bi-whatsapp me-1"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="accordion ge-accordion" id="geFaqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHead<?= $i; ?>">
                                <button class="accordion-button <?= $i !== 0 ? 'collapsed' : ''; ?>" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faqBody<?= $i; ?>"
                                    aria-expanded="<?= $i === 0 ? 'true' : 'false'; ?>" aria-controls="faqBody<?= $i; ?>">
                                    <span class="ge-faq-num">0<?= $i + 1; ?></span>
                                    <span><?= e($faq['q']); ?></span>
                                </button>
                            </h3>
                            <div id="faqBody<?= $i; ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : ''; ?>"
                                aria-labelledby="faqHead<?= $i; ?>" data-bs-parent="#geFaqAccordion">
                                <div class="accordion-body">
                                    <?= e($faq['a']); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 13B: VERTICAL EDITORIAL GALLERY SLIDER -->
<?php
$localGalleryFiles = glob(__DIR__ . '/assets/images/gallery/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
natsort($localGalleryFiles);
$homeGalleryImages = [];
foreach ($localGalleryFiles as $filePath) {
    $homeGalleryImages[] = 'assets/images/gallery/' . basename($filePath);
}
if (empty($homeGalleryImages) && !empty($galleryItems)) {
    foreach ($galleryItems as $gItem) {
        $homeGalleryImages[] = $gItem['image'];
    }
}
?>
<?php if (!empty($homeGalleryImages)): ?>
<section class="ge-gallery-strip-section ge-reveal-section">
    <div class="container-xl">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3 mb-4">
            <div>
                <span class="ge-kicker">LOOKBOOK &amp; CAMPAIGNS</span>
                <h2 class="ge-section-title mt-1 mb-0">Signature <span class="ge-italic-plum">Frames in Motion.</span></h2>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="ge-slider-btn ge-gallery-prev" aria-label="Previous gallery slide">
                    <i class="bi bi-arrow-left"></i>
                </button>
                <button type="button" class="ge-slider-btn ge-gallery-next" aria-label="Next gallery slide">
                    <i class="bi bi-arrow-right"></i>
                </button>
                <a href="gallery.php" class="btn btn-sm ge-btn-plum rounded-pill px-4 ms-1">
                    Show Gallery <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="swiper ge-gallery-swiper" id="geGallerySwiper">
            <div class="swiper-wrapper">
                <?php foreach ($homeGalleryImages as $idx => $imgUrl): ?>
                    <div class="swiper-slide">
                        <a href="<?= e($imgUrl); ?>" class="ge-gallery-vframe glightbox" data-gallery="ge-home-lookbook" aria-label="Golden Eye Lookbook Image <?= $idx + 1; ?>">
                            <div class="ge-gallery-vframe-inner">
                                <img src="<?= e($imgUrl); ?>" alt="Golden Eye Lookbook <?= $idx + 1; ?>" loading="lazy">
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SECTION 14: CONTACT CTA -->
<section class="ge-cta-section">
    <div class="ge-cta-glow" aria-hidden="true"></div>
    <div class="ge-cta-ghost" aria-hidden="true">GOLDEN EYE</div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-3 mb-2">
                    <span class="ge-kicker">M3M URBANA PREMIUM &bull; SECTOR 67, GURUGRAM</span>
                    <span class="ge-kicker-line d-none d-sm-inline-block"></span>
                </div>
                <h2 class="ge-section-title text-dark mt-1">Your Next Signature Look <span class="ge-italic-plum">Awaits.</span></h2>
                <p class="text-muted mb-4" style="max-width: 540px;">
                    Visit Golden Eye for authentic designer eyewear, a FREE eye test by our certified optometrist, or reach out for instant frame pricing.
                </p>

                <!-- 3-Column Divided Feature Strip -->
                <div class="ge-cta-features mb-4">
                    <div class="ge-cta-feature-item">
                        <span class="ge-cta-feature-icon"><i class="bi bi-eye"></i></span>
                        <strong>FREE Eye Test</strong>
                    </div>
                    <div class="ge-cta-feature-item">
                        <span class="ge-cta-feature-icon"><i class="bi bi-gem"></i></span>
                        <strong>Authentic Brands</strong>
                    </div>
                    <div class="ge-cta-feature-item">
                        <span class="ge-cta-feature-icon"><i class="bi bi-geo-alt"></i></span>
                        <strong>Sector 67, Gurugram</strong>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <button type="button" class="btn ge-btn-plum rounded-pill px-4 ge-magnetic" data-bs-toggle="modal"
                        data-bs-target="#geEnquiryModal">
                        Enquire Now <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"
                        class="btn ge-btn-whatsapp-green rounded-pill px-4">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Us
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ge-cta-visual-wrap ge-float-anim">
                    <div class="ge-cta-img-frame">
                        <img src="assets/images/resource/about-small.jpg"
                            alt="Golden Eye Signature Frame" class="ge-cta-float-img" loading="lazy">
                    </div>
                    <div class="ge-cta-float-pill">
                        <i class="bi bi-stars"></i>
                        <span>Serving Gurugram Since 2019</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>