<?php
/**
 * Reusable Filter Form used in both Desktop Sidebar and Mobile Offcanvas
 */
?>
<form method="get" action="<?= e($currentScript); ?>" class="ge-filter-form">
    <div class="ge-filter-group">
        <label class="ge-filter-label" for="geFilterSearch">Search</label>
        <div class="ge-filter-search-wrap">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" id="geFilterSearch" name="q" value="<?= e($filters['q']); ?>" class="form-control form-control-sm ge-form-control" placeholder="Frame, shape, code...">
        </div>
    </div>

    <?php if (!$lockedCategory): ?>
        <div class="ge-filter-group">
            <label class="ge-filter-label" for="geFilterCategory">Category</label>
            <select id="geFilterCategory" name="category" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                <option value="all">All Categories</option>
                <option value="eyeglasses" <?= $filters['category'] === 'eyeglasses' ? 'selected' : ''; ?>>Eyeglasses</option>
                <option value="sunglasses" <?= $filters['category'] === 'sunglasses' ? 'selected' : ''; ?>>Sunglasses</option>
                <option value="contact-lenses" <?= $filters['category'] === 'contact-lenses' ? 'selected' : ''; ?>>Contact Lenses</option>
            </select>
        </div>
    <?php endif; ?>

    <div class="row g-2">
        <div class="col-6 ge-filter-group">
            <label class="ge-filter-label" for="geFilterGender">Gender</label>
            <select id="geFilterGender" name="gender" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                <option value="all">All</option>
                <option value="men" <?= $filters['gender'] === 'men' ? 'selected' : ''; ?>>Men</option>
                <option value="women" <?= $filters['gender'] === 'women' ? 'selected' : ''; ?>>Women</option>
                <option value="kids" <?= $filters['gender'] === 'kids' ? 'selected' : ''; ?>>Children</option>
                <option value="unisex" <?= $filters['gender'] === 'unisex' ? 'selected' : ''; ?>>Unisex</option>
            </select>
        </div>

        <div class="col-6 ge-filter-group">
            <label class="ge-filter-label" for="geFilterType">Frame Type</label>
            <select id="geFilterType" name="frame_type" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                <option value="all">All Types</option>
                <?php foreach ($frameTypeOptions as $ftOpt): ?>
                    <option value="<?= e($ftOpt); ?>" <?= $filters['frame_type'] === $ftOpt ? 'selected' : ''; ?>><?= e(ge_label($ftOpt)); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="ge-filter-group">
        <label class="ge-filter-label" for="geFilterBrand">Brand / Edit</label>
        <select id="geFilterBrand" name="brand" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
            <option value="all">All Collections</option>
            <?php foreach ($brandOptions as $bOpt): ?>
                <option value="<?= e($bOpt); ?>" <?= strcasecmp($filters['brand'], $bOpt) === 0 ? 'selected' : ''; ?>><?= e($bOpt); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row g-2">
        <div class="col-6 ge-filter-group">
            <label class="ge-filter-label" for="geFilterShape">Shape</label>
            <select id="geFilterShape" name="shape" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                <option value="all">All Shapes</option>
                <?php foreach ($frameShapes as $sOpt): ?>
                    <option value="<?= e($sOpt['slug']); ?>" <?= $filters['shape'] === $sOpt['slug'] ? 'selected' : ''; ?>><?= e($sOpt['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-6 ge-filter-group">
            <label class="ge-filter-label" for="geFilterMaterial">Material</label>
            <select id="geFilterMaterial" name="material" class="form-select form-select-sm ge-form-control" onchange="this.form.submit()">
                <option value="all">All Materials</option>
                <?php foreach ($materialOptions as $mOpt): ?>
                    <option value="<?= e($mOpt); ?>" <?= $filters['material'] === $mOpt ? 'selected' : ''; ?>><?= e(ge_label($mOpt)); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="ge-filter-group mb-3">
        <span class="ge-filter-label">Color Finish</span>
        <div class="ge-filter-swatches align-items-center">
            <label class="ge-filter-swatch-opt ge-swatch-all <?= $filters['color'] === 'all' ? 'is-active' : ''; ?>">
                <input type="radio" name="color" value="all" <?= $filters['color'] === 'all' ? 'checked' : ''; ?> onchange="this.form.submit()">
                All
            </label>
            <?php foreach ($colorOptions as $hex => $label): ?>
                <?php $isColorActive = strcasecmp($filters['color'], $hex) === 0; ?>
                <label class="ge-filter-swatch-dot-wrap <?= $isColorActive ? 'is-active' : ''; ?>" title="<?= e($label); ?>" aria-label="<?= e($label); ?>">
                    <input type="radio" name="color" value="<?= e($hex); ?>" <?= $isColorActive ? 'checked' : ''; ?> onchange="this.form.submit()">
                    <span class="ge-filter-swatch-dot" style="background: <?= e($hex); ?>;"></span>
                </label>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" class="btn ge-btn-plum w-100 rounded-pill">
        <i class="bi bi-sliders2 me-1"></i> Apply Filters
    </button>
</form>
