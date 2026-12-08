<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | Mobidigitech</title>
    <link rel="stylesheet" href="{{ asset('assets/mdt-brand.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-store.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/user/css/mdt-journey.css') }}">
</head>
<body class="store-error">
    <main class="store-panel store-error-content">
        <a class="store-wordmark" href="{{ route('home') }}" aria-label="Mobidigitech, accueil">@include('user.layouts.brand-logo')</a>
        <span class="store-error-code">@yield('code')</span>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
        <a class="store-button" href="{{ route('home') }}">Revenir à l’accueil</a>
    </main>
</body>
</html>
