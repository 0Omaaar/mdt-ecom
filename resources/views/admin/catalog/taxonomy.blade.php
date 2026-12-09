@extends('admin.base')

@section('title', $pageTitle)

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
@endsection

@section('content')
    @php
        $bulk = $group !== 'brands';
        $bulkModal = 'delete-selection-' . $group;
        if ($group === 'subCategories') {
            $records->loadMissing('category');
            $subcategoryCounts = \App\Models\Product::query()
                ->whereIn('subcategory_id', $records->modelKeys())
                ->selectRaw('subcategory_id, count(*) as product_count')
                ->groupBy('subcategory_id')->pluck('product_count', 'subcategory_id');
        } else {
            $records->loadCount($group === 'categories' ? ['products', 'subCategories'] : ['products']);
        }
    @endphp

    <div class="mdt-list-heading">
        @include('admin.workspace-heading', ['title' => $pageTitle, 'description' => $description])
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-{{ $group }}">
            <i class="ft-plus" aria-hidden="true"></i> Ajouter {{ $entityName }}
        </button>
    </div>

    <section class="card mdt-record-panel" aria-labelledby="taxonomy-list-title" data-table-panel>
        <header class="card-header mdt-table-heading">
            <h2 class="card-title" id="taxonomy-list-title">{{ $pageTitle }} <span class="mdt-list-count" data-table-count>{{ $records->count() }}</span></h2>
            @if ($bulk)
                @include('admin.catalog.selection', ['modalId' => $bulkModal])
            @endif
        </header>
        <div class="card-body">
            <p class="alert admin-flash mb-2" role="status" data-table-notice hidden></p>
            <table id="invoices-list" class="table row-grouping mdt-record-table mdt-taxonomy-table"
                data-search-placeholder="{{ $group === 'subCategories' ? 'Nom ou catégorie parente…' : 'Rechercher par nom…' }}"
                @if($bulk) data-bulk-modal="{{ $bulkModal }}" data-table-order="source" @endif>
                <thead>
                    <tr>
                        @if ($bulk)
                            <th scope="col" class="mdt-check-cell" data-orderable="false">
                                <input type="checkbox" data-select-all aria-label="Sélectionner tous les résultats filtrés">
                            </th>
                        @endif
                        <th scope="col">Nom</th>
                        @if ($group === 'subCategories')
                            <th scope="col">Catégorie parente</th>
                        @elseif ($group === 'categories')
                            <th scope="col">Sous-catégories</th>
                        @endif
                        <th scope="col">Produits</th>
                        <th scope="col" data-orderable="false">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $record)
                        <tr data-record-id="{{ $record->id }}" data-delete-dialog="delete-{{ $group }}-{{ $record->id }}">
                            @if ($bulk)
                                <td class="mdt-check-cell"><input type="checkbox" data-select-row value="{{ $record->id }}" aria-label="Sélectionner {{ $record->name }}"></td>
                            @endif
                            <th scope="row" class="mdt-record-identity">
                                <div class="mdt-entity-record">
                                    <span class="mdt-record-image">
                                        @if ($record->image)
                                            <img src="{{ \App\Support\CatalogImages::library($group, $record->image) }}" alt="" loading="lazy">
                                        @else
                                            <i class="{{ $group === 'brands' ? 'ft-tag' : 'ft-layers' }}" aria-hidden="true"></i>
                                        @endif
                                    </span>
                                    <span><strong>{{ $record->name }}</strong>
                                        @if ($group === 'categories')<small class="admin-table-meta">{{ $record->slug }}</small>@endif
                                    </span>
                                </div>
                            </th>
                            @if ($group === 'subCategories')
                                <td class="mdt-record-context" data-mobile-label="Catégorie parente">
                                    @if ($record->category)
                                        <button class="mdt-inline-action" type="button" data-toggle="modal" data-target="#parent-{{ $record->id }}">{{ $record->category->name }}</button>
                                    @else
                                        <span class="text-muted">Non renseignée</span>
                                    @endif
                                </td>
                            @elseif ($group === 'categories')
                                <td class="mdt-record-context" data-mobile-label="Sous-catégories">{{ $record->sub_categories_count }}</td>
                            @endif
                            <td class="mdt-record-count" data-mobile-label="Produits">{{ $subcategoryCounts[$record->id] ?? $record->products_count ?? 0 }}</td>
                            <td class="mdt-record-actions">
                                <div class="mdt-row-actions">
                                    <button type="button" class="btn btn-outline-primary btn-sm" data-toggle="modal" data-target="#edit-{{ $group }}-{{ $record->id }}">
                                        <i class="ft-edit-2" aria-hidden="true"></i> Modifier
                                    </button>
                                    <div class="dropdown">
                                        <button class="btn btn-sm mdt-more-button" type="button" id="{{ $group }}-actions-{{ $record->id }}" data-toggle="dropdown"
                                            aria-label="Autres actions pour {{ $record->name }}" aria-expanded="false" data-boundary="viewport">
                                            <i class="ft-more-horizontal" aria-hidden="true"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="{{ $group }}-actions-{{ $record->id }}">
                                            <a class="dropdown-item" href="{{ route('products', [match ($group) {'categories' => 'category', 'subCategories' => 'subcategory', default => 'brand'} => $group === 'subCategories' ? $record->name : $record->id]) }}">
                                                <i class="ft-external-link" aria-hidden="true"></i> Voir en boutique
                                            </a>
                                            <button class="dropdown-item text-danger" type="button" data-toggle="modal" data-target="#delete-{{ $group }}-{{ $record->id }}">
                                                <i class="ft-trash-2" aria-hidden="true"></i> Supprimer
                                            </button>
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

    @include('admin.catalog.entity-form', ['record' => null])
    @foreach ($records as $record)
        @include('admin.catalog.entity-form', ['record' => $record])
        @include('admin.catalog.entity-delete')
        @if ($group === 'subCategories' && $record->category)
            @include('admin.catalog.parent-category', ['subCategory' => $record])
        @endif
    @endforeach

    @if ($bulk)
        @include('admin.catalog.bulk-delete', [
            'modalId' => $bulkModal,
            'bulkAction' => route('admin.' . $group . '.bulk_destroy'),
            'bulkItems' => mb_strtolower($pageTitle) . ' sélectionnée(s)',
            'bulkMessage' => 'Les produits rattachés à la sélection seront également supprimés. Cette action est irréversible.',
        ])
    @endif
@endsection

@section('script')
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script src="{{ asset('assets/admin/js/mdt-catalog-list.js') }}"></script>
@endsection
