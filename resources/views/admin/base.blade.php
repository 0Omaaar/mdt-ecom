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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="mdt-admin">
    <a class="sr-only sr-only-focusable admin-skip" href="#admin-content">Aller au contenu</a>
    <header class="admin-topbar">
        <div class="admin-topbar-brand">
            <button type="button" class="admin-topbar-button admin-nav-toggle" aria-controls="admin-navigation" aria-expanded="false" aria-label="Ouvrir le menu"><i class="ft-menu" aria-hidden="true"></i></button>
            <a class="admin-wordmark" href="{{ route('admin.index') }}" aria-label="Mobidigitech, tableau de bord">@include('user.layouts.brand-logo')</a>
        </div>
        <div class="admin-topbar-actions">
            <a class="admin-topbar-button admin-store-link" href="{{ route('home') }}" target="_blank" rel="noopener" aria-label="Ouvrir la boutique dans un nouvel onglet"><i class="ft-external-link" aria-hidden="true"></i><span>Voir la boutique</span></a>
            @php
                $notifications = \App\Models\Notification::latest()->take(5)->get();
            @endphp
            <div class="dropdown">
                <button type="button" class="admin-topbar-button" id="admin-notifications" data-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                    <i class="ft-bell" aria-hidden="true"></i>
                    <span class="admin-notification-count" data-admin-notification-count>{{ $notifications->count() }}</span>
                </button>
                <div class="dropdown-menu dropdown-menu-right admin-notifications" aria-labelledby="admin-notifications">
                    <h2>Notifications</h2>
                    <div id="admin-notification-list">
                        @forelse ($notifications as $notification)
                            @php
                                $notificationUrl = match ($notification->subject) {
                                    'new-order' => route('admin.orders.show', $notification->subject_id),
                                    'new-contact' => route('admin.contact.index'),
                                    'new-product', 'update-product' => route('admin.products.show', $notification->subject_id),
                                    default => null
                                };
                            @endphp
                            <div class="admin-notification">
                                <i class="{{ match ($notification->subject) { 'new-order' => 'ft-shopping-bag', 'new-contact' => 'ft-mail', 'new-product', 'update-product' => 'ft-box', default => 'ft-bell' } }}" aria-hidden="true"></i>
                                <div>
                                    @if ($notificationUrl)
                                        <a href="{{ $notificationUrl }}">{{ $notification->content }}</a>
                                    @else
                                        <span>{{ $notification->content }}</span>
                                    @endif
                                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="admin-notification-empty">Aucune notification récente.</p>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="dropdown">
                <button type="button" class="admin-topbar-button admin-profile" id="admin-profile" data-toggle="dropdown" aria-expanded="false" aria-label="Compte administrateur">
                    <span class="admin-initial" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()?->name ?? 'MDT', 0, 2)) }}</span>
                    <span>{{ auth()->user()?->name ?? 'Administration' }}</span><i class="ft-chevron-down" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="admin-profile">
                    <a class="dropdown-item" href="{{ route('admin.settings.index') }}"><i class="ft-settings" aria-hidden="true"></i> Paramètres</a>
                    <a class="dropdown-item" href="{{ route('signout') }}"><i class="ft-log-out" aria-hidden="true"></i> Déconnexion</a>
                </div>
            </div>
        </div>
    </header>

    @include('admin.workspace-navigation')
    <button type="button" class="admin-nav-backdrop" aria-label="Fermer le menu" tabindex="-1"></button>

    <main class="admin-main" id="admin-content" tabindex="-1">
        @foreach (['success' => 'status', 'error' => 'alert'] as $type => $role)
            @if (session()->has($type))
                <div class="admin-flash admin-flash-{{ $type }} alert alert-dismissible" role="{{ $role }}">
                    {{ session($type) }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
            @endif
        @endforeach
        @yield('content')
    </main>

    <script src="{{ asset('assets/admin/vendors/js/vendors.min.js') }}"></script>
    @yield('script')
    <script src="{{ asset('assets/admin/js/mdt-workspace.js') }}"></script>
    <script src="https://js.pusher.com/8.2.0/pusher.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (!window.Pusher) return;

            Pusher.logToConsole = false;
            const pusher = new Pusher('2e4b553e44bb6711d59a', { cluster: 'eu' });
            const routeToOrder = @json(route('admin.orders.show', ':id'));
            const list = document.getElementById('admin-notification-list');
            const badge = document.querySelector('[data-admin-notification-count]');

            pusher.subscribe('neworder-channel').bind('new-order', data => {
                const notification = document.createElement('div');
                const icon = document.createElement('i');
                const content = document.createElement('div');
                const link = document.createElement('a');
                const time = document.createElement('small');

                notification.className = 'admin-notification';
                icon.className = 'ft-shopping-bag';
                icon.setAttribute('aria-hidden', 'true');
                link.href = routeToOrder.replace(':id', encodeURIComponent(data.orderId));
                link.textContent = 'Nouvelle commande';
                time.textContent = new Date().toLocaleTimeString('fr-MA');
                content.append(link, time);
                notification.append(icon, content);

                list.querySelector('.admin-notification-empty')?.remove();
                list.prepend(notification);
                badge.textContent = (Number(badge.textContent) || 0) + 1;
            });
        });
    </script>
</body>
</html>
