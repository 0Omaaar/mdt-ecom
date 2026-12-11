<footer class="store-footer">
    <div class="store-width">
        <div class="store-footer-contact">
            <a class="store-wordmark" href="{{ route('home') }}" aria-label="Mobidigitech, accueil">@include('user.layouts.brand-logo')</a>
            <div class="store-footer-contact-copy">
                <h2>Besoin d’un conseil ?</h2>
                <p>Échangez avec notre équipe à Témara.</p>
            </div>
            <div class="store-footer-contact-links">
                <a href="tel:{{ config('storefront.phone_international') }}">
                    <i class="far fa-phone" aria-hidden="true"></i>
                    <span><small>Appelez-nous</small>{{ config('storefront.phone') }}</span>
                </a>
                <a href="mailto:{{ config('storefront.email') }}">
                    <i class="far fa-envelope" aria-hidden="true"></i>
                    <span><small>Écrivez-nous</small>{{ config('storefront.email') }}</span>
                </a>
            </div>
        </div>

        <div class="store-footer-grid">
            <nav class="store-footer-navigation" aria-labelledby="store-footer-catalogue">
                <h2 id="store-footer-catalogue">Catalogue</h2>
                <ul class="store-footer-categories">
                    @forelse ($categories ?? [] as $category)
                        <li><a href="{{ route('products', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
                    @empty
                        <li><a href="{{ route('products') }}">Tous les produits</a></li>
                    @endforelse
                </ul>
            </nav>

            <nav class="store-footer-navigation" aria-labelledby="store-footer-service">
                <h2 id="store-footer-service">Service client</h2>
                <ul>
                    <li><a href="{{ auth()->check() ? route('my-orders') : route('login') }}">Mes commandes</a></li>
                    <li><a href="{{ route('cart.index') }}">Mon panier</a></li>
                    <li><a href="{{ route('contact') }}">Retours et assistance</a></li>
                    <li><a href="{{ route('contact') }}#store-visit-title">Trouver la boutique</a></li>
                </ul>
            </nav>

            @if (!empty($randomProducts) && $randomProducts->isNotEmpty())
                <section class="store-footer-products" aria-labelledby="store-footer-discover">
                    <h2 id="store-footer-discover">À découvrir</h2>
                    <ul class="store-footer-product-grid">
                        @foreach ($randomProducts as $product)
                            <li>
                                <a class="store-footer-product" href="{{ route('product', $product->id) }}" title="{{ $product->name }}">
                                    <img src="{{ \App\Support\CatalogImages::thumbnail($product) }}" width="54" height="54" alt="" loading="lazy" decoding="async" data-store-image>
                                    <span class="store-footer-product-copy">
                                        <span class="store-footer-product-name">{{ $product->name }}</span>
                                        <strong>{{ \App\Support\StorefrontPricing::unitPrice($product) }} DH</strong>
                                    </span>
                                    <i class="far fa-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <div class="store-footer-bottom">
            <span>© {{ now()->year }} Mobidigitech</span>
            <div class="store-social">
                <a href="https://www.facebook.com/mobidigitech" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                <a href="https://www.instagram.com/mobidigitech" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
            </div>
            @isset($categories)
                <span class="store-footer-visits">{{ \App\Models\Visit::count() }} visites · {{ \App\Models\Visit::distinct('visitor_id')->count('visitor_id') }} visiteurs uniques</span>
            @endisset
        </div>
    </div>
</footer>
