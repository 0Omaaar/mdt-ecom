function makeSupportMessage(item) {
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

function mountSupportChat(chat) {
    const lifetime = new AbortController();
    const { signal } = lifetime;
    const messages = chat.querySelector('[data-support-messages]');
    const form = chat.querySelector('[data-support-composer]');
    const live = chat.querySelector('[data-support-live]');
    const error = chat.querySelector('[data-support-error]');
    const state = chat.querySelector('[data-support-state]');
    const resolveForm = chat.querySelector('[data-support-resolve]');
    const preview = form.querySelector('[data-support-preview]');
    const attachment = form.elements.image;
    const csrf = form.elements._token.value;
    const endpoint = new URL(chat.dataset.updates);
    let latest = Number(messages.lastElementChild?.dataset.messageId) || 0;
    let readThrough = 0;
    let resolved = state.dataset.resolved === 'true';
    let refreshing = false;
    let lastTyping = 0;
    let imageUrl;

    function showError(message) {
        error.textContent = message;
        error.hidden = false;
    }

    function clearPreview() {
        if (imageUrl) URL.revokeObjectURL(imageUrl);
        imageUrl = undefined;
        if (preview) {
            preview.hidden = true;
            preview.querySelector('img').removeAttribute('src');
        }
    }

    function activeThread() {
        return document.querySelector('.mdt-support-threads [aria-current]');
    }

    function applyResolved(value) {
        resolved ||= value;
        const label = resolved ? 'Résolue' : 'En cours';
        state.textContent = label;
        state.dataset.resolved = String(resolved);
        const threadState = activeThread()?.querySelector('[data-thread-state]');
        if (threadState) threadState.textContent = label;
        if (resolveForm) resolveForm.hidden = resolved;
        chat.querySelector('[data-support-closed]').hidden = !resolved;
        form.hidden = resolved;
    }

    function sendTo(url, method, data) {
        return fetch(url, {
            method,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify(data),
            signal,
        });
    }

    async function refreshMessages() {
        if (document.hidden || refreshing || signal.aborted) return;
        refreshing = true;
        endpoint.searchParams.set('after', latest);
        messages.setAttribute('aria-busy', String(latest === 0));
        try {
            const response = await fetch(endpoint, { headers: { Accept: 'application/json' }, signal });
            if (!response.ok) throw new Error();
            const data = await response.json();
            if (signal.aborted) return;
            const nearBottom = latest === 0 || messages.scrollHeight - messages.scrollTop - messages.clientHeight < 100;
            messages.querySelector('[data-support-loading]')?.remove();
            if (!latest && data.messages.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'mdt-support-empty';
                empty.dataset.supportEmpty = '';
                empty.textContent = 'Aucun message dans cette conversation.';
                if (!messages.querySelector('[data-support-empty]')) messages.append(empty);
            }
            if (data.messages.length) messages.querySelector('[data-support-empty]')?.remove();
            for (const item of data.messages) {
                messages.append(makeSupportMessage(item));
                latest = item.id;
            }
            if (nearBottom && data.messages.length) messages.scrollTop = messages.scrollHeight;

            messages.querySelectorAll('[data-message-seen]').forEach(receipt => {
                const seen = Number(receipt.dataset.messageSeen) <= data.otherReadId;
                receipt.textContent = seen ? 'Lu' : 'Envoyé';
                receipt.classList.toggle('is-read', seen);
            });
            applyResolved(data.resolved);
            live.textContent = data.typing ? chat.dataset.other + ' écrit…' : '';
            if (latest > readThrough && !document.hidden) {
                const acknowledgement = await sendTo(chat.dataset.read, 'PATCH', { through: latest });
                if (acknowledgement.ok && !signal.aborted) {
                    readThrough = latest;
                    if (data.messages.length < 100) activeThread()?.querySelector('.mdt-thread-unread')?.remove();
                }
            }
            if (data.messages.length === 100) setTimeout(refreshMessages, 250);
        } catch {
            if (!signal.aborted) live.textContent = 'Connexion interrompue. Nouvelle tentative en cours…';
        } finally {
            refreshing = false;
            messages.removeAttribute('aria-busy');
        }
    }

    form.elements.body.addEventListener('input', () => {
        const now = Date.now();
        if (resolved || !form.elements.body.value.trim() || now - lastTyping < 3500) return;
        lastTyping = now;
        sendTo(chat.dataset.typing, 'POST', {}).catch(() => {});
    }, { signal });

    if (preview) {
        attachment.addEventListener('change', () => {
            clearPreview();
            const file = attachment.files[0];
            if (!file) return;
            if (file.size > 4 * 1024 * 1024 || (file.type && !['image/jpeg', 'image/png', 'image/webp'].includes(file.type))) {
                attachment.value = '';
                showError('Choisissez une image JPG, PNG ou WebP de 4 Mo maximum.');
                return;
            }
            error.hidden = true;
            imageUrl = URL.createObjectURL(file);
            preview.querySelector('img').src = imageUrl;
            preview.querySelector('[data-support-filename]').textContent = file.name;
            preview.hidden = false;
        }, { signal });
        preview.querySelector('[data-support-remove-image]').addEventListener('click', () => {
            attachment.value = '';
            clearPreview();
            attachment.focus();
        }, { signal });
        if (attachment.files.length) attachment.dispatchEvent(new Event('change'));
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const submit = form.querySelector('button[type="submit"]');
        if (submit.disabled || resolved) return;
        if (!form.elements.body.value.trim() && !attachment.files.length) {
            showError('Écrivez un message ou joignez une image.');
            return;
        }

        const payload = new FormData(form);
        submit.disabled = true;
        form.elements.body.readOnly = true;
        attachment.disabled = true;
        const removeImage = preview?.querySelector('[data-support-remove-image]');
        if (removeImage) removeImage.disabled = true;
        error.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: payload,
                headers: { Accept: 'application/json' },
                signal,
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.saved) {
                throw new Error(Object.values(data.errors || {}).flat()[0] || 'Le message n’a pas pu être envoyé.');
            }
            form.reset();
            clearPreview();
            window.adminToast?.('Message envoyé.');
            await refreshMessages();
        } catch (failure) {
            if (!signal.aborted) showError(failure.message || 'Le message n’a pas pu être envoyé.');
        } finally {
            submit.disabled = false;
            form.elements.body.readOnly = false;
            attachment.disabled = false;
            if (removeImage) removeImage.disabled = false;
        }
    }, { signal });

    resolveForm?.addEventListener('submit', async event => {
        event.preventDefault();
        const button = resolveForm.querySelector('button');
        if (button.disabled) return;
        button.disabled = true;
        error.hidden = true;
        try {
            const response = await sendTo(resolveForm.action, 'PATCH', {});
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.resolved) throw new Error();
            applyResolved(true);
            clearPreview();
            window.adminToast?.('Conversation marquée comme résolue.');
        } catch {
            if (!signal.aborted) showError('La conversation n’a pas pu être marquée comme résolue.');
        } finally {
            button.disabled = false;
        }
    }, { signal });

    refreshMessages();
    const polling = setInterval(refreshMessages, 3000);
    document.addEventListener('visibilitychange', refreshMessages, { signal });
    return () => {
        lifetime.abort();
        clearInterval(polling);
        clearPreview();
    };
}

const initialSupportChat = document.querySelector('[data-support-chat]');
if (initialSupportChat && !initialSupportChat.closest('[data-support-inbox]')) mountSupportChat(initialSupportChat);
