<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Mobidigitech</title>
    <link rel="stylesheet" href="{{ asset('assets/mdt-brand.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-store.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-journey.css') }}">
</head>
<body class="store-auth">
    <main class="store-auth-layout">
        <section class="store-auth-main">
            <a class="store-wordmark" href="{{ route('home') }}" aria-label="Mobidigitech, accueil">@include('user.layouts.brand-logo')</a>
            <div class="store-auth-content">
                @if (session('error'))
                    <p class="store-notice store-notice-error" role="alert">{{ session('error') }}</p>
                @endif
                @yield('content')
            </div>
            <a class="store-text-link" href="{{ route('home') }}">← Retour à la boutique</a>
        </section>
        <aside class="store-auth-art" aria-hidden="true">
            <img src="{{ asset('assets/user/images/slider/electronic/img_01.png') }}" alt="">
        </aside>
    </main>
</body>
</html>
