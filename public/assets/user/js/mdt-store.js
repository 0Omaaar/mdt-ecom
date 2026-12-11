document.querySelectorAll('[data-store-dialog]').forEach(trigger => {
    trigger.addEventListener('click', () => {
        document.getElementById(trigger.dataset.storeDialog).showModal();
    });
});

document.querySelectorAll('.store-drawer').forEach(dialog => {
    dialog.addEventListener('click', event => {
        if (event.target === dialog || event.target.closest('[data-store-close]')) dialog.close();
    });
});

const cartFeedback = document.querySelector('[data-quick-feedback]');
const cartDrawer = document.getElementById('store-cart');
const cartBody = cartDrawer.querySelector('[data-cart-body]');
const drawerFeedback = cartDrawer.querySelector('[data-cart-feedback]');
let cartFeedbackTimer;
let cartRequests = Promise.resolve();
let removingItem = false;

cartDrawer.addEventListener('close', () => { drawerFeedback.textContent = ''; });

function updateCartDrawer(result) {
    const drawer = new DOMParser().parseFromString(result.drawer, 'text/html');
    const updatedBody = drawer.querySelector('[data-cart-body]');
    const active = document.activeElement;
    const restoreFocus = cartDrawer.open && cartBody.contains(active);
    const removeButtons = '[data-cart-remove] button[type="submit"]';
    const activeIndex = restoreFocus ? [...cartBody.querySelectorAll(removeButtons)].indexOf(active) : -1;

    cartBody.replaceChildren(...updatedBody.childNodes);
    bindStoreImages(cartBody);
    document.querySelector('.store-cart-trigger strong').textContent = result.count;

    if (restoreFocus) {
        const remainingButtons = cartBody.querySelectorAll(removeButtons);
        const target = remainingButtons[Math.min(activeIndex, remainingButtons.length - 1)]
            ?? cartBody.querySelector('.store-empty a') ?? cartDrawer.querySelector('[data-store-close]');
        target.focus({ preventScroll: true });
    }
}

function showCartFeedback(message, isError, removing) {
    const insideDrawer = removing && cartDrawer.open;
    const feedback = insideDrawer ? drawerFeedback : cartFeedback;
    feedback.classList.toggle('is-error', isError);
    feedback.textContent = message;

    if (!insideDrawer) {
        cartFeedback.hidden = false;
        clearTimeout(cartFeedbackTimer);
        cartFeedbackTimer = setTimeout(() => { cartFeedback.hidden = true; }, 4400);
    }
}

document.addEventListener('submit', event => {
    const form = event.target;
    if (!form.matches('[data-quick-cart], [data-cart-remove]')) return;
    event.preventDefault();

    const removing = form.hasAttribute('data-cart-remove');
    const button = form.querySelector('button[type="submit"]');
    if (button.disabled || (removing && removingItem)) return;

    const body = new FormData(form);
    const fallback = removing ? 'Impossible de retirer cet article. Réessayez.' : 'Impossible d’ajouter ce produit.';
    if (removing) {
        removingItem = true;
        drawerFeedback.textContent = '';
        button.setAttribute('aria-disabled', 'true');
    } else {
        button.disabled = true;
    }
    button.setAttribute('aria-busy', 'true');

    cartRequests = cartRequests.then(async () => {
        try {
            const response = await fetch(form.action, { method: form.method, body, headers: { Accept: 'application/json' } });
            const result = await response.json();
            const staleItem = removing && response.status === 404 && result.drawer;
            if (response.ok || staleItem) updateCartDrawer(result);

            const knownResponse = response.ok || staleItem || (!removing && response.status === 422);
            showCartFeedback(knownResponse ? result.message || fallback : fallback, !response.ok, removing);
        } catch {
            showCartFeedback(fallback, true, removing);
        } finally {
            if (removing) {
                removingItem = false;
                button.removeAttribute('aria-disabled');
            } else {
                button.disabled = false;
            }
            button.removeAttribute('aria-busy');
        }
    });
});

const storeStylesheet = document.querySelector('link[href$="/mdt-store.css"]');
const imagePlaceholder = new URL('../images/mdt-placeholder.png', storeStylesheet.href);

function showStoreImagePlaceholder(image) {
    if (image.src !== imagePlaceholder.href) image.src = imagePlaceholder.href;
}

function bindStoreImages(container) {
    container.querySelectorAll('[data-store-image]').forEach(image => {
        image.addEventListener('error', () => showStoreImagePlaceholder(image));
        if (image.complete && image.naturalWidth === 0) showStoreImagePlaceholder(image);
    });
}

bindStoreImages(document);

const heroSlider = $('.store-hero-slider');
if (heroSlider.length) {
    const controls = document.querySelector('.store-hero-controls');
    const toggle = controls.querySelector('[data-hero-toggle]');
    const toggleIcon = toggle.querySelector('i');
    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const fadeDuration = 360;
    let paused = false;

    heroSlider.slick({
        arrows: true,
        appendArrows: controls.querySelector('[data-hero-arrows]'),
        dots: true,
        appendDots: controls.querySelector('[data-hero-dots]'),
        fade: true,
        cssEase: 'ease-in-out',
        speed: motionPreference.matches ? 0 : fadeDuration,
        autoplay: !motionPreference.matches,
        autoplaySpeed: 6500,
        pauseOnDotsHover: true,
        prevArrow: '<button type="button" aria-label="Diapositive précédente"><i class="far fa-arrow-left" aria-hidden="true"></i></button>',
        nextArrow: '<button type="button" aria-label="Diapositive suivante"><i class="far fa-arrow-right" aria-hidden="true"></i></button>'
    });

    function updateHeroPlayback() {
        const reduced = motionPreference.matches;
        heroSlider.slick('slickSetOption', 'speed', reduced ? 0 : fadeDuration, false);
        heroSlider.slick(paused || reduced ? 'slickPause' : 'slickPlay');
        toggle.hidden = reduced;
        toggle.setAttribute('aria-label', paused ? 'Relancer le défilement' : 'Mettre en pause le défilement');
        toggleIcon.classList.toggle('fa-play', paused);
        toggleIcon.classList.toggle('fa-pause', !paused);
    }

    toggle.addEventListener('click', () => {
        paused = !paused;
        updateHeroPlayback();
    });
    motionPreference.addEventListener('change', updateHeroPlayback);
    toggle.hidden = motionPreference.matches;
    controls.hidden = false;
}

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

const backToTop = document.querySelector('.store-back-top');
if (backToTop) {
    const root = document.documentElement;
    const header = document.querySelector('.store-header');
    const utility = document.querySelector('.store-utility');
    const overlays = [document.getElementById('cookie-consent-banner'), cartFeedback];

    function updateHomeScroll() {
        header.classList.toggle('is-stuck', window.scrollY >= utility.offsetHeight);
        backToTop.hidden = window.scrollY < window.innerHeight * 0.7;
    }

    function updateHomeScrollSpacing() {
        root.style.setProperty('--store-header-height', header.offsetHeight + 'px');
        const overlaySpace = Math.max(0, ...overlays.map(overlay => overlay.offsetHeight
            ? root.clientHeight - overlay.getBoundingClientRect().top
            : 0));
        backToTop.style.setProperty('--store-bottom-overlay', overlaySpace + 'px');
        updateHomeScroll();
    }

    updateHomeScrollSpacing();
    const scrollSpacing = new ResizeObserver(updateHomeScrollSpacing);
    [header, utility, ...overlays].forEach(element => scrollSpacing.observe(element));
    window.addEventListener('scroll', updateHomeScroll, { passive: true });
    window.addEventListener('resize', updateHomeScrollSpacing);
    window.addEventListener('pageshow', updateHomeScrollSpacing);
}

const countdown = document.querySelector('[data-countdown]');
if (countdown) {
    const deadline = Number(countdown.dataset.countdown);
    const hours = countdown.querySelector('[data-countdown-hours]');
    const minutes = countdown.querySelector('[data-countdown-minutes]');
    const seconds = countdown.querySelector('[data-countdown-seconds]');
    const caption = countdown.querySelector('[data-countdown-caption]');

    function updateCountdown() {
        const remaining = Math.max(0, Math.ceil((deadline - Date.now()) / 1000));
        const time = [Math.floor(remaining / 3600), Math.floor((remaining % 3600) / 60), remaining % 60];
        [hours, minutes, seconds].forEach((field, index) => { field.textContent = String(time[index]).padStart(2, '0'); });
        if (remaining > 0) {
            countdown.setAttribute('aria-label', time[0] + ' heures, ' + time[1] + ' minutes et ' + time[2] + ' secondes avant la fin de la journée');
            window.setTimeout(updateCountdown, 1000 - (Date.now() % 1000));
        } else {
            countdown.setAttribute('data-countdown-expired', '');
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
