<?php
/**
 * Dynamic robots.txt — automatically uses localhost or live domain for Sitemap URL.
 */
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: text/plain; charset=utf-8');

$baseUrl = ge_base_url();
?>
User-agent: *
Allow: /
Disallow: /includes/
Disallow: /enquiry-submit.php
Disallow: /thank-you.php
Disallow: /rename-temp.php

Sitemap: <?= $baseUrl; ?>/sitemap.xml
