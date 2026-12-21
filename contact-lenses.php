<?php
$pageTitle = "Contact Lenses | Golden Eye";
$metaDescription = "Enquire about breathable daily disposable, monthly, and couture color contact lenses at Golden Eye.";
$activePage = "contact-lenses";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$catalogueConfig = [
    'bannerTitle' => 'Contact Lenses',
    'bannerSubtitle' => 'High-oxygen silicone hydrogel daily lenses and subtle iris-enhancing shades with optometric guidance.',
    'bannerImage' => 'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=1400&q=80',
    'breadcrumbLabel' => 'Contact Lenses',
    'lockedCategory' => 'contact-lenses',
];

ob_start();
require __DIR__ . '/includes/catalogue-view.php';
$content = ob_get_clean();
require __DIR__ . '/layout.php';
