@php
    $topPagesFeed = $feed === 'top_pages';
    $titleId = 'analytics-' . $feed;
@endphp
<section class="card" aria-labelledby="{{ $titleId }}" data-analytics-feed>
    <div class="card-header"><h2 class="card-title" id="{{ $titleId }}">{{ $topPagesFeed ? 'Pages les plus visitées' : 'Visiteurs récents' }}</h2></div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                @if ($topPagesFeed)
                    <tr><th scope="col">Page</th><th scope="col">Vues</th></tr>
                @else
                    <tr><th scope="col">Pays / Ville</th><th scope="col">Adresse IP</th><th scope="col">Date</th><th scope="col">Pages</th></tr>
                @endif
            </thead>
            <tbody id="{{ $titleId }}-rows" data-feed-rows>
                @include('admin.analytics.rows')
                @if ($rows->isEmpty())
                    <tr><td colspan="{{ $topPagesFeed ? 2 : 4 }}" class="text-center">{{ $topPagesFeed ? 'Aucune page pour la période sélectionnée.' : 'Aucun visiteur enregistré.' }}</td></tr>
                @endif
            </tbody>
        </table>
    </div>
    @if ($rows->hasMorePages())
        <footer class="admin-feed-footer">
            <span class="admin-table-meta" data-feed-status role="status">{{ $rows->count() }} lignes affichées</span>
            <button type="button" class="btn btn-outline-primary btn-sm" data-feed-next="{{ $rows->nextPageUrl() }}" aria-controls="{{ $titleId }}-rows" hidden>
                Voir la suite <i class="ft-chevron-down" aria-hidden="true"></i>
            </button>
            <noscript><a href="{{ route('admin.analytics', [$feed => $rows->currentPage() + 1, 'start_date' => $startDate, 'end_date' => $endDate, 'year' => $monthly['year'], 'metric' => $monthly['metric']]) }}#{{ $titleId }}">Voir la suite</a></noscript>
        </footer>
    @endif
</section>
