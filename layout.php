<?php require_once __DIR__ . '/includes/header.php'; ?>

<main id="main-content">
    <?php
    if (($activePage ?? '') !== 'home' && empty($hidePageBanner)) {
        require __DIR__ . '/includes/page-banner.php';
    }
    ?>
    <?= $content ?? ''; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
