@extends('admin.base')

@section('title', 'Vue d’ensemble')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/charts/chartist.css') }}">
@endsection

@section('content')
    @php
        $money = fn ($amount) => number_format($amount, 2, ',', ' ');
        $monthlyCounts = array_column($monthlySales, 'sales');
        $yearlySales = array_sum($monthlyCounts);
        $monthlyLabels = array_map(
            fn ($index) => \Carbon\Carbon::create(null, $index + 1, 1)->locale('fr')->isoFormat('MMM'),
            array_keys($monthlySales)
        );
        $recentCustomers = $orders->unique(fn ($order) => $order->user_id
            ? 'user-' . $order->user_id
            : (strtolower((string) $order->email) ?: 'order-' . $order->id))->take(4);
    @endphp

    <div class="admin-overview">
        @include('admin.workspace-heading', [
            'title' => 'Vue d’ensemble',
            'description' => ucfirst(now()->locale('fr')->translatedFormat('l j F Y')),
            'action' => ['url' => route('admin.products.create'), 'icon' => 'ft-plus', 'label' => 'Ajouter un produit'],
        ])

        <div class="admin-overview-summary">
            <section class="admin-queue-panel" aria-labelledby="admin-queue-title">
                <div class="admin-queue-title">
                    <i class="ft-inbox" aria-hidden="true"></i>
                    <h2 id="admin-queue-title">Commandes à traiter</h2>
                </div>
                <strong class="admin-queue-number">{{ $totalOrdersEnAttente }}</strong>
                <p>{{ $totalOrdersEnAttente > 0 ? 'En attente de validation' : 'Toutes les commandes sont à jour.' }}</p>
                <a class="admin-queue-link" href="{{ route('admin.orders.index', $totalOrdersEnAttente ? ['status' => 'en attente'] : []) }}">Ouvrir les commandes <i class="ft-arrow-up-right" aria-hidden="true"></i></a>
            </section>

            <section class="admin-overview-metrics" aria-label="Chiffres de la boutique">
                <div class="admin-metric admin-metric-wide">
                    <span>Montant des commandes</span>
                    <strong>{{ $money($totalRevenue) }} <small>DH</small></strong>
                </div>
                <div class="admin-metric">
                    <span>Commandes</span>
                    <strong>{{ number_format($totalOrders, 0, ',', ' ') }}</strong>
                </div>
                <div class="admin-metric">
                    <span>Commandes validées</span>
                    <strong>{{ number_format($totalOrdersValidee, 0, ',', ' ') }}</strong>
                </div>
                <div class="admin-metric">
                    <span>Articles commandés</span>
                    <strong>{{ number_format($totalSalesCount, 0, ',', ' ') }}</strong>
                </div>
            </section>
        </div>

        <div class="admin-overview-grid">
            <section class="card admin-overview-orders" aria-labelledby="admin-recent-title">
                <div class="card-header">
                    <h2 class="card-title" id="admin-recent-title">Commandes récentes</h2>
                    <a class="admin-panel-link" href="{{ route('admin.orders.index') }}">Toutes les commandes <i class="ft-arrow-right" aria-hidden="true"></i></a>
                </div>
                @if ($orders->isNotEmpty())
                    <table class="table admin-order-overview-table">
                        <thead>
                            <tr><th scope="col">Commande</th><th scope="col">Client</th><th scope="col">Statut</th><th scope="col">Total</th><th scope="col"><span class="sr-only">Ouvrir la commande</span></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <th scope="row">
                                        <a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a>
                                        @if ($order->created_at)
                                            <time class="admin-table-meta" datetime="{{ $order->created_at->toIso8601String() }}">{{ $order->created_at->locale('fr')->translatedFormat('j M · H:i') }}</time>
                                        @endif
                                    </th>
                                    <td>
                                        <span>{{ trim($order->prenom . ' ' . $order->nom) ?: 'Client invité' }}</span>
                                        @if ($order->payment_status || $order->shipping_method)
                                            <small class="admin-table-meta">
                                                {{ implode(' · ', array_filter([$order->payment_status, match ($order->shipping_method) {
                                                    'local' => 'Retrait',
                                                    'transport' => 'Livraison',
                                                    'gratuite' => 'Livraison gratuite',
                                                    default => $order->shipping_method,
                                                }])) }}
                                            </small>
                                        @endif
                                    </td>
                                    <td><span class="admin-status admin-status-{{ match ($order->status) {'validée' => 'positive', 'annulée' => 'critical', default => 'pending'} }}">{{ $order->status }}</span></td>
                                    <td class="admin-order-total">{{ $money($order->total_price) }} <small>DH</small></td>
                                    <td><a class="admin-table-open" href="{{ route('admin.orders.show', $order->id) }}" aria-label="Ouvrir la commande {{ $order->id }}"><i class="ft-chevron-right" aria-hidden="true"></i></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="admin-panel-empty"><i class="ft-shopping-bag" aria-hidden="true"></i> Aucune commande pour le moment.</p>
                @endif
            </section>

            <section class="card admin-overview-customers" aria-labelledby="admin-customers-title">
                <div class="card-header">
                    <h2 class="card-title" id="admin-customers-title">Clients récents</h2>
                    <a class="admin-panel-link" href="{{ route('admin.contact.index') }}">Messages <i class="ft-arrow-right" aria-hidden="true"></i></a>
                </div>
                <ul class="admin-customer-list">
                    @forelse ($recentCustomers as $order)
                        @php
                            $customer = trim($order->prenom . ' ' . $order->nom) ?: 'Client invité';
                            $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($customer, 0, 2));
                        @endphp
                        <li>
                            <a href="{{ route('admin.orders.show', $order->id) }}">
                                <span class="admin-customer-avatar" aria-hidden="true">{{ $initials }}</span>
                                <span><strong>{{ $customer }}</strong><small>{{ $order->user_id ? 'Compte client' : 'Commande invitée' }} · #{{ $order->id }}</small></span>
                                <i class="ft-chevron-right" aria-hidden="true"></i>
                            </a>
                        </li>
                    @empty
                        <li class="admin-panel-empty"><i class="ft-users" aria-hidden="true"></i> Aucun client dans les commandes récentes.</li>
                    @endforelse
                </ul>
            </section>

            <section class="card admin-overview-trend" aria-labelledby="admin-monthly-title">
                <div class="card-header">
                    <h2 class="card-title" id="admin-monthly-title">Commandes validées par mois</h2>
                    <span class="admin-table-meta">{{ now()->year }}</span>
                </div>
                <div class="card-body">
                    @if ($yearlySales > 0)
                        <div id="monthly-sales" class="admin-chart-box" aria-label="Histogramme des commandes validées" role="img"></div>
                        <details class="admin-chart-numbers">
                            <summary>Voir les valeurs mensuelles</summary>
                            <dl>
                                @foreach ($monthlySales as $index => $month)
                                    <div><dt>{{ $monthlyLabels[$index] }}</dt><dd>{{ $month['sales'] }}</dd></div>
                                @endforeach
                            </dl>
                        </details>
                    @else
                        <p class="admin-panel-empty mb-0"><i class="ft-bar-chart-2" aria-hidden="true"></i> Aucune commande validée cette année.</p>
                    @endif
                </div>
                <div class="admin-trend-footer">{{ $totalOrdersValidee }} validées <span aria-hidden="true">·</span> {{ $totalOrdersAnnulee }} annulées</div>
            </section>

            <section class="card admin-overview-stock" aria-labelledby="admin-stock-title">
                <div class="card-header">
                    <h2 class="card-title" id="admin-stock-title">État du catalogue</h2>
                    <a class="admin-panel-link" href="{{ route('admin.products.index') }}">Produits <i class="ft-arrow-right" aria-hidden="true"></i></a>
                </div>
                <dl class="admin-stock-numbers">
                    <div><dt>Produits au catalogue</dt><dd>{{ $totalProducts }}</dd></div>
                    <div><dt>En stock</dt><dd>{{ $totalProductsInStock }}</dd></div>
                    <div><dt>Stock bas</dt><dd>{{ $totalProductsLowStock }}</dd></div>
                    <div><dt>En rupture</dt><dd>{{ $totalProductsOutStock }}</dd></div>
                    <div class="admin-stock-value"><dt>Valeur du stock</dt><dd>{{ $money($totalInventoryCost) }} DH</dd></div>
                </dl>
            </section>
        </div>

        <section class="card" aria-labelledby="admin-ranked-title">
            <div class="card-header"><h2 class="card-title" id="admin-ranked-title">Produits les plus commandés</h2></div>
            @if ($mostOrderedProducts->isNotEmpty())
                <div class="table-responsive">
                    <table class="table admin-ranked-table mb-0">
                        <thead><tr><th scope="col">Produit</th><th scope="col">Commandes</th><th scope="col">Quantité vendue</th><th scope="col">Prix</th></tr></thead>
                        <tbody>
                            @foreach ($mostOrderedProducts as $product)
                                <tr>
                                    <th scope="row"><a href="{{ route('admin.products.show', $product->id) }}">{{ $product->name }}</a></th>
                                    <td>{{ $product->order_count }}</td><td>{{ $product->total_quantity }}</td><td class="text-nowrap">{{ $money($product->price) }} DH</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="admin-panel-empty"><i class="ft-box" aria-hidden="true"></i> Aucune vente enregistrée.</p>
            @endif
        </section>
    </div>
@endsection

@section('script')
    @if ($yearlySales > 0)
        <script src="{{ asset('assets/admin/vendors/js/charts/chartist.min.js') }}"></script>
        <script>
            const monthlySales = @json($monthlyCounts);
            new Chartist.Bar('#monthly-sales', {
                labels: @json($monthlyLabels),
                series: [monthlySales]
            }, {
                height: 178,
                low: 0,
                high: Math.max(...monthlySales),
                chartPadding: { right: 10 },
                axisX: { showGrid: false },
                axisY: { onlyInteger: true, offset: 30 }
            }, [
                ['screen and (max-width: 560px)', {
                    axisX: { labelInterpolationFnc: (month, index) => index % 2 === 0 ? month : '' }
                }]
            ]);
        </script>
    @endif
@endsection
