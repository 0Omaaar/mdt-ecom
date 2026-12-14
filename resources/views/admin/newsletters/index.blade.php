@extends('admin.base')

@section('title', 'Abonnés à la newsletter')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
@endsection

@section('content')
    @include('admin.workspace-heading', ['title' => 'Abonnés à la newsletter'])

    @if ($errors->any())
        <div class="admin-flash admin-flash-error alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <section class="card mdt-record-panel" aria-labelledby="subscribers-title" data-newsletter>
        <header class="card-header mdt-table-heading">
            <h2 class="card-title" id="subscribers-title">Abonnés <span class="mdt-list-count" data-newsletter-total>{{ $newsletters->count() }}</span></h2>
        </header>
        <div class="card-body">
            @if ($newsletters->isEmpty())
                <p class="admin-panel-empty"><i class="ft-mail" aria-hidden="true"></i> Aucun abonné pour le moment.</p>
            @else
                <div class="admin-newsletter-filters" data-newsletter-filters hidden>
                    <label for="newsletter-period" class="sr-only">Période d’inscription</label>
                    <select id="newsletter-period" class="form-control" data-newsletter-period>
                        <option value="">Toutes les dates</option>
                        <option value="{{ now()->subDays(7)->timestamp }}">7 derniers jours</option>
                        <option value="{{ now()->subDays(30)->timestamp }}">30 derniers jours</option>
                    </select>
                    @if ($products->isNotEmpty())
                        <button type="button" class="btn btn-outline-primary" data-check-results aria-pressed="false" aria-label="Tout sélectionner parmi les résultats filtrés">
                            <i class="ft-check-square" aria-hidden="true"></i> Tout sélectionner
                        </button>
                    @endif
                </div>
                @if ($products->isEmpty())
                    <p class="admin-empty">Ajoutez un produit au catalogue pour préparer un e-mail produit.</p>
                @else
                    <span class="sr-only" role="status" data-newsletter-status></span>
                    <div class="admin-newsletter-selection" data-newsletter-selection hidden>
                        <strong data-newsletter-count></strong>
                        <button type="button" class="btn btn-outline-primary" data-clear-newsletter>Effacer la sélection</button>
                        <button type="button" class="btn btn-primary" data-newsletter-send aria-haspopup="dialog"><i class="ft-send" aria-hidden="true"></i> Préparer un e-mail</button>
                    </div>
                @endif
                <table id="invoices-list" class="table row-grouping mdt-record-table mdt-newsletter-table" data-table-order="source"
                    data-search-placeholder="Rechercher une adresse e-mail…">
                    <thead>
                        <tr>
                            @if ($products->isNotEmpty())
                                <th scope="col" class="mdt-check-cell" data-orderable="false">
                                    <input type="checkbox" data-check-all aria-label="Sélectionner toutes les adresses filtrées">
                                </th>
                            @endif
                            <th scope="col">Adresse e-mail</th>
                            <th scope="col">Inscription</th>
                            <th scope="col" data-orderable="false">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($newsletters as $newsletter)
                            <tr data-subscribed-at="{{ $newsletter->created_at?->timestamp ?? 0 }}">
                                @if ($products->isNotEmpty())
                                    <td class="mdt-check-cell"><input type="checkbox" data-newsletter-recipient value="{{ $newsletter->email }}" aria-label="Sélectionner {{ $newsletter->email }}"></td>
                                @endif
                                <th scope="row" class="mdt-record-identity">
                                    <span class="mdt-entity-record">
                                        <strong>{{ $newsletter->email }}</strong>
                                    </span>
                                </th>
                                <td class="mdt-record-context" data-mobile-label="Inscription" data-order="{{ $newsletter->created_at?->timestamp ?? 0 }}">{{ $newsletter->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="mdt-record-actions">
                                    <div class="mdt-row-actions">
                                        @if ($products->isNotEmpty())
                                            <button type="button" class="btn btn-outline-primary btn-sm" aria-haspopup="dialog" data-single-recipient="{{ $newsletter->email }}">
                                                <i class="ft-send" aria-hidden="true"></i> Écrire
                                            </button>
                                        @endif
                                        <button type="button" class="btn mdt-more-button btn-sm" aria-haspopup="dialog"
                                            data-delete-email="{{ $newsletter->email }}" data-delete-action="{{ route('admin.newsletter.destroy', $newsletter->id) }}"
                                            aria-label="Supprimer {{ $newsletter->email }}">
                                            <i class="ft-trash-2" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>

    @if ($newsletters->isNotEmpty())
        @include('admin.newsletters.delete')
        @if ($products->isNotEmpty())
            @include('admin.newsletters.sendMail')
        @endif
    @endif
@endsection

@section('script')
    @if ($newsletters->isNotEmpty())
        <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
        <script src="{{ asset('assets/admin/js/mdt-newsletter.js') }}"></script>
    @endif
@endsection
