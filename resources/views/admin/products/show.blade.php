@extends('admin.base')

@section('title', $product->name)

@section('head')
    @include('admin.products._styles')
@endsection

@section('content')
    @php
        $gallery = \App\Support\CatalogImages::gallery($product);
        $inStock = $product->stock_status === 'instock';
        $promotions = [
            'selection' => ['Notre sélection', 'ft-bookmark', 'selection'],
            'dayDeals' => ['Offres du jour', 'ft-zap', 'deal'],
            'top_ventes' => ['Meilleures ventes', 'ft-trending-up', 'bestseller'],
            'nouveautes' => ['Nouveautés', 'ft-star', 'new'],
            'best_price' => ['Meilleur prix', 'ft-tag', 'price'],
        ];
    @endphp

    @include('admin.workspace-heading', [
        'title' => $product->name,
        'parents' => ['Produits' => route('admin.products.index')],
        'action' => ['label' => 'Modifier le produit', 'icon' => 'ft-edit-2', 'url' => route('admin.products.edit', $product->id)],
    ])

    <div class="admin-form-layout">
        <div class="admin-form-column">
            <section class="card" aria-labelledby="product-photos">
                <header class="card-header"><h2 class="card-title" id="product-photos">Photos</h2></header>
                <div class="card-body" data-product-gallery>
                    <div class="admin-detail-photo">
                        @include('user.layouts.product-image', ['itemProduct' => $product, 'imageLoading' => 'eager'])
                        @if (count($gallery) > 1)
                            <div class="admin-gallery-controls" data-gallery-controls hidden>
                                <button type="button" data-gallery-step="-1" aria-label="Photo précédente"><i class="ft-chevron-left" aria-hidden="true"></i></button>
                                <button type="button" data-gallery-step="1" aria-label="Photo suivante"><i class="ft-chevron-right" aria-hidden="true"></i></button>
                            </div>
                            <span class="admin-gallery-count" data-gallery-count role="status" aria-atomic="true">1 / {{ count($gallery) }}</span>
                        @endif
                    </div>
                    @if (count($gallery) > 1)
                        <div class="admin-product-gallery" role="group" aria-label="Vues du produit" data-gallery-thumbnails hidden>
                            @foreach ($gallery as $image)
                                <button type="button" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="Afficher la photo {{ $loop->iteration }} sur {{ $loop->count }}">
                                    <img src="{{ $image }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
            <section class="card" aria-labelledby="product-description">
                <header class="card-header"><h2 class="card-title" id="product-description">Description</h2></header>
                <div class="card-body admin-product-text">
                    @if ($product->brief_description)
                        <div class="admin-product-brief">{!! html_entity_decode($product->brief_description) !!}</div>
                    @endif
                    {!! html_entity_decode($product->description ?? '') !!}
                </div>
            </section>
        </div>
        <div class="admin-form-column">
            <section class="card" aria-labelledby="product-summary">
                <header class="card-header"><h2 class="card-title" id="product-summary">Données catalogue</h2></header>
                <dl class="card-body admin-order-details mb-0">
                    <div><dt>Référence (SKU)</dt><dd>{{ $product->sku }}</dd></div>
                    <div><dt>Prix de vente</dt><dd><strong>{{ number_format($product->price, 2, ',', ' ') }} DH</strong></dd></div>
                    @if ($product->old_price)
                        <div><dt>Ancien prix</dt><dd>{{ number_format($product->old_price, 2, ',', ' ') }} DH</dd></div>
                    @endif
                    <div><dt>Disponibilité</dt><dd><span class="badge badge-soft-{{ $inStock ? 'success' : 'danger' }}">{{ $inStock ? 'En stock' : 'Rupture de stock' }}</span></dd></div>
                    <div><dt>Quantité</dt><dd>{{ $product->quantity }}</dd></div>
                    <div><dt>Catégorie</dt><dd>{{ $product->category?->name ?? '—' }}</dd></div>
                    <div><dt>Sous-catégorie</dt><dd>{{ $product->subcategory?->name ?? '—' }}</dd></div>
                    <div><dt>Marque</dt><dd>{{ $product->brand?->name ?? '—' }}</dd></div>
                </dl>
            </section>
            <section class="card" aria-labelledby="product-visibility">
                <header class="card-header"><h2 class="card-title" id="product-visibility">Mise en avant</h2></header>
                <div class="card-body admin-visibility">
                    @forelse (array_filter($promotions, fn ($key) => $product->{$key}, ARRAY_FILTER_USE_KEY) as [$label, $icon, $tone])
                        <span class="admin-promotion admin-promotion-{{ $tone }}"><i class="{{ $icon }}" aria-hidden="true"></i>{{ $label }}</span>
                    @empty
                        <p class="mb-0 text-muted">Ce produit ne figure dans aucune sélection.</p>
                    @endforelse
                </div>
            </section>
            <div class="admin-action-group d-flex flex-wrap align-items-center">
                <a class="btn btn-outline-primary" href="{{ route('product', $product->id) }}"><i class="ft-external-link" aria-hidden="true"></i> Voir en boutique</a>
                <button type="button" class="btn btn-outline-danger" data-toggle="modal" data-target="#deleteProduct{{ $product->id }}"><i class="ft-trash-2" aria-hidden="true"></i> Supprimer</button>
            </div>
        </div>
    </div>

    @include('admin.products.delete')
@endsection

@section('script')
    @if (count($gallery) > 1)
        <script src="{{ asset('assets/admin/js/mdt-product-gallery.js') }}" defer></script>
    @endif
@endsection
