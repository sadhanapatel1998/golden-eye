<!-- Section 15: Multi-Column Luxury Footer -->
<footer class="ge-footer">
    <div class="ge-footer-glow" aria-hidden="true"></div>
    <div class="container-xl position-relative">
        <!-- Top Boutique Highlight Bar -->
        <div class="ge-footer-top-strip d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-5">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="ge-footer-pill"><i class="bi bi-eye me-1"></i> FREE Certified Eye Test</span>
                <span class="small opacity-75">Serving Sector 67, Gurugram Since 2019 &bull; Tom Ford, Gucci, Prada, Versace, Ray-Ban, Oakley</span>
            </div>
            <button type="button" class="btn btn-sm ge-btn-gold rounded-pill px-4 align-self-start align-self-md-auto" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="Footer Eye Test Booking">
                Book Eye Test <i class="bi bi-arrow-up-right ms-1"></i>
            </button>
        </div>

        <div class="row g-5 pb-5 border-bottom border-light border-opacity-10">
            <div class="col-lg-4 col-md-6">
                <a href="index.php" class="d-inline-block mb-3">
                    <img src="assets/images/logo/golden-eye-logo.png" alt="<?= e(SITE_NAME . ' - ' . SITE_TAGLINE); ?>" height="54" style="width: auto;">
                </a>
                <p class="ge-footer-desc">
                    Gurugram's trusted sunglasses and eyewear boutique at M3M Urbana Premium, Sector 67. Authentic designer frames, advanced prescription lenses, contact lenses, and personalized eye care under one roof.
                </p>
                <div class="d-flex gap-2 mt-4">
                    <a href="<?= e(SOCIAL_INSTAGRAM); ?>" target="_blank" rel="noopener noreferrer" class="ge-footer-social" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="<?= e(SOCIAL_FACEBOOK); ?>" target="_blank" rel="noopener noreferrer" class="ge-footer-social" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="<?= e(SOCIAL_PINTEREST); ?>" target="_blank" rel="noopener noreferrer" class="ge-footer-social" aria-label="Pinterest"><i class="bi bi-pinterest"></i></a>
                    <a href="<?= e(SOCIAL_YOUTUBE); ?>" target="_blank" rel="noopener noreferrer" class="ge-footer-social" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="ge-footer-social" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h3 class="ge-footer-heading">Quick Links</h3>
                <ul class="ge-footer-links list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="brands.php">Designer Brands</a></li>
                    <li><a href="gallery.php">Lookbook Gallery</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                    <li><a href="privacy-policy.php">Privacy Policy</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <h3 class="ge-footer-heading">Collections</h3>
                <ul class="ge-footer-links list-unstyled">
                    <li><a href="collections.php">All Collections</a></li>
                    <li><a href="eyeglasses.php">Eyeglasses</a></li>
                    <li><a href="sunglasses.php">Sunglasses</a></li>
                    <li><a href="contact-lenses.php">Contact Lenses</a></li>
                    <li><a href="collections.php?gender=men">For Him</a></li>
                    <li><a href="collections.php?gender=women">For Her</a></li>
                    <li><a href="collections.php?gender=kids">For Kids</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="ge-footer-concierge-box">
                    <h3 class="ge-footer-heading mb-3">Visit Our Store</h3>
                    <ul class="ge-footer-contact list-unstyled mb-0">
                        <li>
                            <i class="bi bi-geo-alt"></i>
                            <span><?= e(BOUTIQUE_ADDRESS); ?></span>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>"><?= e(CONTACT_PHONE); ?></a>
                        </li>
                        <li>
                            <i class="bi bi-envelope"></i>
                            <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a>
                        </li>
                        <li>
                            <i class="bi bi-clock"></i>
                            <span><?= e(BOUTIQUE_HOURS); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="ge-footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 pt-4">
            <p class="mb-0 small">&copy; <?= date('Y'); ?> <?= e(SITE_NAME); ?> &mdash; <?= e(SITE_TAGLINE); ?>. All Rights Reserved.</p>
            <p class="mb-0 small">
                <a href="privacy-policy.php" class="ge-footer-legal me-3">Privacy Policy</a>
                <span class="opacity-75">Developed By: <span class="text-gold">Golden Eye Digital Studio (Placeholder)</span></span>
            </p>
        </div>
    </div>
</footer>

<!-- Reusable Enquiry Modal -->
<?php require_once __DIR__ . '/enquiry-modal.php'; ?>

<!-- Floating WhatsApp & Call Buttons -->
<div class="ge-floating-actions" aria-label="Quick Contact Actions">
    <a href="<?= e(ge_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer" class="ge-float-btn ge-float-whatsapp" data-bs-toggle="tooltip" data-bs-placement="left" title="WhatsApp Concierge" aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>" class="ge-float-btn ge-float-call" data-bs-toggle="tooltip" data-bs-placement="left" title="Call Boutique" aria-label="Call Golden Eye">
        <i class="bi bi-telephone-fill"></i>
    </a>
    <button type="button" id="geScrollTopBtn" class="ge-float-btn ge-float-top" aria-label="Scroll to top" title="Back to top">
        <i class="bi bi-arrow-up"></i>
    </button>
</div>

<!-- JavaScript CDNs (Deferred) -->
<script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js"></script>

<!-- Golden Eye Custom Scripts (Deferred) -->
<script defer src="assets/js/main.js"></script>
<script defer src="assets/js/animations.js"></script>
<script defer src="assets/js/products.js"></script>
<script defer src="assets/js/enquiry.js"></script>
</body>
</html>
