<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration') | Mobidigitech</title>
    <link rel="stylesheet" href="{{ asset('assets/mdt-brand.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/vendors.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap-extended.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/colors.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/components.css') }}">
    @yield('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/mdt-workspace.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/mdt-account.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="mdt-admin">
    <a class="sr-only sr-only-focusable admin-skip" href="#admin-content">Aller au contenu</a>
    <header class="admin-topbar">
        <div class="admin-topbar-brand">
            <button type="button" class="admin-topbar-button admin-nav-toggle" aria-controls="admin-navigation" aria-expanded="true" aria-label="Réduire le menu"><i class="ft-menu" aria-hidden="true"></i></button>
            <a class="admin-wordmark" href="{{ route('admin.index') }}" aria-label="Mobidigitech, tableau de bord">@include('user.layouts.brand-logo')</a>
        </div>
        <div class="admin-topbar-actions">
            <button type="button" class="admin-topbar-button admin-search-trigger" data-admin-search aria-haspopup="dialog" aria-label="Rechercher une page">
                <i class="ft-search" aria-hidden="true"></i><span>Rechercher une page</span><kbd aria-hidden="true">Ctrl K</kbd>
            </button>
            <a class="admin-topbar-button admin-store-link" href="{{ route('home') }}" target="_blank" rel="noopener" aria-label="Ouvrir la boutique dans un nouvel onglet"><i class="ft-external-link" aria-hidden="true"></i><span>Voir la boutique</span></a>
            @include('shared.activity', ['activityPrefix' => 'admin.activity'])
            <div class="dropdown">
                <button type="button" class="admin-topbar-button admin-profile" id="admin-profile" data-toggle="dropdown" aria-expanded="false" aria-label="Compte administrateur">
                    <span class="admin-initial" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()?->name ?? 'MDT', 0, 2)) }}</span>
                    <span>{{ auth()->user()?->name ?? 'Administration' }}</span><i class="ft-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="admin-profile">
                    <a class="dropdown-item admin-store-menu" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="ft-external-link" aria-hidden="true"></i> Voir la boutique</a>
                    <a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="ft-settings" aria-hidden="true"></i> Paramètres</a>
                    <a class="dropdown-item" href="{{ route('signout') }}"><i class="ft-log-out" aria-hidden="true"></i> Déconnexion</a>
                </div>
            </div>
        </div>
    </header>

    @include('admin.workspace-navigation')
    <button type="button" class="admin-nav-backdrop" aria-label="Fermer le menu" tabindex="-1"></button>

    <main class="admin-main" id="admin-content" tabindex="-1">
        @yield('content')
    </main>

    @include('admin.workspace-search')
    @include('admin.workspace-toasts')

    <script src="{{ asset('assets/admin/vendors/js/vendors.min.js') }}"></script>
    @yield('script')
    <script src="{{ asset('assets/admin/js/mdt-workspace.js') }}"></script>
    <script src="{{ asset('assets/mdt-activity.js') }}" defer></script>
</body>
</html>
