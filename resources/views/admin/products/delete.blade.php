<div class="modal fade mdt-entity-modal" id="deleteProduct{{ $product->id }}" tabindex="-1" role="dialog"
    aria-labelledby="delete-product-title-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content" method="POST" action="{{ route('admin.products.destroy', $product->id) }}">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h2 class="modal-title" id="delete-product-title-{{ $product->id }}">Supprimer ce produit ?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-record-image">@include('user.layouts.product-image', ['itemProduct' => $product])</span>
                    <div><strong>{{ $product->name }}</strong><small class="admin-table-meta">{{ $product->sku }}</small></div>
                </div>
                <p class="mdt-confirm-note">Le produit sera retiré du catalogue. Cette action est irréversible.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer le produit</button>
            </div>
        </form>
    </div>
</div>
