@extends('base')

@section('seo_title', $product->name . ' au meilleur prix au Maroc | Mobidigitech')
@section('seo_description', Str::limit(strip_tags($product->description ?? $product->name . ' en vente au Maroc. Achetez en ligne avec livraison rapide à domicile à Témara, Rabat, Casablanca et partout au Maroc.'), 160))
@section('seo_keywords', $product->name . ', ' . ($product->category->name ?? 'produit') . ', Mobidigitech Témara, Mobidigitech Rabat, boutique informatique Témara, livraison Témara, Maroc')
@section('og_type', 'product')
@php
    $productImage = \App\Support\CatalogImages::thumbnail($product);
    $offerDiscount = \App\Support\StorefrontPricing::discount($product);
    $storefrontPrice = \App\Support\StorefrontPricing::unitPrice($product);
    $referencePrice = $offerDiscount ? number_format($product->price, 2, '.', '') : $product->old_price;
@endphp
@section('og_image', $productImage)

@section('seo_schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org/",
    "@type": "Product",
    "name": "{{ $product->name }}",
    "image": "{{ $productImage }}",
    "description": "{{ Str::limit(strip_tags($product->description ?? $product->name), 200) }}",
    "brand": {
        "@type": "Brand",
        "name": "{{ $product->brand->name ?? 'Mobidigitech' }}"
    },
    "offers": {
        "@type": "Offer",
        "priceCurrency": "MAD",
        "price": "{{ $storefrontPrice }}",
        "availability": "{{ $product->stock_status === 'instock' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}",
        "seller": {
            "@type": "Organization",
            "name": "Mobidigitech"
        }
    }
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Accueil", "item": "{{ route('home') }}"},
        {"@type": "ListItem", "position": 2, "name": "Produits", "item": "{{ route('products') }}"},
        {"@type": "ListItem", "position": 3, "name": "{{ $product->name }}", "item": "{{ url()->current() }}"}
    ]
}
</script>
@endsection

@section('content')
<main class="store-width store-page">
    @php
        $galleryImages = \App\Support\CatalogImages::gallery($product) ?: [$productImage];
        $inStock = $product->stock_status === 'instock';
    @endphp
    @include('user.layouts.under-header', ['currentPage' => $product->name, 'breadcrumbLinks' => ['Catalogue' => route('products')]])

    <article class="store-detail">
        <section class="store-gallery" aria-label="Photos du produit">
            <div class="tab-content store-gallery-stage">
                @foreach ($galleryImages as $image)
                    <div id="di_tab_{{ $loop->index }}" class="tab-pane {{ $loop->first ? 'active' : '' }}" role="tabpanel" @if(count($galleryImages) > 1) aria-labelledby="gallery-link-{{ $loop->index }}" @endif>
                        <img src="{{ $image }}" alt="{{ $product->name }} – vue {{ $loop->iteration }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" data-store-image>
                    </div>
                @endforeach
            </div>
            @if (count($galleryImages) > 1)
                <div class="store-thumbnails nav" role="tablist" aria-label="Vues du produit">
                    @foreach ($galleryImages as $image)
                        <a class="{{ $loop->first ? 'active' : '' }}" id="gallery-link-{{ $loop->index }}" role="tab" aria-label="Afficher la vue {{ $loop->iteration }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" aria-controls="di_tab_{{ $loop->index }}" data-toggle="tab" href="#di_tab_{{ $loop->index }}">
                            <img src="{{ $image }}" alt="" loading="lazy" data-store-image>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
        <section class="store-detail-copy store-panel" aria-labelledby="product-title">
            <div class="store-detail-meta">
                <span class="store-product-category">{{ $product->subcategory?->name ?? $product->category?->name }}</span>
                <span class="store-stock {{ $inStock ? 'is-available' : 'is-unavailable' }}">{{ $inStock ? 'En stock' : 'Rupture de stock' }}</span>
            </div>
            <h1 id="product-title">{{ $product->name }}</h1>
            <div class="store-rich-text">{!! html_entity_decode($product->brief_description ?? '') !!}</div>
            <div class="store-price store-detail-price">
                <strong>{{ $storefrontPrice }} <small>DH</small></strong>
                @if ($referencePrice !== null && ($offerDiscount || $referencePrice > $storefrontPrice))
                    <del><span class="sr-only">Prix précédent </span>{{ $referencePrice }} DH</del>
                @endif
                @if ($offerDiscount)
                    <span class="store-price-discount"><span class="sr-only">Remise de </span>−{{ $offerDiscount }} %</span>
                @endif
            </div>
            <form class="store-buy" action="{{ route('addToCart', ['id' => $product->id]) }}" id="cartForm" method="POST">
                @csrf
                <label class="sr-only" for="product-quantity">Quantité</label>
                <div class="store-quantity" data-store-quantity>
                    <button type="button" class="store-icon" data-quantity-step="-1" aria-label="Diminuer la quantité"><i class="far fa-minus" aria-hidden="true"></i></button>
                    <input id="product-quantity" type="number" name="quantity" min="1" value="1">
                    <button type="button" class="store-icon" data-quantity-step="1" aria-label="Augmenter la quantité"><i class="far fa-plus" aria-hidden="true"></i></button>
                </div>
                <button type="submit" class="store-button"><i class="far fa-shopping-bag" aria-hidden="true"></i> Ajouter au panier</button>
            </form>
            <div class="store-delivery"><i class="far fa-truck" aria-hidden="true"></i><span>Livraison à Témara, Rabat et partout au Maroc</span></div>
        </section>
    </article>

    <section class="store-section store-product-information store-panel" aria-label="Informations produit">
        <div class="store-tabs nav" role="tablist" aria-label="Description et avis">
            <a class="nav-link active" id="description-link" data-toggle="tab" href="#description_tab" role="tab" aria-controls="description_tab" aria-selected="true">Description</a>
            <a class="nav-link" id="reviews-link" data-toggle="tab" href="#reviews_tab" role="tab" aria-controls="reviews_tab" aria-selected="false">Laisser un avis</a>
        </div>
        <div class="tab-content">
            <div id="description_tab" class="tab-pane active store-rich-text" role="tabpanel" aria-labelledby="description-link">
                @if ($product->description)
                    {!! html_entity_decode($product->description) !!}
                @else
                    <p>Vous avez une question sur ce produit ? <a href="{{ route('contact') }}">Contactez-nous.</a></p>
                @endif
                <aside class="store-delivery-note" aria-labelledby="product-delivery-title">
                    <span class="store-delivery-note-icon"><i class="far fa-truck" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="product-delivery-title">Livraison express à Témara, Rabat et partout au Maroc</h2>
                        <p>Commandez votre <strong>{{ $product->name }}</strong> chez Mobidigitech et profitez d’une livraison à domicile à <strong>Témara, Rabat, Harhoura, Salé</strong> et partout au Maroc. Notre service client est à votre écoute. Le paiement à la livraison est possible.</p>
                    </div>
                </aside>
            </div>
            <div id="reviews_tab" class="tab-pane" role="tabpanel" aria-labelledby="reviews-link">
                @include('user.layouts.feedback-form', ['feedbackRoute' => route('review.store', ['id' => $product->id]), 'showRecaptcha' => false])
            </div>
        </div>
    </section>

    @if ($randomProducts->isNotEmpty())
        <section class="store-section" aria-labelledby="related-products">
            <div class="store-section-heading">
                <h2 id="related-products">À découvrir aussi</h2>
                <a href="{{ route('products') }}" class="store-text-link">Voir le catalogue <i class="far fa-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="store-product-grid">
                @foreach ($randomProducts as $relatedProduct)
                    @include('user.layouts.product-card', ['itemProduct' => $relatedProduct])
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
