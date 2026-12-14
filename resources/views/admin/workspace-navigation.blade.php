@php
    $navigationGroups = [
        'Pilotage' => [
            ['Vue d’ensemble', 'ft-grid', 'admin.index', 'admin.index'],
            ['Commandes', 'ft-shopping-bag', 'admin.orders.index', 'admin.orders.*'],
            ['Statistiques', 'ft-bar-chart-2', 'admin.analytics', 'admin.analytics*'],
        ],
        'Catalogue' => [
            ['Produits', 'ft-box', 'admin.products.index', 'admin.products.*'],
            ['Catégories', 'ft-layers', 'admin.categories.index', 'admin.categories.*'],
            ['Sous-catégories', 'ft-list', 'admin.subCategories.index', 'admin.subCategories.*'],
            ['Marques', 'ft-tag', 'admin.brands.index', 'admin.brands.*'],
        ],
        'Clients' => [
            ['Messages', 'ft-message-square', 'admin.contact.index', 'admin.contact.*'],
            ['Assistance', 'ft-headphones', 'admin.support.index', 'admin.support.*'],
            ['Avis produits', 'ft-star', 'admin.reviews.index', 'admin.reviews.*'],
            ['Newsletter', 'ft-mail', 'admin.newsletter.index', 'admin.newsletter.*'],
        ],
        'Boutique' => [
            ['Page d’accueil', 'ft-layout', 'admin.content.index', 'admin.content.*'],
            ['Paramètres', 'ft-settings', 'admin.settings.index', 'admin.settings.*'],
        ],
    ];
@endphp

<aside class="admin-rail" id="admin-navigation">
    <nav aria-label="Navigation d’administration">
        @foreach ($navigationGroups as $group => $links)
            <div class="admin-nav-group">
                <h2>{{ $group }}</h2>
                @foreach ($links as [$label, $icon, $route, $pattern])
                    <a href="{{ route($route) }}" title="{{ $label }}" @if(request()->routeIs($pattern)) aria-current="{{ request()->routeIs($route) ? 'page' : 'true' }}" @endif>
                        <i class="{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>
</aside>
