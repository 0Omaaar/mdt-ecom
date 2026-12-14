const activity = document.querySelector('[data-activity-feed]');
const panel = activity.querySelector('[data-activity-list]');
const count = activity.querySelector('[data-activity-count]');
const mark = activity.querySelector('[data-activity-seen]');
const trigger = activity.querySelector('summary');
let through = 0;
let previous;
let loading = false;

function updateOrder(order) {
    const record = document.getElementById('commande-' + order.id);
    if (!record) return;
    const label = record.querySelector('[data-order-label]');
    label.textContent = order.label;
    label.dataset.stage = order.stage;

    const timeline = record.querySelector('[data-order-progress]');
    timeline.hidden = order.stage === 'cancelled';
    record.querySelector('[data-order-cancelled]').hidden = order.stage !== 'cancelled';
    record.querySelector('[data-order-review]').hidden = order.stage !== 'delivered';
    const steps = [...timeline.querySelectorAll('[data-delivery-step]')];
    const current = steps.findIndex(step => step.dataset.deliveryStep === order.stage);
    steps.forEach((step, index) => {
        step.classList.toggle('is-current', index === current);
        step.classList.toggle('is-complete', index < current);
        if (index === current) step.setAttribute('aria-current', 'step');
        else step.removeAttribute('aria-current');
    });
}

function renderNotifications(items) {
    panel.replaceChildren();
    if (!items.length) {
        const empty = document.createElement('p');
        empty.textContent = 'Aucune notification récente.';
        panel.append(empty);
    }

    for (const item of items) {
        const row = document.createElement(item.url ? 'a' : 'div');
        if (item.url) row.href = item.url;
        row.className = 'mdt-activity-row ' + (item.read ? '' : 'is-new');
        const mark = document.createElement('span');
        mark.className = 'mdt-activity-icon';
        mark.dataset.kind = item.kind;
        mark.setAttribute('aria-hidden', 'true');
        const icon = document.createElement('i');
        const admin = document.body.classList.contains('mdt-admin');
        const icons = admin
            ? { order: 'ft-shopping-bag', contact: 'ft-mail', support: 'ft-message-circle', catalog: 'ft-box' }
            : { order: 'far fa-shopping-bag', contact: 'far fa-envelope', support: 'far fa-comments', catalog: 'far fa-box' };
        icon.className = icons[item.kind] || icons.catalog;
        mark.append(icon);
        const body = document.createElement('span');
        const title = document.createElement('strong');
        title.textContent = item.title;
        const text = document.createElement('span');
        text.textContent = item.text || '';
        const date = document.createElement('small');
        date.textContent = item.date || '';
        body.append(title, text, date);
        row.append(mark, body);
        panel.append(row);
    }
}

async function refreshActivity() {
    if (loading || document.hidden) return;
    loading = true;
    try {
        const response = await fetch(activity.dataset.activityFeed, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error();
        const data = await response.json();
        through = data.items[0]?.id || 0;
        count.textContent = data.unread > 99 ? '99+' : data.unread;
        count.hidden = data.unread === 0;
        mark.disabled = data.unread === 0;
        trigger.setAttribute('aria-label', data.unread ? 'Notifications · ' + data.unread + ' non lues' : 'Notifications');
        const signature = JSON.stringify(data.items.map(item => [item.id, item.read]));
        if (signature !== previous) {
            renderNotifications(data.items);
            previous = signature;
        }
        if (document.body.classList.contains('mdt-admin') && typeof window.adminToast === 'function' && !location.pathname.startsWith('/admin/contact')) {
            let seenIds = [];
            try {
                const saved = JSON.parse(sessionStorage.getItem('mdt-admin-seen-contact-ids'));
                if (Array.isArray(saved)) seenIds = saved;
            } catch {}
            const unseenContacts = data.items.filter(item => item.kind === 'contact' && !item.read && !seenIds.includes(item.id));
            if (unseenContacts.length) {
                const latest = unseenContacts[0];
                window.adminToast(latest.text || latest.title, 'info', latest.url ? { label: 'Lire le message', url: latest.url } : null);
                try {
                    const updated = [...new Set([...seenIds, ...unseenContacts.map(item => item.id)])].slice(-40);
                    sessionStorage.setItem('mdt-admin-seen-contact-ids', JSON.stringify(updated));
                } catch {}
            }
        }
        for (const item of data.items) {
            if (item.order) updateOrder(item.order);
        }
    } catch {
        if (!previous) panel.textContent = 'Notifications indisponibles. Nouvelle tentative en cours…';
    } finally {
        loading = false;
    }
}

mark.addEventListener('click', async () => {
    if (!through) return;
    mark.disabled = true;
    try {
        await fetch(activity.dataset.activityRead, {
            method: 'PATCH',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ through }),
        });
        await refreshActivity();
    } catch {
        mark.disabled = false;
    }
});
activity.addEventListener('toggle', () => {
    if (!activity.open) return;
    activity.style.setProperty('--activity-top', trigger.getBoundingClientRect().bottom + 6 + 'px');
    refreshActivity();
});
activity.addEventListener('keydown', event => {
    if (event.key === 'Escape' && activity.open) {
        activity.open = false;
        trigger.focus();
    }
});
document.addEventListener('click', event => {
    if (!activity.contains(event.target)) activity.open = false;
});
function openOrderAtHash() {
    const id = location.hash.slice(1);
    const order = document.getElementById(id);
    if (order?.matches('[data-customer-order-id]')) order.open = true;
}
window.addEventListener('hashchange', openOrderAtHash);
openOrderAtHash();
refreshActivity();
setInterval(refreshActivity, 4500);
document.addEventListener('visibilitychange', refreshActivity);
