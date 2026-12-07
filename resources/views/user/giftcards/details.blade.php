@extends('base')

@section('seo_title', 'Détails de la carte cadeau | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Détails', 'breadcrumbLinks' => ['Cartes cadeaux' => route('giftcards.brands')]])
    <header class="store-page-heading"><h1>Détails de la carte cadeau</h1></header>
    @if (!empty($details))
        <dl class="store-panel store-gift-detail">
            <div><dt>Numéro de carte</dt><dd>{{ $details['cardNumber'] }}</dd></div>
            <div><dt>Code PIN</dt><dd>{{ $details['pin'] }}</dd></div>
            <div><dt>Montant</dt><dd>{{ $details['value'] }} {{ $details['currency'] }}</dd></div>
            <div><dt>Statut</dt><dd>{{ $details['status'] }}</dd></div>
        </dl>
    @else
        <div class="store-empty"><p>Les détails de cette carte sont indisponibles.</p><a href="{{ route('giftcards.brands') }}" class="store-button">Voir les cartes cadeaux</a></div>
    @endif
</main>
@endsection
