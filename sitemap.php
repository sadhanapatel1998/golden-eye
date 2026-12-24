<?php
/**
 * Dynamic XML Sitemap — automatically adapts to localhost or live domain
 * and includes all products from includes/data.php.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

header('Content-Type: application/xml; charset=utf-8');

$baseUrl = ge_base_url();
$today = date('Y-m-d');

$staticPages = [
    ['path' => '/index.php',          'changefreq' => 'weekly',  'priority' => '1.0'],
    ['path' => '/collections.php',    'changefreq' => 'weekly',  'priority' => '0.9'],
    ['path' => '/eyeglasses.php',     'changefreq' => 'weekly',  'priority' => '0.9'],
    ['path' => '/sunglasses.php',     'changefreq' => 'weekly',  'priority' => '0.9'],
    ['path' => '/contact-lenses.php', 'changefreq' => 'weekly',  'priority' => '0.8'],
    ['path' => '/brands.php',         'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/about.php',          'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/gallery.php',        'changefreq' => 'monthly', 'priority' => '0.7'],
    ['path' => '/contact.php',        'changefreq' => 'monthly', 'priority' => '0.8'],
    ['path' => '/privacy-policy.php', 'changefreq' => 'yearly',  'priority' => '0.4'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($staticPages as $page): ?>
    <url>
        <loc><?= htmlspecialchars($baseUrl . $page['path'], ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod><?= $today; ?></lastmod>
        <changefreq><?= $page['changefreq']; ?></changefreq>
        <priority><?= $page['priority']; ?></priority>
    </url>
<?php endforeach; ?>
<?php foreach ($products as $product):
    if (empty($product['slug'])) { continue; }
    $loc = $baseUrl . '/product-details.php?slug=' . rawurlencode($product['slug']);
?>
    <url>
        <loc><?= htmlspecialchars($loc, ENT_XML1, 'UTF-8'); ?></loc>
        <lastmod><?= $today; ?></lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
<?php endforeach; ?>
</urlset>
