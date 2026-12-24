<?php
/**
 * Shared Catalogue Listing Engine
 * Expects $catalogueConfig = [
 *   'bannerTitle', 'bannerSubtitle', 'bannerImage', 'breadcrumbLabel', 'lockedCategory' (optional)
 * ]
 */

$lockedCategory = $catalogueConfig['lockedCategory'] ?? null;

$filters = [
    'category'   => $lockedCategory ?: ($_GET['category'] ?? 'all'),
    'gender'     => $_GET['gender'] ?? 'all',
    'brand'      => $_GET['brand'] ?? 'all',
    'shape'      => $_GET['shape'] ?? 'all',
    'material'   => $_GET['material'] ?? 'all',
    'frame_type' => $_GET['frame_type'] ?? 'all',
    'color'      => $_GET['color'] ?? 'all',
    'q'          => trim($_GET['q'] ?? ''),
    'sort'       => $_GET['sort'] ?? 'featured',
];

$allMatching = ge_filter_products($products, $filters);
$totalCount = count($allMatching);

$perPage = defined('PRODUCTS_PER_PAGE') ? PRODUCTS_PER_PAGE : 9;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$totalPages = max(1, (int) ceil($totalCount / $perPage));
$currentPage = min($currentPage, $totalPages);
$offset = ($currentPage - 1) * $perPage;
$pagedProducts = array_slice($allMatching, $offset, $perPage);

// Extract unique filter options from products
$brandOptions = array_values(array_unique(array_column($products, 'brand')));
$materialOptions = array_values(array_unique(array_column($products, 'material')));
$frameTypeOptions = array_values(array_unique(array_column($products, 'frame_type')));
$colorOptions = ['#180D26' => 'Midnight Plum', '#C59A49' => 'Metallic Gold', '#49245E' => 'Royal Plum', '#211B29' => 'Obsidian', '#9C7331' => 'Antique Bronze', '#756D7E' => 'Slate'];

$currentScript = basename($_SERVER['PHP_SELF'] ?? 'collections.php');
?>

<!-- Catalogue Section -->
<section class="ge-section-ivory py-5">
    <div class="container-xl">
        <div class="row g-4">
            <!-- Desktop Sticky Filter Sidebar -->
            <aside class="col-lg-3 d-none d-lg-block" aria-label="Product Filters">
                <div class="ge-filter-sidebar">
                    <div class="ge-filter-header">
                        <h2 class="h6 fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-sliders2-vertical text-gold"></i>
                            <span>Refine Selection</span>
                        </h2>
                        <a href="<?= e($currentScript); ?>" class="ge-filter-reset">Reset</a>
                    </div>
                    <?php include __DIR__ . '/catalogue-filter-form.php'; ?>
                </div>
            </aside>

            <!-- Product Grid & Controls -->
            <div class="col-lg-9">
                <!-- Top Toolbar -->
                <div class="ge-catalogue-toolbar d-flex flex-column flex-md-row align-items-stretch align-items-md-center justify-content-between gap-2 gap-md-3 mb-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between justify-content-md-start gap-2">
                        <p class="mb-0 text-muted small">
                            Showing <strong class="text-plum"><?= $totalCount; ?></strong> <?= $totalCount === 1 ? 'frame' : 'frames'; ?>
                            <?php if ($filters['q'] !== ''): ?>
                                for &ldquo;<?= e($filters['q']); ?>&rdquo;
                            <?php endif; ?>
                        </p>
                        <?php
                        $activeBadges = [];
                        if (!$lockedCategory && $filters['category'] !== 'all') { $activeBadges['category'] = ge_label($filters['category']); }
                        if ($filters['gender'] !== 'all') { $activeBadges['gender'] = ge_label($filters['gender']); }
                        if ($filters['brand'] !== 'all') { $activeBadges['brand'] = $filters['brand']; }
                        if ($filters['shape'] !== 'all') { $activeBadges['shape'] = ge_label($filters['shape']); }
                        if ($filters['material'] !== 'all') { $activeBadges['material'] = ge_label($filters['material']); }
                        if ($filters['frame_type'] !== 'all') { $activeBadges['frame_type'] = ge_label($filters['frame_type']); }
                        if ($filters['color'] !== 'all' && isset($colorOptions[$filters['color']])) { $activeBadges['color'] = $colorOptions[$filters['color']]; }
                        if ($filters['q'] !== '') { $activeBadges['q'] = '"' . $filters['q'] . '"'; }
                        ?>
                        <?php if (!empty($activeBadges)): ?>
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <?php foreach ($activeBadges as $fKey => $badge):
                                    $removeQuery = $_GET;
                                    unset($removeQuery[$fKey], $removeQuery['page']);
                                    $removeUrl = $currentScript . (!empty($removeQuery) ? '?' . http_build_query($removeQuery) : '');
                                ?>
                                    <a href="<?= e($removeUrl); ?>" class="ge-active-chip text-decoration-none" title="Remove filter">
                                        <span><?= e($badge); ?></span>
                                        <i class="bi bi-x"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ge-toolbar-actions d-flex align-items-center justify-content-between justify-content-md-end gap-2">
                        <button type="button" class="btn btn-sm ge-btn-outline-plum rounded-pill px-3 d-lg-none ge-mobile-filter-btn" data-bs-toggle="offcanvas" data-bs-target="#geFilterOffcanvas" aria-controls="geFilterOffcanvas">
                            <i class="bi bi-sliders2-vertical me-1"></i> Filters
                        </button>

                        <form method="get" action="<?= e($currentScript); ?>" class="d-flex align-items-center gap-2 ms-auto">
                            <?php foreach ($filters as $k => $v): if ($k !== 'sort' && $v !== '' && $v !== 'all'): ?>
                                <input type="hidden" name="<?= e($k); ?>" value="<?= e($v); ?>">
                            <?php endif; endforeach; ?>
                            <label for="geSortSelect" class="small text-muted text-nowrap mb-0">Sort:</label>
                            <select name="sort" id="geSortSelect" class="form-select form-select-sm ge-form-control ge-sort-select" onchange="this.form.submit()">
                                <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : ''; ?>>Featured</option>
                                <option value="name-asc" <?= $filters['sort'] === 'name-asc' ? 'selected' : ''; ?>>Name: A – Z</option>
                                <option value="name-desc" <?= $filters['sort'] === 'name-desc' ? 'selected' : ''; ?>>Name: Z – A</option>
                                <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : ''; ?>>Latest Code</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Product Grid -->
                <?php if (empty($pagedProducts)): ?>
                    <div class="bg-white border border-ge-subtle p-5 text-center rounded">
                        <i class="bi bi-eyeglasses display-4 text-gold d-block mb-3"></i>
                        <h3 class="h4">No matching eyewear found</h3>
                        <p class="text-muted mb-4">Try clearing some filters or ask our stylists directly for bespoke recommendations.</p>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="<?= e($currentScript); ?>" class="btn ge-btn-outline-plum">Clear Filters</a>
                            <button type="button" class="btn ge-btn-gold" data-bs-toggle="modal" data-bs-target="#geEnquiryModal">Ask a Stylist</button>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($pagedProducts as $product): ?>
                            <div class="col-md-6 col-xl-4">
                                <?php include __DIR__ . '/product-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                        <nav aria-label="Catalogue pagination" class="mt-5">
                            <ul class="pagination ge-pagination justify-content-center align-items-center gap-2 mb-0">
                                <?php
                                $prevPage = max(1, $currentPage - 1);
                                $prevUrl = $currentScript . '?' . http_build_query(array_merge($_GET, ['page' => $prevPage]));
                                ?>
                                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link ge-page-arrow" href="<?= e($prevUrl); ?>" aria-label="Previous page">
                                        <i class="bi bi-arrow-left"></i>
                                    </a>
                                </li>
                                <?php for ($p = 1; $p <= $totalPages; $p++):
                                    $query = array_merge($_GET, ['page' => $p]);
                                    $url = $currentScript . '?' . http_build_query($query);
                                ?>
                                    <li class="page-item <?= $p === $currentPage ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?= e($url); ?>"><?= $p; ?></a>
                                    </li>
                                <?php endfor; ?>
                                <?php
                                $nextPage = min($totalPages, $currentPage + 1);
                                $nextUrl = $currentScript . '?' . http_build_query(array_merge($_GET, ['page' => $nextPage]));
                                ?>
                                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : ''; ?>">
                                    <a class="page-link ge-page-arrow" href="<?= e($nextUrl); ?>" aria-label="Next page">
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start ge-filter-offcanvas" tabindex="-1" id="geFilterOffcanvas" aria-labelledby="geFilterOffcanvasLabel">
    <div class="offcanvas-header ge-filter-offcanvas-header text-white">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-sliders2-vertical text-gold"></i>
            <h5 class="offcanvas-title mb-0" id="geFilterOffcanvasLabel">Refine Eyewear</h5>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= e($currentScript); ?>" class="small text-gold text-decoration-none fw-semibold me-1">Reset</a>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
    <div class="offcanvas-body">
        <?php include __DIR__ . '/catalogue-filter-form.php'; ?>
    </div>
</div>
