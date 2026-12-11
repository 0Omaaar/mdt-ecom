@extends('base')

@section('seo_title', 'Votre panier | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @php
        $orderExists = \App\Models\Order::where('session_id', session()->getId())->exists();
    @endphp
    @include('user.cart.steps')
    <header class="store-page-heading">
        <h1>Votre panier</h1>
        <a href="{{ route('products') }}" class="store-text-link"><i class="far fa-arrow-left" aria-hidden="true"></i> Continuer mes achats</a>
    </header>
    @if ($cart && $cart->items->isNotEmpty())
        <div class="store-checkout-layout">
            <section class="store-panel store-cart-panel" aria-label="Articles du panier">
                <ul class="store-cart-items">
                    @foreach ($cart->items as $item)
                        <li class="store-cart-line">
                            <a class="store-cart-image" href="{{ route('product', $item->product_id) }}" tabindex="-1" aria-hidden="true">@include('user.layouts.product-image', ['itemProduct' => $item->product])</a>
                            <div class="store-cart-product">
                                <a href="{{ route('product', $item->product_id) }}">{{ $item->product->name }}</a>
                                <small>{{ $item->price }} DH / unité</small>
                            </div>
                            <div class="store-quantity">
                                <a href="{{ route('cart.decreaseQuantity', ['id' => $item->id]) }}" class="store-icon" aria-label="Diminuer la quantité de {{ $item->product->name }}"><i class="far fa-minus" aria-hidden="true"></i></a>
                                <span aria-label="Quantité">{{ $item->quantity }}</span>
                                <a href="{{ route('cart.addQuantity', ['id' => $item->id]) }}" class="store-icon" aria-label="Augmenter la quantité de {{ $item->product->name }}"><i class="far fa-plus" aria-hidden="true"></i></a>
                            </div>
                            <strong class="store-line-total">{{ number_format($item->quantity * $item->price, 2, '.', '') }} DH</strong>
                            <form action="{{ route('removeItemFromCart', ['id' => $item->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="store-icon" aria-label="Retirer {{ $item->product->name }}"><i class="far fa-trash-alt" aria-hidden="true"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
            <aside class="store-panel store-summary">
                <h2>Récapitulatif</h2>
                <div class="store-summary-row"><span>Sous-total</span><strong>{{ $cart->total_price }} DH</strong></div>
                <p class="store-muted">Le mode de livraison se choisit à l’étape suivante.</p>
                <a href="{{ route('checkout.page') }}" class="store-button">Passer à la caisse <i class="far fa-arrow-right" aria-hidden="true"></i></a>
            </aside>
        </div>
    @else
        <div class="store-empty"><i class="far fa-shopping-bag" aria-hidden="true"></i><h2>Votre panier est vide</h2><a href="{{ route('products') }}" class="store-button">Parcourir le catalogue</a></div>
    @endif
</main>
@endsection
