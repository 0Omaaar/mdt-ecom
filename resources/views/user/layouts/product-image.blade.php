<img @isset($imageClass) class="{{ $imageClass }}" @endisset
    src="{{ \App\Support\CatalogImages::thumbnail($itemProduct) }}"
    alt="{{ $imageAlt ?? $itemProduct->name }}" loading="{{ $imageLoading ?? 'lazy' }}" decoding="async" data-store-image>
