<?php
$pageTitle = "Sunglasses | Golden Eye";
$metaDescription = "Discover Golden Eye designer sunglasses—aviators, cat-eyes, oversized, and geometric silhouettes.";
$activePage = "sunglasses";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$catalogueConfig = [
    'bannerTitle' => 'Luxury Sunglasses',
    'bannerSubtitle' => 'UV400 polarized and jewel-toned gradient lenses framed in sculpted acetates and brushed gold.',
    'bannerImage' => 'https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=1400&q=80',
    'breadcrumbLabel' => 'Sunglasses',
    'lockedCategory' => 'sunglasses',
];

ob_start();
require __DIR__ . '/includes/catalogue-view.php';
$content = ob_get_clean();
require __DIR__ . '/layout.php';
