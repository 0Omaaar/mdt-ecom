@extends('base')

@section('seo_title', 'Tous les Produits | Mobidigitech - PC, Téléphones, Accessoires au Maroc')
@section('seo_description', 'Parcourez notre catalogue complet: PC portables, PC bureau, téléphones, accessoires informatique et produits digitaux. Livraison rapide au Maroc.')
@section('seo_keywords', 'produits informatique Maroc, PC portable, téléphones Maroc, accessoires informatique, boutique en ligne Maroc, Mobidigitech')

@section('seo_schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Accueil", "item": "{{ route('home') }}"},
        {"@type": "ListItem", "position": 2, "name": "Produits", "item": "{{ url()->current() }}"}
    ]
}
</script>
@endsection

@section('content')
<main class="store-width store-page">
    @php
        $activeCategory = $categories->firstWhere('id', request('category'));
        $activeBrand = $brands->firstWhere('id', request('brand'));
        $hasFilters = request()->hasAny(['category', 'subcategory', 'name', 'brand', 'min_price', 'max_price']);
    @endphp
    @include('user.layouts.under-header', ['currentPage' => 'Catalogue'])
    <header class="store-page-heading">
        <h1>{{ $activeCategory?->name ?? (request('subcategory') ?: 'Catalogue') }}</h1>
        <p>{{ $products->total() }} {{ $products->total() === 1 ? 'produit' : 'produits' }}{{ request('name') ? ' pour « ' . request('name') . ' »' : '' }}</p>
    </header>

    <div class="store-catalog">
        <aside class="store-filters">
            <details data-store-filters open>
                <summary><i class="far fa-sliders-h" aria-hidden="true"></i> Filtres <i class="far fa-chevron-down" aria-hidden="true"></i></summary>
                <div class="store-filter-content">
                    <div class="store-filter-group">
                        <h2>Rayons</h2>
                        <div id="sb_category_accordion">
                            @foreach ($categories as $category)
                                <div class="store-filter-category">
                                    <div>
                                        <a class="{{ request('category') == $category->id ? 'is-current' : '' }}" href="{{ route('products', ['category' => $category->id]) }}" @if(request('category') == $category->id) aria-current="page" @endif>{{ $category->name }}</a>
                                        @if ($category->subCategories->isNotEmpty())
                                            <button class="store-icon" type="button" data-toggle="collapse" data-target="#collapse_one{{ $category->id }}" aria-controls="collapse_one{{ $category->id }}" aria-expanded="{{ request('category') == $category->id || $category->subCategories->contains('name', request('subcategory')) ? 'true' : 'false' }}" aria-label="Sous-catégories de {{ $category->name }}"><i class="far fa-chevron-down" aria-hidden="true"></i></button>
                                        @endif
                                    </div>
                                    @if ($category->subCategories->isNotEmpty())
                                        <div id="collapse_one{{ $category->id }}" class="collapse {{ request('category') == $category->id || $category->subCategories->contains('name', request('subcategory')) ? 'show' : '' }}" data-parent="#sb_category_accordion">
                                            <ul>
                                                @foreach ($category->subCategories as $subCategory)
                                                    <li><a href="{{ route('products', ['subcategory' => $subCategory->name]) }}" @if(request('subcategory') === $subCategory->name) aria-current="page" @endif>{{ $subCategory->name }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <form id="filterForm" action="#" method="GET" class="store-filter-group">
                        <h2>Prix</h2>
                        <div id="slider-range" class="slider-range"></div>
                        <label class="sr-only" for="amount">Fourchette de prix</label>
                        <input type="text" id="amount" readonly>
                        <input type="hidden" id="min_price" name="min_price" value="{{ request('min_price', 0) }}">
                        <input type="hidden" id="max_price" name="max_price" value="{{ request('max_price', 10000) }}">
                        <button type="button" onclick="applyPriceFilter()" class="store-button store-button-outline">Appliquer le prix</button>
                    </form>
                    @if ($brands->isNotEmpty())
                        <div class="store-filter-group">
                            <h2>Marques</h2>
                            <div class="store-filter-brands">
                                @foreach ($brands as $brand)
                                    <label for="brand_{{ $brand->id }}">
                                        <input id="brand_{{ $brand->id }}" type="checkbox" class="brand_checkbox" value="{{ $brand->id }}" @checked(request('brand') == $brand->id)>
                                        {{ $brand->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </details>
        </aside>

        <section class="store-results" aria-label="Produits">
            <div class="store-results-tools">
                <form class="store-search store-search-inline" action="{{ route('products') }}" method="GET" role="search" aria-label="Rechercher dans le catalogue">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <label class="sr-only" for="catalog-search">Rechercher dans le catalogue</label>
                    <input type="search" id="catalog-search" name="name" placeholder="{{ $activeCategory ? 'Rechercher dans ce rayon…' : 'Rechercher dans le catalogue…' }}" value="{{ request('name') }}">
                    <button type="submit" aria-label="Rechercher"><i class="far fa-search" aria-hidden="true"></i></button>
                </form>
                <label class="store-per-page" for="perPageSelect">
                    <span>Par page</span>
                    <select id="perPageSelect">
                        @foreach (array_unique([20, 40, 60, $products->perPage()]) as $size)
                            <option value="{{ $size }}" @selected($products->perPage() === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            @if ($hasFilters)
                <div class="store-filter-active">
                    @foreach ([$activeCategory?->name, request('subcategory'), request('name'), $activeBrand?->name] as $filter)
                        @if ($filter)<span>{{ $filter }}</span>@endif
                    @endforeach
                    @if (request()->hasAny(['min_price', 'max_price']))
                        <span>{{ request('min_price', 0) }}–{{ request('max_price', 10000) }} DH</span>
                    @endif
                    <a href="{{ route('products') }}" class="store-text-link">Effacer les filtres</a>
                </div>
            @endif

            @if ($products->isNotEmpty())
                <div class="store-product-grid store-product-grid-catalog" id="grid_layout">
                    @foreach ($products as $product)
                        @include('user.layouts.product-card', ['itemProduct' => $product, 'canAdd' => true])
                    @endforeach
                </div>
                {{ $products->appends(request()->except('page'))->links('user.layouts.pagination') }}
            @else
                <div class="store-empty">
                    <i class="far fa-search" aria-hidden="true"></i>
                    <h2>Aucun produit trouvé</h2>
                    <p>Essayez un autre terme ou retirez un filtre.</p>
                    <a href="{{ route('products') }}" class="store-button">Voir tous les produits</a>
                </div>
            @endif
        </section>
    </div>
</main>
@endsection

@section('script')
<script>
    document.querySelectorAll('.brand_checkbox').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                var brandId = this.value;

                let url = new URL(window.location.href);
                url.searchParams.set('brand', brandId);
                window.location.href = url.toString();
            }
        });
    });
</script>

<script>
    document.getElementById('perPageSelect').addEventListener('change', function() {
        var perPage = this.value;
        var currentUrl = window.location.href;
        var url = new URL(currentUrl);

        url.searchParams.set('per_page', perPage);

        window.location.href = url.toString();
    });
</script>
<script>
    function applyFilter(type, value) {
        let url = new URL(window.location.href);

        url.search = '';

        url.searchParams.set(type, encodeURIComponent(value));

        window.location.href = url.toString();
    }
</script>


<script>
    $(function() {
        var minPrice = 0;
        var maxPrice = 10000;

        $("#slider-range").slider({
            range: true,
            min: minPrice,
            max: maxPrice,
            values: [Number($("#min_price").val()), Number($("#max_price").val())],
            create: function() {
                $(this).find(".ui-slider-handle").attr("aria-label", index => index === 0 ? "Prix minimum" : "Prix maximum");
            },
            slide: function(event, ui) {
                $("#amount").val(ui.values[0] + " DHS - " + ui.values[1] + " DHS");
                $("#min_price").val(ui.values[0]);
                $("#max_price").val(ui.values[1]);
            }
        });

        $("#amount").val($("#slider-range").slider("values", 0) + " DHS - " + $("#slider-range").slider(
            "values", 1) + " DHS");
        $("#min_price").val($("#slider-range").slider("values", 0));
        $("#max_price").val($("#slider-range").slider("values", 1));
    });

    function applyPriceFilter() {
        var minPrice = $("#min_price").val();
        var maxPrice = $("#max_price").val();

        if (minPrice !== '' && maxPrice !== '') {
            let url = new URL(window.location.href);

            url.searchParams.set('min_price', minPrice);
            url.searchParams.set('max_price', maxPrice);

            window.location.href = url.toString();
        } else {
            alert('Veuillez selectioner un prix valide.');
        }
    }
</script>
@endsection
