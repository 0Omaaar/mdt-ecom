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
    .admin-edit-images { display: flex; flex-wrap: wrap; gap: 8px; padding: 0; list-style: none; }
    .admin-edit-images li { position: relative; }
    .admin-edit-images img {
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
    .admin-detail-photo { position: relative; display: grid; place-items: center; height: clamp(220px, 35vw, 440px); padding: 16px 45px 36px; background: var(--mdt-surface); border: 1px solid var(--admin-line); border-radius: 8px; }
    .admin-detail-photo img { width: 100%; height: 100%; min-height: 0; object-fit: contain; }
    .admin-gallery-controls:not([hidden]) { position: absolute; inset: 0 9px; display: flex; justify-content: space-between; align-items: center; pointer-events: none; }
    .admin-gallery-controls button { display: grid; place-items: center; width: 36px; height: 36px; border: 1px solid #adc9e9; border-radius: 50%; background: #fff; color: var(--mdt-blue-hover); cursor: pointer; pointer-events: auto; }
    .admin-gallery-controls button:hover { border-color: var(--mdt-blue); background: var(--mdt-blue-tint); }
    .admin-gallery-count { position: absolute; bottom: 10px; inset-inline-end: 10px; padding: 2px 8px; border-radius: 6px; background: var(--mdt-navy); color: #fff; font-size: .78rem; font-variant-numeric: tabular-nums; }
    .admin-product-gallery:not([hidden]) { display: flex; gap: 8px; margin: 8px -3px -3px; padding: 3px; overflow-x: auto; scrollbar-color: #abc6e7 transparent; }
    .admin-product-gallery button { flex: none; width: clamp(58px, 8vw, 84px); height: clamp(50px, 8vw, 74px); display: grid; place-items: center; padding: 4px; border: 1px solid var(--admin-line); border-radius: 6px; background: #fff; cursor: pointer; }
    .admin-product-gallery button:hover { border-color: var(--mdt-blue); }
    .admin-product-gallery [aria-pressed="true"] { border-color: var(--mdt-blue); box-shadow: inset 0 -3px var(--mdt-blue); background: var(--mdt-blue-tint); }
    .admin-product-gallery img { width: 100%; height: 100%; min-height: 0; object-fit: contain; }
    .admin-product-brief { padding: 9px 12px; border-left: 3px solid var(--mdt-orange); margin-bottom: 12px; background: var(--mdt-blue-tint); }
    .admin-product-brief > :last-child { margin-bottom: 0; }
    .admin-product-text { overflow: auto; overflow-wrap: anywhere; }
    .admin-product-text img { max-width: 100%; height: auto; }
    .admin-visibility { display: flex; flex-wrap: wrap; gap: 6px; }
    .admin-promotion { display: inline-flex; align-items: center; gap: 5px; padding: 4px 8px; border: 1px solid var(--promotion-line); border-radius: 5px; background: var(--promotion-bg); color: var(--promotion-ink); font-size: .81rem; font-weight: 750; }
    .admin-promotion-selection { --promotion-bg: #e9f2ff; --promotion-line: #c3dbfb; --promotion-ink: #094c9c; }
    .admin-promotion-deal { --promotion-bg: var(--mdt-warm); --promotion-line: #f3cf9e; --promotion-ink: #794507; }
    .admin-promotion-bestseller { --promotion-bg: #e9eefa; --promotion-line: #c3cee8; --promotion-ink: var(--mdt-navy); }
    .admin-promotion-new { --promotion-bg: #e3f5f6; --promotion-line: #b5dce1; --promotion-ink: #225765; }
    .admin-promotion-price { --promotion-bg: #fbece6; --promotion-line: #ebcbbe; --promotion-ink: #873b21; }
    @media (max-width: 880px) {
        .admin-form-layout { grid-template-columns: minmax(0, 1fr); gap: 0; }
    }
    @media (max-width: 450px) {
        .admin-image-fields { grid-template-columns: minmax(0, 1fr); }
    }
</style>
