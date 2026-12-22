<?php
/**
 * Reusable Filter Form used in both Desktop Sidebar and Mobile Offcanvas
 */
?>
<form method="get" action="<?= e($currentScript); ?>" class="ge-filter-form">
    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Search</label>
        <input type="search" name="q" value="<?= e($filters['q']); ?>" class="form-control form-control-sm ge-form-control" placeholder="Frame, shape, code...">
    </div>

    <?php if (!$lockedCategory): ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold text-uppercase">Category</label>
            <select name="category" class="form-select form-select-sm ge-form-control">
                <option value="all">All Categories</option>
                <option value="eyeglasses" <?= $filters['category'] === 'eyeglasses' ? 'selected' : ''; ?>>Eyeglasses</option>
                <option value="sunglasses" <?= $filters['category'] === 'sunglasses' ? 'selected' : ''; ?>>Sunglasses</option>
                <option value="contact-lenses" <?= $filters['category'] === 'contact-lenses' ? 'selected' : ''; ?>>Contact Lenses</option>
            </select>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Gender</label>
        <select name="gender" class="form-select form-select-sm ge-form-control">
            <option value="all">All</option>
            <option value="men" <?= $filters['gender'] === 'men' ? 'selected' : ''; ?>>Men</option>
            <option value="women" <?= $filters['gender'] === 'women' ? 'selected' : ''; ?>>Women</option>
            <option value="kids" <?= $filters['gender'] === 'kids' ? 'selected' : ''; ?>>Children</option>
            <option value="unisex" <?= $filters['gender'] === 'unisex' ? 'selected' : ''; ?>>Unisex</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Brand / Edit</label>
        <select name="brand" class="form-select form-select-sm ge-form-control">
            <option value="all">All Collections</option>
            <?php foreach ($brandOptions as $bOpt): ?>
                <option value="<?= e($bOpt); ?>" <?= strcasecmp($filters['brand'], $bOpt) === 0 ? 'selected' : ''; ?>><?= e($bOpt); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Frame Shape</label>
        <select name="shape" class="form-select form-select-sm ge-form-control">
            <option value="all">All Shapes</option>
            <?php foreach ($frameShapes as $sOpt): ?>
                <option value="<?= e($sOpt['slug']); ?>" <?= $filters['shape'] === $sOpt['slug'] ? 'selected' : ''; ?>><?= e($sOpt['name']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Material</label>
        <select name="material" class="form-select form-select-sm ge-form-control">
            <option value="all">All Materials</option>
            <?php foreach ($materialOptions as $mOpt): ?>
                <option value="<?= e($mOpt); ?>" <?= $filters['material'] === $mOpt ? 'selected' : ''; ?>><?= e(ge_label($mOpt)); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label small fw-semibold text-uppercase">Frame Type</label>
        <select name="frame_type" class="form-select form-select-sm ge-form-control">
            <option value="all">All Types</option>
            <?php foreach ($frameTypeOptions as $ftOpt): ?>
                <option value="<?= e($ftOpt); ?>" <?= $filters['frame_type'] === $ftOpt ? 'selected' : ''; ?>><?= e(ge_label($ftOpt)); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label small fw-semibold text-uppercase">Color Finish</label>
        <select name="color" class="form-select form-select-sm ge-form-control">
            <option value="all">All Finishes</option>
            <?php foreach ($colorOptions as $hex => $label): ?>
                <option value="<?= e($hex); ?>" <?= strcasecmp($filters['color'], $hex) === 0 ? 'selected' : ''; ?>><?= e($label); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn ge-btn-plum w-100">Apply Filters</button>
</form>
