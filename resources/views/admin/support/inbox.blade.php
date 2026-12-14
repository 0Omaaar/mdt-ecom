@php
    $listQuery = $filters + ($threads->currentPage() > 1 ? ['page' => $threads->currentPage()] : []);
@endphp

<div class="admin-support-inbox" data-support-inbox data-mobile-view="{{ $explicitThread ? 'thread' : 'list' }}">
    <aside class="admin-support-list" aria-labelledby="support-conversations">
        <header class="admin-support-list-heading">
            <h2 id="support-conversations" tabindex="-1">Conversations</h2>
            <span class="mdt-list-count">{{ $threads->total() }}</span>
        </header>
        <form class="admin-support-filters" action="{{ route('admin.support.index') }}" method="GET" data-inbox-filters>
            <label class="sr-only" for="support-search">Rechercher une conversation</label>
            <input type="search" class="form-control" id="support-search" name="q" value="{{ $search }}" placeholder="Sujet ou nom du client" maxlength="120">
            <label class="sr-only" for="support-filter">Statut</label>
            <select class="form-control" id="support-filter" name="state">
                @foreach (['all' => 'Tous les statuts', 'open' => 'En cours', 'unread' => 'Non lus', 'resolved' => 'Résolues'] as $value => $label)
                    <option value="{{ $value }}" @selected($state === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="support-sort">Trier les conversations</label>
            <select class="form-control" id="support-sort" name="sort">
                @foreach (['priority' => 'En cours d’abord', 'recent' => 'Les plus récentes', 'oldest' => 'Les plus anciennes'] as $value => $label)
                    <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-primary" type="submit"><i class="ft-search" aria-hidden="true"></i> Appliquer</button>
        </form>
        <div class="mdt-support-threads">
            @forelse ($threads as $ticket)
                <a href="{{ route($prefix . '.show', ['thread' => $ticket] + $listQuery) }}" data-inbox-link @if ($thread?->id === $ticket->id) aria-current="page" @endif>
                    <div>
                        <strong>{{ $ticket->subject }}</strong>
                        <small>{{ $ticket->user?->name ?? 'Client' }} <span aria-hidden="true">·</span> <span data-thread-state>{{ $ticket->resolved_at ? 'Résolue' : 'En cours' }}</span></small>
                    </div>
                    @if ($ticket->unread_count)
                        <span class="mdt-thread-unread" aria-label="{{ $ticket->unread_count }} messages non lus">{{ $ticket->unread_count }}</span>
                    @endif
                </a>
            @empty
                <p class="admin-empty">{{ $filters ? 'Aucune conversation ne correspond aux filtres.' : 'Aucune conversation pour le moment.' }}</p>
            @endforelse
        </div>
        <footer class="admin-support-list-footer">
            <span data-inbox-status role="status"></span>
            @if ($threads->hasPages())
                <nav aria-label="Pages de conversations" class="admin-support-pages">
                    @if ($threads->onFirstPage())
                        <span class="btn btn-outline-primary disabled" aria-disabled="true"><i class="ft-chevron-left" aria-hidden="true"></i><span class="sr-only">Page précédente</span></span>
                    @else
                        <a class="btn btn-outline-primary" data-inbox-link href="{{ $threads->previousPageUrl() }}" aria-label="Page précédente"><i class="ft-chevron-left" aria-hidden="true"></i></a>
                    @endif
                    <span>{{ $threads->currentPage() }} / {{ $threads->lastPage() }}</span>
                    @if ($threads->hasMorePages())
                        <a class="btn btn-outline-primary" data-inbox-link href="{{ $threads->nextPageUrl() }}" aria-label="Page suivante"><i class="ft-chevron-right" aria-hidden="true"></i></a>
                    @else
                        <span class="btn btn-outline-primary disabled" aria-disabled="true"><i class="ft-chevron-right" aria-hidden="true"></i><span class="sr-only">Page suivante</span></span>
                    @endif
                </nav>
            @endif
        </footer>
    </aside>

    @if ($thread)
        @include('support.thread', ['backUrl' => route('admin.support.index', $listQuery)])
    @else
        <section class="admin-support-empty" aria-label="Messagerie client">
            <i class="ft-message-square" aria-hidden="true"></i>
            <p>Sélectionnez une conversation pour consulter les messages.</p>
        </section>
    @endif
</div>
