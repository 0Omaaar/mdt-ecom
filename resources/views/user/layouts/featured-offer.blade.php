<article class="featured-offer featured-offer-{{ $slot === 1 || $slot === '1' ? 'blue' : 'amber' }}">
    <div class="featured-offer-copy">
        <h3 data-offer-title>{{ $banner['title'] }}</h3>
        <p data-offer-description @if($banner['description'] === null || $banner['description'] === '') hidden @endif>{{ $banner['description'] }}</p>
        @isset($offerUrl)
            <a class="featured-offer-action" href="{{ $offerUrl }}">
                {{ $banner['button'] }} <i class="far fa-arrow-right" aria-hidden="true"></i>
            </a>
        @else
            <span class="featured-offer-action">
                <span data-offer-button>{{ $banner['button'] }}</span> <i class="ft-arrow-right" aria-hidden="true"></i>
            </span>
        @endisset
    </div>
    <div class="featured-offer-photo">
        <img src="{{ $banner['image'] }}" alt="" loading="lazy" decoding="async" data-offer-image @isset($offerUrl) data-store-image @endisset>
        <span class="featured-offer-discount" data-offer-discount @unless($banner['discount']) hidden @endunless>
            <span class="sr-only">Remise de </span><span data-offer-discount-value>−{{ $banner['discount'] }} %</span>
        </span>
    </div>
</article>
