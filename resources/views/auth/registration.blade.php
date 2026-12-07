@extends('auth.layout')

@section('title', 'Créer un compte')

@section('content')
    <h1>Créer un compte</h1>
    <p>Suivez vos commandes depuis votre espace Mobidigitech.</p>
    <form class="store-form" action="{{ route('register.custom') }}" method="POST">
        @csrf
        <label class="store-field">
            <span>Nom complet</span>
            <input type="text" name="name" autocomplete="name" value="{{ old('name') }}" required>
            @error('name')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
        <label class="store-field">
            <span>Adresse e-mail</span>
            <input type="email" name="email" autocomplete="email" value="{{ old('email') }}" required>
            @error('email')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
        <label class="store-field">
            <span>Mot de passe</span>
            <input type="password" name="password" autocomplete="new-password" required>
            @error('password')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
        <label class="store-field">
            <span>Confirmer le mot de passe</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" required>
        </label>
        <button class="store-button" type="submit">Créer mon compte</button>
    </form>
    <p class="store-auth-alternate">Déjà un compte ? <a class="store-text-link" href="{{ route('login') }}">Se connecter</a></p>
@endsection
