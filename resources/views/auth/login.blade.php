@extends('auth.layout')

@section('title', 'Connexion')

@section('content')
    <h1>Connexion</h1>
    <p>Retrouvez vos commandes et votre compte Mobidigitech.</p>
    <form class="store-form" action="{{ route('login.custom') }}" method="POST">
        @csrf
        <label class="store-field">
            <span>Adresse e-mail</span>
            <input type="email" name="email" autocomplete="email" value="{{ old('email') }}" required>
            @error('email')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
        <label class="store-field">
            <span>Mot de passe</span>
            <input type="password" name="password" autocomplete="current-password" required>
            @error('password')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
        <button class="store-button" type="submit">Se connecter</button>
    </form>
    <p class="store-auth-alternate">Première visite ? <a class="store-text-link" href="{{ route('register-user') }}">Créer un compte</a></p>
@endsection
