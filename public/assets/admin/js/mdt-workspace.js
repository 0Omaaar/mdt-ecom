const adminToggle = document.querySelector('.admin-nav-toggle');
const adminNavigation = document.getElementById('admin-navigation');
const adminBackdrop = document.querySelector('.admin-nav-backdrop');

function setAdminMenu(open) {
    document.body.classList.toggle('admin-menu-open', open);
    adminToggle.setAttribute('aria-expanded', String(open));
    adminToggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    if (open) adminNavigation.querySelector('[aria-current], a').focus();
    else if (document.activeElement !== adminToggle) adminToggle.focus();
}

adminToggle.addEventListener('click', () => setAdminMenu(adminToggle.getAttribute('aria-expanded') !== 'true'));
adminBackdrop.addEventListener('click', () => setAdminMenu(false));
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && adminToggle.getAttribute('aria-expanded') === 'true') setAdminMenu(false);
});

const adminPlaceholder = new URL('../../user/images/mdt-placeholder.png', document.currentScript.src);

function replaceAdminImage(image) {
    if (image.src !== adminPlaceholder.href) image.src = adminPlaceholder.href;
}

document.addEventListener('error', event => {
    if (event.target instanceof HTMLImageElement) replaceAdminImage(event.target);
}, true);

document.querySelectorAll('img').forEach(image => {
    if (image.complete && image.naturalWidth === 0) replaceAdminImage(image);
});

$('body').tooltip({ selector: '[data-toggle="tooltip"]', container: 'body' });
