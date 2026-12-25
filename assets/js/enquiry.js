/**
 * Golden Eye - Dynamic Enquiry Modal Population, Strong Validation & WhatsApp Integration
 */
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('geEnquiryModal');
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
            if (productNameInput) productNameInput.value = pName || context || 'General Boutique Enquiry';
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

    // Strong Field Validation Helpers
    const validateField = (field) => {
        const name = field.getAttribute('name');
        const val = (field.value || '').trim();
        let errorMsg = '';

        if (name === 'full_name') {
            if (val.length < 2) {
                errorMsg = 'Please enter at least 2 characters for your name.';
            } else if (!/^[A-Za-z\s.'-]{2,100}$/.test(val)) {
                errorMsg = 'Name can only contain letters, spaces, dots, or hyphens.';
            }
        } else if (name === 'mobile') {
            const compact = val.replace(/[\s()-]/g, '');
            const indianMatch = /^(?:\+?91|0)?([6-9]\d{9})$/.exec(compact);
            if (!indianMatch) {
                errorMsg = 'Please enter a valid 10-digit Indian mobile number (starting with 6–9).';
            } else if (/^(\d)\1{9}$/.test(indianMatch[1])) {
                errorMsg = 'Please enter a valid Indian mobile number.';
            }
        } else if (name === 'email') {
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                errorMsg = 'Please enter a valid email address.';
            }
        } else if (name === 'message') {
            if (val.length < 5) {
                errorMsg = 'Please enter at least 5 characters in your message.';
            }
        }

        field.setCustomValidity(errorMsg);
        const feedback = field.parentElement?.querySelector('.invalid-feedback');
        if (feedback && errorMsg) {
            feedback.textContent = errorMsg;
        }
        return errorMsg === '';
    };

    // Attach strong validation + WhatsApp integration to both Enquiry Modal & Contact Page forms
    document.querySelectorAll('#geEnquiryForm, #geContactForm').forEach((form) => {
        const fields = form.querySelectorAll('input[name="full_name"], input[name="mobile"], input[name="email"], textarea[name="message"]');

        fields.forEach((field) => {
            field.addEventListener('input', () => {
                if (form.classList.contains('was-validated') || field.dataset.touched === '1') {
                    validateField(field);
                }
            });
            field.addEventListener('blur', () => {
                field.dataset.touched = '1';
                validateField(field);
            });
        });

        form.addEventListener('submit', (event) => {
            let allValid = true;
            fields.forEach((field) => {
                field.dataset.touched = '1';
                if (!validateField(field)) {
                    allValid = false;
                }
            });

            if (!allValid || !form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return;
            }

            event.preventDefault();
            form.classList.add('was-validated');

            // Build formatted WhatsApp message & send directly to WhatsApp
            const waNumber = (form.dataset.whatsappNumber || '919876543210').replace(/\D/g, '');
            const fullName = form.querySelector('[name="full_name"]')?.value.trim() || '';
            const mobile = form.querySelector('[name="mobile"]')?.value.trim() || '';
            const email = form.querySelector('[name="email"]')?.value.trim() || '';
            const message = form.querySelector('[name="message"]')?.value.trim() || '';
            const productId = form.querySelector('[name="product_id"]')?.value.trim() || '';
            const productName = form.querySelector('[name="product_name"]')?.value.trim() || '';

            const lines = ['*New Golden Eye Boutique Enquiry*'];
            if (productName) {
                lines.push(`*Enquiry For:* ${productName}${productId ? ' (' + productId.toUpperCase() + ')' : ''}`);
            }
            lines.push(`*Name:* ${fullName}`);
            lines.push(`*Mobile:* ${mobile}`);
            lines.push(`*Email:* ${email}`);
            lines.push(`*Message:* ${message}`);

            const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
            const win = window.open(waUrl, '_blank', 'noopener,noreferrer');
            if (!win) {
                window.location.href = waUrl;
            }

            // Reset form & close modal if submitted from popup
            form.reset();
            form.classList.remove('was-validated');
            fields.forEach((f) => {
                delete f.dataset.touched;
                f.setCustomValidity('');
            });
            if (form.id === 'geEnquiryForm' && modalEl && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getInstance(modalEl)?.hide();
            }
        });
    });
});
