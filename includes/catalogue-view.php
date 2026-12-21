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

<!-- Inner Page Banner -->
<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('<?= e($catalogueConfig['bannerImage']); ?>');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($catalogueConfig['breadcrumbLabel']); ?></li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2"><?= e($catalogueConfig['bannerTitle']); ?></h1>
        <p class="lead opacity-75 mb-0" style="max-width: 620px;"><?= e($catalogueConfig['bannerSubtitle']); ?></p>
    </div>
</section>

<!-- Catalogue Section -->
<section class="ge-section-ivory py-5">
    <div class="container-xl">
        <div class="row g-4">
            <!-- Desktop Filter Sidebar -->
            <aside class="col-lg-3 d-none d-lg-block" aria-label="Product Filters">
                <div class="ge-filter-sidebar sticky-top" style="top: 96px;">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <h2 class="h5 mb-0">Refine Selection</h2>
                        <a href="<?= e($currentScript); ?>" class="small text-decoration-none text-plum">Reset</a>
                    </div>
                    <?php include __DIR__ . '/catalogue-filter-form.php'; ?>
                </div>
            </aside>

            <!-- Product Grid & Controls -->
            <div class="col-lg-9">
                <!-- Top Toolbar -->
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 pb-3 border-bottom border-ge-subtle">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="btn ge-btn-outline-plum d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#geFilterOffcanvas" aria-controls="geFilterOffcanvas">
                            <i class="bi bi-sliders me-1"></i> Filters
                        </button>
                        <p class="mb-0 text-muted small">
                            Showing <strong><?= $totalCount; ?></strong> <?= $totalCount === 1 ? 'frame' : 'frames'; ?>
                            <?php if ($filters['q'] !== ''): ?>
                                for &ldquo;<?= e($filters['q']); ?>&rdquo;
                            <?php endif; ?>
                        </p>
                    </div>

                    <form method="get" action="<?= e($currentScript); ?>" class="d-flex align-items-center gap-2">
                        <?php foreach ($filters as $k => $v): if ($k !== 'sort' && $v !== '' && $v !== 'all'): ?>
                            <input type="hidden" name="<?= e($k); ?>" value="<?= e($v); ?>">
                        <?php endif; endforeach; ?>
                        <label for="geSortSelect" class="small text-muted text-nowrap">Sort by:</label>
                        <select name="sort" id="geSortSelect" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                            <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : ''; ?>>Featured</option>
                            <option value="name-asc" <?= $filters['sort'] === 'name-asc' ? 'selected' : ''; ?>>Name: A – Z</option>
                            <option value="name-desc" <?= $filters['sort'] === 'name-desc' ? 'selected' : ''; ?>>Name: Z – A</option>
                            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : ''; ?>>Latest Code</option>
                        </select>
                    </form>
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
                            <ul class="pagination justify-content-center">
                                <?php for ($p = 1; $p <= $totalPages; $p++):
                                    $query = array_merge($_GET, ['page' => $p]);
                                    $url = $currentScript . '?' . http_build_query($query);
                                ?>
                                    <li class="page-item <?= $p === $currentPage ? 'active' : ''; ?>">
                                        <a class="page-link" href="<?= e($url); ?>"><?= $p; ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="geFilterOffcanvas" aria-labelledby="geFilterOffcanvasLabel">
    <div class="offcanvas-header bg-dark text-white">
        <h5 class="offcanvas-title" id="geFilterOffcanvasLabel">Refine Eyewear</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php include __DIR__ . '/catalogue-filter-form.php'; ?>
    </div>
</div>
