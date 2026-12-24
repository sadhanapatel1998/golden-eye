<?php
$pageTitle = "Privacy Policy | Golden Eye — Sector 67, Gurugram";
$metaDescription = "Privacy Policy for Golden Eye — Gurugram's trusted eyewear boutique at M3M Urbana Premium, Sector 67.";
$activePage = "privacy";

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

ob_start();
?>

<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="row g-4 g-lg-5 align-items-start">
            <!-- Left: Sticky Quick Navigation & Boutique Summary -->
            <aside class="col-lg-4">
                <div class="ge-policy-sidebar">
                    <span class="ge-kicker">CLIENT TRUST</span>
                    <h2 class="h4 mt-1 mb-2">Your Privacy Matters.</h2>
                    <p class="small text-muted mb-4">
                        Golden Eye operates as an enquiry-based eyewear catalogue. We collect only what is needed to assist you with frames, eye tests, and store visits.
                    </p>

                    <nav class="ge-policy-nav" aria-label="Privacy Policy Sections">
                        <a href="#policy-collect">01. Information We Collect</a>
                        <a href="#policy-usage">02. How We Use Information</a>
                        <a href="#policy-payments">03. No Online Payments</a>
                        <a href="#policy-optical">04. In-Store Eye Test Records</a>
                        <a href="#policy-contact">05. Privacy Contact</a>
                    </nav>

                    <div class="pt-3 mt-4 border-top border-ge-subtle small text-muted">
                        <strong class="d-block text-plum mb-1">Golden Eye Boutique</strong>
                        <span><?= e(BOUTIQUE_ADDRESS); ?></span>
                    </div>
                </div>
            </aside>

            <!-- Right: Clean Policy Document -->
            <div class="col-lg-8">
                <div class="ge-policy-doc">
                    <article id="policy-collect" class="ge-policy-block">
                        <span class="ge-policy-num">01</span>
                        <div>
                            <h2 class="h4 mb-2">Information We Collect</h2>
                            <p class="text-muted mb-0">
                                When you submit an eyewear enquiry, price request, or eye-test appointment request on Golden Eye, we collect only the contact details you voluntarily provide—such as your full name, mobile number, email address, and any frame or prescription notes in your message.
                            </p>
                        </div>
                    </article>

                    <article id="policy-usage" class="ge-policy-block">
                        <span class="ge-policy-num">02</span>
                        <div>
                            <h2 class="h4 mb-2">How We Use Your Information</h2>
                            <p class="text-muted mb-0">
                                Your enquiry details are used solely by our Sector 67 boutique team to respond with frame availability, pricing, lens recommendations, or eye-test scheduling. Golden Eye does not sell, rent, or trade client contact information with third parties.
                            </p>
                        </div>
                    </article>

                    <article id="policy-payments" class="ge-policy-block">
                        <span class="ge-policy-num">03</span>
                        <div>
                            <h2 class="h4 mb-2">No Online Payment Processing</h2>
                            <p class="text-muted mb-0">
                                Golden Eye is an enquiry-based eyewear catalogue website. We do not process online payments, collect credit/debit card details, or maintain automated shopping cart or checkout accounts on this website.
                            </p>
                        </div>
                    </article>

                    <article id="policy-optical" class="ge-policy-block">
                        <span class="ge-policy-num">04</span>
                        <div>
                            <h2 class="h4 mb-2">In-Store Eye Tests &amp; Optical Records</h2>
                            <p class="text-muted mb-0">
                                Any vision test measurements or prescription lens specifications shared during your visit to M3M Urbana Premium, Sector 67 are handled confidentially by our certified optometrist solely for crafting and fitting your eyewear.
                            </p>
                        </div>
                    </article>

                    <article id="policy-contact" class="ge-policy-block border-bottom-0 pb-0">
                        <span class="ge-policy-num">05</span>
                        <div>
                            <h2 class="h4 mb-2">Privacy Contact</h2>
                            <p class="text-muted mb-3">
                                If you have any questions about your enquiry details or would like your contact message updated or removed, please reach our boutique concierge directly:
                            </p>
                            <div class="d-flex flex-wrap gap-3 small">
                                <a href="mailto:<?= e(CONTACT_EMAIL); ?>" class="text-plum fw-semibold text-decoration-none">
                                    <i class="bi bi-envelope text-gold me-1"></i> <?= e(CONTACT_EMAIL); ?>
                                </a>
                                <a href="tel:<?= e(CONTACT_PHONE_RAW); ?>" class="text-plum fw-semibold text-decoration-none">
                                    <i class="bi bi-telephone text-gold me-1"></i> <?= e(CONTACT_PHONE); ?>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
