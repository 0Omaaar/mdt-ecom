$(function () {
    const element = document.getElementById('invoices-list');
    const panel = element.closest('[data-table-panel]');
    const table = $(element).DataTable();
    const notice = panel.querySelector('[data-table-notice]');
    const toolbar = table.table().container().querySelector('.admin-table-toolbar');
    const formFilters = panel.querySelector('[data-catalog-filters]');

    if (formFilters) {
        const searchBox = toolbar.querySelector('input[type="search"]');
        const stock = formFilters.querySelector('[data-filter-stock]');
        const category = formFilters.querySelector('[data-filter-category]');
        const reset = formFilters.querySelector('[data-clear-filters]');
        toolbar.insertBefore(formFilters, toolbar.querySelector('.dataTables_length'));
        formFilters.hidden = false;

        $.fn.dataTable.ext.search.push((settings, _data, index) => {
            if (settings.nTable !== element) return true;
            const row = table.row(index).node();
            return (!stock.value || row.dataset.stock === stock.value)
                && (!category.value || row.dataset.category === category.value);
        });

        function updateFilterState() {
            reset.disabled = !stock.value && !category.value && !table.search();
        }

        formFilters.addEventListener('change', () => table.draw());
        reset.addEventListener('click', () => {
            stock.value = '';
            category.value = '';
            searchBox.value = '';
            table.search('').draw();
            searchBox.focus();
        });
        $(element).on('draw.dt', updateFilterState);
        updateFilterState();
    }

    if (element.dataset.bulkModal) {
        const modal = $(document.getElementById(element.dataset.bulkModal));
        const form = modal[0].querySelector('form');
        const submit = form.querySelector('[type="submit"]');
        const error = form.querySelector('[data-bulk-error]');
        const selectAll = element.querySelector('[data-select-all]');
        const selectFiltered = panel.querySelector('[data-select-filtered]');
        const selection = panel.querySelector('[data-table-selection]');
        const selectionCount = selection.querySelector('[data-selected-count]');
        const totalCount = panel.querySelector('[data-table-count]');

        const inputs = options => table.rows(options).nodes().toArray()
            .map(row => row.querySelector('[data-select-row]'));

        function syncSelection() {
            const selected = inputs().filter(input => input.checked).length;
            const filtered = inputs({ search: 'applied' });
            const checked = filtered.filter(input => input.checked).length;
            selectAll.checked = checked > 0 && checked === filtered.length;
            selectAll.indeterminate = checked > 0 && checked < filtered.length;
            selectAll.disabled = filtered.length === 0;
            selectFiltered.disabled = selectAll.disabled;
            selectFiltered.setAttribute('aria-pressed', String(selectAll.checked));
            selectionCount.textContent = selected;
            selection.hidden = selected === 0;
            totalCount.textContent = table.rows().count();
        }

        selectAll.addEventListener('click', event => event.stopPropagation());
        selectFiltered.addEventListener('click', () => selectAll.click());
        selectAll.addEventListener('change', () => {
            const checked = selectAll.checked;
            inputs({ search: 'applied' }).forEach(input => { input.checked = checked; });
            syncSelection();
        });
        selection.querySelector('[data-clear-selection]').addEventListener('click', () => {
            inputs().forEach(input => { input.checked = false; });
            syncSelection();
            (selectFiltered.getClientRects().length ? selectFiltered : selectAll).focus();
        });
        $(element).on('change', '[data-select-row]', syncSelection).on('draw.dt', syncSelection);

        modal.on('show.bs.modal', () => {
            form.querySelector('[data-delete-count]').textContent = selectionCount.textContent;
            error.hidden = true;
            submit.disabled = true;
        }).on('shown.bs.modal', () => { submit.disabled = false; });

        form.addEventListener('submit', async event => {
            event.preventDefault();
            const ids = new Set(inputs().filter(input => input.checked).map(input => input.value));
            if (ids.size === 0 || submit.disabled) return;

            submit.disabled = true;
            error.hidden = true;
            notice.hidden = true;

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': form.elements._token.value,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ ids: [...ids] })
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.message);

                const removed = table.rows((_index, _data, row) => ids.has(row.dataset.recordId));
                removed.nodes().toArray().forEach(row => document.getElementById(row.dataset.deleteDialog)?.remove());
                removed.remove().draw(false);
                modal.one('hidden.bs.modal', () => {
                    notice.textContent = result.message;
                    notice.hidden = false;
                    toolbar.querySelector('input[type="search"]').focus();
                });
                modal.modal('hide');
            } catch {
                error.textContent = 'La sélection n’a pas pu être supprimée. Réessayez.';
                error.hidden = false;
            } finally {
                submit.disabled = false;
            }
        });

        syncSelection();
    }

    document.querySelectorAll('[data-entity-form]').forEach(form => {
        const name = form.querySelector('[data-entity-name]');
        const slug = form.querySelector('[data-auto-slug]');
        const file = form.querySelector('[data-entity-file]');
        const preview = form.querySelector('[data-entity-preview]');
        const empty = form.querySelector('[data-photo-empty]');
        const original = preview.getAttribute('src');
        let previewUrl;
        let manualSlug = false;

        function updatePreview() {
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = file.files[0] ? URL.createObjectURL(file.files[0]) : undefined;
            const source = previewUrl || original;
            if (source) preview.src = source;
            else preview.removeAttribute('src');
            preview.hidden = !source;
            empty.hidden = Boolean(source);
        }

        if (slug) {
            slug.addEventListener('input', () => { manualSlug = slug.value !== ''; });
            name.addEventListener('input', () => {
                if (!manualSlug) {
                    slug.value = name.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                        .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
                }
            });
        }

        file.addEventListener('change', updatePreview);
        $(form.closest('[data-entity-dialog]')).on('shown.bs.modal', () => name.focus())
            .on('hidden.bs.modal', () => {
                form.reset();
                manualSlug = false;
                updatePreview();
            });
    });
});
