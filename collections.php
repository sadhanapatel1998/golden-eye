<?php
$pageTitle = "All Collections | Golden Eye";
$metaDescription = "Browse the complete Golden Eye luxury eyewear catalogue—sunglasses, optical eyeglasses, and contact lenses curated for enquiry.";
$activePage = "collections";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$catalogueConfig = [
    'bannerTitle' => 'All Eyewear Collections',
    'bannerSubtitle' => 'Sculpted sunglasses, architectural optical frames, and breathable lenses curated for bespoke enquiry.',
    'bannerImage' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1400&q=80',
    'breadcrumbLabel' => 'Collections',
    'lockedCategory' => null,
];

ob_start();
require __DIR__ . '/includes/catalogue-view.php';
$content = ob_get_clean();
require __DIR__ . '/layout.php';
