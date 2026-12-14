{
    const narrow = matchMedia('(max-width: 960px)');
    let inbox = document.querySelector('[data-support-inbox]');
    let mountedChat;
    let stopChat;
    let pending;

    function syncChat() {
        const showThread = !narrow.matches || inbox.dataset.mobileView === 'thread';
        const chat = showThread ? inbox.querySelector('[data-support-chat]') : null;
        if (chat === mountedChat) return;
        stopChat?.();
        mountedChat = chat;
        stopChat = chat ? mountSupportChat(chat) : undefined;
    }

    async function navigateInbox(url, updateHistory = true) {
        pending?.abort();
        const request = new AbortController();
        pending = request;
        inbox.setAttribute('aria-busy', 'true');
        const status = inbox.querySelector('[data-inbox-status]');
        status.textContent = 'Chargement…';
        try {
            const response = await fetch(url, {
                headers: { 'X-MDT-Inbox': '1' },
                signal: request.signal,
            });
            if (response.redirected) {
                location.assign(response.url);
                return;
            }
            if (!response.ok) throw new Error();
            const template = document.createElement('template');
            template.innerHTML = await response.text();
            if (request.signal.aborted) return;
            const next = template.content.querySelector('[data-support-inbox]');
            if (!next) throw new Error();
            const chat = inbox.querySelector('[data-support-chat]');
            const nextChat = next.querySelector('[data-support-chat]');
            const sameThread = chat && nextChat?.dataset.supportThread === chat.dataset.supportThread;
            if (sameThread) {
                const previousBack = chat.querySelector('.admin-support-back');
                previousBack.href = nextChat.querySelector('.admin-support-back').getAttribute('href');
                nextChat.replaceWith(chat);
            }
            inbox.replaceWith(next);
            inbox = next;
            if (updateHistory && url.href !== location.href) history.pushState(null, '', url);
            syncChat();
            const openThread = inbox.dataset.mobileView === 'thread';
            inbox.querySelector(openThread ? '#support-chat-title' : '#support-conversations')?.focus({ preventScroll: true });
        } catch {
            if (request.signal.aborted) return;
            status.textContent = 'Impossible de charger les conversations.';
            window.adminToast?.('Impossible de charger les conversations. Réessayez.', 'error');
            if (!updateHistory) location.reload();
        } finally {
            if (pending === request) {
                pending = undefined;
                inbox.removeAttribute('aria-busy');
            }
        }
    }

    document.addEventListener('click', event => {
        const link = event.target.closest('[data-inbox-link]');
        if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        navigateInbox(new URL(link.href));
    });

    document.addEventListener('submit', event => {
        if (!event.target.matches('[data-inbox-filters]')) return;
        event.preventDefault();
        const url = new URL(event.target.action);
        for (const [key, value] of new FormData(event.target)) {
            if (!value || (key === 'state' && value === 'all') || (key === 'sort' && value === 'priority')) continue;
            url.searchParams.set(key, value);
        }
        navigateInbox(url);
    });

    narrow.addEventListener('change', syncChat);
    window.addEventListener('popstate', () => navigateInbox(new URL(location.href), false));
    syncChat();
}
