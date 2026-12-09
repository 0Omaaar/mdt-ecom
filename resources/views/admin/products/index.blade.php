@extends('admin.base')

@section('title', 'Produits')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
@endsection

@section('content')
    @php
        $products->loadMissing(['category', 'subcategory']);
    @endphp
    @include('admin.workspace-heading', [
        'title' => 'Produits',
        'description' => 'Recherchez une fiche, vérifiez le stock ou modifiez le catalogue.',
        'action' => ['label' => 'Ajouter un produit', 'icon' => 'ft-plus', 'url' => route('admin.products.create')],
    ])

    <section class="card mdt-record-panel admin-product-list" aria-labelledby="products-list-title" data-table-panel>
        <header class="card-header mdt-table-heading">
            <h2 class="card-title" id="products-list-title">Catalogue <span class="mdt-list-count" data-table-count>{{ $products->count() }}</span></h2>
            @include('admin.catalog.selection', ['modalId' => 'productBulkDelete'])
        </header>
        <div class="card-body">
            <p class="alert admin-flash mb-2" role="status" data-table-notice hidden></p>
            <div class="mdt-table-filters" data-catalog-filters hidden aria-label="Filtres du catalogue">
                <select class="form-control" aria-label="Filtrer par disponibilité" data-filter-stock>
                    <option value="">Tous les stocks</option>
                    <option value="instock">En stock</option>
                    <option value="outstock">En rupture</option>
                </select>
                <select class="form-control" aria-label="Filtrer par catégorie" data-filter-category>
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories->sortBy('name') as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn mdt-filter-reset" data-clear-filters disabled title="Effacer la recherche et les filtres">
                    <i class="ft-rotate-ccw" aria-hidden="true"></i><span>Réinitialiser</span>
                </button>
            </div>
            <table id="invoices-list" class="table row-grouping mdt-record-table mdt-product-table" data-table-order="source" data-bulk-modal="productBulkDelete"
                data-search-placeholder="Rechercher un produit ou une référence…">
                <thead>
                    <tr>
                        <th scope="col" class="mdt-check-cell" data-orderable="false"><input type="checkbox" id="select-all-products" data-select-all aria-label="Sélectionner tous les résultats filtrés"></th>
                        <th scope="col">Produit</th>
                        <th scope="col">Prix de vente</th>
                        <th scope="col">Disponibilité</th>
                        <th scope="col">Catégorie</th>
                        <th scope="col" data-orderable="false">Actions</th>
                    </tr>
                </thead>
                <tbody id="products-tbody">
                    @foreach ($products as $product)
                        <tr id="product-row-{{ $product->id }}" data-record-id="{{ $product->id }}" data-stock="{{ $product->stock_status }}"
                            data-category="{{ $product->category_id }}" data-delete-dialog="deleteProduct{{ $product->id }}">
                            <td class="mdt-check-cell"><input type="checkbox" class="product-checkbox" data-select-row value="{{ $product->id }}" aria-label="Sélectionner {{ $product->name }}"></td>
                            <th scope="row" class="mdt-record-identity">
                                <a class="mdt-entity-record" href="{{ route('admin.products.show', $product->id) }}">
                                    <span class="mdt-record-image">@include('user.layouts.product-image', ['itemProduct' => $product, 'imageAlt' => ''])</span>
                                    <span><strong>{{ $product->name }}</strong><small class="admin-table-meta">{{ $product->sku }}</small></span>
                                </a>
                            </th>
                            <td class="mdt-record-price" data-order="{{ $product->price }}" data-mobile-label="Prix de vente">
                                <strong>{{ number_format($product->price, 2, ',', ' ') }} <small>DH</small></strong>
                                @if ($product->old_price)<del class="admin-table-meta">{{ number_format($product->old_price, 2, ',', ' ') }} DH</del>@endif
                            </td>
                            <td class="mdt-record-stock" data-order="{{ $product->quantity }}" data-mobile-label="Disponibilité">
                                <span class="admin-status admin-status-{{ $product->stock_status === 'instock' ? 'positive' : 'critical' }}">
                                    {{ $product->stock_status === 'instock' ? 'En stock' : 'Rupture' }}
                                </span>
                                <small class="admin-table-meta">{{ $product->quantity }} {{ $product->quantity === 1 ? 'unité' : 'unités' }}</small>
                            </td>
                            <td class="mdt-record-context" data-mobile-label="Catégorie">
                                {{ $product->category?->name ?? '—' }}
                                @if ($product->subcategory)<small class="admin-table-meta">{{ $product->subcategory->name }}</small>@endif
                            </td>
                            <td class="mdt-record-actions">
                                <div class="mdt-row-actions">
                                    <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.products.edit', $product->id) }}">
                                        <i class="ft-edit-2" aria-hidden="true"></i> Modifier
                                    </a>
                                    <div class="dropdown">
                                        <button type="button" id="product-menu-{{ $product->id }}" class="btn btn-sm mdt-more-button" data-toggle="dropdown"
                                            data-boundary="viewport" aria-expanded="false" aria-label="Autres actions pour {{ $product->name }}">
                                            <i class="ft-more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="product-menu-{{ $product->id }}">
                                            <a class="dropdown-item" href="{{ route('admin.products.show', $product->id) }}"><i class="ft-file-text" aria-hidden="true"></i> Fiche produit</a>
                                            <a class="dropdown-item" href="{{ route('product', $product->id) }}"><i class="ft-external-link" aria-hidden="true"></i> Voir en boutique</a>
                                            <button type="button" class="dropdown-item text-danger" data-toggle="modal" data-target="#deleteProduct{{ $product->id }}"><i class="ft-trash-2" aria-hidden="true"></i> Supprimer</button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    @foreach ($products as $product)
        @include('admin.products.delete')
    @endforeach

    @include('admin.catalog.bulk-delete', [
        'modalId' => 'productBulkDelete',
        'bulkAction' => route('admin.products.bulk_destroy'),
        'bulkItems' => 'produit(s) sélectionné(s)',
        'bulkMessage' => 'Les produits seront retirés du catalogue. Cette action est irréversible.',
    ])
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script src="{{ asset('assets/admin/js/mdt-catalog-list.js') }}"></script>
@endsection
