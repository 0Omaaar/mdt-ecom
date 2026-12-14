@php
    $product = $offer?->product;
    $status = $product ? 'Visible' : ($offer?->content ? 'Produit indisponible' : 'Non configurée');
@endphp

<section class="admin-homepage-section admin-homepage-offer" aria-labelledby="homepage-offer-{{ $slot }}">
    <header class="admin-homepage-heading">
        <div>
            <h2 id="homepage-offer-{{ $slot }}">Offre vedette {{ $slot }}</h2>
            <span class="admin-status {{ $product ? 'admin-status-positive' : 'admin-status-neutral' }}">{{ $status }}</span>
        </div>
        <a class="btn btn-outline-primary" href="{{ route('admin.content.offer' . $slot) }}" aria-label="Modifier l’offre vedette {{ $slot }}">Modifier</a>
    </header>
    @if ($product)
        @include('user.layouts.featured-offer', ['banner' => $offer->bannerData(\App\Support\StorefrontPricing::discount($product) ?: null)])
    @else
        <p class="admin-empty">{{ $offer?->content ? 'Choisissez un produit disponible pour afficher cette offre.' : 'Associez un produit pour afficher cette offre sur la boutique.' }}</p>
    @endif
</section>
