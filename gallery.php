<?php
$pageTitle = "Lookbook Gallery | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Explore Golden Eye editorial fashion photography, designer eyewear campaigns, and Sector 67 boutique moments.";
$activePage = "gallery";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$localGalleryFiles = glob(__DIR__ . '/assets/images/gallery/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
natsort($localGalleryFiles);

$portraitImages = [];
$landscapeImages = [];

foreach ($localGalleryFiles as $filePath) {
    $url = 'assets/images/gallery/' . basename($filePath);
    $dims = @getimagesize($filePath);
    if ($dims && $dims[0] > $dims[1]) {
        $landscapeImages[] = $url;
    } else {
        $portraitImages[] = $url;
    }
}

if (empty($portraitImages) && empty($landscapeImages) && !empty($galleryItems)) {
    foreach ($galleryItems as $gItem) {
        $portraitImages[] = $gItem['image'];
    }
}

ob_start();
?>

<section class="ge-section-ivory ge-reveal-section">
    <div class="container-xl">
        <div class="row align-items-end g-4 mb-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-3 mb-2">
                    <span class="ge-kicker">LOOKBOOK &amp; CAMPAIGNS</span>
                    <span class="ge-kicker-line d-none d-sm-inline-block"></span>
                </div>
                <h2 class="ge-section-title mt-1 mb-0">Signature <span class="ge-italic-plum">Frames in Motion.</span></h2>
            </div>
            <div class="col-lg-5">
                <p class="text-muted mb-0">
                    Tap any frame to view in fullscreen. Visit our flagship boutique at M3M Urbana Premium, Sector 67, Gurugram to experience these collections in person.
                </p>
            </div>
        </div>

        <?php if (!empty($portraitImages)): ?>
            <div class="row g-3 g-md-4">
                <?php foreach ($portraitImages as $idx => $imgUrl): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="<?= e($imgUrl); ?>"
                           class="ge-gallery-vframe glightbox"
                           data-gallery="ge-full-lookbook"
                           aria-label="Golden Eye Lookbook Image <?= $idx + 1; ?>">
                            <div class="ge-gallery-vframe-inner">
                                <img src="<?= e($imgUrl); ?>" alt="Golden Eye Lookbook <?= $idx + 1; ?>" loading="lazy">
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($landscapeImages)): ?>
            <div class="mt-5 pt-4 border-top border-ge-subtle">
                <div class="mb-4">
                    <span class="ge-kicker">M3M URBANA PREMIUM &bull; SECTOR 67</span>
                    <h3 class="h2 mt-1 mb-0">Inside Our <span class="ge-italic-plum">Boutique.</span></h3>
                </div>
                <div class="row g-3 g-md-4">
                    <?php foreach ($landscapeImages as $idx => $imgUrl): ?>
                        <div class="col-12 col-md-6 col-lg-4">
                            <a href="<?= e($imgUrl); ?>"
                               class="ge-gallery-vframe ge-gallery-hframe glightbox"
                               data-gallery="ge-full-lookbook"
                               aria-label="Golden Eye Boutique Interior <?= $idx + 1; ?>">
                                <div class="ge-gallery-hframe-inner">
                                    <img src="<?= e($imgUrl); ?>" alt="Golden Eye Boutique Interior <?= $idx + 1; ?>" loading="lazy">
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
