<x-admin.dialog :id="'order-preview-' . $order->id" :title="'Commande #' . $order->id" :drawer="true">
    <dl class="admin-order-details admin-order-preview">
        <div><dt>Client</dt><dd>{{ trim($order->prenom . ' ' . $order->nom) ?: 'Client invité' }}</dd></div>
        <div><dt>Suivi</dt><dd>{{ $order->deliveryLabel() }}</dd></div>
        <div><dt>Paiement</dt><dd>{{ $order->payment_status ?: '—' }}</dd></div>
        <div><dt>Total</dt><dd>{{ number_format($order->total_price, 2, ',', ' ') }} DH</dd></div>
    </dl>
    @include('admin.orders.all-orders.delivery-action')
    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-primary admin-order-preview-link">Ouvrir la commande complète <i class="ft-arrow-right" aria-hidden="true"></i></a>
</x-admin.dialog>
