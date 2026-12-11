<dialog id="store-menu" class="store-drawer store-drawer-menu" aria-labelledby="store-menu-title">
    <div class="store-drawer-content">
        <div class="store-drawer-heading">
            <h2 id="store-menu-title">Menu</h2>
            <button class="store-icon" type="button" data-store-close aria-label="Fermer le menu"><i class="far fa-times" aria-hidden="true"></i></button>
        </div>
        <nav class="store-drawer-links" aria-label="Menu mobile">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('products') }}">Catalogue</a>
            <a href="{{ route('home') }}#deals_section" data-store-close>Offres du jour</a>
            <a href="{{ route('home') }}#selection_section" data-store-close>Notre sélection</a>
            <a href="{{ route('contact') }}">Contact</a>
            <a href="{{ route('cart.index') }}">Mon panier</a>
            @auth
                <a href="{{ route('my-orders') }}">Mes commandes</a>
                <a href="{{ route('support.index') }}">Assistance</a>
                <a href="{{ route('signout') }}">Déconnexion · {{ auth()->user()->name }}</a>
            @else
                <a href="{{ route('login') }}">Se connecter</a>
                <a href="{{ route('register-user') }}">Créer un compte</a>
            @endauth
        </nav>
    </div>
</dialog>
