<?php
$pageTitle = "Privacy Policy | Golden Eye";
$metaDescription = "Privacy Policy for Golden Eye — A Signature Eyewear Boutique.";
$activePage = "privacy";

ob_start();
?>

<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2">Privacy Policy</h1>
        <p class="lead opacity-75 mb-0">How Golden Eye handles enquiry information and client confidentiality.</p>
    </div>
</section>

<section class="ge-section-ivory">
    <div class="container-xl">
        <div class="bg-white border border-ge-subtle p-4 p-md-5 rounded" style="max-width: 880px;">
            <h2 class="h4 mb-3">1. Information We Collect</h2>
            <p class="text-muted">When you submit an eyewear enquiry or consultation request on Golden Eye, we collect only the contact details you voluntarily provide—such as your full name, mobile number, email address, and styling message.</p>

            <h2 class="h4 mt-4 mb-3">2. How We Use Your Information</h2>
            <p class="text-muted">Your enquiry details are used solely to respond to your product availability, pricing, or appointment request. Golden Eye does not sell, rent, or trade client contact information with third parties.</p>

            <h2 class="h4 mt-4 mb-3">3. No Online Payment Processing</h2>
            <p class="text-muted">Golden Eye is an enquiry-based eyewear catalogue website. We do not process online payments, store credit card details, or maintain automated checkout accounts on this website.</p>

            <h2 class="h4 mt-4 mb-3">4. Contact</h2>
            <p class="text-muted mb-0">For privacy questions, please reach our concierge at <a href="mailto:<?= e(CONTACT_EMAIL); ?>"><?= e(CONTACT_EMAIL); ?></a>.</p>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
