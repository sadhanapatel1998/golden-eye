<?php
/**
 * Golden Eye - Dynamic Reusable Inner Page Banner & Breadcrumb Section
 * Automatically resolves title & breadcrumb from $activePage / $bannerConfig
 * while using a single static background image across all inner pages.
 */

$staticBannerImage = 'assets/images/breadcrumb-bg.jpg';

$pageBannerMap = [
    'about' => [
        'title'           => 'About <span class="ge-italic-gold">Golden Eye</span>',
        'breadcrumbLabel' => 'About Us',
        'showStoreCard'   => true,
    ],
    'collections' => [
        'title'           => 'All <span class="ge-italic-gold">Collections</span>',
        'breadcrumbLabel' => 'Collections',
    ],
    'eyeglasses' => [
        'title'           => 'Optical <span class="ge-italic-gold">Eyeglasses</span>',
        'breadcrumbLabel' => 'Eyeglasses',
    ],
    'sunglasses' => [
        'title'           => 'Luxury <span class="ge-italic-gold">Sunglasses</span>',
        'breadcrumbLabel' => 'Sunglasses',
    ],
    'contact-lenses' => [
        'title'           => 'Contact <span class="ge-italic-gold">Lenses</span>',
        'breadcrumbLabel' => 'Contact Lenses',
    ],
    'brands' => [
        'title'           => 'Designer <span class="ge-italic-gold">Eyewear Brands</span>',
        'breadcrumbLabel' => 'Brands',
    ],
    'gallery' => [
        'title'           => 'Editorial <span class="ge-italic-gold">Lookbook</span>',
        'breadcrumbLabel' => 'Gallery',
    ],
    'contact' => [
        'title'           => 'Boutique <span class="ge-italic-gold">Concierge</span>',
        'breadcrumbLabel' => 'Contact Us',
    ],
    'privacy' => [
        'title'           => 'Privacy <span class="ge-italic-gold">Policy</span>',
        'breadcrumbLabel' => 'Privacy Policy',
    ],
    'thank-you' => [
        'title'           => 'Enquiry <span class="ge-italic-gold">Confirmation</span>',
        'breadcrumbLabel' => 'Thank You',
    ],
];

$pageKey = $activePage ?? '';
$autoConfig = $pageBannerMap[$pageKey] ?? [];
$mergedConfig = array_merge($autoConfig, is_array($bannerConfig ?? null) ? $bannerConfig : []);

$cleanPageTitle = trim(preg_replace('/\s*\|.*$/', '', (string) ($pageTitle ?? SITE_NAME)));
$bTitle = $mergedConfig['title'] ?? e($cleanPageTitle);
$bItems = $mergedConfig['breadcrumb'] ?? [];
$bLabel = $mergedConfig['breadcrumbLabel'] ?? $cleanPageTitle;
$bShowCard = !empty($mergedConfig['showStoreCard']);
?>
<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('<?= e($staticBannerImage); ?>');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <div class="row align-items-center g-4">
            <div class="<?= $bShowCard ? 'col-lg-8' : 'col-12'; ?>">
                <?= ge_render_breadcrumb($bItems, $bLabel); ?>
                <h1 class="display-4 fw-bold mb-0"><?= $bTitle; ?></h1>
            </div>
        </div>
    </div>
</section>
