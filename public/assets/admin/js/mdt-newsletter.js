$(function () {
    const tableElement = document.getElementById('invoices-list');
    const deleteForm = document.querySelector('[data-unsubscribe-form]');
    $('#delete-newsletter').on('show.bs.modal', event => {
        const trigger = event.relatedTarget;
        if (!trigger) return;
        deleteForm.action = trigger.dataset.deleteAction;
        deleteForm.querySelector('[data-unsubscribe-email]').textContent = trigger.dataset.deleteEmail;
        deleteForm.querySelector('[data-unsubscribe-submit]').disabled = false;
    });

    const compose = document.querySelector('[data-newsletter-form]');
    if (!compose) return;

    const table = $(tableElement).DataTable();
    const panel = tableElement.closest('[data-newsletter]');
    const selectAll = tableElement.querySelector('[data-check-all]');
    const selectResults = panel.querySelector('[data-check-results]');
    const clear = panel.querySelector('[data-clear-newsletter]');
    const send = panel.querySelector('[data-newsletter-send]');
    const status = panel.querySelector('[data-newsletter-status]');
    const recipients = options => table.rows(options).nodes().toArray().map(row => row.querySelector('[data-newsletter-recipient]'));
    const selectedEmails = () => [...new Set(recipients().filter(field => field.checked).map(field => field.value))];
    const recipientLabel = count => count + (count === 1 ? ' destinataire' : ' destinataires');

    function syncSelection() {
        const count = selectedEmails().length;
        const filtered = recipients({ search: 'applied' });
        const checked = filtered.filter(field => field.checked).length;
        send.disabled = count === 0;
        clear.hidden = count === 0;
        selectAll.disabled = selectResults.disabled = filtered.length === 0;
        selectAll.checked = checked > 0 && checked === filtered.length;
        selectAll.indeterminate = checked > 0 && checked < filtered.length;
        selectResults.setAttribute('aria-pressed', String(selectAll.checked));
        status.textContent = count ? recipientLabel(count) + ' dans la sélection' : 'Sélectionnez les destinataires.';
    }

    function setFiltered(checked) {
        recipients({ search: 'applied' }).forEach(input => { input.checked = checked; });
        syncSelection();
    }

    selectAll.addEventListener('change', () => setFiltered(selectAll.checked));
    selectResults.addEventListener('click', () => setFiltered(!selectAll.checked));
    clear.addEventListener('click', () => {
        recipients().forEach(input => { input.checked = false; });
        syncSelection();
        selectResults.focus();
    });
    $(tableElement).on('change', '[data-newsletter-recipient]', syncSelection).on('draw.dt', syncSelection);
    syncSelection();

    const product = compose.elements.product_id;
    const preview = compose.querySelector('[data-newsletter-preview]');
    const submit = compose.querySelector('[data-newsletter-submit]');

    function updatePreview() {
        const choice = product.selectedOptions[0];
        preview.hidden = !product.value;
        if (product.value) {
            preview.querySelector('[data-newsletter-image]').src = choice.dataset.image;
            preview.querySelector('[data-newsletter-product-name]').textContent = choice.dataset.name;
            preview.querySelector('[data-newsletter-price]').textContent = choice.dataset.price;
        }
        submit.disabled = !product.value || !compose.elements.emails.value;
    }

    product.addEventListener('change', updatePreview);
    $('#sendEmail').on('show.bs.modal', event => {
        const single = event.relatedTarget?.dataset.singleRecipient;
        const emails = single ? [single] : selectedEmails();
        if (!emails.length) {
            event.preventDefault();
            return;
        }
        compose.elements.emails.value = emails.join(', ');
        compose.querySelector('[data-recipient-count]').textContent = recipientLabel(emails.length);
        updatePreview();
    }).on('shown.bs.modal', () => product.focus());

    compose.addEventListener('submit', event => {
        if (submit.disabled) {
            event.preventDefault();
            return;
        }
        submit.disabled = true;
        submit.textContent = 'Envoi…';
    });

    window.addEventListener('pageshow', () => {
        submit.innerHTML = '<i class="ft-send" aria-hidden="true"></i> Envoyer';
        updatePreview();
    });
});
