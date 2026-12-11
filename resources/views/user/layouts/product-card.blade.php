<article class="store-product">
    @php
        $offerDiscount = \App\Support\StorefrontPricing::discount($itemProduct);
        $storefrontPrice = \App\Support\StorefrontPricing::unitPrice($itemProduct);
        $referencePrice = $offerDiscount ? number_format($itemProduct->price, 2, '.', '') : $itemProduct->old_price;
    @endphp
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
                <strong>{{ $storefrontPrice }} <small>DH</small></strong>
                @if ($referencePrice !== null && ($offerDiscount || $referencePrice > $storefrontPrice))
                    <del><span class="sr-only">Prix précédent </span>{{ $referencePrice }} DH</del>
                @endif
                @if ($offerDiscount)
                    <span class="store-price-discount"><span class="sr-only">Remise de </span>−{{ $offerDiscount }} %</span>
                @endif
            </div>
        </div>
    </div>
</article>
