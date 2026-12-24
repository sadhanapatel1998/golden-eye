<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim($_GET['slug'] ?? '');
$product = $slug !== '' ? ge_get_product_by_slug($products, $slug) : null;

if (!$product) {
    http_response_code(404);
    $pageTitle = "Frame Not Found | Golden Eye";
    $metaDescription = "The requested eyewear piece could not be found in our current catalogue.";
    $activePage = "collections";
    $hidePageBanner = true;
} else {
    $pageTitle = $product['name'] . " — " . $product['brand'] . " | Golden Eye";
    $metaDescription = $product['description'];
    $activePage = $product['category'];
    $ogImage = $product['gallery'][0] ?? $product['image'];
    $hidePageBanner = true;
    $relatedProducts = ge_get_related_products($products, $product, 4);

    // Parse standard eyewear dimensions like "58-14-142 mm" into Lens / Bridge / Temple
    $rawDim = $product['dimensions'] ?? '52-18-142 mm';
    $dimParts = null;
    if (preg_match('/(\d{2})\s*[-–]\s*(\d{2})\s*[-–]\s*(\d{3})/', $rawDim, $m)) {
        $dimParts = [
            ['label' => 'Lens Width', 'val' => $m[1] . ' mm', 'icon' => 'bi-aspect-ratio'],
            ['label' => 'Bridge Width', 'val' => $m[2] . ' mm', 'icon' => 'bi-arrows-collapse-vertical'],
            ['label' => 'Temple Arm', 'val' => $m[3] . ' mm', 'icon' => 'bi-rulers'],
        ];
    }
}

ob_start();
?>

<?php if (!$product): ?>
    <section class="ge-section-ivory py-5">
        <div class="container-xl py-5 text-center">
            <span class="ge-kicker">CATALOGUE NOTICE</span>
            <h1 class="ge-section-title mt-2">Eyewear Piece Not Found</h1>
            <p class="text-muted mb-4">The frame you requested may have been archived or the link is incomplete.</p>
            <a href="collections.php" class="btn ge-btn-plum rounded-pill px-4">Browse All Collections</a>
        </div>
    </section>
<?php else: ?>
    <!-- Breadcrumb Header -->
    <section class="bg-white border-bottom border-ge-subtle py-3">
        <div class="container-xl d-flex flex-wrap align-items-center justify-content-between gap-2">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= e($product['category']); ?>.php" class="text-decoration-none text-muted"><?= e(ge_label($product['category'])); ?></a></li>
                    <li class="breadcrumb-item active text-plum fw-semibold" aria-current="page"><?= e($product['name']); ?></li>
                </ol>
            </nav>
            <span class="small text-muted d-none d-sm-inline">Code: <strong class="text-plum"><?= e(strtoupper($product['id'])); ?></strong></span>
        </div>
    </section>

    <!-- Main Product Details -->
    <section class="ge-section-ivory py-5">
        <div class="container-xl">
            <div class="row g-5 align-items-start">
                <!-- Left: Offset Gold Editorial Gallery + Zoom + Lightbox -->
                <div class="col-lg-6">
                    <div class="ge-detail-gallery-frame mb-3">
                        <div class="ge-detail-main-img">
                            <a href="<?= e($product['gallery'][0] ?? $product['image']); ?>" id="geDetailLightboxLink" class="glightbox d-block h-100" data-gallery="product-gallery" data-title="<?= e($product['name']); ?>">
                                <img src="<?= e($product['gallery'][0] ?? $product['image']); ?>" id="geDetailMainImg" alt="<?= e($product['name']); ?>">
                                <span class="ge-detail-zoom-icon" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                            </a>
                        </div>
                    </div>
                    <?php if (count($product['gallery']) > 1): ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($product['gallery'] as $idx => $gImg): ?>
                                <img src="<?= e($gImg); ?>"
                                     data-full-src="<?= e($gImg); ?>"
                                     alt="<?= e($product['name']); ?> angle <?= $idx + 1; ?>"
                                     class="ge-detail-thumb <?= $idx === 0 ? 'active' : ''; ?>">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Right: Editorial Specs & Enquiry CTAs -->
                <div class="col-lg-6">
                    <div class="d-inline-flex align-items-center gap-3 mb-1">
                        <span class="ge-kicker mb-0"><?= e($product['brand']); ?> &bull; <?= e(strtoupper($product['id'])); ?></span>
                        <span class="ge-kicker-line"></span>
                    </div>
                    <h1 class="ge-section-title mt-1 mb-3"><?= e($product['name']); ?></h1>
                    <p class="lead text-muted mb-4"><?= e($product['description']); ?></p>

                    <div class="mb-4">
                        <span class="small fw-semibold text-uppercase d-block mb-2">Available Finishes</span>
                        <div class="d-flex align-items-center gap-2" id="geDetailSwatchGroup">
                            <?php foreach ($product['colors'] as $sIdx => $hex): ?>
                                <button type="button"
                                        class="ge-swatch ge-detail-swatch <?= $sIdx === 0 ? 'is-selected' : ''; ?>"
                                        style="background-color: <?= e($hex); ?>;"
                                        title="<?= e($hex); ?>"
                                        aria-label="Select finish <?= e($hex); ?>"
                                        onclick="this.parentElement.querySelectorAll('.ge-detail-swatch').forEach(function(el){el.classList.remove('is-selected');}); this.classList.add('is-selected');"></button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Hairline Architectural Spec Grid -->
                    <div class="ge-detail-ledger-specs mb-4">
                        <div class="ge-detail-ledger-cell">
                            <span class="ge-detail-ledger-label"><i class="bi bi-hexagon text-gold me-1"></i> Frame Shape</span>
                            <strong><?= e(ge_label($product['shape'])); ?></strong>
                        </div>
                        <div class="ge-detail-ledger-cell">
                            <span class="ge-detail-ledger-label"><i class="bi bi-gem text-gold me-1"></i> Material</span>
                            <strong><?= e(ge_label($product['material'])); ?></strong>
                        </div>
                        <div class="ge-detail-ledger-cell">
                            <span class="ge-detail-ledger-label"><i class="bi bi-eyeglasses text-gold me-1"></i> Frame Type</span>
                            <strong><?= e(ge_label($product['frame_type'])); ?></strong>
                        </div>
                        <div class="ge-detail-ledger-cell">
                            <span class="ge-detail-ledger-label"><i class="bi bi-rulers text-gold me-1"></i> Dimensions</span>
                            <strong><?= e($rawDim); ?></strong>
                        </div>
                    </div>

                    <div class="ge-detail-cta-group">
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <button type="button"
                                        class="btn ge-btn-plum rounded-pill w-100 ge-detail-action-btn ge-enquiry-btn"
                                        data-product-id="<?= e($product['id']); ?>"
                                        data-product-name="<?= e($product['name']); ?>"
                                        data-product-brand="<?= e($product['brand']); ?>"
                                        data-product-image="<?= e($product['image']); ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#geEnquiryModal">
                                    <span>Enquire Now</span>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>
                            <div class="col-sm-6">
                                <button type="button"
                                        class="btn ge-btn-gold rounded-pill w-100 ge-detail-action-btn ge-enquiry-btn"
                                        data-product-id="<?= e($product['id']); ?>"
                                        data-product-name="<?= e($product['name']); ?> (Price Request)"
                                        data-product-brand="<?= e($product['brand']); ?>"
                                        data-product-image="<?= e($product['image']); ?>"
                                        data-bs-toggle="modal"
                                        data-bs-target="#geEnquiryModal">
                                    <i class="bi bi-tag me-2"></i>
                                    <span>Request Price</span>
                                </button>
                            </div>
                            <div class="col-12">
                                <a href="<?= e(ge_whatsapp_url($product['name'], strtoupper($product['id']))); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-detail-wa-btn rounded-pill w-100">
                                    <span class="ge-detail-wa-dot"><i class="bi bi-whatsapp"></i></span>
                                    <span>WhatsApp Enquiry for This Frame</span>
                                    <i class="bi bi-arrow-up-right ms-auto small opacity-75"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <p class="small text-muted mt-3 mb-0">
                        <i class="bi bi-shield-check text-gold me-1"></i> 100% Authentic Eyewear &bull; FREE Eye Test at M3M Urbana Premium, Sector 67
                    </p>
                </div>
            </div>

            <!-- Interactive Optical Tabs: Craftsmanship / Frame Anatomy / Lens Options -->
            <div class="ge-detail-tabs-wrap mt-5 pt-4 border-top border-ge-subtle">
                <ul class="nav ge-detail-nav-tabs mb-4" id="geDetailTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-craft-btn" data-bs-toggle="tab" data-bs-target="#tab-craft" type="button" role="tab">
                            Craftsmanship &amp; Optics
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-fit-btn" data-bs-toggle="tab" data-bs-target="#tab-fit" type="button" role="tab">
                            Frame Anatomy &amp; Fit
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-lens-btn" data-bs-toggle="tab" data-bs-target="#tab-lens" type="button" role="tab">
                            In-Store Lens Options
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="geDetailTabsContent">
                    <div class="tab-pane fade show active" id="tab-craft" role="tabpanel">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-8">
                                <p class="text-muted mb-2" style="font-size: 1.02rem;"><?= e($product['details'] ?? $product['description']); ?></p>
                                <p class="small text-muted mb-0"><strong>Optics:</strong> <?= e($product['lens_info'] ?? 'Custom prescription compatible'); ?></p>
                            </div>
                            <div class="col-lg-4">
                                <div class="ge-detail-optics-badge">
                                    <i class="bi bi-eye text-gold fs-4"></i>
                                    <div>
                                        <strong class="d-block text-plum small">Complimentary Eye Test</strong>
                                        <span class="small text-muted">Certified optometrist at Sector 67</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-fit" role="tabpanel">
                        <?php if ($dimParts): ?>
                            <div class="row g-3">
                                <?php foreach ($dimParts as $part): ?>
                                    <div class="col-sm-4">
                                        <div class="ge-detail-measure-pill">
                                            <i class="bi <?= e($part['icon']); ?> text-gold fs-5"></i>
                                            <div>
                                                <span class="small text-muted d-block"><?= e($part['label']); ?></span>
                                                <strong class="text-plum"><?= e($part['val']); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted mb-2"><strong>Specifications:</strong> <?= e($rawDim); ?></p>
                        <?php endif; ?>
                        <p class="small text-muted mt-3 mb-0"><strong>Recommended Fit:</strong> <?= e(ge_label($product['gender'])); ?> &bull; Custom nose-pad &amp; temple adjustment included at our boutique.</p>
                    </div>

                    <div class="tab-pane fade" id="tab-lens" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <div class="ge-detail-measure-pill">
                                    <i class="bi bi-eyeglasses text-gold fs-5"></i>
                                    <div><strong class="d-block small text-plum">Single &amp; Progressive Rx</strong><span class="small text-muted">High-index precision</span></div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="ge-detail-measure-pill">
                                    <i class="bi bi-laptop text-gold fs-5"></i>
                                    <div><strong class="d-block small text-plum">Blue-Light Filter</strong><span class="small text-muted">Anti-glare digital coat</span></div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="ge-detail-measure-pill">
                                    <i class="bi bi-brightness-high text-gold fs-5"></i>
                                    <div><strong class="d-block small text-plum">Polarized Sun</strong><span class="small text-muted">UV400 glare block</span></div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="ge-detail-measure-pill">
                                    <i class="bi bi-sun text-gold fs-5"></i>
                                    <div><strong class="d-block small text-plum">Photochromic</strong><span class="small text-muted">Adaptive light tint</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <div class="mt-5 pt-4 border-top border-ge-subtle">
                    <h2 class="ge-section-title h2 mb-4">You May Also <span class="ge-italic-plum">Admire.</span></h2>
                    <div class="row g-4">
                        <?php foreach ($relatedProducts as $product): ?>
                            <div class="col-lg-3 col-md-6">
                                <?php include __DIR__ . '/includes/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
