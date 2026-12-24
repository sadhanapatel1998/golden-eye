<?php
/**
 * Golden Eye - Helper Functions & Security Utilities
 */

/**
 * Safely escape output for HTML context.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Resolve dynamic base URL (works automatically on localhost and live production domains).
 */
function ge_base_url(): string
{
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') == 443)
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $basePath = rtrim($scriptDir, '/');
    return $scheme . '://' . $host . $basePath;
}

/**
 * Generate or retrieve CSRF token for forms.
 */
function ge_csrf_token(): string
{
    if (empty($_SESSION['ge_csrf_token'])) {
        $_SESSION['ge_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ge_csrf_token'];
}

/**
 * Verify submitted CSRF token.
 */
function ge_verify_csrf(?string $token): bool
{
    if (empty($_SESSION['ge_csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['ge_csrf_token'], $token);
}

/**
 * Build WhatsApp enquiry URL with optional product context.
 */
function ge_whatsapp_url(?string $productName = null, ?string $productCode = null): string
{
    $number = defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '919876543210';
    if ($productName) {
        $codePart = $productCode ? " (Code: {$productCode})" : '';
        $text = "Hello Golden Eye Boutique, I would like to enquire about {$productName}{$codePart}. Please share availability and pricing details.";
    } else {
        $text = "Hello Golden Eye Boutique, I would like to book a styling consultation / enquire about your eyewear collection.";
    }
    return 'https://wa.me/' . rawurlencode($number) . '?text=' . rawurlencode($text);
}

/**
 * Filter and sort products array based on query parameters.
 */
function ge_filter_products(array $products, array $filters = []): array
{
    $filtered = array_filter($products, static function (array $product) use ($filters): bool {
        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            if (($product['category'] ?? '') !== $filters['category']) {
                return false;
            }
        }
        if (!empty($filters['gender']) && $filters['gender'] !== 'all') {
            $g = $product['gender'] ?? 'unisex';
            $allowUnisex = in_array($filters['gender'], ['men', 'women'], true);
            if ($g !== $filters['gender'] && !($allowUnisex && $g === 'unisex')) {
                return false;
            }
        }
        if (!empty($filters['brand']) && $filters['brand'] !== 'all') {
            if (strtolower($product['brand'] ?? '') !== strtolower($filters['brand'])) {
                return false;
            }
        }
        if (!empty($filters['shape']) && $filters['shape'] !== 'all') {
            if (($product['shape'] ?? '') !== $filters['shape']) {
                return false;
            }
        }
        if (!empty($filters['material']) && $filters['material'] !== 'all') {
            if (($product['material'] ?? '') !== $filters['material']) {
                return false;
            }
        }
        if (!empty($filters['frame_type']) && $filters['frame_type'] !== 'all') {
            if (($product['frame_type'] ?? '') !== $filters['frame_type']) {
                return false;
            }
        }
        if (!empty($filters['color']) && $filters['color'] !== 'all') {
            $colors = array_map('strtolower', $product['colors'] ?? []);
            if (!in_array(strtolower($filters['color']), $colors, true)) {
                return false;
            }
        }
        if (!empty($filters['q'])) {
            $q = strtolower(trim($filters['q']));
            $haystack = strtolower(
                ($product['name'] ?? '') . ' ' .
                ($product['brand'] ?? '') . ' ' .
                ($product['shape'] ?? '') . ' ' .
                ($product['material'] ?? '') . ' ' .
                ($product['category'] ?? '') . ' ' .
                ($product['description'] ?? '') . ' ' .
                ($product['id'] ?? '')
            );
            if (strpos($haystack, $q) === false) {
                return false;
            }
        }
        return true;
    });

    $filtered = array_values($filtered);

    $sort = $filters['sort'] ?? 'featured';
    usort($filtered, static function (array $a, array $b) use ($sort): int {
        switch ($sort) {
            case 'name-asc':
                return strcmp($a['name'], $b['name']);
            case 'name-desc':
                return strcmp($b['name'], $a['name']);
            case 'newest':
                return strcmp($b['id'], $a['id']);
            case 'featured':
            default:
                $fa = !empty($a['featured']) ? 1 : 0;
                $fb = !empty($b['featured']) ? 1 : 0;
                return $fb <=> $fa;
        }
    });

    return $filtered;
}

/**
 * Find single product by slug.
 */
function ge_get_product_by_slug(array $products, string $slug): ?array
{
    foreach ($products as $product) {
        if (($product['slug'] ?? '') === $slug) {
            return $product;
        }
    }
    return null;
}

/**
 * Get related products sharing category or shape.
 */
function ge_get_related_products(array $products, array $current, int $limit = 4): array
{
    $related = [];
    foreach ($products as $product) {
        if ($product['id'] === $current['id']) {
            continue;
        }
        if ($product['category'] === $current['category'] || $product['shape'] === $current['shape']) {
            $related[] = $product;
        }
        if (count($related) >= $limit) {
            break;
        }
    }
    return $related;
}

/**
 * Human-readable label helper for slugs.
 */
function ge_label(string $slug): string
{
    return ucwords(str_replace('-', ' ', $slug));
}

/**
 * Render dynamic Bootstrap breadcrumb navigation.
 * Pass optional $items = [['label' => '...', 'url' => '...'], ...]; last item is active.
 */
function ge_render_breadcrumb(array $items = [], string $fallbackLabel = ''): string
{
    if (empty($items)) {
        $label = $fallbackLabel ?: ge_label((string) ($GLOBALS['activePage'] ?? 'Page'));
        $items = [['label' => $label]];
    }

    $html = '<nav aria-label="breadcrumb" class="ge-breadcrumb mb-3"><ol class="breadcrumb mb-0">';
    $html .= '<li class="breadcrumb-item"><a href="index.php">Home</a></li>';

    $lastIdx = count($items) - 1;
    foreach ($items as $idx => $item) {
        $label = e($item['label'] ?? '');
        if ($idx === $lastIdx || empty($item['url'])) {
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . $label . '</li>';
        } else {
            $html .= '<li class="breadcrumb-item"><a href="' . e($item['url']) . '">' . $label . '</a></li>';
        }
    }

    $html .= '</ol></nav>';
    return $html;
}
