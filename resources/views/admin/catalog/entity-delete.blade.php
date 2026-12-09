<div class="modal fade mdt-entity-modal" id="delete-{{ $group }}-{{ $record->id }}" tabindex="-1" role="dialog"
    aria-labelledby="delete-{{ $group }}-{{ $record->id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content" method="POST" action="{{ route('admin.' . $group . '.destroy', $record->id) }}">
            @csrf
            @method('DELETE')
            <header class="modal-header">
                <h2 class="modal-title" id="delete-{{ $group }}-{{ $record->id }}-title">Supprimer {{ $entityName }} ?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-confirm-icon"><i class="ft-trash-2" aria-hidden="true"></i></span>
                    <div><strong>{{ $record->name }}</strong><small class="admin-table-meta">{{ $subcategoryCounts[$record->id] ?? $record->products_count ?? 0 }} produit(s) associé(s)</small></div>
                </div>
                @if ($group === 'brands' && $record->products_count > 0)
                    <p class="mdt-confirm-note">Retirez cette marque des fiches produit qui l’utilisent avant de la supprimer.</p>
                @elseif ($group === 'categories')
                    <p class="mdt-confirm-note">Les sous-catégories et les produits associés seront également supprimés.</p>
                @elseif ($group === 'subCategories')
                    <p class="mdt-confirm-note">Les produits rattachés à cette sous-catégorie seront également supprimés.</p>
                @else
                    <p class="mdt-confirm-note">Cette action est irréversible.</p>
                @endif
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
                @if ($group !== 'brands' || $record->products_count === 0)
                    <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                @endif
            </footer>
        </form>
    </div>
</div>
