<?php
$pageTitle = "Lookbook Gallery | Golden Eye";
$metaDescription = "Explore Golden Eye editorial fashion photography, eyewear close-ups, and boutique moments.";
$activePage = "gallery";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

ob_start();
?>

<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1672093977441-949375db52e1?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Gallery</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2">Editorial <span class="ge-italic-gold">Lookbook</span></h1>
        <p class="lead opacity-75 mb-0">Click any photograph to inspect full-screen in our lightbox.</p>
    </div>
</section>

<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
            <button type="button" class="ge-tab-btn active" data-gallery-filter="all">All</button>
            <button type="button" class="ge-tab-btn" data-gallery-filter="Editorial">Editorial</button>
            <button type="button" class="ge-tab-btn" data-gallery-filter="Sunglasses">Sunglasses</button>
            <button type="button" class="ge-tab-btn" data-gallery-filter="Eyeglasses">Eyeglasses</button>
        </div>

        <div class="ge-masonry">
            <?php foreach ($galleryItems as $item): ?>
                <a href="<?= e($item['image']); ?>"
                   class="ge-masonry-item glightbox"
                   data-gallery="ge-full-gallery"
                   data-gallery-cat="<?= e($item['category']); ?>"
                   data-title="<?= e($item['title']); ?>">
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

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
