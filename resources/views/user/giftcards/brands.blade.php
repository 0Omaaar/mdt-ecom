@extends('base')

@section('seo_title', 'Cartes cadeaux | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Cartes cadeaux'])
    <header class="store-page-heading"><h1>Cartes cadeaux</h1><p>Choisissez une marque pour voir les montants proposés.</p></header>
    <div class="store-gift-grid">
        @forelse ($brands ?? [] as $brand)
            <article class="store-panel store-gift">
                <span><i class="far fa-gift" aria-hidden="true"></i></span>
                <h2>{{ $brand['name'] }}</h2>
                <a href="{{ route('giftcards.denoms', $brand['id']) }}" class="store-button store-button-outline">Voir les montants <i class="far fa-arrow-right" aria-hidden="true"></i></a>
            </article>
        @empty
            <div class="store-empty"><p>Aucune carte cadeau disponible pour le moment.</p></div>
        @endforelse
    </div>
</main>
@endsection
