<section class="admin-homepage-section admin-homepage-slides" data-homepage-slides aria-labelledby="homepage-slides">
    <header class="admin-homepage-heading">
        <div><h2 id="homepage-slides">Diaporama</h2></div>
        <a class="btn btn-primary" href="{{ route('admin.content.sliders') }}"><i class="ft-edit-2" aria-hidden="true"></i> Modifier le diaporama</a>
    </header>
    <div class="admin-homepage-slide-picker" role="group" aria-label="Diapositive à prévisualiser">
        @foreach ($slides as $slot => $slide)
            <button class="btn btn-outline-primary" type="button" data-homepage-slide="{{ $slot }}" aria-controls="homepage-slide-{{ $slot }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">Diapositive {{ $slot }}</button>
        @endforeach
    </div>
    @foreach ($slides as $slot => $slide)
        @php($imageExists = is_file(public_path($slide['image'])))
        <div class="admin-homepage-slide-preview" id="homepage-slide-{{ $slot }}" data-homepage-panel="{{ $slot }}" @unless($loop->first) hidden @endunless>
            <article>
                <div>
                    <h3>{{ $slide['title'] }}</h3>
                    <p>{{ $slide['description'] }}</p>
                    <a class="admin-homepage-slide-link" href="{{ $slide['url'] }}" target="_blank" rel="noopener">
                        {{ $slide['button'] }} <i class="ft-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="admin-homepage-slide-art">
                    @if ($imageExists)
                        <img src="{{ asset($slide['image']) }}" alt="" decoding="async">
                    @else
                        <span><i class="ft-image" aria-hidden="true"></i> Visuel manquant</span>
                    @endif
                </div>
            </article>
            <p class="admin-homepage-preview-caption">
                <span class="admin-status {{ $imageExists ? 'admin-status-positive' : 'admin-status-pending' }}">{{ $imageExists ? 'Affichée' : 'Visuel manquant' }}</span>
                <span>{{ $slide['configured'] ? 'Réglages enregistrés' : 'Contenu par défaut' }}</span>
            </p>
        </div>
    @endforeach
</section>
