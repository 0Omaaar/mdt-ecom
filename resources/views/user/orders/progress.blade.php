@php
    $stage = $order->deliveryStage();
    $steps = $order->deliverySteps();
    $position = array_search($stage, $steps, true);
@endphp
<p class="mdt-order-cancelled" data-order-cancelled @if($stage !== 'cancelled') hidden @endif>Cette commande a été annulée.</p>
<ol class="mdt-order-progress" aria-label="Étapes de la commande" data-order-progress @if($stage === 'cancelled') hidden @endif>
    @foreach ($steps as $step)
        <li data-delivery-step="{{ $step }}" @class(['is-complete' => $position !== false && $loop->index < $position, 'is-current' => $step === $stage])
            @if($step === $stage) aria-current="step" @endif>
            <span class="mdt-order-step-point" aria-hidden="true"></span><span>{{ $order->deliveryLabel($step) }}</span>
        </li>
    @endforeach
</ol>
