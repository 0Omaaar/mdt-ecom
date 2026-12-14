@extends('admin.base')

@section('title', $title)

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
@endsection

@section('content')
    @php
        $reviewsInbox = $group === 'reviews';
        if ($reviewsInbox) {
            $messages->loadMissing('product');
        }
        $pendingCount = $messages->filter(fn ($message) => $message->status !== 'Traité')->count();
    @endphp
    @include('admin.workspace-heading', [
        'title' => $title,
        'description' => $description,
        'action' => $reviewsInbox ? null : ['label' => 'Assistance client', 'icon' => 'ft-message-circle', 'url' => route('admin.support.index')],
    ])

    <section class="card mdt-record-panel" aria-labelledby="inbox-title">
        <header class="card-header mdt-table-heading">
            <h2 class="card-title" id="inbox-title">{{ $reviewsInbox ? 'Retours clients' : 'Boîte de réception' }} <span class="mdt-list-count">{{ $messages->count() }}</span></h2>
            @if ($pendingCount)<span class="admin-status admin-status-pending">{{ $pendingCount }} à traiter</span>@endif
        </header>
        <div class="card-body">
            <table id="invoices-list" class="table row-grouping mdt-record-table mdt-inbox-table" data-table-order="source" data-search-placeholder="Rechercher un nom, un e-mail ou un sujet…">
                <thead>
                    <tr>
                        <th scope="col">Expéditeur</th><th scope="col">Sujet</th><th scope="col">Statut</th><th scope="col">Reçu le</th><th scope="col" data-orderable="false">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $entry)
                        <tr id="message-{{ $entry->id }}">
                            <th scope="row" class="mdt-record-identity">
                                <span class="mdt-entity-record">
                                    <span class="mdt-record-image"><i class="{{ $reviewsInbox ? 'ft-star' : 'ft-mail' }}" aria-hidden="true"></i></span>
                                    <span><strong>{{ $entry->name }}</strong><small class="admin-table-meta">{{ $entry->email }}</small></span>
                                </span>
                            </th>
                            <td class="mdt-record-context" data-mobile-label="Sujet">
                                <strong>{{ $entry->subject }}</strong>
                                @if ($reviewsInbox && $entry->product)
                                    <a class="admin-table-meta" href="{{ route('admin.products.show', $entry->product->id) }}">{{ $entry->product->name }}</a>
                                @endif
                            </td>
                            <td class="mdt-record-stock" data-mobile-label="Statut"><span class="admin-status admin-status-{{ $entry->status === 'Traité' ? 'positive' : 'pending' }}">{{ $entry->status }}</span></td>
                            <td class="mdt-record-price" data-mobile-label="Reçu le" data-order="{{ $entry->created_at?->timestamp ?? 0 }}">{{ $entry->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="mdt-record-actions">
                                <div class="mdt-row-actions">
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#read-entry-{{ $entry->id }}">Ouvrir</button>
                                    <button type="button" class="btn mdt-more-button btn-sm" data-toggle="modal" data-target="#delete-entry-{{ $entry->id }}" aria-label="Supprimer le message de {{ $entry->name }}"><i class="ft-trash-2" aria-hidden="true"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @foreach ($messages as $entry)
        @include('admin.inbox.message')
    @endforeach
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script>
        (function () {
            function openMessageFromHash() {
                const match = window.location.hash.match(/^#message-(\d+)$/);
                if (!match) return;
                const modal = document.getElementById('read-entry-' + match[1]);
                if (modal && window.jQuery) {
                    window.jQuery(modal).modal('show');
                }
            }
            window.addEventListener('DOMContentLoaded', openMessageFromHash);
            window.addEventListener('hashchange', openMessageFromHash);
        })();
    </script>
@endsection
