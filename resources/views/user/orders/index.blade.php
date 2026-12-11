@extends('base')

@section('seo_title', 'Mes commandes | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Mes commandes'])
    <header class="store-page-heading mdt-account-heading">
        <div><h1>Mes commandes</h1><p>{{ $orders->count() }} {{ $orders->count() === 1 ? 'commande' : 'commandes' }}</p></div>
        <a class="store-button store-button-outline" href="{{ route('support.index') }}"><i class="far fa-headset" aria-hidden="true"></i> Assistance</a>
    </header>
    <div class="store-orders">
        @forelse ($orders as $order)
            <details class="store-panel store-order" id="commande-{{ $order->id }}" data-customer-order-id="{{ $order->id }}">
                <summary>
                    <span><strong>Commande #{{ $order->id }}</strong><small>{{ $order->created_at?->format('d/m/Y') }}</small></span>
                    <span class="store-order-state" data-order-label data-stage="{{ $order->deliveryStage() }}">{{ $order->deliveryLabel() }}</span>
                    <strong>{{ number_format($order->total_price, 2, ',', ' ') }} DH</strong>
                    <i class="far fa-chevron-down" aria-hidden="true"></i>
                </summary>
                @include('user.orders.progress')
                <dl class="store-order-meta">
                    <div><dt>Paiement</dt><dd>{{ $order->paymentLabel() }} · {{ $order->payment_status }}</dd></div>
                    <div><dt>Remise</dt><dd>{{ $order->shipping_method === 'local' ? 'Retrait en boutique' : 'Livraison' }}</dd></div>
                    <div><dt>Articles</dt><dd>{{ count($order->invoice_items ?? $order->items) }}</dd></div>
                </dl>
                <ul class="store-drawer-items">
                    @foreach ($order->items as $item)
                        <li>
                            @if ($item->product)
                                @include('user.layouts.product-image', ['itemProduct' => $item->product])
                                <a href="{{ route('product', ['id' => $item->product_id]) }}">{{ $item->product->name }}</a>
                            @else
                                <span></span><span>Produit #{{ $item->product_id }}</span>
                            @endif
                            <strong>{{ $item->quantity }} × {{ $item->price }} DH</strong>
                        </li>
                    @endforeach
                </ul>
                <div class="mdt-order-actions">
                    <a class="store-button store-button-outline" href="{{ route('orders.invoice', $order->id) }}"><i class="far fa-file-pdf" aria-hidden="true"></i> Télécharger la facture</a>
                    <a class="store-button store-button-accent" href="{{ config('storefront.review_url') }}" target="_blank" rel="noopener noreferrer"
                        data-order-review @unless($order->deliveryStage() === 'delivered') hidden @endunless>
                        <i class="far fa-star" aria-hidden="true"></i> Donner mon avis sur Google
                    </a>
                </div>
            </details>
        @empty
            <div class="store-empty"><i class="far fa-receipt" aria-hidden="true"></i><h2>Vous n’avez pas encore de commande</h2><a href="{{ route('products') }}" class="store-button">Parcourir le catalogue</a></div>
        @endforelse
    </div>
</main>
@endsection
