<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = "Enquiry Received | Golden Eye";
$metaDescription = "Thank you for your eyewear enquiry with Golden Eye Boutique.";
$activePage = "thank-you";

$receipt = $_SESSION['ge_enquiry_receipt'] ?? null;
unset($_SESSION['ge_enquiry_receipt']);

ob_start();
?>

<section class="ge-section-ivory py-5">
    <div class="container-xl py-5">
        <div class="bg-white border border-ge-subtle p-4 p-md-5 rounded mx-auto text-center" style="max-width: 720px;">
            <span class="ge-kicker">CONCIERGE CONFIRMATION</span>
            <h1 class="ge-section-title mt-2">Thank You<?= $receipt ? ', ' . e($receipt['name']) : ''; ?>.</h1>
            <div class="ge-gold-rule mb-4"></div>

            <?php if ($receipt): ?>
                <p class="lead text-muted mb-4">
                    Your enquiry has been validated for <strong><?= e($receipt['product'] ?: 'Boutique Consultation'); ?></strong>.
                    Reference ID: <span class="badge bg-dark text-gold"><?= e($receipt['ref']); ?></span>
                </p>
                <p class="small text-muted mb-4">
                    Note: As this initial catalogue runs without a mail/database backend, you can also tap below to forward your enquiry directly to our WhatsApp concierge.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= e(ge_whatsapp_url($receipt['product'] ?: null)); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success">
                        <i class="bi bi-whatsapp me-2"></i> Send via WhatsApp
                    </a>
                    <a href="collections.php" class="btn ge-btn-plum">Continue Browsing</a>
                </div>
            <?php else: ?>
                <p class="text-muted mb-4">We appreciate your interest in Golden Eye. Explore our curated frames or reach us directly on WhatsApp.</p>
                <a href="collections.php" class="btn ge-btn-plum">Explore Collections</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
