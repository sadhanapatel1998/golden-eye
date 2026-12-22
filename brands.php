<?php
$pageTitle = "Designer Brands | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Explore authentic designer eyewear from Tom Ford, Gucci, Prada, Versace, Ray-Ban, and Oakley at Golden Eye, M3M Urbana Premium, Sector 67, Gurugram.";
$activePage = "brands";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

ob_start();
?>

<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1547194444-a435dc9fc2aa?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Brands</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2">Designer <span class="ge-italic-gold">Eyewear Brands</span></h1>
        <p class="lead opacity-75 mb-0" style="max-width: 660px;">Shop authentic designer sunglasses and optical frames from Tom Ford, Gucci, Prada, Versace, Ray-Ban, Oakley, and more at M3M Urbana Premium, Sector 67, Gurugram.</p>
    </div>
</section>

<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="row g-4">
            <?php foreach ($brands as $brand): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white border border-ge-subtle p-4 rounded h-100 d-flex flex-column justify-content-between">
                        <div>
                            <span class="ge-kicker"><?= e($brand['origin']); ?></span>
                            <h2 class="h3 mt-2 mb-2"><?= e($brand['name']); ?></h2>
                            <p class="text-muted small mb-4"><?= e($brand['tagline']); ?></p>
                        </div>
                        <a href="collections.php?brand=<?= urlencode($brand['name']); ?>" class="btn ge-btn-outline-plum w-100">
                            View Frames <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
