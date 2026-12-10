@php
    $categoryImage = \App\Support\CatalogImages::library('categories', $category->image);
@endphp
<span class="store-category-thumb" aria-hidden="true">
    @if ($categoryImage !== asset(\App\Support\CatalogImages::PLACEHOLDER))
        <img src="{{ $categoryImage }}" alt="" loading="lazy" decoding="async" data-store-image>
    @else
        <i class="far fa-th-large"></i>
    @endif
</span>
