@extends('base')

@section('seo_title', 'Confirmation de commande | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @php
        $orderQuery = auth()->check()
            ? \App\Models\Order::where('user_id', auth()->id())
            : \App\Models\Order::where('session_id', session()->getId());
        $orderExists = (clone $orderQuery)->exists();
        $order = $orderQuery->whereDate('created_at', \Carbon\Carbon::today())->first();
    @endphp
    @include('user.cart.steps')
    <div class="store-panel store-completed">
        @if ($order && $order->items->isNotEmpty())
            <span class="store-completed-icon"><i class="far fa-check" aria-hidden="true"></i></span>
            <h1>Commande reçue</h1>
            <p>Merci pour votre commande <strong>#{{ $order->id }}</strong>.</p>
            @auth
                <a href="{{ route('my-orders') }}" class="store-button">Voir mes commandes</a>
            @endauth
        @else
            <h1>Aucune commande à afficher</h1>
        @endif
        <a href="{{ route('products') }}" class="store-button store-button-outline">Retour au catalogue</a>
    </div>
</main>
@endsection
