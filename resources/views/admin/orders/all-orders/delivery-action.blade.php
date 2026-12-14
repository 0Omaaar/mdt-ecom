@php($nextStage = $order->nextDeliveryStage())

@if ($nextStage)
    <form method="POST" action="{{ route('admin.orders.delivery', $order) }}" class="admin-delivery-action">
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
    <form method="POST" action="{{ route('admin.orders.validate', $order) }}" class="admin-delivery-action">
        @csrf
        @method('PATCH')
        <button class="btn btn-primary" type="submit"><i class="ft-check" aria-hidden="true"></i> Valider la commande</button>
    </form>
@endif
