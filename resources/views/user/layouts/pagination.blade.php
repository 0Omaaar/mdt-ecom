@if ($paginator->hasPages())
    <nav class="store-pagination" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="store-button store-button-outline" aria-disabled="true"><i class="far fa-arrow-left" aria-hidden="true"></i><span>Précédent</span></span>
        @else
            <a class="store-button store-button-outline" rel="prev" href="{{ $paginator->previousPageUrl() }}"><i class="far fa-arrow-left" aria-hidden="true"></i><span>Précédent</span></a>
        @endif
        <span class="store-pagination-current">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a class="store-button store-button-outline" rel="next" href="{{ $paginator->nextPageUrl() }}"><span>Suivant</span><i class="far fa-arrow-right" aria-hidden="true"></i></a>
        @else
            <span class="store-button store-button-outline" aria-disabled="true"><span>Suivant</span><i class="far fa-arrow-right" aria-hidden="true"></i></span>
        @endif
    </nav>
@endif
