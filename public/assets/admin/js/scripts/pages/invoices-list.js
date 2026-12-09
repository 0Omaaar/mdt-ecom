$(function () {
    $('.row-grouping').each(function () {
        const element = this;
        $(element).DataTable({
            responsive: true,
            rowReorder: true,
            pageLength: 10,
            order: element.dataset.tableOrder === 'source' ? [] : [[0, 'asc']],
            search: { search: element.dataset.tableSearch || '' },
            dom: '<"admin-table-toolbar"fl><"admin-table-scroll"t><"admin-table-footer"ip>',
            language: {
                search: '_INPUT_',
                searchPlaceholder: element.dataset.searchPlaceholder || 'Rechercher dans la liste…',
                lengthMenu: 'Par page _MENU_',
                info: '_START_–_END_ sur _TOTAL_',
                infoEmpty: 'Aucun résultat',
                infoFiltered: '(sur _MAX_)',
                emptyTable: 'Aucune donnée disponible',
                zeroRecords: 'Aucun résultat pour cette recherche.',
                paginate: { previous: 'Précédent', next: 'Suivant', first: 'Première', last: 'Dernière' }
            },
            initComplete() {
                const toolbar = this.api().table().container().querySelector('.admin-table-toolbar');
                const search = toolbar.querySelector('input[type="search"]');
                const icon = document.createElement('i');
                icon.className = 'ft-search admin-table-search-icon';
                icon.setAttribute('aria-hidden', 'true');
                search.parentElement.prepend(icon);
                search.setAttribute('aria-label', 'Rechercher dans la liste');
                toolbar.querySelector('select').setAttribute('aria-label', 'Nombre de lignes par page');
            }
        });
    });

    function refreshLegacyCheckboxes() {
        const inputs = $('.icheck input');
        if (inputs.length && $.fn.iCheck) {
            inputs.iCheck({ checkboxClass: 'icheckbox_square-blue', radioClass: 'iradio_square-blue' });
        }
    }

    refreshLegacyCheckboxes();
    $('#invoices-list').on('draw.dt', refreshLegacyCheckboxes);

    $('.input-chk-all').on('ifChecked ifUnchecked', function (event) {
        $('.input-chk').iCheck(event.type === 'ifChecked' ? 'check' : 'uncheck');
    });

    $('.input-chk').on('ifChanged', function () {
        const checkboxes = $('.input-chk');
        $('.input-chk-all').prop('checked', checkboxes.length === checkboxes.filter(':checked').length).iCheck('update');
    });
});
