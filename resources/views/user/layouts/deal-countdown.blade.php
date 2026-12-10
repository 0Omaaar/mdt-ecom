@php
    $deadline = now('Africa/Casablanca')->addDay()->startOfDay();
    $secondsLeft = max(0, $deadline->getTimestamp() - now()->getTimestamp());
    $hours = intdiv($secondsLeft, 3600);
    $minutes = intdiv($secondsLeft % 3600, 60);
    $seconds = $secondsLeft % 60;
@endphp
<div class="store-countdown" data-countdown="{{ $deadline->getTimestampMs() }}" role="timer"
    aria-label="{{ $hours }} heures, {{ $minutes }} minutes et {{ $seconds }} secondes avant la fin de la journée">
    <div class="store-countdown-copy" aria-hidden="true"><i class="far fa-clock"></i><span>Fin de la journée</span></div>
    <div class="store-countdown-units" aria-hidden="true">
        <span><strong data-countdown-hours>{{ sprintf('%02d', $hours) }}</strong><small>h</small></span>
        <span><strong data-countdown-minutes>{{ sprintf('%02d', $minutes) }}</strong><small>min</small></span>
        <span><strong data-countdown-seconds>{{ sprintf('%02d', $seconds) }}</strong><small>s</small></span>
    </div>
</div>
