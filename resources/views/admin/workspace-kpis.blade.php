<div class="admin-kpis" aria-label="{{ $label }}">
    @foreach ($metrics as [$metricLabel, $value, $icon])
        <article class="admin-kpi">
            <i class="{{ $icon }}" aria-hidden="true"></i>
            <span>{{ $metricLabel }}</span>
            <strong>{{ $value }}</strong>
        </article>
    @endforeach
</div>
