@extends('admin.base')

@section('title', 'Diaporama d’accueil')

@section('head')
    @include('admin.manage_content.media-styles')
@endsection

@section('content')
    @include('admin.workspace-heading', ['title' => 'Diaporama d’accueil', 'parents' => ['Page d’accueil' => route('admin.content.index')]])
    @php
        $slides = [1 => $slider1Setting, 2 => $slider2Setting, 3 => $slider3Setting];
    @endphp
    <nav class="nav admin-tabs mb-2" role="tablist" aria-label="Diapositives">
        @foreach ($slides as $slot => $setting)
            <a class="nav-link {{ $loop->first ? 'active' : '' }}" data-toggle="tab" id="slide-link-{{ $slot }}" href="#slide-{{ $slot }}" role="tab" aria-controls="slide-{{ $slot }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">Diapositive {{ $slot }}</a>
        @endforeach
    </nav>
    <div class="tab-content">
        @foreach ($slides as $slot => $setting)
            <div class="tab-pane {{ $loop->first ? 'active' : '' }}" id="slide-{{ $slot }}" role="tabpanel" aria-labelledby="slide-link-{{ $slot }}">
                <div class="admin-dashboard-grid">
                    @include('admin.manage_content.media-card', [
                        'uploadField' => 'slider' . $slot,
                        'imagePath' => 'assets/user/images/slider/electronic/img_0' . $slot . '.png',
                        'imageLabel' => 'Visuel de la diapositive ' . $slot,
                        'imageSize' => '516 × 463',
                    ])

                    <section class="card">
                        <header class="card-header"><h2 class="card-title">Texte et lien</h2></header>
                        <div class="card-body">
                            <form class="form" action="{{ route('admin.manage.sliders.upload-details', $slot) }}" method="POST">
                                @csrf
                                @php
                                    $selectedProduct = $setting?->content;
                                @endphp
                                <div class="form-group">
                                    <label for="slide-product-{{ $slot }}">Produit associé</label>
                                <select id="slide-product-{{ $slot }}" name="product_id" class="form-control">
                                    <option value="">Aucun produit associé</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" @selected($selectedProduct == $product->id)>{{ $product->name }}</option>
                                    @endforeach
                                </select>
                                </div>
                                <div class="form-group">
                                    <label for="slide-title-{{ $slot }}">Titre</label>
                                    <input type="text" id="slide-title-{{ $slot }}" class="form-control" name="title" value="{{ $setting?->optional_content_1 }}">
                                </div>
                                <div class="form-group">
                                    <label for="slide-description-{{ $slot }}">Description</label>
                                    <textarea id="slide-description-{{ $slot }}" class="form-control" name="description" rows="3">{{ $setting?->optional_content_2 }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="slide-button-{{ $slot }}">Texte du bouton</label>
                                    <input type="text" id="slide-button-{{ $slot }}" class="form-control" name="button_name" value="{{ $setting?->optional_content_3 }}">
                                </div>
                                <button class="btn btn-primary" type="submit">Enregistrer la diapositive</button>
                            </form>
                        </div>
                    </section>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('script')
    @include('admin.manage_content.media-scripts')
@endsection
