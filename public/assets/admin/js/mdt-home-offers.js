const offerEditor = document.querySelector('[data-offer-editor]');
const offerForm = offerEditor.querySelector('[data-offer-form]');
const offerPreview = offerEditor.querySelector('[data-offer-preview]');
const offerFields = offerForm.elements;
const offerVisibility = offerEditor.querySelector('[data-offer-visibility]');
const photo = offerPreview.querySelector('[data-offer-image]');
const pricing = offerPreview.querySelector('[data-offer-pricing]');
const originalPrice = pricing.querySelector('[data-offer-original-price]');
const finalPrice = pricing.querySelector('[data-offer-final-price]');
const priceFormat = new Intl.NumberFormat('fr-MA', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
let localPhoto;

function updateOfferPreview() {
    const product = offerFields.product_id.selectedOptions[0];
    const description = offerFields.description.value.trim();
    const discountInput = offerFields.discount;
    const validPercent = discountInput.validity.valid;
    const percent = Math.max(validPercent ? Number(discountInput.value) : 0, Number(product.dataset.otherDiscount || 0));
    const discount = percent || (discountInput.value === '' ? Number(product.dataset.discount || 0) : 0);
    const showBadge = validPercent && Boolean(product.value) && discount > 0;

    offerPreview.querySelector('[data-offer-title]').textContent = offerFields.title.value.trim() || product.dataset.name || 'Choisir un produit';
    const text = offerPreview.querySelector('[data-offer-description]');
    text.textContent = description;
    text.hidden = description === '';
    offerPreview.querySelector('[data-offer-button]').textContent = offerFields.button.value.trim() || offerEditor.dataset.defaultButton;
    offerPreview.querySelector('[data-offer-discount]').hidden = !showBadge;
    offerPreview.querySelector('[data-offer-discount-value]').textContent = '−' + discount + ' %';
    const source = localPhoto || (!offerFields.remove_image?.checked && offerEditor.dataset.customImage)
        || product.dataset.image || offerEditor.dataset.placeholder;
    if (photo.getAttribute('src') !== source) photo.src = source;

    const visible = Boolean(product.value);
    const cents = Number(product.dataset.priceCents);
    pricing.hidden = !visible || !validPercent || !Number.isFinite(cents);
    if (!pricing.hidden) {
        const discountedCents = Math.floor((cents * (100 - percent) + 50) / 100);
        originalPrice.hidden = discountedCents === cents;
        originalPrice.textContent = priceFormat.format(cents / 100) + ' DH';
        finalPrice.textContent = priceFormat.format(discountedCents / 100) + ' DH';
    }

    offerVisibility.textContent = visible ? 'Visible' : 'Masquée';
    offerVisibility.classList.toggle('admin-status-positive', visible);
    offerVisibility.classList.toggle('admin-status-pending', !visible);
}

offerFields.image.addEventListener('change', () => {
    if (localPhoto) URL.revokeObjectURL(localPhoto);
    const file = offerFields.image.files[0];
    localPhoto = file ? URL.createObjectURL(file) : undefined;
});
offerForm.addEventListener('input', updateOfferPreview);
offerForm.addEventListener('change', updateOfferPreview);
updateOfferPreview();
