<?php
/**
 * Reusable Product Card Component
 * Expects $product array in scope.
 */
if (empty($product) || !is_array($product)) {
    return;
}

$pId = $product['id'] ?? '';
$pSlug = $product['slug'] ?? '';
$pName = $product['name'] ?? '';
$pBrand = $product['brand'] ?? '';
$pShape = $product['shape'] ?? '';
$pCategory = $product['category'] ?? '';
$pImage = $product['image'] ?? '';
$pHoverImage = $product['hover_image'] ?? $pImage;
$pColors = $product['colors'] ?? [];
$detailUrl = 'product-details.php?slug=' . urlencode($pSlug);
?>
<article class="ge-product-card" data-tilt>
    <div class="ge-product-media">
        <a href="<?= e($detailUrl); ?>" class="ge-product-img-link" aria-label="View <?= e($pName); ?>">
            <img src="<?= e($pImage); ?>" alt="<?= e($pName . ' - ' . $pBrand); ?>" class="ge-product-img-primary" loading="lazy">
            <?php if ($pHoverImage && $pHoverImage !== $pImage): ?>
                <img src="<?= e($pHoverImage); ?>" alt="<?= e($pName); ?> alternate angle" class="ge-product-img-hover" loading="lazy">
            <?php endif; ?>
        </a>
        <span class="ge-product-badge"><?= e(ge_label($pShape)); ?></span>
    </div>

    <div class="ge-product-body">
        <div>
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="ge-product-brand"><?= e($pBrand); ?></span>
                <span class="ge-product-code"><?= e(strtoupper($pId)); ?></span>
            </div>
            <h3 class="ge-product-title">
                <a href="<?= e($detailUrl); ?>"><?= e($pName); ?></a>
            </h3>
        </div>

        <div class="d-flex align-items-center justify-content-between mt-3 pt-2 border-top border-ge-subtle">
            <div class="ge-swatches" aria-label="Available finishes">
                <?php foreach ($pColors as $hex): ?>
                    <span class="ge-swatch" style="background-color: <?= e($hex); ?>;" title="Finish <?= e($hex); ?>"></span>
                <?php endforeach; ?>
            </div>
            <span class="ge-product-cat-label"><?= e(ge_label($pCategory)); ?></span>
        </div>

        <div class="ge-product-footer-actions d-flex gap-2 mt-3">
            <a href="<?= e($detailUrl); ?>" class="btn ge-card-btn-outline">Details</a>
            <button
                type="button"
                class="btn ge-card-btn-gold ge-enquiry-btn"
                data-product-id="<?= e($pId); ?>"
                data-product-name="<?= e($pName); ?>"
                data-product-brand="<?= e($pBrand); ?>"
                data-product-image="<?= e($pImage); ?>"
                data-bs-toggle="modal"
                data-bs-target="#geEnquiryModal">
                Enquire Now
            </button>
        </div>
    </div>
</article>
