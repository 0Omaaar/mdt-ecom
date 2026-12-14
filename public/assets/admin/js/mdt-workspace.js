const adminToggle = document.querySelector('.admin-nav-toggle');
const adminNavigation = document.getElementById('admin-navigation');
const adminBackdrop = document.querySelector('.admin-nav-backdrop');
const adminContent = document.getElementById('admin-content');
const adminActions = document.querySelector('.admin-topbar-actions');
const adminWordmark = document.querySelector('.admin-wordmark');
const mobileAdmin = window.matchMedia('(max-width: 760px)');
let collapsed = false;
try { collapsed = localStorage.getItem('mdt-admin-sidebar') === 'collapsed'; } catch {}

function syncAdminMenu(open = false, restoreFocus = false) {
    const mobile = mobileAdmin.matches;
    open = mobile && open;
    const expanded = mobile ? open : !collapsed;
    document.body.classList.toggle('admin-menu-open', open);
    document.body.classList.toggle('admin-rail-collapsed', !mobile && collapsed);
    adminNavigation.inert = mobile && !open;
    [adminContent, adminActions, adminWordmark].forEach(element => { element.inert = open; });
    adminToggle.setAttribute('aria-expanded', String(expanded));
    adminToggle.setAttribute('aria-label', mobile ? (open ? 'Fermer le menu' : 'Ouvrir le menu') : (expanded ? 'Réduire le menu' : 'Développer le menu'));
    if (open) (adminNavigation.querySelector('[aria-current]') ?? adminNavigation.querySelector('a')).focus();
    else if (restoreFocus) adminToggle.focus();
}

adminToggle.addEventListener('click', () => {
    if (mobileAdmin.matches) {
        syncAdminMenu(!document.body.classList.contains('admin-menu-open'), true);
        return;
    }
    collapsed = !collapsed;
    try { localStorage.setItem('mdt-admin-sidebar', collapsed ? 'collapsed' : 'expanded'); } catch {}
    syncAdminMenu();
});
adminBackdrop.addEventListener('click', () => syncAdminMenu(false, true));
mobileAdmin.addEventListener('change', () => syncAdminMenu(false, adminNavigation.contains(document.activeElement)));

const adminSearchTrigger = document.querySelector('[data-admin-search]');
const adminSearch = document.getElementById('admin-search');
const adminQuery = document.getElementById('admin-search-query');
const adminResults = adminSearch.querySelector('[data-admin-search-results]');
const adminSearchEmpty = adminSearch.querySelector('[data-admin-search-empty]');
const normalizeAdminSearch = value => value.normalize('NFD').replace(/\p{Diacritic}/gu, '').trim().toLowerCase();

for (const link of adminNavigation.querySelectorAll('nav a')) adminResults.append(link.cloneNode(true));

function filterAdminPages() {
    const words = normalizeAdminSearch(adminQuery.value).split(/\s+/);
    for (const link of adminResults.children) {
        const label = normalizeAdminSearch(link.textContent);
        link.hidden = !words.every(word => label.includes(word));
    }
    adminSearchEmpty.hidden = Boolean(adminResults.querySelector('a:not([hidden])'));
}

function openAdminSearch() {
    if (adminSearch.open) {
        adminQuery.focus();
        return;
    }
    if (document.querySelector('dialog[open], .modal.show')) return;
    if (document.body.classList.contains('admin-menu-open')) syncAdminMenu(false, true);
    adminQuery.value = '';
    filterAdminPages();
    adminSearch.showModal();
    adminQuery.focus();
}

adminSearchTrigger.addEventListener('click', openAdminSearch);
adminQuery.addEventListener('input', filterAdminPages);
adminSearch.querySelector('[data-admin-search-form]').addEventListener('submit', event => {
    event.preventDefault();
    adminResults.querySelector('a:not([hidden])')?.click();
});
adminSearch.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
        event.preventDefault();
        adminSearch.close();
        return;
    }
    if (event.key === 'Enter' && event.target === adminQuery) {
        event.preventDefault();
        adminResults.querySelector('a:not([hidden])')?.click();
        return;
    }
    if (!['ArrowDown', 'ArrowUp'].includes(event.key)) return;
    const links = [adminQuery, ...adminResults.querySelectorAll('a:not([hidden])')];
    const index = links.indexOf(document.activeElement);
    if (index < 0) return;
    event.preventDefault();
    links[(index + (event.key === 'ArrowDown' ? 1 : -1) + links.length) % links.length].focus();
});

document.addEventListener('keydown', event => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        openAdminSearch();
    }
    if (!document.body.classList.contains('admin-menu-open')) return;
    if (event.key === 'Escape') syncAdminMenu(false, true);
    if (event.key !== 'Tab') return;
    const last = [...adminNavigation.querySelectorAll('a')].at(-1);
    if (event.shiftKey && document.activeElement === adminToggle) {
        event.preventDefault();
        last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        adminToggle.focus();
    }
});

document.addEventListener('click', event => {
    const trigger = event.target.closest('[data-admin-dialog-open]');
    if (trigger) document.getElementById(trigger.dataset.adminDialogOpen)?.showModal();
    event.target.closest('[data-admin-dialog-close]')?.closest('dialog')?.close();
    event.target.closest('[data-admin-toast-close]')?.closest('.admin-toast')?.remove();
});

window.adminToast = (message, type = 'success', action = null) => {
    const toasts = document.querySelector('[data-admin-toasts]');
    if (!toasts) return;
    const toast = document.createElement('div');
    toast.className = 'admin-toast admin-toast-' + type;
    toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
    const body = document.createElement('div');
    body.className = 'admin-toast-body';
    const text = document.createElement('span');
    text.textContent = message;
    body.append(text);
    if (action?.url && action?.label) {
        const link = document.createElement('a');
        link.className = 'admin-toast-link';
        link.href = action.url;
        link.textContent = action.label;
        body.append(link);
    }
    const dismiss = document.createElement('button');
    dismiss.type = 'button';
    dismiss.dataset.adminToastClose = '';
    dismiss.setAttribute('aria-label', 'Fermer la notification');
    dismiss.textContent = '×';
    toast.append(body, dismiss);
    toasts.append(toast);
};

syncAdminMenu();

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
