@extends('admin.base')

@section('title', 'Statistiques de fréquentation')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/charts/chartist.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/mdt-analytics.css') }}">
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

    <form action="{{ route('admin.analytics') }}" method="GET" class="card card-body admin-filter-form mb-2" aria-label="Période des statistiques de détail">
        <input type="hidden" name="year" value="{{ $monthly['year'] }}" data-current-year>
        <input type="hidden" name="metric" value="{{ $monthly['metric'] }}" data-current-metric>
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


    <section class="card mb-2" aria-labelledby="analytics-year-title" data-year-panel>
        <div class="card-header admin-year-header">
            <h2 class="card-title" id="analytics-year-title">Fréquentation par mois</h2>
            <form method="GET" action="{{ route('admin.analytics') }}" data-year-form data-endpoint="{{ route('admin.analytics.year') }}">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <label for="analytics-year">Année
                    <select id="analytics-year" name="year" class="form-control">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected($year === $monthly['year'])>{{ $year }}</option>
                        @endforeach
                    </select>
                </label>
                <label for="analytics-metric">Indicateur
                    <select id="analytics-metric" name="metric" class="form-control">
                        @foreach ($metrics as $metric => $label)
                            <option value="{{ $metric }}" @selected($metric === $monthly['metric'])>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="btn btn-outline-primary">Afficher</button>
            </form>
        </div>
        <div class="card-body">
            <p class="admin-field-error" data-year-status role="status" hidden></p>
            <div data-year-chart>@include('admin.analytics.months')</div>
        </div>
    </section>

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

    <div class="admin-dashboard-grid admin-analytics-feeds">
        @include('admin.analytics.feed', ['feed' => 'top_pages', 'rows' => $topPages])
        @include('admin.analytics.feed', ['feed' => 'visitors', 'rows' => $recentVisitors])
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/admin/js/mdt-analytics.js') }}" defer></script>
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
