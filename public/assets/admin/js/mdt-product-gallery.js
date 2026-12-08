const gallery = document.querySelector('[data-product-gallery]');
const mainPhoto = gallery.querySelector('.admin-detail-photo img');
const strip = gallery.querySelector('[data-gallery-thumbnails]');
const controls = gallery.querySelector('[data-gallery-controls]');
const thumbnails = [...strip.querySelectorAll('button')];
const count = gallery.querySelector('[data-gallery-count]');
const productName = mainPhoto.alt;
let current = 0;

function showPhoto(index) {
    const next = (index + thumbnails.length) % thumbnails.length;
    thumbnails[current].setAttribute('aria-pressed', 'false');
    current = next;

    const button = thumbnails[current];
    mainPhoto.src = button.querySelector('img').src;
    mainPhoto.alt = productName + ' – photo ' + (current + 1);
    count.textContent = (current + 1) + ' / ' + thumbnails.length;
    button.setAttribute('aria-pressed', 'true');

    const viewport = strip.getBoundingClientRect();
    const thumb = button.getBoundingClientRect();
    if (thumb.left < viewport.left) strip.scrollLeft += thumb.left - viewport.left - 3;
    if (thumb.right > viewport.right) strip.scrollLeft += thumb.right - viewport.right + 3;
}

thumbnails.forEach((button, index) => button.addEventListener('click', () => showPhoto(index)));
controls.querySelectorAll('[data-gallery-step]').forEach(button => {
    button.addEventListener('click', () => showPhoto(current + Number(button.dataset.galleryStep)));
});
gallery.addEventListener('keydown', event => {
    if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
    event.preventDefault();
    showPhoto(current + (event.key === 'ArrowRight' ? 1 : -1));
    if (strip.contains(document.activeElement)) thumbnails[current].focus({ preventScroll: true });
});

strip.hidden = false;
controls.hidden = false;
