document.querySelectorAll('[data-store-dialog]').forEach(trigger => {
    trigger.addEventListener('click', () => {
        document.getElementById(trigger.dataset.storeDialog).showModal();
    });
});

document.querySelectorAll('.store-drawer').forEach(dialog => {
    dialog.querySelectorAll('[data-store-close]').forEach(control => {
        control.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
});

const storeStylesheet = document.querySelector('link[href$="/mdt-store.css"]');
const imagePlaceholder = new URL('../images/mdt-placeholder.png', storeStylesheet.href);

function showStoreImagePlaceholder(image) {
    if (image.src !== imagePlaceholder.href) image.src = imagePlaceholder.href;
}

document.querySelectorAll('[data-store-image]').forEach(image => {
    image.addEventListener('error', () => showStoreImagePlaceholder(image));
    if (image.complete && image.naturalWidth === 0) showStoreImagePlaceholder(image);
});

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

$('.store-hero-slider').slick({
    arrows: true,
    dots: true,
    autoplay: !reduceMotion,
    autoplaySpeed: 6500,
    speed: reduceMotion ? 0 : 320,
    prevArrow: '<button type="button" class="store-slider-previous" aria-label="Diapositive précédente"><i class="far fa-arrow-left" aria-hidden="true"></i></button>',
    nextArrow: '<button type="button" class="store-slider-next" aria-label="Diapositive suivante"><i class="far fa-arrow-right" aria-hidden="true"></i></button>'
});

$('[data-countdown]').each(function () {
    $(this).countdown(new Date(Number(this.dataset.countdown)), function (event) {
        $(this).text(event.strftime('%H h %M min %S s'));
    });
});

const mobileFilters = document.querySelector('[data-store-filters]');
if (mobileFilters) {
    const desktopCatalog = window.matchMedia('(min-width: 900px)');
    const syncFilterVisibility = () => { mobileFilters.open = desktopCatalog.matches; };
    syncFilterVisibility();
    desktopCatalog.addEventListener('change', syncFilterVisibility);
}

document.querySelectorAll('[data-store-quantity]').forEach(control => {
    const input = control.querySelector('input');
    control.querySelectorAll('[data-quantity-step]').forEach(button => {
        button.addEventListener('click', () => {
            if (button.dataset.quantityStep === '1') input.stepUp();
            else input.stepDown();
        });
    });
});
