@extends('admin.base')

@section('title', 'Vue d’ensemble')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/charts/chartist.css') }}">
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Vue d’ensemble',
        'action' => ['url' => route('admin.products.create'), 'icon' => 'ft-plus', 'label' => 'Ajouter un produit'],
    ])

    @include('admin.workspace-kpis', ['label' => 'Activité de la boutique', 'metrics' => [
        ['Commandes', number_format($totalOrders, 0, ',', ' '), 'ft-shopping-bag'],
        ['En attente', number_format($totalOrdersEnAttente, 0, ',', ' '), 'ft-clock'],
        ['Chiffre d’affaires', number_format($totalRevenue, 2, ',', ' ') . ' DH', 'ft-trending-up'],
        ['Articles commandés', number_format($totalSalesCount, 0, ',', ' '), 'ft-package'],
    ]])

    <section class="card" aria-labelledby="admin-recent-title">
        <div class="card-header">
            <h2 class="card-title" id="admin-recent-title">Commandes récentes</h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-primary btn-sm">Toutes les commandes <i class="ft-arrow-right" aria-hidden="true"></i></a>
        </div>
        <div class="table-responsive">
            <table class="table mb-0" id="recent-orders">
                <thead><tr><th scope="col">Commande</th><th scope="col">Client</th><th scope="col">Statut</th><th scope="col">Paiement</th><th scope="col">Livraison</th><th scope="col">Articles</th><th scope="col">Total</th><th scope="col">Date</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <th scope="row"><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></th>
                            <td>{{ trim($order->prenom . ' ' . $order->nom) }}</td>
                            <td><span class="badge badge-soft-{{ $order->status === 'validée' ? 'success' : ($order->status === 'annulée' ? 'danger' : 'warning') }}">{{ $order->status }}</span></td>
                            <td>{{ $order->payment_status }}</td>
                            <td>{{ $order->shipping_method }}</td>
                            <td>{{ $order->items->count() }}</td>
                            <td class="text-nowrap">{{ $order->total_price }} DH</td>
                            <td class="text-nowrap">{{ $order->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">Aucune commande pour le moment.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="admin-dashboard-grid mb-2">
        <section class="card" aria-labelledby="admin-monthly-title">
            <div class="card-header">
                <h2 class="card-title" id="admin-monthly-title">Commandes validées par mois</h2>
                <span class="text-muted">{{ now()->year }}</span>
            </div>
            <div class="card-body">
                <div id="monthly-sales" class="admin-chart-box" aria-label="Histogramme des commandes validées" role="img"></div>
                <details class="admin-chart-numbers">
                    <summary>Voir les valeurs mensuelles</summary>
                    <dl>
                        @foreach ($monthlySales as $month)
                            <div><dt>{{ $month['month'] }}</dt><dd>{{ $month['sales'] }}</dd></div>
                        @endforeach
                    </dl>
                </details>
            </div>
            <p class="admin-chart-caption">{{ $totalOrdersValidee }} validées · {{ $totalOrdersAnnulee }} annulées</p>
        </section>
        <section class="card" aria-labelledby="admin-ranked-title">
            <div class="card-header"><h2 class="card-title" id="admin-ranked-title">Produits les plus commandés</h2></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th scope="col">Produit</th><th scope="col">Commandes</th><th scope="col">Quantité vendue</th><th scope="col">Prix</th></tr></thead>
                    <tbody>
                        @forelse ($mostOrderedProducts as $product)
                            <tr>
                                <th scope="row"><a href="{{ route('admin.products.show', $product->id) }}">{{ $product->name }}</a></th>
                                <td>{{ $product->order_count }}</td><td>{{ $product->total_quantity }}</td><td class="text-nowrap">{{ $product->price }} DH</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Aucune vente enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @include('admin.workspace-kpis', ['label' => 'État du catalogue', 'metrics' => [
        ['Produits au catalogue', number_format($totalProducts, 0, ',', ' '), 'ft-box'],
        ['En stock', number_format($totalProductsInStock, 0, ',', ' '), 'ft-check-circle'],
        ['Stock bas · Ruptures', number_format($totalProductsLowStock, 0, ',', ' ') . ' · ' . number_format($totalProductsOutStock, 0, ',', ' '), 'ft-alert-circle'],
        ['Valeur du stock', number_format($totalInventoryCost, 2, ',', ' ') . ' DH', 'ft-archive'],
    ]])
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/charts/chartist.min.js') }}"></script>
    <script>
        const monthlySales = @json($monthlySales);
        new Chartist.Bar('#monthly-sales', {
            labels: monthlySales.map(month => month.month),
            series: [monthlySales.map(month => month.sales)]
        }, {
            height: 205,
            low: 0,
            high: Math.max(1, ...monthlySales.map(month => month.sales)),
            chartPadding: { right: 8 },
            axisX: { showGrid: false },
            axisY: { onlyInteger: true, offset: 28 }
        }, [
            ['screen and (max-width: 560px)', {
                axisX: { labelInterpolationFnc: (month, index) => index % 2 === 0 ? month : '' }
            }]
        ]);
    </script>
@endsection
