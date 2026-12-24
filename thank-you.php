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

            <?php if ($receipt):
                $waLines = ['*Golden Eye Boutique Enquiry* (' . $receipt['ref'] . ')'];
                if (!empty($receipt['product'])) {
                    $codeSuffix = !empty($receipt['product_id']) ? ' (' . strtoupper($receipt['product_id']) . ')' : '';
                    $waLines[] = '*Enquiry For:* ' . $receipt['product'] . $codeSuffix;
                }
                $waLines[] = '*Name:* ' . $receipt['name'];
                if (!empty($receipt['mobile'])) { $waLines[] = '*Mobile:* ' . $receipt['mobile']; }
                if (!empty($receipt['email'])) { $waLines[] = '*Email:* ' . $receipt['email']; }
                if (!empty($receipt['message'])) { $waLines[] = '*Message:* ' . $receipt['message']; }
                $waFallbackUrl = 'https://wa.me/' . rawurlencode(WHATSAPP_NUMBER) . '?text=' . rawurlencode(implode("\n", $waLines));
            ?>
                <p class="lead text-muted mb-4">
                    Your enquiry has been validated for <strong><?= e($receipt['product'] ?: 'Boutique Consultation'); ?></strong>.
                    Reference ID: <span class="badge bg-dark text-gold"><?= e($receipt['ref']); ?></span>
                </p>
                <p class="small text-muted mb-4">
                    If WhatsApp did not open automatically, tap below to send your complete enquiry directly to our Sector 67 concierge.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= e($waFallbackUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-whatsapp-green rounded-pill px-4">
                        <i class="bi bi-whatsapp me-2"></i> Send via WhatsApp
                    </a>
                    <a href="collections.php" class="btn ge-btn-plum rounded-pill px-4">Continue Browsing</a>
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
