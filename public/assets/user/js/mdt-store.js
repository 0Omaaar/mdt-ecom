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

const categoryPicker = document.querySelector('[data-store-category-picker]');
if (categoryPicker) {
    const select = categoryPicker.querySelector('select');
    const details = categoryPicker.querySelector('[data-category-details]');
    const summary = details.querySelector('summary');
    const choices = [...details.querySelectorAll('.store-category-option')];
    const caption = details.querySelector('[data-category-current]');

    function syncCategory() {
        caption.textContent = select.selectedOptions[0].textContent;
        summary.setAttribute('aria-label', 'Choisir un rayon · ' + caption.textContent);
        choices.forEach(choice => {
            if (choice.matches('button')) choice.setAttribute('aria-pressed', String(choice.dataset.categoryValue === select.value));
        });
    }

    function closeCategory() {
        details.open = false;
        summary.focus();
    }

    details.addEventListener('click', event => {
        const choice = event.target.closest('[data-category-value]');
        if (!choice) return;
        const changed = select.value !== choice.dataset.categoryValue;
        select.value = choice.dataset.categoryValue;
        closeCategory();
        if (changed) select.dispatchEvent(new Event('change', { bubbles: true }));
    });
    details.addEventListener('keydown', event => {
        if (event.key === 'Escape' && details.open) {
            event.preventDefault();
            closeCategory();
            return;
        }
        if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
        event.preventDefault();
        details.open = true;
        const index = choices.indexOf(document.activeElement);
        const next = event.key === 'Home' ? 0
            : event.key === 'End' ? choices.length - 1
            : event.key === 'ArrowDown' ? (index + 1) % choices.length
            : (index < 0 ? choices.length - 1 : (index - 1 + choices.length) % choices.length);
        choices[next].focus();
    });
    document.addEventListener('click', event => {
        if (!categoryPicker.contains(event.target)) details.open = false;
    });
    select.addEventListener('change', syncCategory);
    syncCategory();
    categoryPicker.querySelector('[data-category-label]').hidden = true;
    select.hidden = true;
    details.hidden = false;
}

const homeNav = document.querySelector('[data-home-nav]');
if (homeNav) {
    const anchors = homeNav.querySelectorAll('[data-nav-section]');
    function updateHomeNav() {
        anchors.forEach(anchor => {
            if (location.hash === '#' + anchor.dataset.navSection) anchor.setAttribute('aria-current', 'location');
            else anchor.removeAttribute('aria-current');
        });
    }
    updateHomeNav();
    window.addEventListener('hashchange', updateHomeNav);
}

const countdown = document.querySelector('[data-countdown]');
if (countdown) {
    const deadline = Number(countdown.dataset.countdown);
    const hours = countdown.querySelector('[data-countdown-hours]');
    const minutes = countdown.querySelector('[data-countdown-minutes]');
    const seconds = countdown.querySelector('[data-countdown-seconds]');
    const caption = countdown.querySelector('.store-countdown-copy span');

    function updateCountdown() {
        const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const time = [Math.floor(remaining / 3600), Math.floor((remaining % 3600) / 60), remaining % 60];
        [hours, minutes, seconds].forEach((field, index) => { field.textContent = String(time[index]).padStart(2, '0'); });
        if (remaining > 0) {
            countdown.setAttribute('aria-label', time[0] + ' heures, ' + time[1] + ' minutes et ' + time[2] + ' secondes avant la fin de la journée');
            window.setTimeout(updateCountdown, 1000 - (Date.now() % 1000));
        } else {
            caption.textContent = 'Journée terminée';
            countdown.setAttribute('aria-label', caption.textContent);
        }
    }

    updateCountdown();
}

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
