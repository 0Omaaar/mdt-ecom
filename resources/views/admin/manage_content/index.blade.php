@extends('admin.base')

@section('title', 'Page d’accueil')

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Page d’accueil',
        'description' => 'Gérez les visuels et les produits mis en avant dans la boutique.',
        'action' => ['url' => route('home'), 'icon' => 'ft-external-link', 'label' => 'Voir la boutique'],
    ])

    <div class="admin-content-grid">
        @foreach ([
            ['Diaporama', 'Images, titres et liens des trois diapositives.', 'admin.content.sliders', 'slider/electronic/img_01.png', 'ft-image'],
            ['Offre vedette 1', 'Visuel et produit associé à la première offre.', 'admin.content.offer1', 'offer/electronic/img_02.jpg', 'ft-tag'],
            ['Offre vedette 2', 'Visuel et produit associé à la deuxième offre.', 'admin.content.offer2', 'offer/electronic/img_03.jpg', 'ft-tag'],
            ['Offres du jour', 'Produits affichés dans les offres du jour.', 'admin.content.dayDeals', null, 'ft-clock'],
        ] as [$title, $description, $destination, $image, $icon])
            <a href="{{ route($destination) }}" class="admin-content-tile">
                @if ($image)
                    <img src="{{ asset('assets/user/images/' . $image) }}" alt="" loading="lazy">
                @else
                    <span class="admin-content-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                @endif
                <h2>{{ $title }} <i class="ft-arrow-up-right" aria-hidden="true"></i></h2>
                <p>{{ $description }}</p>
            </a>
        @endforeach
    </div>
@endsection
