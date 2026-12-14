<section class="mdt-support-card mdt-support-chat" aria-labelledby="support-chat-title" data-support-chat data-support-thread="{{ $thread->id }}"
    data-updates="{{ route($prefix . '.updates', $thread) }}" data-read="{{ route($prefix . '.read', $thread) }}"
    data-typing="{{ route($prefix . '.typing', $thread) }}" data-other="{{ $staff ? 'Le client' : 'L’équipe' }}">
    <header class="mdt-support-header">
        @if ($staff)
            <a class="admin-support-back btn btn-outline-primary" href="{{ $backUrl }}" data-inbox-link aria-label="Revenir aux conversations"><i class="ft-arrow-left" aria-hidden="true"></i></a>
        @endif
        <div class="mdt-support-subject">
            <h2 id="support-chat-title" tabindex="-1">{{ $thread->subject }}</h2>
            <p>{{ $staff ? ($thread->user?->name ?? 'Client') : 'Équipe Mobidigitech' }}</p>
        </div>
        <div class="mdt-support-thread-actions">
            <span class="mdt-support-state" data-support-state data-resolved="{{ $thread->resolved_at ? 'true' : 'false' }}">{{ $thread->resolved_at ? 'Résolue' : 'En cours' }}</span>
            @if ($staff && !$thread->resolved_at)
                <form action="{{ route('admin.support.resolve', $thread) }}" method="POST" data-support-resolve>
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-primary"><i class="ft-check" aria-hidden="true"></i> Marquer comme résolue</button>
                </form>
            @endif
        </div>
    </header>
    <div class="mdt-support-messages" data-support-messages role="log" aria-label="Historique de la conversation" tabindex="0">
        <p class="mdt-support-empty" data-support-loading>Chargement des messages…</p>
        <noscript><p class="mdt-support-empty">Activez JavaScript pour consulter la conversation.</p></noscript>
    </div>
    <div class="mdt-support-bottom">
        <p class="mdt-support-live" role="status" data-support-live></p>
        <p class="mdt-support-error" role="alert" data-support-error hidden></p>
        <p class="mdt-support-closed" data-support-closed @unless($thread->resolved_at) hidden @endunless>Cette conversation est résolue.</p>
        <form class="mdt-support-form" method="POST" action="{{ route($prefix . '.send', $thread) }}" enctype="multipart/form-data" data-support-composer
            @if ($thread->resolved_at) hidden @endif>
            @csrf
            @include('support.fields', ['new' => false])
        </form>
    </div>
</section>
