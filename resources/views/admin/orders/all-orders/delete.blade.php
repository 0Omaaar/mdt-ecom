<div class="modal fade mdt-entity-modal" id="delete{{ $order->id }}" tabindex="-1" role="dialog" aria-labelledby="delete-order-{{ $order->id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content" method="POST" action="{{ route('admin.orders.delete', $order->id) }}">
            @csrf
            @method('DELETE')
            <header class="modal-header">
                <h2 class="modal-title" id="delete-order-{{ $order->id }}-title">Supprimer la commande ?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-confirm-icon"><i class="ft-trash-2" aria-hidden="true"></i></span>
                    <div><strong>Commande #{{ $order->id }}</strong><small class="admin-table-meta">{{ trim($order->prenom . ' ' . $order->nom) ?: $order->email }}</small></div>
                </div>
                <p class="mdt-confirm-note">Cette action est irréversible.</p>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer la commande</button>
            </footer>
        </form>
    </div>
</div>
