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

<!-- SECTION 1: INTERACTIVE MODEL TRY-ON HERO -->
<?php
$tryOnFrames = [
    [
        'id' => 'ge-001',
        'slug' => 'classic-aviator',
        'name' => 'Classic Aviator',
        'shape' => 'Aviator',
        'svg' => 'assets/images/tryon/aviator.svg',
        'img' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'THE ART OF SEEING DIFFERENTLY',
        'headline' => 'Vision Meets <span class="ge-italic-gold">Signature</span> Style.',
        'tagline' => 'Iconic double-bridge geometry sculpted for effortless confidence.',
    ],
    [
        'id' => 'ge-002',
        'slug' => 'sovereign-cat-eye',
        'name' => 'Sovereign Cat Eye',
        'shape' => 'Cat Eye',
        'svg' => 'assets/images/tryon/cat-eye.svg',
        'img' => 'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'COUTURE SILHOUETTE',
        'headline' => 'Sculpted for <span class="ge-italic-gold">Effortless</span> Poise.',
        'tagline' => 'Upswept acetate lines that frame your gaze with runway drama.',
    ],
    [
        'id' => 'ge-003',
        'slug' => 'verona-round-optical',
        'name' => 'Verona Round',
        'shape' => 'Round',
        'svg' => 'assets/images/tryon/round.svg',
        'img' => 'https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'ARCHITECTURAL CLARITY',
        'headline' => 'Beyond <span class="ge-italic-gold">Ordinary</span> Vision.',
        'tagline' => 'Featherlight Japanese titanium balanced for timeless everyday intellect.',
    ],
    [
        'id' => 'ge-004',
        'slug' => 'monarch-wayfarer',
        'name' => 'Monarch Wayfarer',
        'shape' => 'Wayfarer',
        'svg' => 'assets/images/tryon/wayfarer.svg',
        'img' => 'https://images.unsplash.com/photo-1547194444-a435dc9fc2aa?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'MADE TO MAKE A STATEMENT',
        'headline' => 'Bold Lines. <span class="ge-italic-gold">Timeless</span> Presence.',
        'tagline' => 'Defined browline proportions engineered for commanding modern style.',
    ],
    [
        'id' => 'ge-006',
        'slug' => 'lumiere-oversized-sun',
        'name' => 'Lumière Oversized',
        'shape' => 'Oversized',
        'svg' => 'assets/images/tryon/oversized.svg',
        'img' => 'https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'SEE THE WORLD DIFFERENTLY',
        'headline' => 'A New Perspective on <span class="ge-italic-gold">Luxury</span>.',
        'tagline' => 'Sweeping proportions and jewel-toned gradients crafted to turn heads.',
    ],
    [
        'id' => 'ge-007',
        'slug' => 'celeste-geometric-gold',
        'name' => 'Celeste Geometric',
        'shape' => 'Geometric',
        'svg' => 'assets/images/tryon/geometric.svg',
        'img' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80',
        'kicker' => 'AVANT-GARDE CRAFT',
        'headline' => 'Faceted Light. <span class="ge-italic-gold">Pure</span> Distinction.',
        'tagline' => 'Hexagonal goldwire edges that catch ambient light like fine jewelry.',
    ],
];
$firstFrame = $tryOnFrames[0];
?>
<section class="ge-hero ge-tryon-hero" aria-label="Interactive Eyewear Try-On Hero">
    <div class="ge-hero-plum-glow" aria-hidden="true"></div>
    <div class="ge-hero-bg-word" aria-hidden="true">GOLDEN EYE</div>

    <div class="container-xl position-relative z-2 py-5">
        <div class="row align-items-center g-5">
            <!-- Left: Dynamic Tagline + Interactive Glasses Slider -->
            <div class="col-lg-7 ge-hero-content">
                <span class="ge-kicker text-gold ge-hero-anim" id="geHeroTaglineKicker"><?= e($firstFrame['kicker']); ?></span>
                <h1 class="ge-hero-title ge-hero-anim" id="geHeroTaglineTitle"><?= $firstFrame['headline']; ?></h1>
                <p class="ge-hero-subtitle ge-hero-anim" id="geHeroTaglineSub"><?= e($firstFrame['tagline']); ?></p>

                <div class="d-flex flex-wrap gap-3 mb-4 ge-hero-anim">
                    <a href="collections.php" class="btn ge-btn-gold ge-magnetic">
                        Explore Collections <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <button type="button"
                            class="btn ge-btn-outline-gold ge-enquiry-btn"
                            id="geTryOnEnquireBtn"
                            data-product-id="<?= e($firstFrame['id']); ?>"
                            data-product-name="<?= e($firstFrame['name']); ?>"
                            data-product-brand="Signature Collection"
                            data-product-image="<?= e($firstFrame['img']); ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#geEnquiryModal">
                        Enquire This Frame
                    </button>
                </div>

                <!-- Interactive Glasses Selector Slider -->
                <div class="ge-tryon-slider-wrap ge-hero-anim">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small text-gold fw-semibold text-uppercase" style="letter-spacing: 0.14em;">
                            <i class="bi bi-magic me-1"></i> Hover or Tap Any Frame to Try On Model
                        </span>
                        <div class="d-flex gap-2">
                            <button type="button" class="ge-tryon-nav-btn ge-tryon-prev" aria-label="Previous frame"><i class="bi bi-chevron-left"></i></button>
                            <button type="button" class="ge-tryon-nav-btn ge-tryon-next" aria-label="Next frame"><i class="bi bi-chevron-right"></i></button>
                        </div>
                    </div>

                    <div class="swiper ge-tryon-swiper" id="geTryOnSwiper">
                        <div class="swiper-wrapper">
                            <?php foreach ($tryOnFrames as $idx => $frame): ?>
                                <div class="swiper-slide">
                                    <button type="button"
                                            class="ge-tryon-card <?= $idx === 0 ? 'active' : ''; ?>"
                                            data-frame-id="<?= e($frame['id']); ?>"
                                            data-frame-slug="<?= e($frame['slug']); ?>"
                                            data-frame-name="<?= e($frame['name']); ?>"
                                            data-frame-shape="<?= e($frame['shape']); ?>"
                                            data-frame-svg="<?= e($frame['svg']); ?>"
                                            data-frame-img="<?= e($frame['img']); ?>"
                                            data-frame-kicker="<?= e($frame['kicker']); ?>"
                                            data-frame-headline="<?= e($frame['headline']); ?>"
                                            data-frame-tagline="<?= e($frame['tagline']); ?>">
                                        <div class="ge-tryon-card-svg">
                                            <img src="<?= e($frame['svg']); ?>" alt="<?= e($frame['name']); ?>">
                                        </div>
                                        <span class="ge-tryon-card-name"><?= e($frame['name']); ?></span>
                                        <span class="ge-tryon-card-shape"><?= e($frame['shape']); ?></span>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Model Face Stage with Live Eyewear Overlay -->
            <div class="col-lg-5 ge-hero-visual-col">
                <div class="ge-tryon-stage ge-parallax-mouse" data-depth="14">
                    <div class="ge-tryon-model-frame">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=1000&q=85" alt="Golden Eye Model Virtual Try-On" class="ge-tryon-model-img">
                        <!-- Live Glasses Overlay on Model's Eyes -->
                        <div class="ge-tryon-glasses-overlay" id="geTryOnOverlayWrap">
                            <img src="<?= e($firstFrame['svg']); ?>" alt="<?= e($firstFrame['name']); ?> on model" id="geTryOnOverlayImg">
                        </div>

                        <div class="ge-tryon-model-bar">
                            <div>
                                <span class="ge-kicker text-gold d-block" style="font-size: 0.65rem;" id="geTryOnActiveShape"><?= e($firstFrame['shape']); ?> Silhouette</span>
                                <strong class="text-white" id="geTryOnActiveName"><?= e($firstFrame['name']); ?></strong>
                            </div>
                            <a href="product-details.php?slug=<?= e($firstFrame['slug']); ?>" class="btn btn-sm ge-btn-gold rounded-pill px-3" id="geTryOnDetailLink">
                                View <i class="bi bi-arrow-up-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 2: ANIMATED BRAND MARQUEE -->
<div class="ge-marquee-strip" aria-label="Golden Eye Highlights">
    <div class="ge-marquee-track">
        <?php for ($i = 0; $i < 4; $i++): ?>
            <span class="ge-marquee-item">SIGNATURE STYLE &bull; TIMELESS FRAMES &bull; MODERN VISION &bull; GOLDEN EYE &bull;</span>
        <?php endfor; ?>
    </div>
</div>

<!-- SECTION 3: EXPLORE EYEWEAR CATEGORIES (Staggered Runway Arch Cards) -->
<section class="ge-section-ivory ge-runway-section ge-reveal-section">
    <div class="ge-runway-ambient" aria-hidden="true"></div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <span class="ge-kicker">CURATED CATEGORIES</span>
                <h2 class="ge-section-title mt-2">Your Style. Your <span class="ge-italic-plum">Perspective.</span></h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="text-muted mb-3">Five distinct optical worlds—from sculptural sunglasses to weightless titanium eyeglasses.</p>
                <a href="collections.php" class="btn ge-btn-outline-plum">View All Collections</a>
            </div>
        </div>

        <?php
        $runwayCategories = [
            [
                'num' => '01',
                'tag' => 'SUN EDIT',
                'title' => 'Sunglasses',
                'sub' => 'Polarized & jewel tints',
                'url' => 'sunglasses.php',
                'img' => 'https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'num' => '02',
                'tag' => 'OPTICAL CRAFT',
                'title' => 'Eyeglasses',
                'sub' => 'Titanium & acetate',
                'url' => 'eyeglasses.php',
                'img' => 'https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'num' => '03',
                'tag' => 'FOR HIM',
                'title' => "Men's Eyewear",
                'sub' => 'Architectural edge',
                'url' => 'collections.php?gender=men',
                'img' => 'https://images.unsplash.com/photo-1678815951417-25bd9b100f58?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'num' => '04',
                'tag' => 'FOR HER',
                'title' => "Women's Eyewear",
                'sub' => 'Sculpted couture poise',
                'url' => 'collections.php?gender=women',
                'img' => 'https://images.unsplash.com/photo-1672093977441-949375db52e1?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'num' => '05',
                'tag' => 'PRECISION',
                'title' => 'Contact Lenses',
                'sub' => 'Daily & iris tints',
                'url' => 'contact-lenses.php',
                'img' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80',
            ],
        ];
        ?>

        <div class="ge-runway-grid">
            <?php foreach ($runwayCategories as $idx => $cat): ?>
                <a href="<?= e($cat['url']); ?>" class="ge-runway-card <?= $idx % 2 === 1 ? 'ge-runway-step' : ''; ?> ge-stagger-item">
                    <div class="ge-runway-arch">
                        <img src="<?= e($cat['img']); ?>" alt="<?= e($cat['title']); ?>" loading="lazy">
                        <span class="ge-runway-num"><?= e($cat['num']); ?></span>
                    </div>
                    <div class="ge-runway-plate">
                        <div class="ge-runway-plate-text">
                            <span class="ge-runway-tag"><?= e($cat['tag']); ?></span>
                            <h3 class="ge-runway-title"><?= e($cat['title']); ?></h3>
                            <p class="ge-runway-sub mb-0"><?= e($cat['sub']); ?></p>
                        </div>
                        <span class="ge-runway-arrow" aria-hidden="true">
                            <i class="bi bi-arrow-up-right"></i>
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
    <div class="container-xl position-relative">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ge-about-collage">
                    <img src="https://images.unsplash.com/photo-1677123718817-5a203404d638?auto=format&fit=crop&w=900&q=80" alt="Golden Eye Lifestyle Portrait" class="ge-about-photo-main" loading="lazy">
                    <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=800&q=80" alt="Handcrafted Eyewear Frame" class="ge-about-photo-overlap" loading="lazy">
                    <div class="ge-about-badge">
                        <span class="ge-kicker text-gold d-block">ATELIER STANDARD</span>
                        <strong class="text-white">1-on-1 Frame Styling</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ge-kicker">THE GOLDEN EYE EXPERIENCE</span>
                <h2 class="ge-section-title mt-2">Eyewear That Speaks <span class="ge-italic-plum">Your Style.</span></h2>
                <div class="ge-gold-rule mb-4"></div>
                <p class="lead text-dark mb-3">
                    At Golden Eye, frames are never treated as an afterthought—they are the centerpiece of personal expression.
                </p>
                <p class="text-muted mb-4">
                    Our boutique pairs high-fashion optical curation with attentive, one-on-one styling guidance. Rather than rushing through an automated cart, every client receives bespoke advice on silhouette, lens craft, and comfort.
                </p>
                <a href="about.php" class="btn ge-btn-plum ge-magnetic">
                    Explore Our Story <i class="bi bi-arrow-right ms-2"></i>
                </a>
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
                <div class="col-xl-3 col-lg-4 col-md-6 ge-featured-col"
                     data-category="<?= e($product['category']); ?>"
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

<!-- SECTION 6: STATEMENT FASHION BANNER -->
<section class="ge-statement-banner">
    <div class="ge-statement-bg" style="background-image: url('https://images.unsplash.com/photo-1547194444-a435dc9fc2aa?auto=format&fit=crop&w=1400&q=80');" data-parallax="true"></div>
    <div class="ge-statement-overlay"></div>
    <div class="container-xl position-relative z-2 py-5">
        <div class="row">
            <div class="col-lg-8">
                <span class="ge-kicker text-gold">SIGNATURE PHILOSOPHY</span>
                <h2 class="display-3 fw-bold mt-2 mb-3">Ordinary Is Not <span class="ge-italic-gold">Your Style.</span></h2>
                <p class="lead text-light opacity-75 mb-4" style="max-width: 560px;">
                    Step beyond mass-market frames into sculpted acetates, jewel-toned gradients, and featherlight metals chosen to elevate your presence.
                </p>
                <a href="collections.php" class="btn ge-btn-gold">Discover Signature Pieces</a>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 7: EXPLORE BY FRAME SHAPE -->
<section class="ge-section-white ge-reveal-section">
    <div class="container-xl">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
            <div>
                <span class="ge-kicker">SILHOUETTE GUIDE</span>
                <h2 class="ge-section-title mt-2 mb-0">Find Your Perfect <span class="ge-italic-plum">Frame.</span></h2>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="ge-hero-nav-btn bg-dark text-gold ge-shape-prev" aria-label="Previous frame shape"><i class="bi bi-arrow-left"></i></button>
                <button type="button" class="ge-hero-nav-btn bg-dark text-gold ge-shape-next" aria-label="Next frame shape"><i class="bi bi-arrow-right"></i></button>
            </div>
        </div>

        <div class="swiper ge-shapes-swiper" id="geShapesSwiper">
            <div class="swiper-wrapper">
                <?php foreach ($frameShapes as $shape): ?>
                    <div class="swiper-slide">
                        <a href="collections.php?shape=<?= e($shape['slug']); ?>" class="ge-shape-card">
                            <img src="<?= e($shape['svg']); ?>" alt="<?= e($shape['name']); ?> frame silhouette" loading="lazy">
                            <h3 class="ge-shape-name"><?= e($shape['name']); ?></h3>
                            <p class="ge-shape-desc mb-0"><?= e($shape['desc']); ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 8: MEN AND WOMEN SPLIT-SCREEN EDITORIAL -->
<section class="ge-split-gender" aria-label="Collections by Gender">
    <a href="collections.php?gender=men" class="ge-split-panel">
        <img src="https://images.unsplash.com/photo-1678815951417-25bd9b100f58?auto=format&fit=crop&w=1100&q=80" alt="Men's Eyewear Collection" loading="lazy">
        <div class="ge-split-overlay">
            <span class="ge-kicker text-gold">ARCHITECTURAL EDGE</span>
            <h2 class="ge-split-title">For <span class="ge-italic-gold">Him</span></h2>
            <span class="text-gold small text-uppercase fw-semibold">Explore Men's Edit <i class="bi bi-arrow-right ms-2"></i></span>
        </div>
    </a>
    <a href="collections.php?gender=women" class="ge-split-panel">
        <img src="https://images.unsplash.com/photo-1672093977441-949375db52e1?auto=format&fit=crop&w=1100&q=80" alt="Women's Eyewear Collection" loading="lazy">
        <div class="ge-split-overlay">
            <span class="ge-kicker text-gold">COUTURE POISE</span>
            <h2 class="ge-split-title">For <span class="ge-italic-gold">Her</span></h2>
            <span class="text-gold small text-uppercase fw-semibold">Explore Women's Edit <i class="bi bi-arrow-right ms-2"></i></span>
        </div>
    </a>
</section>

<!-- SECTION 9: FEATURED BRANDS -->
<section class="ge-section-white ge-reveal-section">
    <div class="container-xl text-center mb-4">
        <span class="ge-kicker">CURATED LABELS</span>
        <h2 class="ge-section-title mt-2">Exceptional Eyewear. <span class="ge-italic-plum">Distinctive Style.</span></h2>
        <p class="text-muted small">Curated house edits and seasonal eyewear labels available by enquiry.</p>
    </div>
    <div class="ge-marquee-strip bg-transparent border-0">
        <div class="ge-marquee-track">
            <?php for ($r = 0; $r < 2; $r++): ?>
                <?php foreach ($brands as $brand): ?>
                    <a href="collections.php?brand=<?= urlencode($brand['name']); ?>" class="ge-brand-pill">
                        <span class="ge-brand-pill-origin"><?= e($brand['origin']); ?></span>
                        <span class="ge-brand-pill-name"><?= e($brand['name']); ?></span>
                    </a>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- SECTION 10: WHY CHOOSE GOLDEN EYE -->
<section class="ge-section-plum ge-reveal-section">
    <div class="container-xl">
        <div class="row g-5 align-items-start">
            <div class="col-lg-5">
                <span class="ge-kicker text-gold">THE GOLDEN STANDARD</span>
                <h2 class="ge-section-title mt-2">Crafted Around <span class="ge-italic-gold">Your Gaze.</span></h2>
                <p class="opacity-75 mt-3">
                    We combine boutique optical expertise with fashion-forward curation so every frame feels tailored to your features.
                </p>
                <a href="about.php" class="btn ge-btn-outline-gold mt-3">Discover Our Philosophy</a>
            </div>
            <div class="col-lg-7">
                <div class="ge-pillar-row">
                    <div class="ge-pillar-num">01</div>
                    <div>
                        <h3 class="h4 text-white mb-1">Curated Eyewear Collections</h3>
                        <p class="mb-0 opacity-75">Handpicked sunglasses and optical frames selected for sculptural balance, material richness, and timeless character.</p>
                    </div>
                </div>
                <div class="ge-pillar-row">
                    <div class="ge-pillar-num">02</div>
                    <div>
                        <h3 class="h4 text-white mb-1">Personalized Style Guidance</h3>
                        <p class="mb-0 opacity-75">One-on-one consultations matching bridge fit, temple geometry, and frame color to your bone structure.</p>
                    </div>
                </div>
                <div class="ge-pillar-row">
                    <div class="ge-pillar-num">03</div>
                    <div>
                        <h3 class="h4 text-white mb-1">Attention to Detail</h3>
                        <p class="mb-0 opacity-75">From custom lens tints and anti-reflective coatings to precision millimeter adjustments.</p>
                    </div>
                </div>
                <div class="ge-pillar-row border-bottom-0">
                    <div class="ge-pillar-num">04</div>
                    <div>
                        <h3 class="h4 text-white mb-1">Premium Boutique Experience</h3>
                        <p class="mb-0 opacity-75">Direct concierge enquiries via WhatsApp, phone, or private appointment—never an impersonal checkout.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 11: BOUTIQUE EXPERIENCE -->
<section class="ge-section-lavender ge-reveal-section">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="ge-about-collage">
                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1000&q=80" alt="Golden Eye Boutique Consultation" class="ge-about-photo-main w-100" loading="lazy">
                    <div class="ge-boutique-float-card">
                        <span class="ge-kicker text-gold">OPEN DAILY</span>
                        <p class="mb-1 text-white fw-semibold small"><?= e(BOUTIQUE_HOURS); ?></p>
                        <span class="small text-lavender">Private fittings available on request</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="ge-kicker">PRIVATE APPOINTMENTS</span>
                <h2 class="ge-section-title mt-2">Experience the <span class="ge-italic-plum">Difference.</span></h2>
                <p class="text-muted mb-4">
                    Step into a calm, unhurried optical salon where lighting, mirrors, and curated trays are arranged around your personal taste. Reserve a private styling session with our optical specialists.
                </p>
                <button type="button" class="btn ge-btn-plum ge-magnetic" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="Book a Boutique Consultation">
                    Book a Consultation <i class="bi bi-calendar2-check ms-2"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- SECTION 12: EDITORIAL GALLERY -->
<section class="ge-section-ivory ge-reveal-section">
    <div class="container-xl">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
            <div>
                <span class="ge-kicker">LOOKBOOK</span>
                <h2 class="ge-section-title mt-2 mb-0">Editorial <span class="ge-italic-plum">Gallery.</span></h2>
            </div>
            <a href="gallery.php" class="btn ge-btn-outline-plum">View Full Gallery</a>
        </div>

        <div class="ge-masonry">
            <?php foreach ($galleryItems as $item): ?>
                <a href="<?= e($item['image']); ?>" class="ge-masonry-item glightbox" data-gallery="ge-home-gallery" data-title="<?= e($item['title']); ?>">
                    <img src="<?= e($item['image']); ?>" alt="<?= e($item['title']); ?>" loading="lazy">
                    <div class="ge-masonry-caption">
                        <span class="ge-kicker text-gold"><?= e($item['category']); ?></span>
                        <h3 class="h5 mb-0 mt-1"><?= e($item['title']); ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SECTION 13: FREQUENTLY ASKED QUESTIONS -->
<section class="ge-section-white ge-reveal-section">
    <div class="container-xl">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="ge-kicker">CONCIERGE ANSWERS</span>
                <h2 class="ge-section-title mt-2">Frequently Asked <span class="ge-italic-plum">Questions.</span></h2>
                <p class="text-muted">Everything you need to know about our enquiry process, prescription lenses, and private styling.</p>
            </div>
            <div class="col-lg-7">
                <div class="accordion ge-accordion" id="geFaqAccordion">
                    <?php foreach ($faqs as $i => $faq): ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header" id="faqHead<?= $i; ?>">
                                <button class="accordion-button <?= $i !== 0 ? 'collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqBody<?= $i; ?>" aria-expanded="<?= $i === 0 ? 'true' : 'false'; ?>" aria-controls="faqBody<?= $i; ?>">
                                    <?= e($faq['q']); ?>
                                </button>
                            </h3>
                            <div id="faqBody<?= $i; ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : ''; ?>" aria-labelledby="faqHead<?= $i; ?>" data-bs-parent="#geFaqAccordion">
                                <div class="accordion-body text-muted">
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

<!-- SECTION 14: CONTACT CTA -->
<section class="ge-cta-section">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="ge-kicker text-gold">PERSONALIZED CONCIERGE</span>
                <h2 class="ge-section-title mt-2">Your Next Signature Look <span class="ge-italic-gold">Awaits.</span></h2>
                <p class="lead opacity-75 mb-4">
                    Have a specific frame in mind or want our stylists to shortlist silhouettes for you? Reach out directly.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <button type="button" class="btn ge-btn-gold ge-magnetic" data-bs-toggle="modal" data-bs-target="#geEnquiryModal">
                        Enquire Now <i class="bi bi-arrow-up-right ms-2"></i>
                    </button>
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-whatsapp-outline">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Us
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=800&q=80" alt="Golden Eye Signature Frame" class="ge-cta-float-img ge-float-anim" loading="lazy">
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
