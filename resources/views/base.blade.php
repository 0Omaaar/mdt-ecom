<!DOCTYPE html>
<html lang="fr" @if (request()->routeIs('home')) class="store-home-page" @endif>

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <title>@yield('seo_title', 'Mobidigitech | Boutique eCommerce Témara, Rabat & Maroc')</title>
    <meta name="description" content="@yield('seo_description', 'Mobidigitech - Votre boutique eCommerce à Témara, Rabat et partout au Maroc. Découvrez PC portables, accessoires informatiques et téléphones au meilleur prix.')">
    <meta name="keywords" content="@yield('seo_keywords', 'eCommerce Maroc, Mobidigitech, PC portable Maroc, accessoires informatique, boutique en ligne Témara, boutique informatique Rabat, téléphones')">
    <meta name="author" content="Mobidigitech">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('seo_title', 'Mobidigitech | Marketplace eCommerce Maroc')">
    <meta property="og:description" content="@yield('seo_description', 'Mobidigitech - Votre partenaire eCommerce au Maroc.')">
    <meta property="og:image" content="@yield('og_image', asset('images/images/Login/newlogo.png'))">
    <meta property="og:site_name" content="Mobidigitech">
    <meta property="og:locale" content="fr_MA">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('seo_title', 'Mobidigitech | Marketplace eCommerce Maroc')">
    <meta name="twitter:description" content="@yield('seo_description', 'Mobidigitech - Votre partenaire eCommerce au Maroc.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/images/Login/newlogo.png'))">

    @yield('seo_schema')


    <link rel="icon" href="{{ asset('images/images/Login/newlogo.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/mdt-brand.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/jquery-ui.css') }}">
    @yield('style')
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-store.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-journey.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/mdt-account.css') }}">
</head>

<body class="mdt-store" @if (request()->routeIs('home')) id="store-top" tabindex="-1" @endif>
    <a class="sr-only sr-only-focusable store-skip" href="#store-content">Aller au contenu</a>

    <div class="store-utility">
        <div class="store-width">
            <a class="store-utility-place" href="{{ route('contact') }}#store-visit-title"><i class="far fa-map-marker-alt" aria-hidden="true"></i> {{ config('storefront.location') }}</a>
            @if (config('storefront.tagline'))
                <p class="store-utility-tagline">{{ config('storefront.tagline') }}</p>
            @endif
            <div class="store-utility-links">
                <a href="mailto:{{ config('storefront.email') }}" aria-label="Écrire à {{ config('storefront.email') }}"><i class="far fa-envelope" aria-hidden="true"></i><span>{{ config('storefront.email') }}</span></a>
                <a href="tel:{{ config('storefront.phone_international') }}"><i class="far fa-headset" aria-hidden="true"></i> {{ config('storefront.phone') }}</a>
            </div>
        </div>
    </div>

    <header class="store-header">
        <div class="store-masthead store-width">
            <button class="store-icon store-menu-trigger" type="button" data-store-dialog="store-menu" aria-label="Ouvrir le menu"><i class="far fa-bars" aria-hidden="true"></i></button>
            <a class="store-wordmark" href="{{ route('home') }}" aria-label="Mobidigitech, accueil">@include('user.layouts.brand-logo')</a>

            <form class="store-search" role="search" action="javascript:void(0);" onsubmit="searchProductsByName()">
                <label class="sr-only" for="search">Rechercher un produit</label>
                <input type="search" id="search" placeholder="Rechercher un produit…">
                @if (isset($categories) && count($categories))
                    @include('user.layouts.category-picker')
                @endif
                <button type="submit" aria-label="Rechercher"><i class="far fa-search" aria-hidden="true"></i></button>
            </form>

            <div class="store-actions">
                <a class="store-icon store-account" href="{{ auth()->check() ? route('my-orders') : route('login') }}" aria-label="{{ auth()->check() ? 'Mes commandes' : 'Se connecter' }}">
                    <i class="far fa-user" aria-hidden="true"></i><span>{{ auth()->check() ? 'Mes commandes' : 'Mon compte' }}</span>
                </a>
                @auth
                    @include('shared.activity', ['activityPrefix' => 'activity'])
                @endauth
                <button class="store-icon store-cart-trigger" type="button" data-store-dialog="store-cart" aria-label="Ouvrir le panier">
                    <i class="far fa-shopping-bag" aria-hidden="true"></i><span>Panier</span><strong>{{ ($cart ?? null)?->items->count() ?? 0 }}</strong>
                </button>
            </div>
        </div>
        <nav class="store-nav" aria-label="Navigation principale" @if (request()->routeIs('home')) data-home-nav @endif>
            <div class="store-width">
                <a href="{{ route('products') }}" @if(request()->routeIs('products', 'product')) aria-current="page" @endif><i class="far fa-th-large" aria-hidden="true"></i> Catalogue</a>
                <a href="{{ route('home') }}#deals_section" class="store-nav-deals" data-nav-section="deals_section"><i class="far fa-bolt" aria-hidden="true"></i> Offres du jour</a>
                <a href="{{ route('home') }}#selection_section" data-nav-section="selection_section"><i class="far fa-bookmark" aria-hidden="true"></i> Notre sélection</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif><i class="far fa-comments" aria-hidden="true"></i> Contact</a>
                @auth
                    <a href="{{ route('support.index') }}" class="store-nav-support" @if(request()->routeIs('support.*')) aria-current="page" @endif>
                        <i class="far fa-headset" aria-hidden="true"></i> Assistance
                    </a>
                    <a class="store-signout" href="{{ route('signout') }}"><i class="far fa-sign-out" aria-hidden="true"></i> Déconnexion</a>
                @endauth
            </div>
        </nav>
    </header>

    @include('user.layouts.mobile_sideBar')
    @include('user.layouts.panier', ['cart' => $cart ?? null])
    <div class="store-quick-feedback" role="status" data-quick-feedback hidden></div>

    <div id="store-content" tabindex="-1">
        @include('user.layouts.alert')
        @yield('content')
    </div>

    @if (request()->routeIs('home'))
        <a class="store-back-top" href="#store-top" aria-label="Retour en haut de page" title="Retour en haut de page" hidden>
            <i class="far fa-arrow-up" aria-hidden="true"></i>
        </a>
    @endif

    <footer class="store-footer">
        <div class="store-width store-footer-grid">
            <div>
                <a class="store-wordmark" href="{{ route('home') }}">@include('user.layouts.brand-logo')</a>
                <p>Informatique, accessoires et services à Témara.</p>
                <a href="tel:{{ config('storefront.phone_international') }}">{{ config('storefront.phone') }}</a>
                <div class="store-social">
                    <a href="https://www.facebook.com/mobidigitech" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                    <a href="https://www.instagram.com/mobidigitech" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                </div>
            </div>
            <div>
                <h2>Catalogue</h2>
                <ul>
                    @foreach ($categories ?? [] as $category)
                        <li><a href="{{ route('products', ['category' => $category->id]) }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h2>Service client</h2>
                <ul>
                    <li><a href="{{ auth()->check() ? route('my-orders') : route('login') }}">Mes commandes</a></li>
                    <li><a href="{{ route('cart.index') }}">Mon panier</a></li>
                    <li><a href="{{ route('contact') }}">Retours et assistance</a></li>
                </ul>
            </div>
            @if (!empty($randomProducts) && $randomProducts->isNotEmpty())
                <div>
                    <h2>À découvrir</h2>
                    <ul>
                        @foreach ($randomProducts as $product)
                            <li><a href="{{ route('product', $product->id) }}">{{ \Illuminate\Support\Str::limit($product->name, 42) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
        <div class="store-width store-footer-bottom">
            <span>© {{ now()->year }} Mobidigitech</span>
            @isset($categories)
                <span>{{ \App\Models\Visit::count() }} visites · {{ \App\Models\Visit::distinct('visitor_id')->count('visitor_id') }} visiteurs uniques</span>
            @endisset
        </div>
    </footer>

    <aside id="cookie-consent-banner" class="store-cookie" aria-label="Préférences de cookies" style="display: none">
        <div class="store-width">
            <p>Nous utilisons des cookies d’analyse pour comprendre comment vous utilisez la boutique. Vous pouvez accepter ou refuser leur utilisation.</p>
            <div>
                <button id="cookie-decline" class="store-button store-button-outline" type="button">Refuser</button>
                <button id="cookie-accept" class="store-button" type="button">Accepter</button>
            </div>
        </div>
    </aside>

    <script src="{{ asset('assets/user/js/jquery-3.5.1.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/slick.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/jquery-ui.js') }}"></script>
    <script src="{{ asset('assets/user/js/mdt-store.js') }}"></script>
    @auth
        <script src="{{ asset('assets/mdt-activity.js') }}" defer></script>
    @endauth
    @yield('script')

    <script>
        function applyFilterByCategory() {
            const selectElement = document.getElementById('categorySelect');
            const selectedCategoryId = selectElement.value;

            if (selectedCategoryId) {
                let currentPath = window.location.pathname;
                let url;
                // console.log(currentPath);
                if (currentPath === '/' || currentPath === '/products' || currentPath === '/cart' || currentPath ===
                    '/checkout' ||
                    currentPath === '/order-completed' || currentPath === '/my-orders') {

                    if (!currentPath.includes('/products')) {
                        url = new URL(window.location.origin + '/products');
                    } else {
                        url = new URL(window.location.href);
                    }
                } else if (currentPath.includes('/product/')) {
                    if (!currentPath.includes('/products')) {
                        url = new URL(window.location.origin + '/products');
                    } else {
                        url = new URL(window.location.href);
                    }
                } else {
                    url = new URL(window.location.href);
                }

                url.searchParams.set('category', selectedCategoryId);

                window.location.href = url.toString();
            }
        }
    </script>


    <script>
        let input = document.getElementById('search');
        let productName = '';
        input.addEventListener("input", function() {
            productName = input.value;
        })

        function searchProductsByName() {
            let currentPath = window.location.pathname;
            let url;

            if (currentPath === '/' || currentPath === '/products' || currentPath === '/cart' || currentPath ===
                '/checkout' ||
                currentPath === '/order-completed' || currentPath === '/my-orders') {
                if (!currentPath.includes('/products')) {
                    url = new URL(window.location.origin + '/products');
                } else {
                    url = new URL(window.location.href);
                }
            } else if (currentPath.includes('/product/')) {
                if (!currentPath.includes('/products')) {
                    url = new URL(window.location.origin + '/products');
                } else {
                    url = new URL(window.location.href);
                }
            } else {
                url = new URL(window.location.href);
            }

            url.searchParams.set('name', productName);

            window.location.href = url.toString();

        }

        window.addEventListener('DOMContentLoaded', (event) => {
            let urlParams = new URLSearchParams(window.location.search);

            let productName = urlParams.get('name');

            if (productName) {
                document.getElementById('search').value = productName;
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Setup Cookie Consent
            const cookieName = "{{ config('analytics.consent_cookie_name', 'cookie_consent_analytics') }}";
            
            function getCookie(name) {
                let matches = document.cookie.match(new RegExp(
                    "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
                ));
                return matches ? decodeURIComponent(matches[1]) : undefined;
            }

            function setCookie(name, value, options = {}) {
                options = {
                    path: '/',
                    // add other defaults here if necessary
                    ...options
                };

                if (options.expires instanceof Date) {
                    options.expires = options.expires.toUTCString();
                }

                let updatedCookie = encodeURIComponent(name) + "=" + encodeURIComponent(value);

                for (let optionKey in options) {
                    updatedCookie += "; " + optionKey;
                    let optionValue = options[optionKey];
                    if (optionValue !== true) {
                        updatedCookie += "=" + optionValue;
                    }
                }
                document.cookie = updatedCookie;
            }

            if (!getCookie(cookieName)) {
                document.getElementById('cookie-consent-banner').style.display = 'block';
            }

            document.getElementById('cookie-accept').addEventListener('click', function() {
                setCookie(cookieName, 'accepted', { 'max-age': 3600 * 24 * 365 }); // 1 year
                document.getElementById('cookie-consent-banner').style.display = 'none';
            });

            document.getElementById('cookie-decline').addEventListener('click', function() {
                setCookie(cookieName, 'declined', { 'max-age': 3600 * 24 * 30 }); // 30 days
                document.getElementById('cookie-consent-banner').style.display = 'none';
            });
        });
    </script>
</body>
</html>
