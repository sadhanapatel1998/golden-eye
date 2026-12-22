<?php
/**
 * Golden Eye - Centralized Site Configuration
 * Update placeholder contact details, social links, and WhatsApp number here.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'GOLDEN EYE');
define('SITE_TAGLINE', 'A Signature Eyewear Boutique');
define('SITE_DESCRIPTION', "Golden Eye is Gurugram's trusted sunglasses and eyewear store at M3M Urbana Premium, Sector 67 since 2019. Authentic designer frames from Tom Ford, Gucci, Prada, Versace, Ray-Ban, Oakley, prescription lenses, contact lenses, and FREE eye tests.");

// Logo path (replace with actual client logo file if needed)
define('SITE_LOGO', 'assets/images/logo/golden-eye-logo.svg');

// Boutique Contact Details (GMB Address Updated; Phone/Email placeholders until confirmed)
define('CONTACT_PHONE', '+91 98765 43210');
define('CONTACT_PHONE_RAW', '+919876543210');
define('WHATSAPP_NUMBER', '919876543210'); // International format without '+'
define('CONTACT_EMAIL', 'concierge@goldeneye-boutique.example');
define('BOUTIQUE_ADDRESS', 'M3M Urbana Premium, Sector 67, Gurugram, Haryana');
define('BOUTIQUE_HOURS', 'Mon – Sun: 10:30 AM – 8:30 PM');

// Social Media URLs (placeholders)
define('SOCIAL_INSTAGRAM', 'https://instagram.com/');
define('SOCIAL_FACEBOOK', 'https://facebook.com/');
define('SOCIAL_PINTEREST', 'https://pinterest.com/');
define('SOCIAL_YOUTUBE', 'https://youtube.com/');

// Pagination & Catalogue Defaults
define('PRODUCTS_PER_PAGE', 9);
