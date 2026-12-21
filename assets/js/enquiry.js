/**
 * Golden Eye - Dynamic Enquiry Modal Population & Form Validation
 */
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('geEnquiryModal');
    const form = document.getElementById('geEnquiryForm');
    const productIdInput = document.getElementById('geEnquiryProductId');
    const productNameInput = document.getElementById('geEnquiryProductName');

    const previewImg = document.getElementById('geModalProductImg');
    const previewCode = document.getElementById('geModalProductCode');
    const previewName = document.getElementById('geModalProductName');
    const visualTitle = document.getElementById('geEnquiryVisualTitle');
    const whatsappLink = document.getElementById('geModalWhatsappLink');

    const defaultImg = 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=800&q=80';
    const baseWaHref = whatsappLink ? whatsappLink.href.split('?')[0] : '';

    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            const pId = trigger?.dataset?.productId || '';
            const pName = trigger?.dataset?.productName || '';
            const pBrand = trigger?.dataset?.productBrand || '';
            const pImg = trigger?.dataset?.productImage || defaultImg;
            const context = trigger?.dataset?.enquiryContext || '';

            if (productIdInput) productIdInput.value = pId;
            if (productNameInput) productNameInput.value = pName;
            if (previewImg) previewImg.src = pImg;

            if (pName) {
                if (previewCode) previewCode.textContent = `${pId.toUpperCase()}${pBrand ? ' • ' + pBrand : ''}`;
                if (previewName) previewName.textContent = pName;
                if (visualTitle) visualTitle.textContent = 'Frame Enquiry';

                if (whatsappLink && baseWaHref) {
                    const msg = `Hello Golden Eye Boutique, I would like to enquire about ${pName} (Code: ${pId.toUpperCase()}). Please share availability and pricing details.`;
                    whatsappLink.href = `${baseWaHref}?text=${encodeURIComponent(msg)}`;
                }
            } else {
                if (previewCode) previewCode.textContent = 'BESPOKE CONSULTATION';
                if (previewName) previewName.textContent = context || 'General Boutique Enquiry';
                if (visualTitle) visualTitle.textContent = 'Private Eyewear Styling';

                if (whatsappLink && baseWaHref) {
                    const msg = 'Hello Golden Eye Boutique, I would like to book a styling consultation / enquire about your eyewear collection.';
                    whatsappLink.href = `${baseWaHref}?text=${encodeURIComponent(msg)}`;
                }
            }
        });
    }

    // Bootstrap client-side validation
    document.querySelectorAll('#geEnquiryForm, #geContactForm').forEach((f) => {
        f.addEventListener('submit', (event) => {
            if (!f.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            f.classList.add('was-validated');
        });
    });
});
