@extends($layout)

@section('title', 'Assistance')
@section('seo_title', 'Assistance | Mobidigitech')

@section('content')
<div class="mdt-support-page store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Assistance'])
    <header class="store-page-heading mdt-account-heading">
        <div><h1>Assistance</h1><p>Échangez avec notre équipe et suivez vos demandes.</p></div>
        <a class="store-button store-button-outline" href="{{ route('my-orders') }}"><i class="far fa-shopping-bag" aria-hidden="true"></i> Mes commandes</a>
    </header>

    <div @class(['mdt-support-grid', 'has-thread' => $thread])>
        <aside class="mdt-support-card mdt-support-sidebar" aria-labelledby="support-conversations">
            <header class="mdt-support-header">
                <h2 id="support-conversations">Conversations</h2>
                <a class="store-button store-button-outline" href="{{ route('support.index') }}#nouvelle-demande">Nouvelle demande</a>
            </header>
            <div class="mdt-support-threads">
                @forelse ($threads as $ticket)
                    <a href="{{ route($prefix . '.show', $ticket) }}" @if($thread?->id === $ticket->id) aria-current="page" @endif>
                        <span><strong>{{ $ticket->subject }}</strong><small><span data-thread-state>{{ $ticket->resolved_at ? 'Résolue' : 'En cours' }}</span></small></span>
                        @if ($ticket->unread_count)<span class="mdt-thread-unread" aria-label="{{ $ticket->unread_count }} messages non lus">{{ $ticket->unread_count }}</span>@endif
                    </a>
                @empty
                    <p class="mdt-support-empty">Aucune conversation pour le moment.</p>
                @endforelse
            </div>
            @if ($threads->hasPages())<div class="mdt-support-pagination">{{ $threads->links('pagination::bootstrap-4') }}</div>@endif
        </aside>

        @if ($thread)
            @include('support.thread')
        @else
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
        @endif
    </div>
</div>
@endsection

@section('script')
    @if ($thread)<script src="{{ asset('assets/mdt-support.js') }}" defer></script>@endif
@endsection
