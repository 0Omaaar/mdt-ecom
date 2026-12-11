const chat = document.querySelector('[data-support-chat]');
const messages = chat.querySelector('[data-support-messages]');
const form = chat.querySelector('[data-support-composer]');
const live = chat.querySelector('[data-support-live]');
const error = chat.querySelector('[data-support-error]');
const csrf = form.elements._token.value;
const endpoint = new URL(chat.dataset.updates);
let latest = 0;
let readThrough = 0;
let resolved = false;
let refreshing = false;
let lastTyping = 0;

function sendTo(url, method, data) {
    return fetch(url, {
        method,
        headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify(data),
    });
}

function makeMessage(item) {
    const article = document.createElement('article');
    article.className = 'mdt-support-bubble' + (item.mine ? ' is-mine' : '');
    article.dataset.messageId = item.id;
    if (item.body) {
        const body = document.createElement('p');
        body.textContent = item.body;
        article.append(body);
    }
    if (item.image) {
        const link = document.createElement('a');
        link.href = item.image;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        const image = document.createElement('img');
        image.src = item.image;
        image.alt = 'Image jointe';
        image.loading = 'lazy';
        link.append(image);
        article.append(link);
    }
    const footer = document.createElement('small');
    footer.textContent = item.date || '';
    if (item.mine) {
        const seen = document.createElement('span');
        seen.dataset.messageSeen = item.id;
        footer.append(seen);
    }
    article.append(footer);

    return article;
}

async function refreshMessages() {
    if (document.hidden || refreshing) return;
    refreshing = true;
    endpoint.searchParams.set('after', latest);
    try {
        const response = await fetch(endpoint, { headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error();
        const data = await response.json();
        messages.querySelector('[data-support-loading]')?.remove();
        const nearBottom = messages.scrollHeight - messages.scrollTop - messages.clientHeight < 100;
        for (const item of data.messages) {
            messages.append(makeMessage(item));
            latest = item.id;
        }
        if (nearBottom && data.messages.length) messages.scrollTop = messages.scrollHeight;

        messages.querySelectorAll('[data-message-seen]').forEach(receipt => {
            const seen = Number(receipt.dataset.messageSeen) <= data.otherReadId;
            receipt.textContent = seen ? 'Lu' : 'Envoyé';
            receipt.classList.toggle('is-read', seen);
        });
        resolved = data.resolved;
        const label = resolved ? 'Résolue' : 'En cours';
        const state = chat.querySelector('[data-support-state]');
        state.textContent = label;
        state.dataset.resolved = String(resolved);
        const threadState = document.querySelector('.mdt-support-threads [aria-current] [data-thread-state]');
        if (threadState) threadState.textContent = label;
        const resolve = chat.querySelector('[data-support-resolve]');
        if (resolve) resolve.hidden = resolved;
        chat.querySelector('[data-support-closed]').hidden = !resolved;
        form.hidden = resolved;
        live.textContent = data.typing ? chat.dataset.other + ' écrit…' : '';
        if (latest > readThrough && !document.hidden) {
            const acknowledgement = await sendTo(chat.dataset.read, 'PATCH', { through: latest });
            if (acknowledgement.ok) {
                readThrough = latest;
                document.querySelector('.mdt-support-threads [aria-current] .mdt-thread-unread')?.remove();
            }
        }
        if (data.messages.length === 100) setTimeout(refreshMessages, 250);
    } catch {
        live.textContent = 'Connexion interrompue. Nouvelle tentative en cours…';
    } finally {
        refreshing = false;
    }
}

form.elements.body.addEventListener('input', () => {
    const now = Date.now();
    if (resolved || !form.elements.body.value.trim() || now - lastTyping < 3500) return;
    lastTyping = now;
    sendTo(chat.dataset.typing, 'POST', {}).catch(() => {});
});

form.addEventListener('submit', async event => {
    event.preventDefault();
    const submit = form.querySelector('button[type="submit"]');
    if (submit.disabled || resolved) return;
    if (!form.elements.body.value.trim() && !form.elements.image.files.length) {
        error.textContent = 'Écrivez un message ou joignez une image.';
        error.hidden = false;
        return;
    }

    submit.disabled = true;
    error.hidden = true;
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            const data = await response.json();
            throw new Error(Object.values(data.errors || {}).flat()[0] || 'Le message n’a pas pu être envoyé.');
        }
        form.reset();
        await refreshMessages();
    } catch (failure) {
        error.textContent = failure.message || 'Le message n’a pas pu être envoyé.';
        error.hidden = false;
    } finally {
        submit.disabled = false;
    }
});

refreshMessages();
setInterval(refreshMessages, 3000);
document.addEventListener('visibilitychange', refreshMessages);
