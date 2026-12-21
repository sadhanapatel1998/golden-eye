<?php
$pageTitle = "About Us | Golden Eye";
$metaDescription = "Discover the Golden Eye story—a signature eyewear boutique combining luxury fashion curation with personalized optical styling.";
$activePage = "about";

ob_start();
?>

<section class="ge-page-banner">
    <div class="ge-page-banner-bg" style="background-image: url('https://images.unsplash.com/photo-1677123718817-5a203404d638?auto=format&fit=crop&w=1400&q=80');"></div>
    <div class="ge-page-banner-overlay"></div>
    <div class="container-xl position-relative z-2">
        <nav aria-label="breadcrumb" class="ge-breadcrumb mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </nav>
        <h1 class="display-4 fw-bold mb-2">About <span class="ge-italic-gold">Golden Eye</span></h1>
        <p class="lead opacity-75 mb-0" style="max-width: 620px;">A signature eyewear boutique dedicated to expressive silhouettes, optical precision, and unhurried personal styling.</p>
    </div>
</section>

<section class="ge-section-lavender">
    <div class="container-xl">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="ge-kicker">OUR PHILOSOPHY</span>
                <h2 class="ge-section-title mt-2">Framing Confidence, <span class="ge-italic-plum">Not Just Vision.</span></h2>
                <div class="ge-gold-rule mb-4"></div>
                <p class="text-dark">
                    Golden Eye was envisioned as an alternative to hurried, impersonal optical retail. We treat eyewear as wearable sculpture—balancing facial harmony, material warmth, and precision lens engineering.
                </p>
                <p class="text-muted mb-4">
                    Whether you are seeking a dramatic acetate cat-eye for sunlit travel, featherlight Japanese titanium for daily clarity, or breathable contact lenses, our boutique team guides you by private enquiry and appointment.
                </p>
                <button type="button" class="btn ge-btn-plum" data-bs-toggle="modal" data-bs-target="#geEnquiryModal" data-enquiry-context="About Page Consultation">
                    Book a Boutique Visit
                </button>
            </div>
            <div class="col-lg-6">
                <div class="ge-about-collage">
                    <img src="https://images.unsplash.com/photo-1531853867013-ae14926dd6ea?auto=format&fit=crop&w=900&q=80" alt="Golden Eye Fashion Editorial" class="ge-about-photo-main" loading="lazy">
                    <img src="https://images.unsplash.com/photo-1626226147500-5728057feb67?auto=format&fit=crop&w=800&q=80" alt="Curated Optical Frames" class="ge-about-photo-overlap" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ge-section-plum">
    <div class="container-xl">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 border border-light border-opacity-10 rounded h-100">
                    <i class="bi bi-gem display-5 text-gold d-block mb-3"></i>
                    <h3 class="h4 text-white">Curated Selection</h3>
                    <p class="opacity-75 small mb-0">Every silhouette is chosen for distinctive character, balance, and finish.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border border-light border-opacity-10 rounded h-100">
                    <i class="bi bi-person-check display-5 text-gold d-block mb-3"></i>
                    <h3 class="h4 text-white">Bespoke Guidance</h3>
                    <p class="opacity-75 small mb-0">Dedicated stylists help match bridge width, temple length, and lens tint.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border border-light border-opacity-10 rounded h-100">
                    <i class="bi bi-chat-heart display-5 text-gold d-block mb-3"></i>
                    <h3 class="h4 text-white">Direct Concierge</h3>
                    <p class="opacity-75 small mb-0">Enquire seamlessly via popup form, phone, or WhatsApp without friction.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
