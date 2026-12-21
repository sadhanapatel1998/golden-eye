<?php
$pageTitle = "Eyeglasses | Golden Eye";
$metaDescription = "Explore Golden Eye luxury optical eyeglasses in Japanese titanium, Italian acetate, and mixed metals.";
$activePage = "eyeglasses";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$catalogueConfig = [
    'bannerTitle' => 'Optical Eyeglasses',
    'bannerSubtitle' => 'Precision-balanced frames tailored for single-vision, progressive, and blue-light lenses.',
    'bannerImage' => 'https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=1400&q=80',
    'breadcrumbLabel' => 'Eyeglasses',
    'lockedCategory' => 'eyeglasses',
];

ob_start();
require __DIR__ . '/includes/catalogue-view.php';
$content = ob_get_clean();
require __DIR__ . '/layout.php';
