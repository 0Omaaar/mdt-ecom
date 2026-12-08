@extends('admin.base')

@section('title', 'Paramètres')

@section('content')
    @include('admin.workspace-heading', ['title' => 'Paramètres'])

    <div class="admin-dashboard-grid">
        <section class="card" aria-labelledby="admin-personal-settings">
            <header class="card-header"><h2 class="card-title" id="admin-personal-settings">Votre compte</h2></header>
            <div class="card-body">
                <form class="form" method="POST" action="{{ route('admin.settings.updateInfos') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="admin-name">Nom complet</label>
                        <input type="text" id="admin-name" class="form-control" value="{{ old('name', $admin->name) }}" name="name" autocomplete="name">
                    </div>
                    <div class="form-group">
                        <label for="admin-email">Adresse e-mail</label>
                        <input type="email" id="admin-email" class="form-control" value="{{ old('email', $admin->email) }}" name="email" autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label for="admin-current-password">Mot de passe actuel</label>
                        <input type="password" id="admin-current-password" class="form-control" name="old_password" autocomplete="current-password">
                    </div>
                    <div class="form-group">
                        <label for="admin-new-password">Nouveau mot de passe</label>
                        <input type="password" id="admin-new-password" class="form-control" name="new_password" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="ft-check" aria-hidden="true"></i> Enregistrer le compte</button>
                </form>
            </div>
        </section>

        <div>
            <section class="card mb-2" aria-labelledby="admin-email-settings">
                <header class="card-header"><h2 class="card-title" id="admin-email-settings">Notifications par e-mail</h2></header>
                <div class="card-body">
                    <form class="form" method="POST" action="{{ route('admin.settings.updateEmailNotifs') }}">
                        @csrf
                        <div class="form-group">
                            <label for="notification-email">Adresse de réception</label>
                            <input type="email" id="notification-email" class="form-control" value="{{ old('content', $emailNotifications?->content) }}" name="content">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="ft-check" aria-hidden="true"></i> Enregistrer l’adresse</button>
                    </form>
                </div>
            </section>
            <section class="card" aria-labelledby="admin-dolibarr-settings">
                <header class="card-header"><h2 class="card-title" id="admin-dolibarr-settings">Dolibarr</h2></header>
                <div class="card-body d-flex flex-wrap admin-action-group">
                    <a href="{{ route('dolibarr.products') }}" class="btn btn-outline-primary"><i class="ft-box" aria-hidden="true"></i> Voir les produits</a>
                    <a href="{{ route('dolibarr.products.store') }}" class="btn btn-primary"><i class="ft-refresh-cw" aria-hidden="true"></i> Synchroniser</a>
                </div>
            </section>
        </div>
    </div>
@endsection
