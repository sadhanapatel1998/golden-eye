<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/data.php';

$pageTitle = $pageTitle ?? (SITE_NAME . ' | ' . SITE_TAGLINE);
$metaDescription = $metaDescription ?? SITE_DESCRIPTION;
$activePage = $activePage ?? 'home';
$baseUrl = ge_base_url();
$rawOgImage = $ogImage ?? 'assets/images/gallery/g9.jpeg';
if (preg_match('#^https?://#i', $rawOgImage)) {
    $resolvedOgImage = $rawOgImage;
} else {
    $resolvedOgImage = $baseUrl . '/' . ltrim($rawOgImage, '/');
}
$currentUrl = $baseUrl . '/' . ltrim(basename($_SERVER['PHP_SELF'] ?? 'index.php'), '/')
    . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle); ?></title>
    <meta name="description" content="<?= e($metaDescription); ?>">

    <!-- Standard Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon/favicon.ico">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="assets/favicon/android-chrome-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="assets/favicon/android-chrome-512x512.png">
    <link rel="manifest" href="assets/favicon/site.webmanifest">

    <!-- Open Graph & Social Share Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= e($currentUrl); ?>">
    <meta property="og:title" content="<?= e($pageTitle); ?>">
    <meta property="og:description" content="<?= e($metaDescription); ?>">
    <meta property="og:image" content="<?= e($resolvedOgImage); ?>">
    <meta property="og:site_name" content="<?= e(SITE_NAME); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle); ?>">
    <meta name="twitter:description" content="<?= e($metaDescription); ?>">
    <meta name="twitter:image" content="<?= e($resolvedOgImage); ?>">

    <!-- Google Fonts: Jost (Geometric Sans matching Futura-style luxury optical typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Swiper.js CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <!-- GLightbox CSS -->
    <link href="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css" rel="stylesheet">

    <!-- Golden Eye Custom Styles -->
    <link href="assets/css/style.css?v=2" rel="stylesheet">
    <link href="assets/css/animations.css" rel="stylesheet">
    <link href="assets/css/responsive.css" rel="stylesheet">
</head>

<body class="ge-body" data-active-page="<?= e($activePage); ?>">

    <a href="#main-content" class="ge-skip-link">Skip to main content</a>

    <!-- Level 1: Top Luxury Utility Bar -->
    <div class="ge-top-bar d-none d-lg-block">
        <div class="container-xl">
            <div class="d-flex align-items-center justify-content-between py-2">
                <div class="ge-top-bar-left d-flex align-items-center gap-4">
                    <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>" class="ge-top-link">
                        <i class="bi bi-telephone me-1"></i> <?= e(CONTACT_PHONE); ?>
                    </a>
                    <span class="ge-top-divider">|</span>
                    <button type="button" class="ge-top-link ge-top-btn" data-bs-toggle="modal"
                        data-bs-target="#geEnquiryModal" data-enquiry-context="Private Boutique Consultation">
                        <i class="bi bi-stars me-1"></i> Book Private Styling
                    </button>
                </div>
                <div class="ge-top-bar-center">
                    <span class="ge-top-kicker">CURATED LUXURY EYEWEAR &bull; ENQUIRY BOUTIQUE</span>
                </div>
                <div class="ge-top-bar-right d-flex align-items-center gap-3">
                    <a href="<?= e(SOCIAL_INSTAGRAM); ?>" target="_blank" rel="noopener noreferrer"
                        class="ge-social-icon" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="<?= e(SOCIAL_FACEBOOK); ?>" target="_blank" rel="noopener noreferrer"
                        class="ge-social-icon" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"
                        class="ge-social-icon" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Level 2: Main Header & Navigation -->
    <header id="geMainHeader" class="ge-header sticky-top">
        <div class="container-xl">
            <div class="ge-header-inner d-flex align-items-center justify-content-between">
                <!-- Brand Logo (Blended into Midnight Plum Header) -->
                <a href="index.php" class="ge-logo-box" aria-label="Golden Eye Home">
                    <img src="assets/images/logo/golden-eye-logo.png" alt="Golden Eye Logo" class="ge-logo-img"
                        width="190" height="54">
                </a>

                <!-- Desktop Navigation -->
                <nav class="ge-nav d-none d-xl-flex align-items-center" aria-label="Primary Navigation">
                    <ul class="ge-nav-list d-flex align-items-center list-unstyled mb-0">
                        <li class="ge-nav-item">
                            <a href="index.php"
                                class="ge-nav-link <?= $activePage === 'home' ? 'active' : ''; ?>">Home</a>
                        </li>
                        <li class="ge-nav-item">
                            <a href="about.php"
                                class="ge-nav-link <?= $activePage === 'about' ? 'active' : ''; ?>">About Us</a>
                        </li>
                        <li class="ge-nav-item ge-has-megamenu">
                            <a href="eyeglasses.php"
                                class="ge-nav-link <?= $activePage === 'eyeglasses' ? 'active' : ''; ?>">
                                Eyeglasses <i class="bi bi-chevron-down ge-nav-caret"></i>
                            </a>
                            <!-- Level 3: Compact Luxury Dropdown -->
                            <div class="ge-megamenu" role="region" aria-label="Eyeglasses Mega Menu">
                                <div class="ge-mega-topbar">
                                    <span class="ge-mega-heading mb-0">Curated Eyeglasses Edit</span>
                                    <a href="eyeglasses.php" class="ge-mega-viewall">View All Eyeglasses <i
                                            class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                                <div class="row g-4 align-items-stretch">
                                    <div class="col-lg-3">
                                        <span class="ge-mega-heading">By Gender</span>
                                        <ul class="ge-mega-list">
                                            <li><a href="eyeglasses.php?gender=men">Men's Eyeglasses</a></li>
                                            <li><a href="eyeglasses.php?gender=women">Women's Eyeglasses</a></li>
                                            <li><a href="eyeglasses.php?gender=unisex">Unisex Opticals</a></li>
                                            <li><a href="collections.php">All Collections</a></li>
                                        </ul>
                                        <span class="ge-mega-heading mt-3">By Material</span>
                                        <ul class="ge-mega-list">
                                            <li><a href="eyeglasses.php?material=titanium">Japanese Titanium</a></li>
                                            <li><a href="eyeglasses.php?material=acetate">Italian Acetate</a></li>
                                            <li><a href="eyeglasses.php?material=metal">Fine Metal</a></li>
                                            <li><a href="eyeglasses.php?material=mixed">Mixed Craft</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-5">
                                        <span class="ge-mega-heading">By Frame Shape</span>
                                        <div class="row g-2">
                                            <?php foreach ($frameShapes as $shape): ?>
                                                <div class="col-6">
                                                    <a href="eyeglasses.php?shape=<?= e($shape['slug']); ?>"
                                                        class="ge-mega-shape-link">
                                                        <img src="<?= e($shape['svg']); ?>" alt="<?= e($shape['name']); ?>"
                                                            width="34" height="14">
                                                        <span><?= e($shape['name']); ?></span>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ge-mega-editorial">
                                            <img src="https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=700&q=80"
                                                alt="Curated Optical Frames" loading="lazy">
                                            <div class="ge-mega-editorial-overlay">
                                                <span class="ge-mega-tag">OPTICAL EDIT</span>
                                                <h4 class="h5 mb-1">Architectural Clarity</h4>
                                                <a href="eyeglasses.php" class="ge-mega-cta">Explore <i
                                                        class="bi bi-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="ge-nav-item ge-has-megamenu">
                            <a href="sunglasses.php"
                                class="ge-nav-link <?= $activePage === 'sunglasses' ? 'active' : ''; ?>">
                                Sunglasses <i class="bi bi-chevron-down ge-nav-caret"></i>
                            </a>
                            <div class="ge-megamenu" role="region" aria-label="Sunglasses Mega Menu">
                                <div class="ge-mega-topbar">
                                    <span class="ge-mega-heading mb-0">Curated Sunglasses Edit</span>
                                    <a href="sunglasses.php" class="ge-mega-viewall">View All Sunglasses <i
                                            class="bi bi-arrow-right ms-1"></i></a>
                                </div>
                                <div class="row g-4 align-items-stretch">
                                    <div class="col-lg-3">
                                        <span class="ge-mega-heading">By Gender</span>
                                        <ul class="ge-mega-list">
                                            <li><a href="sunglasses.php?gender=women">Women's Sunglasses</a></li>
                                            <li><a href="sunglasses.php?gender=men">Men's Sunglasses</a></li>
                                            <li><a href="sunglasses.php?gender=unisex">Unisex Sun Icons</a></li>
                                            <li><a href="collections.php?category=sunglasses">View All Sun</a></li>
                                        </ul>
                                        <span class="ge-mega-heading mt-3">By Collection</span>
                                        <ul class="ge-mega-list">
                                            <li><a href="sunglasses.php?brand=Signature+Collection">Signature
                                                    Collection</a></li>
                                            <li><a href="sunglasses.php?brand=Atelier+Priv%C3%A9">Atelier Privé</a></li>
                                            <li><a href="sunglasses.php?brand=Luminary+Studio">Luminary Studio</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-lg-5">
                                        <span class="ge-mega-heading">Signature Shapes</span>
                                        <div class="row g-2">
                                            <?php foreach ($frameShapes as $shape): ?>
                                                <div class="col-6">
                                                    <a href="sunglasses.php?shape=<?= e($shape['slug']); ?>"
                                                        class="ge-mega-shape-link">
                                                        <img src="<?= e($shape['svg']); ?>" alt="<?= e($shape['name']); ?>"
                                                            width="34" height="14">
                                                        <span><?= e($shape['name']); ?></span>
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="ge-mega-editorial">
                                            <img src="assets/images/resource/sunglass3.jpg"
                                                alt="Luxury Sunglasses Campaign" loading="lazy">
                                            <div class="ge-mega-editorial-overlay">
                                                <span class="ge-mega-tag">SUN CAMPAIGN</span>
                                                <h4 class="h5 mb-1">Sculpted in Light</h4>
                                                <a href="sunglasses.php" class="ge-mega-cta">Explore <i
                                                        class="bi bi-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="ge-nav-item">
                            <a href="contact-lenses.php"
                                class="ge-nav-link <?= $activePage === 'contact-lenses' ? 'active' : ''; ?>">Contact
                                Lenses</a>
                        </li>
                        <li class="ge-nav-item">
                            <a href="brands.php"
                                class="ge-nav-link <?= $activePage === 'brands' ? 'active' : ''; ?>">Brands</a>
                        </li>
                        <li class="ge-nav-item">
                            <a href="contact.php"
                                class="ge-nav-link <?= $activePage === 'contact' ? 'active' : ''; ?>">Contact Us</a>
                        </li>
                    </ul>
                </nav>

                <!-- Header Actions (Search + Enquire Now — No Cart / Account) -->
                <div class="ge-header-actions d-flex align-items-center gap-2 gap-md-3">
                    <!-- <button type="button" class="ge-icon-btn" id="geSearchToggle" aria-label="Search Eyewear" data-bs-toggle="collapse" data-bs-target="#geHeaderSearchBar" aria-expanded="false">
                    <i class="bi bi-search"></i>
                </button> -->
                    <button type="button"
                        class="btn ge-btn-gold d-none d-sm-inline-flex align-items-center gap-2 ge-magnetic"
                        data-bs-toggle="modal" data-bs-target="#geEnquiryModal">
                        <span>Enquire Now</span>
                        <i class="bi bi-arrow-up-right"></i>
                    </button>
                    <button type="button" class="ge-mobile-toggle d-xl-none" data-bs-toggle="offcanvas"
                        data-bs-target="#geMobileNav" aria-controls="geMobileNav" aria-label="Open Navigation Menu">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Expandable Product Search Bar -->
        <div class="collapse ge-search-drawer" id="geHeaderSearchBar">
            <div class="container-xl py-3">
                <form action="collections.php" method="get" class="ge-search-form d-flex align-items-center gap-2">
                    <i class="bi bi-search text-gold"></i>
                    <input type="search" name="q" class="form-control ge-search-input"
                        placeholder="Search by frame name, shape (aviator, cat eye), material, or code..."
                        aria-label="Search eyewear catalogue">
                    <button type="submit" class="btn ge-btn-gold">Search</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Mobile Offcanvas Navigation -->
    <div class="offcanvas offcanvas-end ge-mobile-offcanvas" tabindex="-1" id="geMobileNav"
        aria-labelledby="geMobileNavLabel">
        <div class="offcanvas-header ge-mobile-offcanvas-header">
            <div class="ge-logo-box-sm" id="geMobileNavLabel">
                <img src="<?= e(SITE_LOGO); ?>" alt="<?= e(SITE_NAME); ?>" height="44"
                    style="width: auto; object-fit: contain;">
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <ul class="ge-mobile-nav-list list-unstyled">
                <li><a href="index.php" class="<?= $activePage === 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="about.php" class="<?= $activePage === 'about' ? 'active' : ''; ?>">About Us</a></li>
                <li>
                    <a class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#geMobEye" role="button" aria-expanded="false">
                        <span>Eyeglasses</span><i class="bi bi-plus"></i>
                    </a>
                    <div class="collapse ge-mobile-sub" id="geMobEye">
                        <a href="eyeglasses.php">All Eyeglasses</a>
                        <a href="eyeglasses.php?gender=men">Men's Eyeglasses</a>
                        <a href="eyeglasses.php?gender=women">Women's Eyeglasses</a>
                        <a href="eyeglasses.php?material=titanium">Titanium Frames</a>
                    </div>
                </li>
                <li>
                    <a class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#geMobSun" role="button" aria-expanded="false">
                        <span>Sunglasses</span><i class="bi bi-plus"></i>
                    </a>
                    <div class="collapse ge-mobile-sub" id="geMobSun">
                        <a href="sunglasses.php">All Sunglasses</a>
                        <a href="sunglasses.php?gender=women">Women's Sunglasses</a>
                        <a href="sunglasses.php?gender=men">Men's Sunglasses</a>
                        <a href="sunglasses.php?shape=aviator">Aviator Sunglasses</a>
                    </div>
                </li>
                <li><a href="contact-lenses.php"
                        class="<?= $activePage === 'contact-lenses' ? 'active' : ''; ?>">Contact Lenses</a></li>
                <li><a href="brands.php" class="<?= $activePage === 'brands' ? 'active' : ''; ?>">Brands</a></li>
                <li><a href="contact.php" class="<?= $activePage === 'contact' ? 'active' : ''; ?>">Contact Us</a></li>
            </ul>

            <div class="ge-mobile-footer pt-4 border-top border-secondary border-opacity-25">
                <button type="button" class="btn ge-btn-gold w-100 mb-3" data-bs-dismiss="offcanvas"
                    data-bs-toggle="modal" data-bs-target="#geEnquiryModal">
                    Enquire Now
                </button>
                <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"
                    class="btn btn-outline-light w-100 mb-3">
                    <i class="bi bi-whatsapp me-2"></i> WhatsApp Concierge
                </a>
                <p class="small text-center mb-0 opacity-75"><?= e(CONTACT_PHONE); ?></p>
            </div>
        </div>
    </div>