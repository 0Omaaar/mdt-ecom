@extends($layout)

@section('title', 'Assistance')
@section('seo_title', 'Assistance | Mobidigitech')

@section('content')
<div @class(['mdt-support-page', 'store-width store-page' => !$staff])>
    @if ($staff)
        @include('admin.workspace-heading', ['title' => 'Assistance', 'parents' => ['Messages reçus' => route('admin.contact.index')]])
    @else
        @include('user.layouts.under-header', ['currentPage' => 'Assistance'])
        <header class="store-page-heading mdt-account-heading">
            <div><h1>Assistance</h1><p>Échangez avec notre équipe et suivez vos demandes.</p></div>
            <a class="store-button store-button-outline" href="{{ route('my-orders') }}"><i class="far fa-shopping-bag" aria-hidden="true"></i> Mes commandes</a>
        </header>
    @endif

    <div @class(['mdt-support-grid', 'has-thread' => $thread])>
        <aside class="mdt-support-card mdt-support-sidebar" aria-labelledby="support-conversations">
            <header class="mdt-support-header">
                <h2 id="support-conversations">Conversations</h2>
                @unless ($staff)
                    <a class="store-button store-button-outline" href="{{ route('support.index') }}#nouvelle-demande">Nouvelle demande</a>
                @endunless
            </header>
            <div class="mdt-support-threads">
                @forelse ($threads as $ticket)
                    <a href="{{ route($prefix . '.show', $ticket) }}" @if($thread?->id === $ticket->id) aria-current="page" @endif>
                        <span><strong>{{ $ticket->subject }}</strong><small>{{ $staff ? $ticket->user->name . ' · ' : '' }}<span data-thread-state>{{ $ticket->resolved_at ? 'Résolue' : 'En cours' }}</span></small></span>
                        @if ($ticket->unread_count)<span class="mdt-thread-unread" aria-label="{{ $ticket->unread_count }} messages non lus">{{ $ticket->unread_count }}</span>@endif
                    </a>
                @empty
                    <p class="mdt-support-empty">Aucune conversation pour le moment.</p>
                @endforelse
            </div>
            @if ($threads->hasPages())<div class="mdt-support-pagination">{{ $threads->links('pagination::bootstrap-4') }}</div>@endif
        </aside>

        @if ($thread)
            <section class="mdt-support-card mdt-support-chat" aria-labelledby="support-chat-title" data-support-chat
                data-updates="{{ route($prefix . '.updates', $thread) }}" data-read="{{ route($prefix . '.read', $thread) }}"
                data-typing="{{ route($prefix . '.typing', $thread) }}" data-other="{{ $staff ? 'Le client' : 'L’équipe' }}">
                <header class="mdt-support-header">
                    <div><h2 id="support-chat-title">{{ $thread->subject }}</h2><p>{{ $staff ? $thread->user->name : 'Équipe Mobidigitech' }}</p></div>
                    <span class="mdt-support-state" data-support-state data-resolved="{{ $thread->resolved_at ? 'true' : 'false' }}">{{ $thread->resolved_at ? 'Résolue' : 'En cours' }}</span>
                    @if ($staff && !$thread->resolved_at)
                        <form action="{{ route('admin.support.resolve', $thread) }}" method="POST" data-support-resolve>
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-primary">Marquer comme résolue</button>
                        </form>
                    @endif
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
                        @if($thread->resolved_at) hidden @endif>
                        @csrf
                        @include('support.fields', ['new' => false])
                    </form>
                </div>
            </section>
        @elseif (!$staff)
            <section class="mdt-support-card" aria-labelledby="nouvelle-demande">
                <header class="mdt-support-header"><h2 id="nouvelle-demande">Nouvelle demande</h2></header>
                <div class="mdt-support-bottom">
                    <form class="mdt-support-form" method="POST" action="{{ route('support.store') }}" enctype="multipart/form-data">
                        @csrf
                        <label for="support-subject">Sujet</label>
                        <input id="support-subject" name="subject" maxlength="120" required value="{{ is_string(old('subject')) ? old('subject') : '' }}">
                        @error('subject')<p class="mdt-support-error">{{ $message }}</p>@enderror
                        @include('support.fields', ['new' => true])
                    </form>
                </div>
            </section>
        @else
            <section class="mdt-support-card">
                <header class="mdt-support-header"><h2>Messagerie client</h2></header>
                <p class="mdt-support-empty">Ouvrez une conversation pour lire les messages et répondre.</p>
            </section>
        @endif
    </div>
</div>
@endsection

@section('script')
    @if ($thread)<script src="{{ asset('assets/mdt-support.js') }}" defer></script>@endif
@endsection
