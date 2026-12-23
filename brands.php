<?php
$pageTitle = "Designer Brands | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Explore authentic designer eyewear from Tom Ford, Gucci, Prada, Versace, Ray-Ban, and Oakley at Golden Eye, M3M Urbana Premium, Sector 67, Gurugram.";
$activePage = "brands";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

ob_start();
?>

<!-- 1. Editorial Brand Index -->
<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="row align-items-end g-4 pb-4 mb-5 border-bottom border-ge-subtle">
            <div class="col-lg-7">
                <span class="ge-kicker">THE HOUSE ROSTER</span>
                <h2 class="ge-section-title mt-1 mb-0">Authentic Designer <span class="ge-italic-plum">Eyewear.</span></h2>
            </div>
            <div class="col-lg-5">
                <p class="text-muted mb-0">
                    Curated sunglasses and optical frames at M3M Urbana Premium, Sector 67—backed by official brand warranty and in-store optometric fitting.
                </p>
            </div>
        </div>

        <div class="ge-brand-ledger">
            <?php foreach ($brands as $brand):
                $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', trim($brand['name'])));
                $pngLogo = 'assets/images/brands/' . $slug . '.png';
                $svgLogo = 'assets/images/brands/' . $slug . '.svg';
                $logoSrc = file_exists(__DIR__ . '/' . $pngLogo) ? $pngLogo : $svgLogo;
                $brandCount = count(array_filter($products, function ($p) use ($brand) {
                    return strcasecmp($p['brand'] ?? '', $brand['name']) === 0;
                }));
            ?>
                <article class="ge-brand-ledger-cell">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="ge-brand-ledger-origin"><?= e($brand['origin']); ?></span>
                        <span class="ge-brand-ledger-count">
                            <?= $brandCount > 0 ? $brandCount . ' ' . ($brandCount === 1 ? 'Frame' : 'Frames') : 'In Boutique'; ?>
                        </span>
                    </div>

                    <a href="collections.php?brand=<?= urlencode($brand['name']); ?>" class="ge-brand-ledger-logo" aria-label="View <?= e($brand['name']); ?> frames">
                        <img src="<?= e($logoSrc); ?>" alt="<?= e($brand['name']); ?> logo" loading="lazy">
                    </a>

                    <p class="text-muted small mt-3 mb-4"><?= e($brand['tagline']); ?></p>

                    <div class="mt-auto d-flex align-items-center justify-content-between pt-3 border-top border-ge-subtle">
                        <a href="collections.php?brand=<?= urlencode($brand['name']); ?>" class="ge-brand-ledger-link">
                            Explore Collection <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <button type="button"
                                class="btn btn-link p-0 text-muted text-decoration-none small"
                                data-bs-toggle="modal"
                                data-bs-target="#geEnquiryModal"
                                data-product-id="brand-<?= e($slug); ?>"
                                data-product-name="<?= e($brand['name']); ?> Collection">
                            Enquire
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 2. Bespoke Model Sourcing Strip -->
<section class="bg-white border-top border-ge-subtle py-5">
    <div class="container-xl py-lg-3">
        <div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-5">
                <div class="ge-brand-sourcing-frame">
                    <div class="ge-brand-sourcing-img">
                        <img src="https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=900&q=80" alt="Golden Eye Designer Frame Styling" loading="lazy">
                    </div>
                    <div class="ge-brand-sourcing-caption">
                        <span class="text-gold text-uppercase">M3M Urbana Premium</span>
                        <strong>Authentic Brand Sourcing</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <span class="ge-kicker">IN-STORE SOURCING</span>
                <h2 class="ge-section-title mt-1 mb-3">Looking for a Specific <span class="ge-italic-plum">Model Code?</span></h2>
                <p class="text-muted mb-4" style="max-width: 540px;">
                    If you have a particular Tom Ford, Gucci, Prada, Versace, Ray-Ban, or Oakley reference in mind, share it with our Sector 67 boutique team for immediate stock confirmation and pricing.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <button type="button" class="btn ge-btn-plum px-4 py-2" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="Designer Brand Model Request">
                        Request Model Availability <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                    <a href="<?= e(ge_whatsapp_url('Designer Brand Model Enquiry')); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-whatsapp-green px-4 py-2">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Concierge
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
