<?php
$pageTitle = "About Us | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Golden Eye is Gurugram's trusted sunglasses and eyewear store at M3M Urbana Premium, Sector 67 since 2019, offering authentic designer brands and FREE eye tests.";
$activePage = "about";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

ob_start();
?>

<!-- 1. Inner Page Banner -->
<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1677123718817-5a203404d638?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">About Us</li>
                    </ol>
                </nav>
                <h1 class="display-4 fw-bold mb-2">About <span class="ge-italic-gold">Golden Eye</span></h1>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="ge-banner-glass-card">
                    <span class="ge-kicker text-gold d-block mb-1">BOUTIQUE FLAGSHIP</span>
                    <strong class="d-block text-white mb-1">M3M Urbana Premium, Sector 67</strong>
                    <span class="small text-lavender d-block mb-2">FREE Certified Eye Test &bull; Open Daily</span>
                    <a href="contact.php" class="small text-gold text-decoration-none fw-semibold">Plan Your Visit <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Brand Story & Editorial Collage -->
<section class="ge-section-lavender ge-about-editorial ge-reveal-section">
    <div class="ge-bg-ghost-word" aria-hidden="true">SINCE 2019</div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="ge-about-collage">
                    <div class="ge-about-arch-frame">
                        <img src="https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=900&q=80" alt="Golden Eye Fashion Editorial" class="ge-about-photo-main" loading="lazy">
                    </div>
                    <img src="https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=800&q=80" alt="Curated Optical Frames" class="ge-about-photo-overlap ge-float-anim" loading="lazy">
                    <div class="ge-about-badge">
                        <span class="ge-about-badge-icon"><i class="bi bi-award"></i></span>
                        <div>
                            <span class="ge-kicker text-gold d-block" style="font-size: 0.65rem;">SERVING GURUGRAM</span>
                            <strong class="text-white small">Trusted Since 2019</strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ge-kicker">M3M URBANA PREMIUM &bull; SECTOR 67</span>
                <h2 class="ge-section-title mt-2">Authentic Eyewear &amp; <span class="ge-italic-plum">Personalized Eye Care.</span></h2>
                <p class="lead text-dark mb-3">
                    Golden Eye is Gurugram's trusted sunglasses and eyewear store, proudly serving Sector 67 since 2019 from M3M Urbana Premium.
                </p>
                <p class="text-muted mb-4">
                    We curate an exclusive collection of designer sunglasses and premium optical frames from Tom Ford, Gucci, Prada, Versace, Ray-Ban, Oakley, and more. As a complete eyewear shop in Gurugram, we also provide advanced prescription lenses, comfortable contact lenses, and a FREE eye test by our expert, certified optometrist&mdash;all under one roof.
                </p>

                <div class="ge-about-editorial-strip">
                    <div class="ge-about-strip-item">
                        <i class="bi bi-gem"></i>
                        <strong>Designer Houses</strong>
                        <span>Tom Ford, Gucci &amp; Prada</span>
                    </div>
                    <div class="ge-about-strip-item">
                        <i class="bi bi-eye"></i>
                        <strong>FREE Eye Test</strong>
                        <span>Certified Optometrist</span>
                    </div>
                    <div class="ge-about-strip-item">
                        <i class="bi bi-eyeglasses"></i>
                        <strong>Custom Lenses</strong>
                        <span>Rx &amp; Contact Lenses</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Boutique Highlights & Milestones -->
<section class="ge-about-milestones ge-reveal-section">
    <div class="container-xl position-relative z-2">
        <div class="ge-milestone-grid">
            <div class="ge-milestone-item">
                <span class="ge-milestone-num">2019</span>
                <span class="ge-milestone-rule"></span>
                <h3 class="h6 text-white mb-1">Serving Sector 67</h3>
                <p class="small opacity-75 mb-0">Trusted in Gurugram</p>
            </div>
            <div class="ge-milestone-item">
                <span class="ge-milestone-num">100%</span>
                <span class="ge-milestone-rule"></span>
                <h3 class="h6 text-white mb-1">Authentic Eyewear</h3>
                <p class="small opacity-75 mb-0">Global Designer Houses</p>
            </div>
            <div class="ge-milestone-item">
                <span class="ge-milestone-num">FREE</span>
                <span class="ge-milestone-rule"></span>
                <h3 class="h6 text-white mb-1">Certified Eye Test</h3>
                <p class="small opacity-75 mb-0">Expert Optometrist</p>
            </div>
            <div class="ge-milestone-item">
                <span class="ge-milestone-num">360&deg;</span>
                <span class="ge-milestone-rule"></span>
                <h3 class="h6 text-white mb-1">Complete Eye Care</h3>
                <p class="small opacity-75 mb-0">Frames, Rx &amp; Lenses</p>
            </div>
        </div>
    </div>
</section>

<!-- 4. Complete Eyewear & Eye Care Under One Roof (Editorial Split) -->
<section class="ge-section-ivory ge-reveal-section">
    <div class="container-xl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="ge-kicker">ALL UNDER ONE ROOF</span>
                <h2 class="ge-section-title mt-2">What Sets Golden Eye <span class="ge-italic-plum">Apart.</span></h2>
                <p class="text-muted mb-4">
                    Combining luxury fashion curation with clinical optical precision at M3M Urbana Premium, Sector 67.
                </p>
                <div class="ge-about-arch-frame w-100" style="height: 320px;">
                    <img src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=900&q=80" alt="Curated Luxury Eyewear at Golden Eye" class="ge-about-photo-main" loading="lazy">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ge-editorial-list">
                    <div class="ge-editorial-row">
                        <span class="ge-editorial-num">01</span>
                        <div class="ge-editorial-copy">
                            <h3 class="h5 fw-bold mb-1">Designer Sunglasses</h3>
                            <p class="small text-muted mb-0">Polarized and UV-protected silhouettes from Tom Ford, Gucci, Prada, Versace, Ray-Ban, and Oakley.</p>
                        </div>
                        <span class="ge-editorial-tag">CURATED</span>
                    </div>

                    <div class="ge-editorial-row">
                        <span class="ge-editorial-num">02</span>
                        <div class="ge-editorial-copy">
                            <h3 class="h5 fw-bold mb-1">FREE Eye Testing</h3>
                            <p class="small text-muted mb-0">Comprehensive vision checkups performed in-store by our experienced, certified optometrist.</p>
                        </div>
                        <span class="ge-editorial-tag">COMPLIMENTARY</span>
                    </div>

                    <div class="ge-editorial-row">
                        <span class="ge-editorial-num">03</span>
                        <div class="ge-editorial-copy">
                            <h3 class="h5 fw-bold mb-1">Prescription Lenses</h3>
                            <p class="small text-muted mb-0">High-index, progressive, anti-glare, blue-light, and photochromic lenses custom-fitted to your frame.</p>
                        </div>
                        <span class="ge-editorial-tag">PRECISION RX</span>
                    </div>

                    <div class="ge-editorial-row">
                        <span class="ge-editorial-num">04</span>
                        <div class="ge-editorial-copy">
                            <h3 class="h5 fw-bold mb-1">Contact Lenses</h3>
                            <p class="small text-muted mb-0">Breathable daily disposable, monthly, toric, and natural-look color lenses with fitting guidance.</p>
                        </div>
                        <span class="ge-editorial-tag">ALL-DAY FIT</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Authentic Designer Houses -->
<section class="ge-section-white ge-reveal-section">
    <div class="container-xl">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-5 gap-3">
            <div>
                <span class="ge-kicker">CURATED ROSTER</span>
                <h2 class="ge-section-title mt-2 mb-0">Featured Designer <span class="ge-italic-plum">Brands.</span></h2>
            </div>
            <a href="brands.php" class="btn ge-btn-outline-plum rounded-pill px-4">Explore All Brands <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            <?php foreach ($brands as $idx => $brand):
                $slug = $brand['slug'] ?? strtolower(str_replace(' ', '-', $brand['name']));
                $pngLogo = 'assets/images/brands/' . $slug . '.png';
                $svgLogo = 'assets/images/brands/' . $slug . '.svg';
                $logoSrc = file_exists(__DIR__ . '/' . $pngLogo) ? $pngLogo : $svgLogo;
                $brandTheme = $idx % 2 === 0 ? 'gold' : 'plum';
            ?>
                <div class="col-lg-4 col-md-6">
                    <a href="collections.php?brand=<?= urlencode($brand['name']); ?>" class="ge-brand-card ge-brand-<?= e($brandTheme); ?>">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="ge-brand-pill-origin"><?= e($brand['origin']); ?></span>
                            <span class="ge-brand-card-arrow"><i class="bi bi-arrow-up-right"></i></span>
                        </div>
                        <div class="ge-brand-logo-wrap my-3">
                            <img src="<?= e($logoSrc); ?>" alt="<?= e($brand['name']); ?> logo" loading="lazy">
                        </div>
                        <span class="ge-brand-card-link">Explore Frames <i class="bi bi-arrow-right ms-1"></i></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Visit Our Sector 67 Store CTA -->
<section class="ge-cta-section">
    <div class="ge-cta-glow" aria-hidden="true"></div>
    <div class="ge-cta-ghost" aria-hidden="true">GOLDEN EYE</div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-3 mb-2">
                    <span class="ge-kicker">VISIT US IN GURUGRAM</span>
                    <span class="ge-kicker-line d-none d-sm-inline-block"></span>
                </div>
                <h2 class="ge-section-title text-dark mt-1">Visit M3M Urbana Premium, <span class="ge-italic-plum">Sector 67.</span></h2>
                <p class="text-muted mb-4" style="max-width: 540px;">
                    Drop by for your complimentary eye test, try on authentic designer frames in person, or message us on WhatsApp for instant availability.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <button type="button" class="btn ge-btn-plum rounded-pill px-4 ge-magnetic" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="About Page Store Visit">
                        Book Store Visit <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-whatsapp-green rounded-pill px-4">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Us
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ge-cta-visual-wrap ge-float-anim">
                    <div class="ge-cta-img-frame">
                        <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=800&q=80" alt="Golden Eye Sector 67 Gurugram" class="ge-cta-float-img" loading="lazy">
                    </div>
                    <div class="ge-cta-float-pill">
                        <i class="bi bi-stars"></i>
                        <span><?= e(BOUTIQUE_HOURS); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
