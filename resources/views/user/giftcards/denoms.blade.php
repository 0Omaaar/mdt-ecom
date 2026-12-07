@extends('base')

@section('seo_title', 'Montants des cartes cadeaux | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Montants', 'breadcrumbLinks' => ['Cartes cadeaux' => route('giftcards.brands')]])
    <header class="store-page-heading"><h1>Choisissez un montant</h1></header>
    <div class="store-gift-grid">
        @forelse ($denoms ?? [] as $denom)
            <article class="store-panel store-gift">
                <span><i class="far fa-gift" aria-hidden="true"></i></span>
                <h2>{{ $denom['value'] }} {{ $denom['currency'] }}</h2>
                <form action="{{ route('giftcards.reserve') }}" method="POST">
                    @csrf
                    <input type="hidden" name="denomId" value="{{ $denom['id'] }}">
                    <input type="hidden" name="brandId" value="{{ $denom['brandId'] }}">
                    <input type="hidden" name="userId" value="{{ auth()->id() }}">
                    <button type="submit" class="store-button">Réserver cette carte</button>
                </form>
            </article>
        @empty
            <div class="store-empty"><p>Aucun montant disponible pour cette marque.</p></div>
        @endforelse
    </div>
</main>
@endsection
