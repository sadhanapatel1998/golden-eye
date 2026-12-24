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

// Logo path
define('SITE_LOGO', 'assets/images/logo/golden-eye-logo.png');

// Boutique Contact Details (GMB Address Updated; Phone/Email placeholders until confirmed)
define('CONTACT_PHONE', '+91 79471 42419');
define('CONTACT_PHONE_RAW', '+917947142419');
define('WHATSAPP_NUMBER', '917947142419'); // International format without '+'
define('CONTACT_EMAIL', 'care.goldeneye@gmail.com');
define('BOUTIQUE_ADDRESS', 'M3M Urbana Premium, Sector 67, Gurugram, Haryana');
define('BOUTIQUE_HOURS', 'Mon – Sun: 11:00 AM – 9:00 PM');

// Social Media URLs (placeholders)
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/goldeneyem3m?utm_source=qr&cnvx=bmlpOTk1c2hwaWZq');
define('SOCIAL_FACEBOOK', 'https://www.facebook.com/share/1ASH8w6whX/');
define('SOCIAL_YOUTUBE', 'https://youtube.com/');

// Pagination & Catalogue Defaults
define('PRODUCTS_PER_PAGE', 9);
