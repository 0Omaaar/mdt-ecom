@extends($layout)

@section('title', 'Assistance')
@section('seo_title', 'Assistance | Mobidigitech')

@section('content')
<div class="mdt-support-page mdt-sp store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Assistance'])

    <header class="sp-hero">
        <div>
            <h1>Assistance</h1>
            <p>Échangez avec notre équipe et suivez vos demandes.</p>
        </div>
        <a href="{{ route('my-orders') }}"><i class="far fa-shopping-bag" aria-hidden="true"></i> Mes commandes</a>
    </header>

    <div @class(['mdt-support-grid', 'has-thread' => $thread])>
        <aside class="mdt-support-card mdt-support-sidebar" aria-labelledby="support-conversations">
            <header class="mdt-support-header">
                <h2 id="support-conversations">Conversations</h2>
                <a class="sp-new" href="{{ route('support.index') }}#nouvelle-demande"><i class="far fa-plus" aria-hidden="true"></i> Nouvelle demande</a>
            </header>

            {{-- Filtering is client-side, so only offer it when every conversation is on this page --}}
            @if ($threads->count() > 1 && ! $threads->hasPages())
                <div class="sp-filters" role="group" aria-label="Filtrer les conversations">
                    <button type="button" data-filter="all" aria-pressed="true">Toutes</button>
                    <button type="button" data-filter="open" aria-pressed="false">En cours</button>
                    <button type="button" data-filter="done" aria-pressed="false">Résolues</button>
                </div>
            @endif

            <div class="mdt-support-threads">
                @forelse ($threads as $ticket)
                    <a href="{{ route($prefix . '.show', $ticket) }}" @class(['sp-thread', 'is-resolved' => $ticket->resolved_at]) @if($thread?->id === $ticket->id) aria-current="page" @endif>
                        <span class="sp-avatar" aria-hidden="true"><i class="far fa-comment-dots"></i></span>
                        <span class="sp-thread-text"><strong>{{ $ticket->subject }}</strong><small><span data-thread-state>{{ $ticket->resolved_at ? 'Résolue' : 'En cours' }}</span></small></span>
                        @if ($ticket->unread_count)<span class="mdt-thread-unread" aria-label="{{ $ticket->unread_count }} messages non lus">{{ $ticket->unread_count }}</span>@endif
                    </a>
                @empty
                    <p class="mdt-support-empty">Aucune conversation pour le moment.</p>
                @endforelse
                <p class="sp-none" role="status" hidden>Aucune conversation dans cette catégorie.</p>
            </div>
            @if ($threads->hasPages())<div class="mdt-support-pagination">{{ $threads->links('pagination::bootstrap-4') }}</div>@endif
        </aside>

        @if ($thread)
            @include('support.thread')
        @else
            <section class="mdt-support-card sp-compose" aria-labelledby="nouvelle-demande">
                <header class="mdt-support-header">
                    <div>
                        <h2 id="nouvelle-demande">Nouvelle demande</h2>
                        <p>Décrivez votre besoin, puis ajoutez une photo si elle aide à comprendre.</p>
                    </div>
                </header>
                <div class="mdt-support-bottom">
                    <form class="mdt-support-form" method="POST" action="{{ route('support.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="sp-topics" role="group" aria-label="Sujets fréquents">
                            @foreach (['fa-truck' => 'Suivi de commande', 'fa-undo' => 'Retour ou échange', 'fa-tools' => 'Problème technique', 'fa-laptop' => 'Question sur un produit'] as $icon => $topic)
                                <button type="button" data-topic="{{ $topic }}" aria-pressed="false"><i class="far {{ $icon }}" aria-hidden="true"></i> {{ $topic }}</button>
                            @endforeach
                        </div>
                        <div class="sp-label-row">
                            <label for="support-subject">Sujet</label>
                            <small class="sp-count" aria-hidden="true"></small>
                        </div>
                        <input id="support-subject" name="subject" maxlength="120" required placeholder="Ex. : ma commande n° 3" value="{{ is_string(old('subject')) ? old('subject') : '' }}">
                        @error('subject')<p class="mdt-support-error">{{ $message }}</p>@enderror
                        @include('support.fields', ['new' => true])
                    </form>
                </div>
            </section>
        @endif
    </div>
</div>

<style>
.mdt-sp { --navy:#102a52; --blue:#0062d1; --orange:#f5a33b; --line:#dce4f0; --soft:#f3f7fd; --muted:#5d6b82; }
.mdt-sp [hidden] { display:none !important; }

.mdt-sp .sp-hero { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; background:var(--navy); color:#fff; border-radius:20px; padding:clamp(20px,3vw,36px); margin-bottom:20px; }
.mdt-sp .sp-hero h1 { color:#fff; margin:0 0 6px; font-size:clamp(2rem,4vw,3.25rem); letter-spacing:-.03em; }
.mdt-sp .sp-hero p { color:#b8c7e0; margin:0; }
.mdt-sp .sp-hero a { color:#fff; border:1px solid #ffffff40; border-radius:10px; padding:10px 18px; text-decoration:none; }
.mdt-sp .sp-hero a:hover { background:#ffffff1a; }

@media (min-width:861px) { .mdt-sp .mdt-support-grid { grid-template-columns:minmax(300px,360px) minmax(0,1fr); gap:16px; align-items:start; } }
.mdt-sp .mdt-support-card { background:#fff; border:1px solid var(--line); border-radius:16px; overflow:hidden; box-shadow:0 14px 34px -24px #102a5266; }
.mdt-sp .mdt-support-header { background:#fff; border-bottom:1px solid var(--line); padding:18px 20px; gap:12px; }
.mdt-sp .mdt-support-header h2 { color:var(--navy); margin:0; font-size:1.15rem; }
.mdt-sp .mdt-support-header p { color:var(--muted); margin:4px 0 0; font-size:.9rem; }
.mdt-sp .sp-new { background:var(--blue); color:#fff; border-radius:10px; padding:9px 14px; font-weight:700; font-size:.9rem; text-decoration:none; white-space:nowrap; }
.mdt-sp .sp-new:hover { background:#0050ad; color:#fff; }

.mdt-sp .sp-filters { display:flex; gap:6px; padding:12px 12px 4px; }
.mdt-sp .sp-filters button, .mdt-sp .sp-topics button { font:inherit; font-size:.85rem; font-weight:600; color:var(--muted); background:#fff; border:1px solid var(--line); border-radius:99px; padding:7px 14px; cursor:pointer; transition:.2s; }
.mdt-sp .sp-filters button[aria-pressed="true"], .mdt-sp .sp-topics button[aria-pressed="true"] { background:var(--navy); border-color:var(--navy); color:#fff; }

.mdt-sp .mdt-support-threads { padding:8px; }
.mdt-sp .mdt-support-threads a.sp-thread { display:flex; align-items:center; gap:12px; padding:12px; border:0; border-radius:12px; text-decoration:none; transition:background .2s; }
.mdt-sp .mdt-support-threads a.sp-thread:hover, .mdt-sp .mdt-support-threads a[aria-current="page"] { background:var(--soft); }
.mdt-sp .mdt-support-threads a[aria-current="page"] { box-shadow:inset 3px 0 var(--blue); }
.mdt-sp .sp-avatar { flex:0 0 42px; height:42px; display:grid; place-items:center; border-radius:50%; background:#fff4e3; color:#b36b00; }
.mdt-sp .is-resolved .sp-avatar { background:#e4f6ea; color:#17693a; }
.mdt-sp .sp-thread-text { flex:1; min-width:0; display:grid; gap:2px; }
.mdt-sp .sp-thread-text strong { color:var(--navy); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.mdt-sp .sp-thread-text small { color:#8a5300; }
.mdt-sp .is-resolved small { color:#17693a; }
.mdt-sp .sp-none { color:var(--muted); text-align:center; padding:16px; margin:0; }

.mdt-sp .mdt-support-bottom { padding:20px; }
.mdt-sp .sp-topics { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px; }
.mdt-sp .sp-label-row { display:flex; justify-content:space-between; align-items:baseline; }
.mdt-sp .sp-count { color:var(--muted); }
.mdt-sp .mdt-support-form label { color:var(--navy); font-weight:700; }
.mdt-sp .mdt-support-form :is(input:not([type="file"]), textarea) { width:100%; background:#fff; border:1px solid var(--line); border-radius:12px; padding:12px 14px; font:inherit; transition:border-color .2s, box-shadow .2s; }
.mdt-sp .mdt-support-form :is(input:not([type="file"]), textarea):focus { outline:0; border-color:var(--blue); box-shadow:0 0 0 4px #0062d11f; }
.mdt-sp .mdt-support-form textarea { min-height:160px; resize:vertical; }
.mdt-sp .mdt-support-form input[type="file"]::file-selector-button { font:inherit; border:1px solid var(--line); border-radius:8px; background:var(--soft); color:var(--blue); padding:8px 12px; cursor:pointer; }

.mdt-sp .sp-file-input { position:absolute; width:1px; height:1px; opacity:0; }
.mdt-sp .mdt-support-form label.sp-file { display:inline-flex; align-items:center; gap:10px; max-width:100%; border:1.5px dashed #a9c4ea; border-radius:12px; background:var(--soft); color:var(--blue); padding:10px 16px; margin:0; cursor:pointer; }
.mdt-sp .sp-file-input:focus-visible + .sp-file { outline:3px solid var(--blue); outline-offset:2px; }
.mdt-sp .sp-file img { width:36px; height:36px; object-fit:cover; border-radius:8px; }
.mdt-sp .sp-file span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }

@media (prefers-reduced-motion:reduce) { .mdt-sp * { transition:none !important; } }
</style>

<script>
(() => {
    const root = document.querySelector('.mdt-sp');

    // Conversation filters, kept in step with live status updates
    const threads = [...root.querySelectorAll('.sp-thread')];
    const filters = [...root.querySelectorAll('[data-filter]')];
    let filter = 'all';
    function apply() {
        let shown = 0;
        threads.forEach(thread => {
            const done = thread.querySelector('[data-thread-state]').textContent.trim() === 'Résolue';
            thread.classList.toggle('is-resolved', done);
            thread.hidden = filter !== 'all' && (filter === 'done') !== done;
            if (!thread.hidden) shown++;
        });
        root.querySelector('.sp-none').hidden = !threads.length || shown > 0;
    }
    filters.forEach(button => button.addEventListener('click', () => {
        filter = button.dataset.filter;
        filters.forEach(b => b.setAttribute('aria-pressed', b === button));
        apply();
    }));
    root.querySelectorAll('[data-thread-state]').forEach(el =>
        new MutationObserver(apply).observe(el, { childList: true, characterData: true, subtree: true }));

    const form = root.querySelector('.sp-compose form');
    if (!form) return;

    // Quick topics and subject counter
    const subject = form.querySelector('#support-subject');
    const count = form.querySelector('.sp-count');
    const topics = [...form.querySelectorAll('[data-topic]')];
    function sync() {
        count.textContent = `${subject.value.length} / 120`;
        topics.forEach(b => b.setAttribute('aria-pressed', b.dataset.topic === subject.value));
    }
    topics.forEach(button => button.addEventListener('click', () => {
        subject.value = button.dataset.topic;
        sync();
        form.querySelector('textarea')?.focus();
    }));
    subject.addEventListener('input', sync);
    sync();

    // French file picker with preview and size check
    const input = form.querySelector('input[type="file"]');
    if (!input) return;
    input.id ||= 'support-file';
    input.classList.add('sp-file-input');
    const picker = document.createElement('label');
    picker.className = 'sp-file';
    picker.htmlFor = input.id;
    input.after(picker);

    let url;
    function showFile() {
        if (url) URL.revokeObjectURL(url);
        url = null;
        const file = input.files[0];
        input.setCustomValidity('');
        const text = document.createElement('span');
        const icon = document.createElement(file ? 'img' : 'i');
        if (!file) {
            icon.className = 'far fa-image';
            text.textContent = 'Ajouter une photo';
        } else {
            url = URL.createObjectURL(file);
            icon.src = url;
            icon.alt = '';
            text.textContent = file.name;
            if (file.size > 4 * 1024 * 1024) {
                input.setCustomValidity('Cette image dépasse 4 Mo. Choisissez un fichier plus léger.');
                input.reportValidity();
                text.textContent = 'Image trop lourde (4 Mo max.)';
            }
        }
        picker.replaceChildren(icon, text);
    }
    input.addEventListener('change', showFile);
    showFile();
})();
</script>
@endsection

@section('script')
    @if ($thread)<script src="{{ asset('assets/mdt-support.js') }}" defer></script>@endif
@endsection