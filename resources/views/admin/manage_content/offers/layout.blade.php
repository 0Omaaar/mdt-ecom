@extends('admin.base')

@php
    $pageTitle = 'Offre vedette ' . $slot;
    $metadata = $offer->optional_content_3 ?? [];
    $customImage = $offer->customImage();
    $text = fn ($field, $current) => is_scalar(old($field, $current)) ? old($field, $current) : null;
    $currentProduct = $text('product_id', $offer->content);
@endphp

@section('title', $pageTitle)

@section('head')
    <link rel="stylesheet" href="{{ asset('assets/mdt-home-offers.css') }}">
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => $pageTitle,
        'parents' => ['Page d’accueil' => route('admin.content.index')],
        'action' => ['url' => route('home') . '#offres-vedettes', 'icon' => 'ft-external-link', 'label' => 'Voir sur l’accueil'],
    ])

    <div class="offer-editor" data-offer-editor
        data-placeholder="{{ asset(\App\Support\CatalogImages::PLACEHOLDER) }}"
        data-custom-image="{{ $customImage }}"
        data-default-button="{{ \App\Models\HomepageOffer::DEFAULT_BUTTON }}">
        <section class="card" aria-labelledby="offer-settings">
            <header class="card-header"><h2 class="card-title" id="offer-settings">Contenu de l’offre</h2></header>
            <form class="card-body" method="POST" enctype="multipart/form-data" action="{{ route('admin.content.offer' . $slot . '.path-product') }}" data-offer-form>
                @csrf
                <div class="form-group">
                    <label for="offer-product">Produit associé</label>
                    <select name="product_id" id="offer-product" class="form-control" aria-describedby="offer-product-help">
                        <option value="">Choisir un produit</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-name="{{ $product->name }}"
                                data-image="{{ \App\Support\CatalogImages::thumbnail($product) }}"
                                data-discount="{{ \App\Models\HomepageOffer::productDiscount($product) }}"
                                data-price-cents="{{ \App\Support\StorefrontPricing::cents($product->price) }}"
                                data-other-discount="{{ (string) $otherOffer?->content === (string) $product->id ? $otherOffer->configuredDiscount() : 0 }}"
                                @selected((string) $currentProduct === (string) $product->id)>{{ $product->name }} · {{ $product->sku }}</option>
                        @endforeach
                    </select>
                    <small id="offer-product-help" class="form-text text-muted">Sans produit associé, l’offre est masquée sur l’accueil.</small>
                    @error('product_id')<p class="offer-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="offer-title">Titre de l’offre</label>
                    <input id="offer-title" name="title" class="form-control" maxlength="110" value="{{ $text('title', $offer->optional_content_1) }}" placeholder="Nom du produit par défaut">
                    @error('title')<p class="offer-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="form-group">
                    <label for="offer-description">Texte de l’offre</label>
                    <textarea id="offer-description" name="description" class="form-control" maxlength="180" rows="2">{{ $text('description', $offer->optional_content_2) }}</textarea>
                    @error('description')<p class="offer-field-error">{{ $message }}</p>@enderror
                </div>
                <div class="offer-editor-fields">
                    <div class="form-group">
                        <label for="offer-discount">Remise sur le prix de vente (%)</label>
                        <input id="offer-discount" name="discount" type="number" min="0" max="100" step="1" inputmode="numeric"
                            class="form-control" value="{{ $text('discount', $metadata['discount'] ?? null) }}" placeholder="Aucune remise supplémentaire" aria-describedby="offer-discount-help">
                        <small id="offer-discount-help" class="form-text text-muted">La remise s’applique à la fiche produit et au panier. Vide ou 0 laisse le prix de vente tel quel. Si le produit figure dans deux offres, la remise la plus forte s’applique.</small>
                        @error('discount')<p class="offer-field-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="form-group">
                        <label for="offer-button">Texte du bouton</label>
                        <input id="offer-button" name="button" class="form-control" maxlength="45" value="{{ $text('button', $metadata['button'] ?? null) }}" placeholder="{{ \App\Models\HomepageOffer::DEFAULT_BUTTON }}">
                        @error('button')<p class="offer-field-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="form-group offer-editor-image">
                    <label for="offer-image">Visuel personnalisé</label>
                    <input id="offer-image" name="image" type="file" class="form-control-file" accept="image/jpeg,image/png,image/webp"
                        aria-describedby="offer-image-help">
                    <small id="offer-image-help" class="form-text text-muted">JPG, PNG ou WebP, 3 Mo maximum. La photo du produit est utilisée par défaut.</small>
                    @error('image')<p class="offer-field-error">{{ $message }}</p>@enderror
                    @if ($customImage)
                        <label class="offer-remove-image"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Revenir à la photo du produit</label>
                    @endif
                </div>
                <button class="btn btn-primary" type="submit"><i class="ft-check" aria-hidden="true"></i> Enregistrer l’offre</button>
            </form>
        </section>
        <section class="card offer-editor-preview" aria-labelledby="offer-preview-title">
            <header class="card-header">
                <h2 class="card-title" id="offer-preview-title">Aperçu de la carte</h2>
                <span data-offer-visibility class="admin-status {{ $offer->product ? 'admin-status-positive' : 'admin-status-pending' }}">{{ $offer->product ? 'Visible' : 'Masquée' }}</span>
            </header>
            <div class="card-body" data-offer-preview>
                @include('user.layouts.featured-offer', ['banner' => $offer->bannerData()])
                <p class="offer-price-preview" data-offer-pricing hidden>
                    <span>Prix en boutique</span>
                    <del data-offer-original-price></del>
                    <strong data-offer-final-price></strong>
                </p>
            </div>
        </section>
    </div>
@endsection

@section('script')
    <script src="{{ asset('assets/admin/js/mdt-home-offers.js') }}" defer></script>
@endsection
