@extends('base')

@section('seo_title', 'Mes commandes | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Mes commandes'])
    <header class="store-page-heading"><h1>Mes commandes</h1><p>{{ $orders->count() }} {{ $orders->count() === 1 ? 'commande' : 'commandes' }}</p></header>
    <div class="store-orders">
        @forelse ($orders as $order)
            <details class="store-panel store-order">
                <summary>
                    <span><strong>Commande #{{ $order->id }}</strong><small>{{ $order->created_at?->format('d/m/Y') }}</small></span>
                    <span class="store-order-state">{{ $order->status }}</span>
                    <strong>{{ $order->total_price }} DH</strong>
                    <i class="far fa-chevron-down" aria-hidden="true"></i>
                </summary>
                <dl class="store-order-meta">
                    <div><dt>Paiement</dt><dd>{{ $order->payment_status }}</dd></div>
                    <div><dt>Livraison</dt><dd>{{ $order->shipping_method }}</dd></div>
                    <div><dt>Articles</dt><dd>{{ $order->items->count() }}</dd></div>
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
            </details>
        @empty
            <div class="store-empty"><i class="far fa-receipt" aria-hidden="true"></i><h2>Vous n’avez pas encore de commande</h2><a href="{{ route('products') }}" class="store-button">Parcourir le catalogue</a></div>
        @endforelse
    </div>
</main>
@endsection
