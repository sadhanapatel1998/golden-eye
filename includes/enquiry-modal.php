<?php
/**
 * Reusable Bootstrap 5 Enquiry Modal
 * Dynamically populated via JS using data-product-* attributes.
 */
$csrfToken = ge_csrf_token();
?>
<div class="modal fade ge-enquiry-modal" id="geEnquiryModal" tabindex="-1" aria-labelledby="geEnquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ge-modal-content">
            <button type="button" class="btn-close ge-modal-close" data-bs-dismiss="modal" aria-label="Close Enquiry Modal"></button>
            <div class="row g-0">
                <!-- Left Split: Eyewear Visual & Selected Product Summary -->
                <div class="col-lg-5 ge-modal-visual d-flex flex-column justify-content-between">
                    <div>
                        <span class="ge-kicker text-gold">CONCIERGE ENQUIRY</span>
                        <h3 class="ge-modal-visual-title mt-2" id="geEnquiryVisualTitle">Private Eyewear Styling</h3>
                        <p class="ge-modal-visual-sub small mb-3">Share your interest and our specialists will respond with pricing and availability.</p>
                    </div>

                    <div class="ge-modal-product-preview" id="geModalProductPreview">
                        <div class="ge-modal-img-wrap">
                            <img id="geModalProductImg" src="https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80" alt="Selected Eyewear">
                        </div>
                        <div class="ge-modal-product-meta mt-2" id="geModalProductMeta">
                            <span class="ge-modal-badge" id="geModalProductCode">BESPOKE CONSULTATION</span>
                            <h4 class="ge-modal-product-name" id="geModalProductName">General Boutique Enquiry</h4>
                        </div>
                    </div>

                    <div class="ge-modal-whatsapp-box mt-3">
                        <a href="<?= e(ge_whatsapp_url()); ?>" id="geModalWhatsappLink" target="_blank" rel="noopener noreferrer" class="btn btn-sm ge-btn-whatsapp-outline w-100 py-2">
                            <i class="bi bi-whatsapp me-2"></i> Instant WhatsApp Enquiry
                        </a>
                    </div>
                </div>

                <!-- Right Split: Validated Enquiry Form -->
                <div class="col-lg-7 ge-modal-form-wrap">
                    <h4 class="ge-modal-form-heading h5 mb-1" id="geEnquiryModalLabel">Request Details &amp; Pricing</h4>
                    <p class="text-muted small mb-3">Fields marked with * are required.</p>

                    <form id="geEnquiryForm" action="enquiry-submit.php" method="post" data-whatsapp-number="<?= e(WHATSAPP_NUMBER); ?>" novalidate>
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken); ?>">
                        <input type="hidden" name="product_id" id="geEnquiryProductId" value="">
                        <input type="hidden" name="product_name" id="geEnquiryProductName" value="">
                        <input type="hidden" name="source_page" value="<?= e($_SERVER['REQUEST_URI'] ?? 'index.php'); ?>">

                        <!-- Honeypot anti-spam field -->
                        <div class="d-none" aria-hidden="true">
                            <label for="geWebsiteField">Website</label>
                            <input type="text" id="geWebsiteField" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-2">
                            <div class="col-12">
                                <label for="geFullName" class="form-label ge-form-label small mb-1">Full Name *</label>
                                <input type="text" class="form-control form-control-sm ge-form-control" id="geFullName" name="full_name" required minlength="2" maxlength="100" placeholder="Enter your full name">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="geMobile" class="form-label ge-form-label small mb-1">Mobile Number *</label>
                                <input type="tel" class="form-control form-control-sm ge-form-control" id="geMobile" name="mobile" required pattern="^(?:\+91[\s\-]?|91[\s\-]?|0)?[6-9]\d{4}[\s\-]?\d{5}$" placeholder="+91 98765 43210">
                                <div class="invalid-feedback">Please enter a valid 10-digit Indian mobile number (starting with 6–9).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="geEmail" class="form-label ge-form-label small mb-1">Email Address *</label>
                                <input type="email" class="form-control form-control-sm ge-form-control" id="geEmail" name="email" required placeholder="you@example.com">
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <div class="col-12">
                                <label for="geMessage" class="form-label ge-form-label small mb-1">Message / Prescription Notes *</label>
                                <textarea class="form-control form-control-sm ge-form-control" id="geMessage" name="message" rows="3" required minlength="5" maxlength="1000" placeholder="Tell us about your preferred frame, lens type, or appointment timing..."></textarea>
                                <div class="invalid-feedback">Please include a brief message for our boutique team.</div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn ge-btn-plum w-100 py-2">
                                    <i class="bi bi-whatsapp me-2"></i>
                                    <span>Send Enquiry via WhatsApp</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
