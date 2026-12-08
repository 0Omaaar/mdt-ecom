<style>
    .admin-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(255px, 1fr);
        align-items: start;
        gap: 16px;
    }
    .admin-form-column { min-width: 0; }
    .admin-form-pair, .admin-image-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }
    .admin-image-fields { align-items: start; }
    .admin-form-flags legend { margin-bottom: 7px; font-size: .88rem; font-weight: 700; }
    .admin-form-flags label { display: flex; align-items: center; gap: 8px; margin-bottom: 7px; cursor: pointer; }
    .admin-field-error { color: #97372c; font-weight: 650; }
    .admin-form-actions {
        position: sticky;
        bottom: 0;
        z-index: 5;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        border: 1px solid var(--admin-line);
        border-radius: 8px;
        padding: 10px;
        background: #fff;
        box-shadow: 0 -6px 16px #102B520D;
    }
    .admin-form-actions [data-product-error] { width: 100%; }
    .image-drop {
        min-height: 97px;
        padding: 11px;
        border: 1px dashed #AEC6E2;
        border-radius: 8px;
        background: var(--mdt-surface);
    }
    .image-drop .form-control-file { max-width: 100%; font-size: .82rem; }
    .image-drop .form-control-file::file-selector-button {
        border: 1px solid #AFC8E4;
        border-radius: 5px;
        margin-right: 7px;
        padding: 5px 7px;
        background: #fff;
        color: var(--mdt-blue-hover);
        font: inherit;
        cursor: pointer;
    }
    .admin-cover-preview img { display: block; width: 104px; height: 84px; object-fit: contain; background: #fff; border-radius: 5px; }
    .admin-edit-images, .admin-product-gallery { display: flex; flex-wrap: wrap; gap: 8px; padding: 0; list-style: none; }
    .admin-edit-images li { position: relative; }
    .admin-edit-images img, .admin-product-gallery img {
        display: block;
        width: 74px;
        height: 67px;
        object-fit: contain;
        border: 1px solid var(--admin-line);
        border-radius: 5px;
        background: #fff;
    }
    .admin-edit-images li .btn { position: absolute; top: 2px; right: 2px; padding: 2px 4px; background: #fff; }
    .admin-edit-images li .btn:hover { background: #89372F; }
    .admin-detail-photo { display: grid; place-items: center; min-height: 230px; padding: 14px; background: var(--mdt-surface); border-radius: 7px; }
    .admin-detail-photo img { width: 100%; max-height: 350px; object-fit: contain; }
    .admin-product-gallery { margin-top: 8px; }
    .admin-product-brief { padding: 9px 12px; border-left: 3px solid var(--mdt-orange); margin-bottom: 12px; background: var(--mdt-blue-tint); }
    .admin-product-brief > :last-child { margin-bottom: 0; }
    .admin-product-text { overflow: auto; overflow-wrap: anywhere; }
    .admin-product-text img { max-width: 100%; height: auto; }
    .admin-visibility { display: flex; flex-wrap: wrap; gap: 6px; }
    .admin-product-table { min-width: 660px; }
    .admin-product-record, .admin-delete-product { display: flex; align-items: center; gap: 9px; }
    .admin-product-record { min-width: 172px; }
    .admin-product-record span { min-width: 0; overflow-wrap: anywhere; }
    .admin-product-record small, .admin-delete-product small { display: block; color: var(--admin-muted); font-weight: 500; }
    .admin-product-record img, .admin-delete-product img { flex: none; width: 52px; height: 48px; object-fit: contain; border: 1px solid var(--admin-line); border-radius: 5px; background: var(--mdt-surface); }
    .admin-product-actions, .admin-product-selection { display: flex; align-items: center; gap: 5px; white-space: nowrap; }
    .admin-product-selection[hidden] { display: none; }
    .mdt-admin .admin-product-more { border: 1px solid var(--admin-line); color: var(--mdt-blue); background: #fff; }
    .mdt-admin .admin-product-more:hover { background: var(--mdt-blue-tint); }
    .admin-product-table input[type="checkbox"] { width: 16px; height: 16px; }
    .admin-product-table .dropdown-item:focus { background: var(--mdt-blue-tint); color: var(--mdt-ink); }
    @media (max-width: 880px) {
        .admin-form-layout { grid-template-columns: minmax(0, 1fr); gap: 0; }
    }
    @media (max-width: 450px) {
        .admin-image-fields { grid-template-columns: minmax(0, 1fr); }
        .admin-product-selection { flex-wrap: wrap; white-space: normal; }
    }
</style>
