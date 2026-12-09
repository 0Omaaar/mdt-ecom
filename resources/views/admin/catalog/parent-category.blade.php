<div class="modal fade mdt-entity-modal" id="parent-{{ $subCategory->id }}" tabindex="-1" role="dialog"
    aria-labelledby="parent-{{ $subCategory->id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <header class="modal-header">
                <h2 class="modal-title" id="parent-{{ $subCategory->id }}-title">Catégorie parente</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-entity-record">
                    <span class="mdt-record-image">
                        <img src="{{ \App\Support\CatalogImages::library('categories', $subCategory->category->image) }}" alt="">
                    </span>
                    <span><strong>{{ $subCategory->category->name }}</strong><small class="admin-table-meta">{{ $subCategory->category->slug }}</small></span>
                </div>
                <dl class="admin-order-details mt-2 mb-0">
                    <div><dt>Sous-catégories</dt><dd>{{ $subCategory->category->subCategories()->count() }}</dd></div>
                    <div><dt>Produits</dt><dd>{{ $subCategory->category->products()->count() }}</dd></div>
                </dl>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
                <a href="{{ route('products', ['category' => $subCategory->category_id]) }}" class="btn btn-primary">Voir en boutique</a>
            </footer>
        </div>
    </div>
</div>
