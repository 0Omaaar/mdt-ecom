@php
    $peak = max(array_column($monthly['months'], 'count'));
    $scale = max(1, $peak);
    $selected = array_search($peak, array_column($monthly['months'], 'count'));
@endphp
<div class="admin-year-report" data-year-report data-year="{{ $monthly['year'] }}" data-metric="{{ $monthly['metric'] }}">
    <div class="admin-year-reading">
        <strong data-month-value>{{ number_format($monthly['months'][$selected]['count'], 0, ',', ' ') }}</strong>
        <div><span>{{ $monthly['label'] }}</span><span data-month-label>{{ $monthly['months'][$selected]['label'] }} {{ $monthly['year'] }}</span></div>
    </div>
    <div class="admin-monthly-chart">
        <div class="admin-month-axis" aria-hidden="true"><span>{{ number_format($scale, 0, ',', ' ') }}</span><span>0</span></div>
        <div class="admin-month-bars" role="group" aria-label="{{ $monthly['label'] }} par mois en {{ $monthly['year'] }}">
            @foreach ($monthly['months'] as $month)
                <button type="button" class="admin-month" data-month="{{ $month['label'] }} {{ $monthly['year'] }}" data-value="{{ number_format($month['count'], 0, ',', ' ') }}"
                    aria-label="{{ $month['label'] }} {{ $monthly['year'] }}, {{ $month['count'] }} {{ mb_strtolower($monthly['label']) }}"
                    aria-pressed="{{ $loop->index === $selected ? 'true' : 'false' }}" style="--month-bar: {{ $month['count'] / $scale * 100 }}%">
                    <span class="admin-month-track" aria-hidden="true"><span class="admin-month-bar"></span></span>
                    <span class="admin-month-label" aria-hidden="true">{{ $month['short'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
    @unless ($peak)<p class="admin-year-empty mb-0">Aucune donnée enregistrée pour cet indicateur en {{ $monthly['year'] }}.</p>@endunless
    <details class="admin-chart-numbers">
        <summary>Voir les valeurs par mois</summary>
        <dl>
            @foreach ($monthly['months'] as $month)
                <div><dt>{{ $month['label'] }}</dt><dd>{{ number_format($month['count'], 0, ',', ' ') }}</dd></div>
            @endforeach
        </dl>
    </details>
</div>
