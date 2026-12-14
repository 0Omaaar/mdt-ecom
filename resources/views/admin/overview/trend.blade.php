<section class="card admin-overview-trend" aria-labelledby="admin-monthly-title">
    <header class="card-header">
        <h2 class="card-title" id="admin-monthly-title">Commandes validées par mois</h2>
        <span class="admin-table-meta">{{ $dashboardDate->year }}</span>
    </header>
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
    <div class="admin-trend-footer">Toutes périodes <span aria-hidden="true">·</span> Validées {{ $totalOrdersValidee }} <span aria-hidden="true">·</span> Annulées {{ $totalOrdersAnnulee }}</div>
</section>
