@php
    $isEdit = $mode === 'edit';
    $formId = $isEdit ? 'editProductForm' : 'createProductForm';
    $actionUrl = $isEdit ? route('admin.products.update', $product->id) : route('admin.products.store');
    $selectedCategory = old('category_id', $product->category_id ?? '');
    $selectedSubcategory = old('subcategory_id', $product->subcategory_id ?? '');
    $selectedBrand = old('brand_id', $product->brand_id ?? '');
@endphp

<form class="form product-form" id="{{ $formId }}" enctype="multipart/form-data" method="POST" action="{{ $actionUrl }}"
    @unless($isEdit) data-upload-url="{{ route('upload') }}" data-revert-url="{{ route('delete') }}" @endunless>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <nav class="mdt-form-nav" aria-label="Sections de la fiche produit">
        <a href="#product-identity"><i class="ft-file-text" aria-hidden="true"></i> Informations</a>
        <a href="#product-media"><i class="ft-image" aria-hidden="true"></i> Photos</a>
        <a href="#product-stock"><i class="ft-tag" aria-hidden="true"></i> Prix et stock</a>
        <a href="#product-classification"><i class="ft-layers" aria-hidden="true"></i> Classement</a>
    </nav>
    <div class="admin-form-layout">
        <div class="admin-form-column">
            <section class="card" aria-labelledby="product-identity">
                <header class="card-header"><h2 class="card-title" id="product-identity">Informations produit</h2></header>
                <div class="card-body">
                    <div class="form-group">
                        <label for="{{ $formId }}_name">Nom du produit</label>
                        <input type="text" id="{{ $formId }}_name" class="form-control" name="name" value="{{ old('name', $product->name ?? '') }}" maxlength="255" required>
                    </div>
                    <div class="form-group">
                        <label for="{{ $formId }}_brief_description">Résumé <small class="text-muted">(facultatif)</small></label>
                        <textarea id="{{ $formId }}_brief_description" class="form-control js-editor-brief" name="brief_description" rows="2">{{ old('brief_description', $product->brief_description ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label for="{{ $formId }}_description">Description</label>
                        <textarea id="{{ $formId }}_description" class="form-control js-editor-full" name="description" rows="6" aria-describedby="description-error" required>{{ old('description', $product->description ?? '') }}</textarea>
                        <p class="admin-field-error mt-1 mb-0" id="description-error" role="alert" hidden>Renseignez la description du produit.</p>
                    </div>
                </div>
            </section>

            <section class="card" aria-labelledby="product-media">
                <header class="card-header"><h2 class="card-title" id="product-media">Photos du produit</h2></header>
                <div class="card-body admin-image-fields">
                    <div class="form-group mb-0">
                        <label for="{{ $formId }}_image">Photo principale</label>
                        <div class="image-drop">
                            @if ($isEdit)
                                <div id="{{ $formId }}_oldImagePreview" class="admin-cover-preview mb-1">
                                    @include('user.layouts.product-image', ['itemProduct' => $product, 'imageAlt' => 'Photo principale actuelle'])
                                </div>
                            @endif
                            <input type="file" id="{{ $formId }}_image" name="image" accept="image/*"
                                class="form-control-file js-image-input" data-preview-target="{{ $formId }}_newImagePreview"
                                data-old-target="{{ $formId }}_oldImagePreview" aria-describedby="{{ $formId }}_image_hint"
                                @unless($isEdit) required @endunless>
                            <small class="form-text text-muted" id="{{ $formId }}_image_hint">Affichée dans le catalogue, le panier et sur la fiche produit.</small>
                            <div id="{{ $formId }}_newImagePreview" class="admin-cover-preview mt-1"></div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label for="{{ $formId }}_images">Galerie <small class="text-muted">(facultatif)</small></label>
                        <div class="image-drop">
                            @if ($isEdit && $images->isNotEmpty())
                                <ul class="admin-edit-images" data-gallery-items>
                                    @foreach ($images as $img)
                                        <li>
                                            <img src="{{ \App\Support\CatalogImages::productFile($product, $img->path) ?? asset(\App\Support\CatalogImages::PLACEHOLDER) }}" alt="Photo {{ $loop->iteration }} du produit" loading="lazy">
                                            <button type="button" class="btn btn-sm btn-outline-danger js-delete-product-image"
                                                data-delete-url="{{ route('admin.products.image.destroy', [$product->id, $img->id]) }}"
                                                aria-label="Supprimer la photo {{ $loop->iteration }}"><i class="ft-trash-2" aria-hidden="true"></i></button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <input type="file" id="{{ $formId }}_images" name="images[]" accept="image/*" multiple
                                class="form-control-file js-images-input" data-preview-target="{{ $formId }}_newImagesPreview">
                            <div id="{{ $formId }}_newImagesPreview" class="admin-edit-images mt-1" aria-label="Aperçu des nouvelles photos"></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="admin-form-column">
            <section class="card" aria-labelledby="product-stock">
                <header class="card-header"><h2 class="card-title" id="product-stock">Prix et stock</h2></header>
                <div class="card-body">
                    <div class="admin-form-pair">
                        <div class="form-group">
                            <label for="{{ $formId }}_price">Prix de vente (DH)</label>
                            <input type="number" step="0.01" min="0" id="{{ $formId }}_price" class="form-control" name="price" value="{{ old('price', $product->price ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="{{ $formId }}_old_price">Ancien prix (DH)</label>
                            <input type="number" step="0.01" min="0" id="{{ $formId }}_old_price" class="form-control" name="old_price" value="{{ old('old_price', $product->old_price ?? '') }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="{{ $formId }}_sku">Référence (SKU)</label>
                        <input type="text" id="{{ $formId }}_sku" class="form-control" name="sku" value="{{ old('sku', $product->sku ?? '') }}" maxlength="255" required>
                    </div>
                    <div class="admin-form-pair">
                        <div class="form-group mb-0">
                            <label for="{{ $formId }}_stock_status">Disponibilité</label>
                            <select id="{{ $formId }}_stock_status" class="form-control" name="stock_status" required>
                                <option value="instock" @selected(old('stock_status', $product->stock_status ?? 'instock') === 'instock')>En stock</option>
                                <option value="outstock" @selected(old('stock_status', $product->stock_status ?? 'instock') === 'outstock')>Rupture de stock</option>
                            </select>
                        </div>
                        <div class="form-group mb-0">
                            <label for="{{ $formId }}_quantity">Quantité</label>
                            <input type="number" min="0" step="1" id="{{ $formId }}_quantity" class="form-control" name="quantity" value="{{ old('quantity', $product->quantity ?? '') }}" required>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card" aria-labelledby="product-classification">
                <header class="card-header"><h2 class="card-title" id="product-classification">Classement et visibilité</h2></header>
                <div class="card-body">
                    <div class="form-group">
                        <label for="{{ $formId }}_category_id">Catégorie</label>
                        <select id="{{ $formId }}_category_id" class="form-control js-category-select" name="category_id" required>
                            <option value="">Choisir une catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($selectedCategory == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="{{ $formId }}_subcategory_id">Sous-catégorie</label>
                        <select id="{{ $formId }}_subcategory_id" class="form-control js-subcategory-select" name="subcategory_id">
                            <option value="">Aucune</option>
                            @foreach ($subCategories as $subCategory)
                                <option value="{{ $subCategory->id }}" data-category="{{ $subCategory->category_id }}" @selected($selectedSubcategory == $subCategory->id)>{{ $subCategory->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="{{ $formId }}_brand_id">Marque</label>
                        <select id="{{ $formId }}_brand_id" class="form-control" name="brand_id">
                            <option value="">Aucune</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}" @selected($selectedBrand == $brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <fieldset class="admin-form-flags">
                        <legend>Mise en avant</legend>
                        @foreach (['selection' => 'Notre sélection', 'dayDeals' => 'Offres du jour', 'top_ventes' => 'Meilleures ventes', 'nouveautes' => 'Nouveautés', 'best_price' => 'Meilleur prix'] as $name => $label)
                            <label class="form-check-modern">
                                <input type="checkbox" name="{{ $name }}" @checked(old($name, $isEdit && $product->{$name}))>
                                {{ $label }}
                            </label>
                        @endforeach
                    </fieldset>
                </div>
            </section>
        </div>
    </div>

    <div class="admin-form-actions" data-form-actions>
        <p class="admin-field-error mr-auto mb-0" data-product-error role="alert" tabindex="-1" hidden></p>
        <span class="sr-only" data-product-status role="status"></span>
        <a href="{{ $isEdit ? route('admin.products.show', $product->id) : route('admin.products.index') }}" class="btn btn-outline-primary">Annuler</a>
        <button class="btn btn-primary js-submit-btn" type="submit"><i class="ft-check" aria-hidden="true"></i> {{ $isEdit ? 'Enregistrer les modifications' : 'Ajouter le produit' }}</button>
    </div>
</form>

@if ($isEdit && $images->isNotEmpty())
    <div class="modal fade mdt-entity-modal" id="gallery-photo-delete" tabindex="-1" role="dialog" aria-labelledby="gallery-photo-delete-title" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <header class="modal-header">
                    <h2 id="gallery-photo-delete-title" class="modal-title">Retirer cette photo ?</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </header>
                <div class="modal-body">
                    <div class="mdt-confirm-record"><span class="mdt-record-image"><img alt="" data-photo-to-delete></span><strong>Photo de la galerie</strong></div>
                    <p class="mdt-confirm-note">La photo sera retirée au moment de la confirmation.</p>
                    <p class="admin-field-error mt-1 mb-0" data-photo-delete-error hidden role="alert"></p>
                </div>
                <footer class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" data-confirm-photo-delete>Retirer la photo</button>
                </footer>
            </div>
        </div>
    </div>
@endif
