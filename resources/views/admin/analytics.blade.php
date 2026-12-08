@extends('admin.base')

@section('title', 'Statistiques de fréquentation')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/charts/chartist.css') }}">
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Statistiques de fréquentation',
        'action' => [
            'url' => route('admin.analytics.export', ['start_date' => $startDate, 'end_date' => $endDate]),
            'icon' => 'ft-download',
            'label' => 'Exporter en CSV',
        ],
    ])

    <form action="{{ route('admin.analytics') }}" method="GET" class="card card-body admin-filter-form mb-2" aria-label="Période des statistiques">
        <label>Début de période<input type="date" name="start_date" class="form-control" value="{{ $startDate }}"></label>
        <label>Fin de période<input type="date" name="end_date" class="form-control" value="{{ $endDate }}"></label>
        <button type="submit" class="btn btn-primary"><i class="ft-filter" aria-hidden="true"></i> Appliquer</button>
    </form>

    @include('admin.workspace-kpis', ['label' => 'Statistiques pour la période sélectionnée', 'metrics' => [
        ['Visites', $totalVisits, 'ft-activity'],
        ['Visiteurs uniques', $uniqueVisitors, 'ft-users'],
        ['Pages consultées', $totalPageViews, 'ft-file-text'],
        ['Demandes de contact', $totalSubmissions, 'ft-mail'],
    ]])

    <div class="admin-dashboard-grid mb-2">
        <section class="card" aria-labelledby="admin-traffic-title">
            <div class="card-header"><h2 class="card-title" id="admin-traffic-title">Évolution des visites</h2></div>
            <div class="card-body">
                @if (!empty($chartVisits))
                    <div id="visitsLineChart" class="admin-chart-box" role="img" aria-label="Courbe des visites par jour"></div>
                    <details class="admin-chart-numbers">
                        <summary>Voir les valeurs par jour</summary>
                        <dl>
                            @foreach ($chartDates as $index => $date)
                                <div><dt>{{ $date }}</dt><dd>{{ $chartVisits[$index] }}</dd></div>
                            @endforeach
                        </dl>
                    </details>
                @else
                    <p class="admin-data-empty">Aucune visite pour cette période.</p>
                @endif
            </div>
        </section>
        <section class="card" aria-labelledby="admin-countries-title">
            <div class="card-header"><h2 class="card-title" id="admin-countries-title">Visites par pays</h2></div>
            <div class="card-body">
                @if (!empty($countryData))
                    <ol class="admin-country-list">
                        @foreach ($countryLabels as $index => $country)
                            <li>
                                <div><span>{{ $country ?: 'Pays inconnu' }}</span><strong>{{ $countryData[$index] }}</strong></div>
                                <meter min="0" max="{{ max($countryData) }}" value="{{ $countryData[$index] }}" aria-label="{{ $country ?: 'Pays inconnu' }}"></meter>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="admin-data-empty">Aucun pays enregistré pour cette période.</p>
                @endif
            </div>
        </section>
    </div>

    @include('admin.workspace-kpis', ['label' => 'Activité récente', 'metrics' => [
        ['En ligne · 5 dernières minutes', $onlineVisitors, 'ft-wifi'],
        ['Visites aujourd’hui', $todayVisits, 'ft-clock'],
        ['Visites cette semaine', $thisWeekVisits, 'ft-calendar'],
        ['Visites ce mois-ci', $thisMonthVisits, 'ft-bar-chart-2'],
    ]])

    <div class="admin-dashboard-grid">
        <section class="card" aria-labelledby="admin-pages-title">
            <div class="card-header"><h2 class="card-title" id="admin-pages-title">Pages les plus visitées</h2></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th scope="col">Page</th><th scope="col">Vues</th></tr></thead>
                    <tbody>
                        @forelse ($topPages as $page)
                            <tr>
                                <th scope="row" class="admin-url"><a href="{{ $page->url }}" target="_blank" rel="noopener">{{ $page->page_title ?: $page->url }}</a><small>{{ $page->url }}</small></th>
                                <td>{{ $page->views }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center">Aucune page pour la période sélectionnée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($topPages->hasPages())
                <div class="card-body">{{ $topPages->links('pagination::bootstrap-4') }}</div>
            @endif
        </section>
        <section class="card" aria-labelledby="admin-recent-traffic-title">
            <div class="card-header"><h2 class="card-title" id="admin-recent-traffic-title">Visiteurs récents</h2></div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th scope="col">Pays / Ville</th><th scope="col">Adresse IP</th><th scope="col">Date</th><th scope="col">Pages</th></tr></thead>
                    <tbody>
                        @forelse ($recentVisitors as $visitor)
                            <tr>
                                <th scope="row">{{ $visitor->country ?: '—' }} @if($visitor->city && $visitor->city !== 'Unknown')<small class="d-block">{{ $visitor->city }}</small>@endif</th>
                                <td><code>{{ $visitor->ip_address }}</code></td>
                                <td>{{ $visitor->created_at->diffForHumans() }}</td>
                                <td>{{ $visitor->page_views_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center">Aucun visiteur enregistré.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($recentVisitors->hasPages())
                <div class="card-body">{{ $recentVisitors->links('pagination::bootstrap-4') }}</div>
            @endif
        </section>
    </div>
@endsection

@section('script')
    @if (!empty($chartVisits))
        <script src="{{ asset('assets/admin/vendors/js/charts/chartist.min.js') }}"></script>
        <script>
            const visitDates = @json($chartDates);
            new Chartist.Line('#visitsLineChart', {
                labels: visitDates,
                series: [@json($chartVisits)]
            }, {
                height: 205,
                low: 0,
                showArea: true,
                lineSmooth: false,
                chartPadding: { right: 12 },
                axisX: { labelInterpolationFnc: (day, index) => index % Math.max(1, Math.ceil(visitDates.length / 8)) === 0 ? day : '' },
                axisY: { onlyInteger: true, offset: 28 }
            });
        </script>
    @endif
@endsection
