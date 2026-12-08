@extends('admin.base')

@section('title', 'Produits')

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    @include('admin.products._styles')
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Produits',
        'description' => 'Retrouvez les prix, la disponibilité et les fiches du catalogue.',
        'action' => ['label' => 'Ajouter un produit', 'icon' => 'ft-plus', 'url' => route('admin.products.create')],
    ])

    <div class="card admin-product-list">
        <div class="card-header">
            <h2 class="card-title">Catalogue <span class="badge badge-soft-primary ml-1" id="product-count">{{ $products->count() }}</span></h2>
            <div class="admin-product-selection" id="bulk-actions-bar" hidden>
                <span role="status"><strong id="selected-count">0</strong> sélectionné(s)</span>
                <button type="button" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#productBulkDelete">
                    <i class="ft-trash-2" aria-hidden="true"></i> Supprimer la sélection
                </button>
            </div>
        </div>
        <div class="card-body">
            <p id="product-list-status" class="alert mb-2" role="status" hidden></p>
            <div class="table-responsive">
                <table id="invoices-list" class="table table-hover row-grouping admin-product-table">
                    <thead>
                        <tr>
                            <th scope="col" data-orderable="false"><input type="checkbox" id="select-all-products" aria-label="Sélectionner tous les résultats filtrés"></th>
                            <th scope="col">Produit</th>
                            <th scope="col">Prix</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Catégorie</th>
                            <th scope="col" data-orderable="false">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="products-tbody">
                        @foreach ($products as $product)
                            <tr id="product-row-{{ $product->id }}" data-product-id="{{ $product->id }}">
                                <td><input type="checkbox" class="product-checkbox" aria-label="Sélectionner {{ $product->name }}" value="{{ $product->id }}"></td>
                                <th scope="row">
                                    <a class="admin-product-record" href="{{ route('admin.products.show', $product->id) }}">
                                        @include('user.layouts.product-image', ['itemProduct' => $product, 'imageClass' => 'product-thumb', 'imageAlt' => ''])
                                        <span><strong>{{ $product->name }}</strong><small>{{ $product->sku }}</small></span>
                                    </a>
                                </th>
                                <td class="text-nowrap" data-order="{{ $product->price }}"><strong>{{ number_format($product->price, 2, ',', ' ') }} DH</strong></td>
                                <td class="text-nowrap" data-order="{{ $product->quantity }}">
                                    <span class="badge badge-soft-{{ $product->stock_status === 'instock' ? 'success' : 'danger' }}">{{ $product->stock_status === 'instock' ? 'En stock' : 'Rupture' }}</span>
                                    <small class="d-block text-muted">{{ $product->quantity }} en inventaire</small>
                                </td>
                                <td>{{ $product->category?->name ?? '—' }}
                                    @if ($product->subcategory)<small class="d-block text-muted">{{ $product->subcategory->name }}</small>@endif
                                </td>
                                <td>
                                    <div class="admin-product-actions">
                                        <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.products.edit', $product->id) }}">Modifier</a>
                                        <div class="dropdown">
                                            <button type="button" id="product-menu-{{ $product->id }}" class="btn btn-sm admin-product-more" data-toggle="dropdown"
                                                data-boundary="viewport" aria-expanded="false" aria-label="Autres actions pour {{ $product->name }}">
                                                <i class="ft-more-horizontal" aria-hidden="true"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="product-menu-{{ $product->id }}">
                                                <a class="dropdown-item" href="{{ route('admin.products.show', $product->id) }}">Fiche produit</a>
                                                <a class="dropdown-item" href="{{ route('product', $product->id) }}">Voir en boutique</a>
                                                <button type="button" class="dropdown-item text-danger" data-toggle="modal" data-target="#deleteProduct{{ $product->id }}">Supprimer</button>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @foreach ($products as $product)
        @include('admin.products.delete')
    @endforeach

    <div class="modal fade" id="productBulkDelete" tabindex="-1" role="dialog" aria-labelledby="productBulkDeleteTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form class="modal-content" method="POST" action="{{ route('admin.products.bulk_destroy') }}">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title" id="productBulkDeleteTitle">Supprimer la sélection ?</h2>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0"><strong data-delete-count></strong> produit(s) seront retirés du catalogue. Cette action est irréversible.</p>
                    <p class="admin-field-error mt-1 mb-0" data-bulk-error role="alert" hidden></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer la sélection</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/forms/icheck/icheck.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script src="{{ asset('assets/admin/js/mdt-product-list.js') }}"></script>
@endsection
