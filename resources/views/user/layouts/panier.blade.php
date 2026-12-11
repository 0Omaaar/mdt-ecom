<dialog id="store-cart" class="store-drawer" aria-labelledby="store-cart-title">
    <div class="store-drawer-content">
        <div class="store-drawer-heading">
            <h2 id="store-cart-title">Votre panier</h2>
            <button class="store-icon" type="button" data-store-close aria-label="Fermer le panier"><i class="far fa-times" aria-hidden="true"></i></button>
        </div>

        <p class="store-cart-feedback" role="status" data-cart-feedback></p>
        <div data-cart-body>
            @php($cart?->applyStorefrontPrices())
            @if ($cart && $cart->items->isNotEmpty())
                <ul class="store-drawer-items">
                    @foreach ($cart->items as $item)
                        <li>
                            @include('user.layouts.product-image', ['itemProduct' => $item->product])
                            <div>
                                <a href="{{ route('product', $item->product->id) }}">{{ $item->product->name }}</a>
                                <small>{{ $item->quantity }} × {{ $item->price }} DH</small>
                            </div>
                            <form action="{{ route('removeItemFromCart', ['id' => $item->id]) }}" method="POST" data-cart-remove>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="store-icon" aria-label="Retirer {{ $item->product->name }}"><i class="far fa-trash-alt" aria-hidden="true"></i></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
                <div class="store-drawer-total"><span>Total</span><strong>{{ $cart->total_price }} DH</strong></div>
                <div class="store-drawer-actions">
                    <a class="store-button" href="{{ route('checkout.page') }}">Passer à la caisse</a>
                    <a class="store-button store-button-outline" href="{{ route('cart.index') }}">Voir le panier</a>
                </div>
            @else
                <div class="store-empty">
                    <i class="far fa-shopping-bag" aria-hidden="true"></i>
                    <p>Votre panier est vide.</p>
                    <a href="{{ route('products') }}" class="store-button">Parcourir le catalogue</a>
                </div>
            @endif
        </div>
    </div>
</dialog>
