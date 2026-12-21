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
} else {
    $pageTitle = $product['name'] . " | Golden Eye";
    $metaDescription = $product['description'];
    $activePage = $product['category'];
    $relatedProducts = ge_get_related_products($products, $product, 4);
}

ob_start();
?>

<?php if (!$product): ?>
    <section class="ge-section-ivory py-5">
        <div class="container-xl py-5 text-center">
            <span class="ge-kicker">CATALOGUE NOTICE</span>
            <h1 class="ge-section-title mt-2">Eyewear Piece Not Found</h1>
            <p class="text-muted mb-4">The frame you requested may have been archived or the link is incomplete.</p>
            <a href="collections.php" class="btn ge-btn-plum">Browse All Collections</a>
        </div>
    </section>
<?php else: ?>
    <!-- Breadcrumb Header -->
    <section class="bg-white border-bottom border-ge-subtle py-3">
        <div class="container-xl">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none text-muted">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= e($product['category']); ?>.php" class="text-decoration-none text-muted"><?= e(ge_label($product['category'])); ?></a></li>
                    <li class="breadcrumb-item active text-plum fw-semibold" aria-current="page"><?= e($product['name']); ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Main Product Details -->
    <section class="ge-section-ivory py-5">
        <div class="container-xl">
            <div class="row g-5">
                <!-- Left: Gallery + Zoom + Lightbox -->
                <div class="col-lg-6">
                    <div class="ge-detail-main-img mb-3">
                        <a href="<?= e($product['gallery'][0] ?? $product['image']); ?>" id="geDetailLightboxLink" class="glightbox" data-gallery="product-gallery" data-title="<?= e($product['name']); ?>">
                            <img src="<?= e($product['gallery'][0] ?? $product['image']); ?>" id="geDetailMainImg" alt="<?= e($product['name']); ?>">
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($product['gallery'] as $idx => $gImg): ?>
                            <img src="<?= e($gImg); ?>"
                                 data-full-src="<?= e($gImg); ?>"
                                 alt="<?= e($product['name']); ?> angle <?= $idx + 1; ?>"
                                 class="ge-detail-thumb <?= $idx === 0 ? 'active' : ''; ?>">
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Specs & Enquiry CTAs -->
                <div class="col-lg-6">
                    <span class="ge-kicker"><?= e($product['brand']); ?> &bull; <?= e(strtoupper($product['id'])); ?></span>
                    <h1 class="ge-section-title mt-2 mb-3"><?= e($product['name']); ?></h1>
                    <p class="lead text-muted mb-4"><?= e($product['description']); ?></p>

                    <div class="mb-4">
                        <span class="small fw-semibold text-uppercase d-block mb-2">Available Finishes</span>
                        <div class="d-flex gap-2">
                            <?php foreach ($product['colors'] as $hex): ?>
                                <span class="ge-swatch" style="width: 24px; height: 24px; background-color: <?= e($hex); ?>;" title="<?= e($hex); ?>"></span>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="bg-white border border-ge-subtle rounded p-3 mb-4">
                        <div class="row g-3 small">
                            <div class="col-6">
                                <span class="text-muted d-block">Frame Shape</span>
                                <strong><?= e(ge_label($product['shape'])); ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Material</span>
                                <strong><?= e(ge_label($product['material'])); ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Frame Type</span>
                                <strong><?= e(ge_label($product['frame_type'])); ?></strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Dimensions</span>
                                <strong><?= e($product['dimensions'] ?? 'Standard Fit'); ?></strong>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-3">
                        <button type="button"
                                class="btn ge-btn-plum flex-grow-1 ge-enquiry-btn"
                                data-product-id="<?= e($product['id']); ?>"
                                data-product-name="<?= e($product['name']); ?>"
                                data-product-brand="<?= e($product['brand']); ?>"
                                data-product-image="<?= e($product['image']); ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#geEnquiryModal">
                            Enquire Now
                        </button>
                        <button type="button"
                                class="btn ge-btn-gold flex-grow-1 ge-enquiry-btn"
                                data-product-id="<?= e($product['id']); ?>"
                                data-product-name="<?= e($product['name']); ?> (Price Request)"
                                data-product-brand="<?= e($product['brand']); ?>"
                                data-product-image="<?= e($product['image']); ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#geEnquiryModal">
                            Request Price
                        </button>
                        <a href="<?= e(ge_whatsapp_url($product['name'], strtoupper($product['id']))); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100">
                            <i class="bi bi-whatsapp me-2"></i> WhatsApp Enquiry for This Frame
                        </a>
                    </div>
                </div>
            </div>

            <!-- Detailed Information & Frame Size Guide -->
            <div class="row g-4 mt-5 pt-4 border-top border-ge-subtle">
                <div class="col-lg-6">
                    <h2 class="h4 mb-3">Craftsmanship &amp; Lens Notes</h2>
                    <p class="text-muted"><?= e($product['details'] ?? $product['description']); ?></p>
                    <p class="small text-muted mb-0"><strong>Optics:</strong> <?= e($product['lens_info'] ?? 'Custom prescription compatible'); ?></p>
                </div>
                <div class="col-lg-6">
                    <h2 class="h4 mb-3">Frame Size Guide</h2>
                    <div class="table-responsive">
                        <table class="table table-sm bg-white border">
                            <tbody>
                                <tr><th>Dimensions</th><td><?= e($product['dimensions'] ?? '52-18-142 mm'); ?> (Lens - Bridge - Temple)</td></tr>
                                <tr><th>Gender Fit</th><td><?= e(ge_label($product['gender'])); ?></td></tr>
                                <tr><th>Customization</th><td>Prescription, Blue-Light, Polarized &amp; Photochromic options available by enquiry</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($relatedProducts)): ?>
                <div class="mt-5 pt-4">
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
