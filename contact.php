<?php
$pageTitle = "Contact Us | Golden Eye";
$metaDescription = "Connect with Golden Eye Boutique for frame enquiries, pricing requests, or private styling appointments.";
$activePage = "contact";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$csrfToken = ge_csrf_token();
$contactError = $_SESSION['ge_enquiry_error'] ?? null;
unset($_SESSION['ge_enquiry_error']);

ob_start();
?>

<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1678815951417-25bd9b100f58?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2">Boutique <span class="ge-italic-gold">Concierge</span></h1>
        <p class="lead opacity-75 mb-0">Reach out for frame availability, prescription guidance, or a private appointment.</p>
    </div>
</section>

<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="ge-kicker">VISIT OR MESSAGE</span>
                <h2 class="ge-section-title mt-2">Connect With <span class="ge-italic-plum">Golden Eye.</span></h2>
                <div class="ge-gold-rule mb-4"></div>

                <div class="bg-white border border-ge-subtle p-4 rounded mb-4">
                    <ul class="list-unstyled mb-0 d-grid gap-3">
                        <li class="d-flex gap-3">
                            <i class="bi bi-geo-alt fs-5 text-gold"></i>
                            <div>
                                <strong class="d-block">Boutique Address</strong>
                                <span class="text-muted small"><?= e(BOUTIQUE_ADDRESS); ?></span>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-telephone fs-5 text-gold"></i>
                            <div>
                                <strong class="d-block">Phone</strong>
                                <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>" class="text-decoration-none text-muted small"><?= e(CONTACT_PHONE); ?></a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-envelope fs-5 text-gold"></i>
                            <div>
                                <strong class="d-block">Email</strong>
                                <a href="mailto:<?= e(CONTACT_EMAIL); ?>" class="text-decoration-none text-muted small"><?= e(CONTACT_EMAIL); ?></a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-clock fs-5 text-gold"></i>
                            <div>
                                <strong class="d-block">Hours</strong>
                                <span class="text-muted small"><?= e(BOUTIQUE_HOURS); ?></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success w-100 py-3">
                    <i class="bi bi-whatsapp me-2"></i> Chat Directly on WhatsApp
                </a>
            </div>

            <div class="col-lg-7">
                <div class="bg-white border border-ge-subtle p-4 p-md-5 rounded">
                    <h3 class="h3 mb-1">Send an Enquiry</h3>
                    <p class="text-muted small mb-4">Fields marked with * are required.</p>

                    <?php if ($contactError): ?>
                        <div class="alert alert-danger"><?= e($contactError); ?></div>
                    <?php endif; ?>

                    <form id="geContactForm" action="enquiry-submit.php" method="post" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="product_id" value="">
                        <input type="hidden" name="product_name" value="Direct Contact Page Enquiry">
                        <input type="hidden" name="source_page" value="contact.php">

                        <div class="d-none" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="geContactName" class="form-label">Full Name *</label>
                                <input type="text" id="geContactName" name="full_name" class="form-control ge-form-control" required minlength="2" maxlength="100">
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="geContactMobile" class="form-label">Mobile Number *</label>
                                <input type="tel" id="geContactMobile" name="mobile" class="form-control ge-form-control" required pattern="^[0-9+\-\s()]{8,20}$">
                                <div class="invalid-feedback">Please enter a valid mobile number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="geContactEmail" class="form-label">Email Address *</label>
                                <input type="email" id="geContactEmail" name="email" class="form-control ge-form-control" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-12">
                                <label for="geContactMsg" class="form-label">Message *</label>
                                <textarea id="geContactMsg" name="message" rows="5" class="form-control ge-form-control" required minlength="5" maxlength="1000"></textarea>
                                <div class="invalid-feedback">Please enter your message.</div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn ge-btn-plum px-5 py-3">Submit Enquiry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
