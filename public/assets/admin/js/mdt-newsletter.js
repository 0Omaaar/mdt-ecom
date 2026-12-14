$(function () {
    const tableElement = document.getElementById('invoices-list');
    const table = $(tableElement).DataTable();
    const panel = tableElement.closest('[data-newsletter]');
    const toolbar = table.table().container().querySelector('.admin-table-toolbar');
    const filters = panel.querySelector('[data-newsletter-filters]');
    const period = filters.querySelector('[data-newsletter-period]');
    toolbar.insertBefore(filters, toolbar.querySelector('.dataTables_length'));
    filters.hidden = false;

    $.fn.dataTable.ext.search.push((settings, data, index) => {
        if (settings.nTable !== tableElement || !period.value) return true;
        return Number(table.row(index).node().dataset.subscribedAt) >= Number(period.value);
    });
    period.addEventListener('change', () => table.draw());

    function setBusy(form, busy, busyLabel) {
        const button = form.querySelector('[type="submit"]');
        form.setAttribute('aria-busy', String(busy));
        if (busy) {
            button.dataset.initialLabel = button.innerHTML;
            button.textContent = busyLabel;
        } else {
            button.innerHTML = button.dataset.initialLabel;
        }
        button.disabled = busy;
        form.closest('dialog').querySelectorAll('[data-admin-dialog-close]').forEach(close => { close.disabled = busy; });
    }

    async function submitNewsletter(form, busyLabel, onSuccess) {
        const error = form.querySelector('[data-newsletter-error]');
        error.hidden = true;
        setBusy(form, true, busyLabel);
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json' },
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.message) {
                if (data.sent && form.elements.emails) {
                    const remaining = form.elements.emails.value.split(', ').slice(data.sent);
                    form.elements.emails.value = remaining.join(', ');
                    form.closest('dialog').querySelector('[data-recipient-count]').textContent = recipientLabel(remaining.length);
                }
                throw new Error(Object.values(data.errors || {}).flat()[0] || data.message || 'Impossible de terminer l’action. Vérifiez le résultat avant de réessayer.');
            }
            form.closest('dialog').close();
            onSuccess();
            window.adminToast(data.message);
        } catch (failure) {
            error.textContent = failure.message;
            error.hidden = false;
        } finally {
            setBusy(form, false);
        }
    }

    const deleteDialog = document.getElementById('delete-newsletter');
    const deleteForm = deleteDialog.querySelector('[data-unsubscribe-form]');
    let deleteRow;
    panel.addEventListener('click', event => {
        const trigger = event.target.closest('[data-delete-action]');
        if (!trigger) return;
        deleteRow = table.row(trigger.closest('tr'));
        deleteForm.action = trigger.dataset.deleteAction;
        deleteForm.querySelector('[data-unsubscribe-email]').textContent = trigger.dataset.deleteEmail;
        deleteForm.querySelector('[data-unsubscribe-submit]').disabled = false;
        deleteForm.querySelector('[data-newsletter-error]').hidden = true;
        deleteDialog.showModal();
    });
    deleteForm.addEventListener('submit', event => {
        event.preventDefault();
        if (!deleteRow || deleteForm.getAttribute('aria-busy') === 'true') return;
        submitNewsletter(deleteForm, 'Retrait…', () => {
            deleteRow.remove().draw(false);
            deleteRow = null;
            panel.querySelector('[data-newsletter-total]').textContent = table.rows().count();
            toolbar.querySelector('input[type="search"]').focus();
        });
    });

    const compose = document.querySelector('[data-newsletter-form]');
    const recipientLabel = count => count + (count === 1 ? ' destinataire' : ' destinataires');
    const blockCancelWhileBusy = event => {
        if (event.currentTarget.querySelector('form').getAttribute('aria-busy') === 'true') event.preventDefault();
    };
    deleteDialog.addEventListener('cancel', blockCancelWhileBusy);
    if (!compose) return;

    const composeDialog = compose.closest('dialog');
    composeDialog.addEventListener('cancel', blockCancelWhileBusy);
    const selectAll = tableElement.querySelector('[data-check-all]');
    const selectResults = filters.querySelector('[data-check-results]');
    const clear = panel.querySelector('[data-clear-newsletter]');
    const selection = panel.querySelector('[data-newsletter-selection]');
    const countLabel = panel.querySelector('[data-newsletter-count]');
    const status = panel.querySelector('[data-newsletter-status]');
    const recipients = options => table.rows(options).nodes().toArray().map(row => row.querySelector('[data-newsletter-recipient]'));
    const selectedEmails = () => [...new Set(recipients().filter(field => field.checked).map(field => field.value))];

    function syncSelection() {
        const count = selectedEmails().length;
        const filtered = recipients({ search: 'applied' });
        const checked = filtered.filter(field => field.checked).length;
        selection.hidden = count === 0;
        selectAll.disabled = selectResults.disabled = filtered.length === 0;
        selectAll.checked = checked > 0 && checked === filtered.length;
        selectAll.indeterminate = checked > 0 && checked < filtered.length;
        selectResults.setAttribute('aria-pressed', String(selectAll.checked));
        const label = count ? recipientLabel(count) + ' dans la sélection' : 'Aucun destinataire sélectionné.';
        countLabel.textContent = label;
        if (status.textContent !== label) status.textContent = label;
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
    const composeError = compose.querySelector('[data-newsletter-error]');

    function updatePreview() {
        const choice = product.selectedOptions[0];
        preview.hidden = !product.value;
        if (product.value) {
            preview.querySelector('[data-newsletter-image]').src = choice.dataset.image;
            preview.querySelector('[data-newsletter-product-name]').textContent = choice.dataset.name;
            preview.querySelector('[data-newsletter-price]').textContent = choice.dataset.price;
        }
        submit.disabled = !product.value || !compose.elements.emails.value || compose.getAttribute('aria-busy') === 'true';
    }

    product.addEventListener('change', updatePreview);
    panel.addEventListener('click', event => {
        const trigger = event.target.closest('[data-single-recipient], [data-newsletter-send]');
        if (!trigger) return;
        const single = trigger.dataset.singleRecipient;
        const emails = single ? [single] : selectedEmails();
        if (!emails.length) return;
        compose.elements.emails.value = emails.join(', ');
        composeDialog.querySelector('[data-recipient-count]').textContent = recipientLabel(emails.length);
        composeError.hidden = true;
        updatePreview();
        composeDialog.showModal();
    });

    compose.addEventListener('submit', async event => {
        event.preventDefault();
        if (submit.disabled) return;
        await submitNewsletter(compose, 'Envoi…', () => {
            compose.reset();
            recipients().forEach(input => { input.checked = false; });
            syncSelection();
            selectResults.focus();
        });
        updatePreview();
    });
});
