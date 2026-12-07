<nav class="store-breadcrumb" aria-label="Fil d’Ariane">
    <a href="{{ route('home') }}">Accueil</a>
    @foreach ($breadcrumbLinks ?? [] as $label => $href)
        <i class="far fa-chevron-right" aria-hidden="true"></i><a href="{{ $href }}">{{ $label }}</a>
    @endforeach
    <i class="far fa-chevron-right" aria-hidden="true"></i><span aria-current="page">{{ $currentPage }}</span>
</nav>
