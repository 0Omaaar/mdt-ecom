$(function () {
    const table = $('#invoices-list').DataTable();
    const selectAll = document.getElementById('select-all-products');
    const selection = document.getElementById('bulk-actions-bar');
    const selectedCount = document.getElementById('selected-count');
    const productCount = document.getElementById('product-count');
    const modal = $('#productBulkDelete');
    const form = modal[0].querySelector('form');
    const submit = form.querySelector('[type="submit"]');
    const error = form.querySelector('[data-bulk-error]');
    const status = document.getElementById('product-list-status');

    function checkboxes(options) {
        return table.rows(options).nodes().toArray().map(row => row.querySelector('.product-checkbox'));
    }

    function syncSelection() {
        const count = checkboxes().filter(input => input.checked).length;
        const filtered = checkboxes({ search: 'applied' });
        const checked = filtered.filter(input => input.checked).length;
        selectAll.checked = checked > 0 && checked === filtered.length;
        selectAll.indeterminate = checked > 0 && checked < filtered.length;
        selectAll.disabled = filtered.length === 0;
        selectedCount.textContent = count;
        selection.hidden = count === 0;
        productCount.textContent = table.rows().count();
    }

    selectAll.addEventListener('click', event => event.stopPropagation());
    selectAll.addEventListener('change', () => {
        const checked = selectAll.checked;
        checkboxes({ search: 'applied' }).forEach(input => { input.checked = checked; });
        syncSelection();
    });
    $('#invoices-list').on('change', '.product-checkbox', syncSelection).on('draw.dt', syncSelection);

    modal.on('show.bs.modal', () => {
        form.querySelector('[data-delete-count]').textContent = selectedCount.textContent;
        error.hidden = true;
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const ids = checkboxes().filter(input => input.checked).map(input => input.value);
        if (ids.length === 0 || submit.disabled) return;

        submit.disabled = true;
        error.hidden = true;
        status.hidden = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': form.elements._token.value,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ ids })
            });
            const result = await response.json();
            if (!response.ok || result.success !== true) throw new Error(result.message);

            const removed = new Set(ids);
            table.rows((index, data, row) => removed.has(row.dataset.productId)).remove().draw(false);
            for (const id of ids) document.getElementById('deleteProduct' + id)?.remove();
            modal.modal('hide');
            status.textContent = result.message;
            status.className = 'alert admin-flash mb-2';
            status.hidden = false;
        } catch {
            error.textContent = 'La sélection n’a pas pu être supprimée. Réessayez.';
            error.hidden = false;
        } finally {
            submit.disabled = false;
        }
    });

    syncSelection();
});
