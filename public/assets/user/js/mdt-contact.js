const contactForm = document.querySelector('[data-contact-form]');
const subject = contactForm.elements.subject;
const message = contactForm.elements.message;
const shortcuts = contactForm.querySelector('[data-contact-topics]');
const topics = [...shortcuts.querySelectorAll('[data-contact-topic]')];
const counter = contactForm.querySelector('[data-contact-counter]');
const send = contactForm.querySelector('button[type="submit"]');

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
    counter.textContent = message.value.length + ' / ' + message.maxLength;
}

message.addEventListener('input', updateCounter);
updateCounter();
contactForm.addEventListener('submit', () => {
    send.disabled = true;
    send.setAttribute('aria-busy', 'true');
});
window.addEventListener('pageshow', () => {
    send.disabled = false;
    send.removeAttribute('aria-busy');
});
