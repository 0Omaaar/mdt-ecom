@php
    $imageDirectory = $itemProduct->dolibarr_id
        ? 'productsDolibarr/' . $itemProduct->dolibarr_id
        : 'images/products/' . $itemProduct->id;
@endphp
<img src="{{ $itemProduct->image ? asset($imageDirectory . '/' . $itemProduct->image) : asset('assets/user/images/mdt-placeholder.png') }}"
    alt="{{ $itemProduct->name }}" loading="{{ $imageLoading ?? 'lazy' }}" decoding="async" data-store-image>
