const contactForm = document.querySelector('[data-contact-form]');
if (contactForm) {
    const subject = contactForm.elements.subject;
    const message = contactForm.elements.message;
    const shortcuts = contactForm.querySelector('[data-contact-topics]');
    const topics = [...shortcuts.querySelectorAll('[data-contact-topic]')];
    const counter = contactForm.querySelector('[data-contact-counter]');
    const send = contactForm.querySelector('button[type="submit"]');
    const sendLabel = send?.querySelector('[data-submit-label]');
    const defaultSendText = sendLabel ? sendLabel.textContent : '';

    function updateTopics() {
        topics.forEach(topic => topic.setAttribute('aria-pressed', String(topic.dataset.contactTopic === subject.value)));
    }

    topics.forEach(topic => {
        topic.addEventListener('click', () => {
            subject.value = topic.dataset.contactTopic;
            updateTopics();
            message.focus({ preventScroll: true });
        });
    });
    subject.addEventListener('input', updateTopics);
    shortcuts.hidden = false;
    updateTopics();

    function updateCounter() {
        if (!counter) return;
        const len = message.value.length;
        counter.textContent = len + ' / ' + message.maxLength;
        counter.classList.toggle('is-near-limit', len >= 850);
    }

    message.addEventListener('input', updateCounter);
    updateCounter();

    contactForm.addEventListener('submit', () => {
        send.disabled = true;
        send.setAttribute('aria-busy', 'true');
        if (sendLabel) sendLabel.textContent = 'Envoi en cours…';
    });

    window.addEventListener('pageshow', () => {
        send.disabled = false;
        send.removeAttribute('aria-busy');
        if (sendLabel) sendLabel.textContent = defaultSendText;
    });
}

document.querySelectorAll('[data-copy-email]').forEach(button => {
    const label = button.querySelector('span');
    const icon = button.querySelector('i');
    const defaultText = label ? label.textContent : 'Copier';
    let resetTimer;

    button.addEventListener('click', async () => {
        const email = button.dataset.copyEmail;
        if (!email) return;
        try {
            await navigator.clipboard.writeText(email);
        } catch {
            const temp = document.createElement('input');
            temp.value = email;
            document.body.append(temp);
            temp.select();
            document.execCommand('copy');
            temp.remove();
        }
        button.classList.add('is-copied');
        if (label) label.textContent = 'Copié';
        if (icon) icon.className = 'far fa-check';
        clearTimeout(resetTimer);
        resetTimer = setTimeout(() => {
            button.classList.remove('is-copied');
            if (label) label.textContent = defaultText;
            if (icon) icon.className = 'far fa-copy';
        }, 2000);
    });
});
