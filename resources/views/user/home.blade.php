@extends('base')

@section('seo_title', 'Mobidigitech | N°1 Marketplace eCommerce au Maroc - PC, Téléphones, Accessoires')
@section('seo_description', 'Mobidigitech - Votre marketplace N°1 au Maroc. Découvrez des milliers de produits: PC portables, téléphones, accessoires informatique. Livraison rapide et prix compétitifs.')
@section('seo_keywords', 'Mobidigitech, eCommerce Maroc, marketplace Maroc, PC portable Maroc, téléphone Maroc, accessoires informatique Maroc, boutique en ligne')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/mdt-home-offers.css') }}">
@endsection

@section('seo_schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Mobidigitech",
    "url": "https://mobidigitech.ma",
    "logo": "{{ asset('assets/user/images/logo/logo.png') }}",
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+212-080-857-6413",
        "contactType": "customer service",
        "availableLanguage": ["French", "Arabic"]
    },
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Rue Alkitres 643/84 Magasin N 2 Guich Loudaya",
        "addressLocality": "Rabat",
        "addressCountry": "MA"
    },
    "sameAs": []
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebSite",
    "name": "Mobidigitech",
    "url": "https://mobidigitech.ma",
    "potentialAction": {
        "@type": "SearchAction",
        "target": "https://mobidigitech.ma/products?name={search_term_string}",
        "query-input": "required name=search_term_string"
    }
}
</script>
@endsection


@section('content')
<main class="store-home">
    <div class="store-width">
        <div class="store-hero-layout">
            @if ($categories->isNotEmpty())
                <aside class="store-home-categories" aria-labelledby="store-categories">
                    <div class="store-aisle-heading">
                        <h2 id="store-categories"><i class="far fa-th-large" aria-hidden="true"></i> Nos rayons</h2>
                    </div>
                    <div class="store-category-grid">
                        @foreach ($categories as $category)
                            <article class="store-category">
                                <a class="store-category-link category-link" data-id="{{ $category->id }}" href="{{ route('products', ['category' => $category->id]) }}">
                                    @include('user.layouts.category-image')
                                    <span>{{ $category->name }}</span>
                                    @if ($category->subCategories->isEmpty())
                                        <i class="far fa-arrow-right store-category-arrow" aria-hidden="true"></i>
                                    @endif
                                </a>
                                @if ($category->subCategories->isNotEmpty())
                                        <details name="store-aisles">
                                            <summary aria-label="Sous-catégories de {{ $category->name }}"><i class="far fa-chevron-down" aria-hidden="true"></i></summary>
                                            <ul class="store-subcategories">
                                                @foreach ($category->subCategories as $subcategory)
                                                    <li><a class="subcategory-link" data-id="{{ $subcategory->name }}" href="{{ route('products', ['subcategory' => $subcategory->name]) }}">{{ $subcategory->name }}</a></li>
                                                @endforeach
                                            </ul>
                                    </details>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </aside>
            @endif
            <section class="store-home-hero" aria-label="À la une">
                <h1 class="sr-only">Mobidigitech, boutique informatique au Maroc</h1>
                <div class="store-hero-slider">
                    @foreach ([
                        [$slider1, 'img_01.png', 'Informatique et équipements', 'PC portables, ordinateurs de bureau et accessoires. En boutique à Témara et en livraison au Maroc.'],
                        [$slider2, 'img_02.png', 'Équipez votre bureau', 'Composez un espace de travail qui vous ressemble.'],
                        [$slider3, 'img_03.png', 'Matériel et accessoires gaming', 'Retrouvez notre sélection de matériel gaming.'],
                    ] as [$slide, $image, $title, $description])
                        <div>
                            <article class="store-hero-slide">
                                <div class="store-hero-copy">
                                    <h2>{{ $slide->optional_content_1 ?? $title }}</h2>
                                    <p>{{ $slide->optional_content_2 ?? $description }}</p>
                                    <a class="store-button store-button-accent" href="{{ !empty($slide->content) ? route('product', $slide->content) : route('products') }}">
                                        {{ $slide->optional_content_3 ?? 'Explorer le catalogue' }} <i class="far fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div class="store-hero-art">
                                    <img src="{{ asset('assets/user/images/slider/electronic/' . $image) }}" alt="" loading="{{ $loop->first ? 'eager' : 'lazy' }}" data-store-image>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
                <div class="store-hero-controls" role="group" aria-label="Commandes du carrousel" hidden>
                    <div data-hero-dots></div>
                    <button type="button" class="store-hero-toggle" aria-label="Mettre en pause le défilement" data-hero-toggle hidden>
                        <i class="far fa-pause" aria-hidden="true"></i>
                    </button>
                    <div class="store-hero-arrows" data-hero-arrows></div>
                </div>
            </section>
        </div>

        <section class="store-section store-deals" id="deals_section" aria-labelledby="store-deals-title">
            <div class="store-section-heading store-deals-heading">
                <h2 id="store-deals-title">Offres du jour</h2>
                @if ($dayDeals->isNotEmpty())
                    @include('user.layouts.deal-countdown')
                @endif
            </div>
            @if ($dayDeals->isNotEmpty())
                <div class="store-product-grid">
                    @foreach ($dayDeals as $product)
                        @include('user.layouts.product-card', ['itemProduct' => $product, 'canAdd' => true])
                    @endforeach
                </div>
            @else
                <p class="store-muted">Les prochaines offres s’afficheront ici.</p>
            @endif
        </section>

        <section class="store-section" id="selection_section" aria-labelledby="store-selection-title">
            <div class="store-section-heading store-heading-wrap">
                <h2 id="store-selection-title">À découvrir</h2>
                <div class="store-tabs nav" role="tablist" aria-label="Sélections de produits">
                    @foreach (['featured_tab' => 'Notre sélection', 'onsale_tab' => 'Meilleures ventes', 'toprated_tab' => 'Nouveautés'] as $tab => $label)
                        <a id="{{ $tab }}-link" class="nav-link {{ $loop->first ? 'active' : '' }}" data-toggle="tab" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" href="#{{ $tab }}" aria-controls="{{ $tab }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div class="tab-content">
                @foreach (['featured_tab' => $selectionProducts, 'onsale_tab' => $topVentesProducts, 'toprated_tab' => $nouveauteProducts] as $tab => $items)
                    <div id="{{ $tab }}" class="tab-pane {{ $loop->first ? 'active' : '' }}" role="tabpanel" aria-labelledby="{{ $tab }}-link">
                        @if ($items->isNotEmpty())
                            <div class="store-product-grid">
                                @foreach ($items->take(8) as $product)
                                    @include('user.layouts.product-card', ['itemProduct' => $product, 'canAdd' => true])
                                @endforeach
                            </div>
                        @else
                            <div class="store-empty"><p>Des produits seront bientôt disponibles dans cette sélection.</p><a class="store-text-link" href="{{ route('products') }}">Voir le catalogue</a></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        @if ($homepageOffers->isNotEmpty())
            <section class="store-section featured-offers" id="offres-vedettes" aria-label="Offres vedettes">
                @foreach ($homepageOffers as $slot => $offer)
                    @include('user.layouts.featured-offer', [
                        'banner' => $offer->bannerData(\App\Support\StorefrontPricing::discount($offer->product) ?: null),
                        'offerUrl' => route('product', $offer->product),
                    ])
                @endforeach
            </section>
        @endif

        @if ($bestCategories->isNotEmpty())
            <section class="store-section" aria-labelledby="store-popular-title">
                <div class="store-section-heading store-heading-wrap">
                    <h2 id="store-popular-title">Rayons populaires</h2>
                    <div class="store-tabs nav" role="tablist" aria-label="Rayons populaires">
                        @foreach ($bestCategories as $category)
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="rayon-{{ $category->id }}-link" data-toggle="tab" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" href="#rayon-{{ $category->id }}" aria-controls="rayon-{{ $category->id }}">{{ $category->name }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="tab-content">
                    @foreach ($bestCategories as $category)
                        <div id="rayon-{{ $category->id }}" class="tab-pane {{ $loop->first ? 'active' : '' }}" role="tabpanel" aria-labelledby="rayon-{{ $category->id }}-link">
                            <div class="store-product-grid">
                                @forelse ($category->products->take(4) as $product)
                                    @include('user.layouts.product-card', ['itemProduct' => $product, 'canAdd' => true])
                                @empty
                                    <p class="store-muted">Aucun produit dans ce rayon pour le moment.</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($latestProducts->isNotEmpty())
            <section class="store-section" aria-labelledby="store-latest-title">
                <div class="store-section-heading">
                    <h2 id="store-latest-title">Derniers arrivages</h2>
                    <a class="store-text-link" href="{{ route('products') }}">Voir le catalogue <i class="far fa-arrow-right" aria-hidden="true"></i></a>
                </div>
                <div class="store-product-grid">
                    @foreach ($latestProducts->take(4) as $product)
                        @include('user.layouts.product-card', ['itemProduct' => $product])
                    @endforeach
                </div>
            </section>
        @endif

        <section class="store-section store-newsletter" aria-labelledby="store-newsletter-title">
            <div>
                <h2 id="store-newsletter-title">Les nouvelles de la boutique</h2>
                <p>Recevez nos offres et les derniers arrivages par e-mail.</p>
            </div>
            <form action="{{ route('newsletter.store') }}" method="POST">
                @csrf
                <label class="sr-only" for="newsletter-email">Votre adresse e-mail</label>
                <input id="newsletter-email" type="email" name="email" placeholder="Votre adresse e-mail">
                <button type="submit" class="store-button">S’inscrire <i class="far fa-arrow-right" aria-hidden="true"></i></button>
            </form>
            @error('email')
                <p class="store-field-error" role="alert">{{ $message }}</p>
            @enderror
        </section>
    </div>
</main>
@endsection

@section('script')
<script>
    document.querySelectorAll('.category-link').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            var categoryId = this.getAttribute('data-id');

            let url = new URL(@json(route('products')));
            url.searchParams.set('category', categoryId);

            window.location.href = url.toString();
        });
    });
</script>
<script>
    document.querySelectorAll('.subcategory-link').forEach(function(link) {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            var subcategoryId = this.getAttribute('data-id');

            let url = new URL(@json(route('products')));
            url.searchParams.set('subcategory', encodeURIComponent(subcategoryId));

            window.location.href = url.toString();
        });
    });
</script>

@endsection
