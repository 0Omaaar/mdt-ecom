@extends('admin.base')

@section('title', 'Page d’accueil')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/mdt-home-offers.css') }}">
@endsection

@section('content')
    @include('admin.workspace-heading', ['title' => 'Page d’accueil', 'description' => 'Aperçu du contenu publié et accès aux réglages.'])

    <div class="admin-homepage-layout">
        @include('admin.manage_content.slideshow-preview')

        <div class="admin-homepage-offers">
            @foreach (\App\Models\HomepageOffer::SUBJECTS as $slot => $subject)
                @include('admin.manage_content.offer-preview', ['offer' => $offers->get($subject)])
            @endforeach
        </div>

        <section class="admin-homepage-section admin-homepage-deals" aria-labelledby="homepage-deals">
            <header class="admin-homepage-heading">
                <div>
                    <h2 id="homepage-deals">Offres du jour</h2>
                    <span @class(['admin-status', 'admin-status-positive' => $dealCount, 'admin-status-neutral' => !$dealCount])>
                        {{ $dealCount ? $dealCount . ($dealCount === 1 ? ' produit affiché' : ' produits affichés') : 'Aucun produit affiché' }}
                    </span>
                </div>
                <a class="btn btn-outline-primary" href="{{ route('admin.content.dayDeals') }}">Gérer les offres</a>
            </header>
            @if ($dayDeals->isNotEmpty())
                <ul class="admin-homepage-deal-list">
                    @foreach ($dayDeals as $deal)
                        <li>
                            <a href="{{ route('admin.products.show', $deal) }}">
                                <img src="{{ \App\Support\CatalogImages::thumbnail($deal) }}" width="48" height="48" alt="" loading="lazy">
                                <span><strong>{{ $deal->name }}</strong><small>{{ number_format((float) \App\Support\StorefrontPricing::unitPrice($deal), 2, ',', ' ') }} DH</small></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                @if ($dealCount > $dayDeals->count())
                    <p class="admin-empty">{{ $dayDeals->count() }} produits sur {{ $dealCount }} dans cet aperçu.</p>
                @endif
            @else
                <p class="admin-empty">Sélectionnez des produits dans les offres du jour pour les afficher sur la boutique.</p>
            @endif
        </section>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/admin/js/mdt-homepage-preview.js') }}" defer></script>
@endsection
