<?php
$pageTitle = "Contact Us | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Visit Golden Eye at M3M Urbana Premium, Sector 67, Gurugram for designer eyewear, FREE certified eye tests, or send an enquiry via phone or WhatsApp.";
$activePage = "contact";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$csrfToken = ge_csrf_token();
$contactError = $_SESSION['ge_enquiry_error'] ?? null;
unset($_SESSION['ge_enquiry_error']);

$mapsUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('Golden Eye M3M Urbana Premium Sector 67 Gurugram');

ob_start();
?>

<!-- 1. Boutique Directory & Direct Enquiry -->
<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="row g-5 align-items-start">
            <!-- Left: Editorial Store Directory -->
            <div class="col-lg-5">
                <span class="ge-kicker">SECTOR 67 BOUTIQUE</span>
                <h2 class="ge-section-title mt-1 mb-3">Visit or Write <span class="ge-italic-plum">to Us.</span></h2>
                <p class="text-muted mb-4">
                    Walk in for a complimentary eye test by our certified optometrist, or contact our team for frame pricing and availability.
                </p>

                <div class="ge-contact-directory">
                    <div class="ge-contact-dir-row">
                        <span class="ge-contact-dir-label">Address</span>
                        <span class="ge-contact-dir-val"><?= e(BOUTIQUE_ADDRESS); ?></span>
                    </div>
                    <div class="ge-contact-dir-row">
                        <span class="ge-contact-dir-label">Telephone</span>
                        <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>" class="ge-contact-dir-val text-plum text-decoration-none fw-semibold"><?= e(CONTACT_PHONE); ?></a>
                    </div>
                    <div class="ge-contact-dir-row">
                        <span class="ge-contact-dir-label">Email</span>
                        <a href="mailto:<?= e(CONTACT_EMAIL); ?>" class="ge-contact-dir-val text-dark text-decoration-none"><?= e(CONTACT_EMAIL); ?></a>
                    </div>
                    <div class="ge-contact-dir-row">
                        <span class="ge-contact-dir-label">Hours</span>
                        <span class="ge-contact-dir-val"><?= e(BOUTIQUE_HOURS); ?></span>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-whatsapp-green px-4 py-2">
                        <i class="bi bi-whatsapp me-2"></i> WhatsApp Us
                    </a>
                    <a href="<?= e($mapsUrl); ?>" target="_blank" rel="noopener noreferrer" class="btn ge-btn-outline-plum px-4 py-2">
                        <i class="bi bi-geo-alt me-1"></i> Directions
                    </a>
                </div>
            </div>

            <!-- Right: Clean Architectural Enquiry Form -->
            <div class="col-lg-7">
                <div class="ge-contact-ledger-form">
                    <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2 pb-3 mb-4 border-bottom border-ge-subtle">
                        <h3 class="h4 mb-0">Send a Message</h3>
                        <span class="small text-muted">* Required fields</span>
                    </div>

                    <?php if ($contactError): ?>
                        <div class="alert alert-danger"><?= e($contactError); ?></div>
                    <?php endif; ?>

                    <form id="geContactForm" action="enquiry-submit.php" method="post" data-whatsapp-number="<?= e(WHATSAPP_NUMBER); ?>" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="product_id" value="">
                        <input type="hidden" name="product_name" value="Direct Contact Page Enquiry">
                        <input type="hidden" name="source_page" value="contact.php">

                        <div class="d-none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="geContactName" class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" id="geContactName" name="full_name" class="form-control ge-form-control" placeholder="Your full name" required minlength="2" maxlength="100">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="geContactMobile" class="form-label small fw-semibold">Mobile Number *</label>
                                <input type="tel" id="geContactMobile" name="mobile" class="form-control ge-form-control" placeholder="+91 98765 43210" required pattern="^(?:\+91[\s\-]?|91[\s\-]?|0)?[6-9]\d{4}[\s\-]?\d{5}$">
                                <div class="invalid-feedback">Please enter a valid 10-digit Indian mobile number (starting with 6–9).</div>
                            </div>
                            <div class="col-md-6">
                                <label for="geContactEmail" class="form-label small fw-semibold">Email Address *</label>
                                <input type="email" id="geContactEmail" name="email" class="form-control ge-form-control" placeholder="you@example.com" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-12">
                                <label for="geContactMsg" class="form-label small fw-semibold">Enquiry / Appointment Notes *</label>
                                <textarea id="geContactMsg" name="message" rows="5" class="form-control ge-form-control" placeholder="Share preferred brand, frame style, prescription lens query, or eye-test timing..." required minlength="5" maxlength="1000"></textarea>
                                <div class="invalid-feedback">Please enter your message.</div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn ge-btn-plum px-5 py-3">
                                    <i class="bi bi-whatsapp me-2"></i> Send Enquiry via WhatsApp
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Boutique Map -->
<section class="bg-white border-top border-ge-subtle py-5">
    <div class="container-xl">
        <div class="ge-contact-map-frame">
            <iframe
                title="Golden Eye M3M Urbana Premium Sector 67 Gurugram Map"
                src="https://maps.google.com/maps?q=M3M%20Urbana%20Premium%20Sector%2067%20Gurugram&t=&z=15&ie=UTF8&iwloc=&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
