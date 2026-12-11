@extends('admin.base')

@section('title', 'Commande #' . $order->id)

@section('content')
    @include('admin.workspace-heading', ['title' => 'Commande #' . $order->id, 'parents' => ['Commandes' => route('admin.orders.index')]])

    <div class="admin-dashboard-grid">
        <section class="card" aria-labelledby="admin-order-items">
            <div class="card-header">
                <h2 class="card-title" id="admin-order-items">Articles commandés</h2>
                <span class="badge badge-soft-primary">{{ $order->items->count() }}</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr><th scope="col">Produit</th><th scope="col">Quantité</th><th scope="col">Prix unitaire</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($order->items as $item)
                            <tr>
                                <th scope="row">
                                    @if ($item->product)
                                        <a class="admin-order-product" href="{{ route('admin.products.show', $item->product_id) }}">
                                            @include('user.layouts.product-image', ['itemProduct' => $item->product])
                                            <span>{{ $item->product->name }}</span>
                                        </a>
                                    @else
                                        Produit #{{ $item->product_id }}
                                    @endif
                                </th>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-nowrap">{{ $item->price }} DH</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">Aucun article dans cette commande.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <div>
            <section class="card" aria-labelledby="admin-order-delivery">
                <div class="card-header"><h2 class="card-title" id="admin-order-delivery">Suivi de la commande</h2></div>
                <div class="card-body">
                    @include('user.orders.progress', ['order' => $order])
                    @php
                        $nextStage = $order->nextDeliveryStage();
                    @endphp
                    @if ($nextStage)
                        <form class="mt-2" method="POST" action="{{ route('admin.orders.delivery', $order) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="stage" value="{{ $nextStage }}">
                            <button class="btn btn-primary" type="submit"><i class="ft-check" aria-hidden="true"></i> {{ match ($nextStage) {
                                'prepared' => 'Confirmer la préparation',
                                'shipping' => 'Confirmer l’expédition',
                                'delivered' => $order->shipping_method === 'local' ? 'Confirmer le retrait' : 'Confirmer la livraison',
                            } }}</button>
                        </form>
                    @elseif ($order->status === 'en attente')
                        <form class="mt-2" method="POST" action="{{ route('admin.orders.validate', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-primary" type="submit"><i class="ft-check" aria-hidden="true"></i> Valider la commande</button>
                        </form>
                    @endif
                </div>
            </section>
            <section class="card mb-2" aria-labelledby="admin-order-state">
                <div class="card-header"><h2 class="card-title" id="admin-order-state">Récapitulatif</h2></div>
                <dl class="card-body admin-order-details mb-0">
                    <div><dt>Statut</dt><dd>{{ $order->deliveryLabel() }}</dd></div>
                    <div><dt>Statut du paiement</dt><dd>{{ $order->payment_status }}</dd></div>
                    <div><dt>Mode de paiement</dt><dd>{{ $order->payment_method === 'cod' ? 'À la livraison' : ($order->payment_method ?: '—') }}</dd></div>
                    <div><dt>Livraison</dt><dd>{{ $order->shipping_method }}</dd></div>
                    <div><dt>Compte</dt><dd>{{ $order->user_id ? 'Client inscrit' : 'Client invité' }}</dd></div>
                    <div><dt>Total</dt><dd><strong>{{ $order->total_price }} DH</strong></dd></div>
                    @if ($order->note)
                        <div class="admin-order-note"><dt>Note de commande</dt><dd>{{ $order->note }}</dd></div>
                    @endif
                </dl>
            </section>
            <section class="card" aria-labelledby="admin-order-billing">
                <div class="card-header"><h2 class="card-title" id="admin-order-billing">Facturation</h2></div>
                <dl class="card-body admin-order-details mb-0">
                    <div><dt>Type de client</dt><dd>{{ $order->client_type === 'societe' ? 'Société' : 'Particulier' }}</dd></div>
                    @if ($order->client_type === 'societe')
                        <div><dt>Société</dt><dd>{{ $order->company_name }}</dd></div>
                        <div><dt>ICE</dt><dd>{{ $order->ice }}</dd></div>
                    @endif
                    <div><dt>Nom complet</dt><dd>{{ $order->prenom }} {{ $order->nom }}</dd></div>
                    <div><dt>Adresse</dt><dd>{{ $order->adresse }}, {{ $order->ville }}</dd></div>
                    @if ($order->cin)
                        <div><dt>CIN</dt><dd>{{ $order->cin }}</dd></div>
                    @endif
                    <div><dt>Téléphone</dt><dd><a href="tel:{{ $order->phone }}">{{ $order->phone }}</a></dd></div>
                    <div><dt>Adresse e-mail</dt><dd><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd></div>
                </dl>
            </section>
        </div>
    </div>
@endsection
