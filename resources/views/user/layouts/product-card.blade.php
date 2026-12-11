<article class="store-product">
    <a class="store-product-media" href="{{ route('product', $itemProduct->id) }}" tabindex="-1" aria-hidden="true">
        @include('user.layouts.product-image', ['itemProduct' => $itemProduct])
        <span class="store-stock {{ $itemProduct->stock_status === 'instock' ? 'is-available' : 'is-unavailable' }}">{{ $itemProduct->stock_status === 'instock' ? 'En stock' : 'Rupture de stock' }}</span>
        <span class="store-product-view"><i class="far fa-arrow-right"></i></span>
    </a>
    @if ($canAdd ?? true)
        <form class="store-quick-form" method="POST" action="{{ route('addToCart', $itemProduct->id) }}" data-quick-cart>
            @csrf
            <input type="hidden" name="quantity" value="1">
            <button class="store-icon store-quick-add" type="submit" aria-label="Ajouter {{ $itemProduct->name }} au panier"
                @disabled($itemProduct->stock_status !== 'instock' || $itemProduct->quantity < 1)><i class="far fa-plus" aria-hidden="true"></i></button>
        </form>
    @endif
    <div class="store-product-info">
        <span class="store-product-category">{{ $itemProduct->subcategory?->name ?? $itemProduct->category?->name }}</span>
        <h3><a href="{{ route('product', $itemProduct->id) }}">{{ $itemProduct->name }}</a></h3>
        <div class="store-product-bottom">
            <div class="store-price">
                <strong>{{ $itemProduct->price }} <small>DH</small></strong>
                @if ($itemProduct->old_price)
                    <del>{{ $itemProduct->old_price }} DH</del>
                @endif
            </div>
        </div>
    </div>
</article>
