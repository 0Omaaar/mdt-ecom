@extends('admin.base')

@section('title', 'Commandes')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
@endsection

@section('content')
    @php
        $orders->loadCount('items');
    @endphp
    @include('admin.workspace-heading', ['title' => 'Commandes', 'description' => 'Suivez les paiements, la livraison et le traitement des commandes.'])

    <section class="card mdt-record-panel" aria-labelledby="orders-list-title">
        <header class="card-header mdt-table-heading">
            <h2 class="card-title" id="orders-list-title">Suivi des commandes <span class="mdt-list-count">{{ $orders->count() }}</span></h2>
        </header>
        <div class="card-body">
            <table id="invoices-list" class="table row-grouping mdt-record-table mdt-orders-table"
                data-search-placeholder="Nº de commande, client ou statut…" data-table-order="source"
                @if(request()->query('status') === 'en attente') data-table-search="en attente" @endif>
                <thead>
                    <tr>
                        <th scope="col">Commande / client</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Paiement</th>
                        <th scope="col">Livraison</th>
                        <th scope="col">Total</th>
                        <th scope="col" data-orderable="false">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php
                            $name = trim($order->prenom . ' ' . $order->nom) ?: 'Client invité';
                            $state = match ($order->status) {
                                'validée' => 'positive',
                                'annulée' => 'critical',
                                default => 'pending',
                            };
                            $actions = [
                                [$order->status !== 'validée', 'Valider la commande', 'ft-check-circle', 'admin.orders.validate', 'Les quantités commandées seront déduites du stock.'],
                                [$order->status !== 'annulée' && !$order->delivered_at, 'Annuler la commande', 'ft-x-circle', 'admin.orders.cancel', 'La commande sera annulée. Si elle était validée, les quantités seront réintégrées au stock.'],
                                [$order->payment_status !== 'payé', 'Valider le paiement', 'ft-credit-card', 'admin.payments.validate', 'Le paiement sera marqué comme reçu.'],
                                [$order->payment_status !== 'non payé', 'Annuler le paiement', 'ft-slash', 'admin.payments.cancel', 'Le paiement sera marqué comme non payé.'],
                                [$order->payment_status !== 'remboursé', 'Marquer comme remboursé', 'ft-corner-up-left', 'admin.payments.rembourser', 'Le statut du paiement passera à « remboursé ».'],
                            ];
                        @endphp
                        <tr>
                            <th scope="row" class="mdt-record-identity" data-order="{{ $order->id }}">
                                <a class="mdt-entity-record" href="{{ route('admin.orders.show', $order->id) }}">
                                    <span class="mdt-record-image"><i class="ft-shopping-bag" aria-hidden="true"></i></span>
                                    <span><strong>#{{ $order->id }} · {{ $name }}</strong><small class="admin-table-meta">{{ $order->created_at?->format('d/m/Y H:i') }}</small></span>
                                </a>
                            </th>
                            <td class="mdt-record-stock" data-mobile-label="Statut"><span class="admin-status admin-status-{{ $state }}">{{ $order->deliveryLabel() }}</span></td>
                            <td class="mdt-order-payment" data-mobile-label="Paiement">{{ $order->payment_status ?? '—' }}</td>
                            <td class="mdt-record-context" data-mobile-label="Livraison">{{ match ($order->shipping_method) {'local' => 'Retrait', 'transport' => 'Livraison', 'gratuite' => 'Livraison gratuite', default => $order->shipping_method ?? '—'} }}</td>
                            <td class="mdt-record-price" data-mobile-label="Total" data-order="{{ $order->total_price }}">
                                <strong>{{ number_format($order->total_price, 2, ',', ' ') }} <small>DH</small></strong>
                                <small class="admin-table-meta">{{ $order->items_count }} ligne(s)</small>
                            </td>
                            <td class="mdt-record-actions">
                                <div class="mdt-row-actions">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.orders.show', $order->id) }}">Détails</a>
                                    <div class="dropdown">
                                        <button class="btn btn-sm mdt-more-button" type="button" id="order-menu-{{ $order->id }}" data-toggle="dropdown" data-boundary="viewport"
                                            aria-expanded="false" aria-label="Actions pour la commande {{ $order->id }}"><i class="ft-more-horizontal" aria-hidden="true"></i></button>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="order-menu-{{ $order->id }}">
                                            @foreach ($actions as [$available, $label, $icon, $action, $detail])
                                                @if ($available)
                                                    <button class="dropdown-item" type="button" data-toggle="modal" data-target="#order-action"
                                                        data-order="{{ $order->id }}" data-label="{{ $label }}" data-detail="{{ $detail }}" data-url="{{ route($action, $order->id) }}">
                                                        <i class="{{ $icon }}" aria-hidden="true"></i> {{ $label }}
                                                    </button>
                                                @endif
                                            @endforeach
                                            @if ($order->status !== 'validée')
                                                <div class="dropdown-divider"></div>
                                                <button class="dropdown-item text-danger" type="button" data-toggle="modal" data-target="#delete{{ $order->id }}"><i class="ft-trash-2" aria-hidden="true"></i> Supprimer</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @foreach ($orders as $order)
        @if ($order->status !== 'validée')
            @include('admin.orders.all-orders.delete')
        @endif
    @endforeach

    <div class="modal fade mdt-entity-modal" id="order-action" tabindex="-1" role="dialog" aria-labelledby="order-action-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form class="modal-content" method="POST" data-order-confirm>
                @csrf
                @method('PATCH')
                <header class="modal-header">
                    <h2 class="modal-title" id="order-action-title">Mettre à jour la commande</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </header>
                <div class="modal-body"><strong data-order-reference></strong><p class="mt-1 mb-0" data-order-detail></p></div>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Confirmer</button>
                </footer>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script>
        $('#order-action').on('show.bs.modal', function (event) {
            if (!event.relatedTarget) return;
            const action = event.relatedTarget.dataset;
            this.querySelector('.modal-title').textContent = action.label;
            this.querySelector('[data-order-reference]').textContent = 'Commande #' + action.order;
            this.querySelector('[data-order-detail]').textContent = action.detail;
            this.querySelector('[data-order-confirm]').action = action.url;
        });
    </script>
@endsection
