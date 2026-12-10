@extends('base')

@section('seo_title', 'Contactez-nous | Mobidigitech - Support & Assistance')
@section('seo_description', 'Contactez la boutique Mobidigitech à Témara pour un conseil informatique, une question sur votre commande ou une demande d’assistance.')
@section('seo_keywords', 'contact Mobidigitech, support Mobidigitech, service client Maroc, aide informatique Maroc')

@section('seo_schema')
    @php
        $contactSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => 'Mobidigitech',
            'url' => route('home'),
            'telephone' => config('storefront.phone_international'),
            'email' => config('storefront.email'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => implode(', ', config('storefront.address')),
                'addressLocality' => 'Témara',
                'addressCountry' => 'MA',
            ],
            'hasMap' => config('storefront.map_embed'),
        ];
    @endphp
    <script type="application/ld+json">@json($contactSchema)</script>
@endsection

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Contact'])
    <header class="store-contact-heading">
        <div>
            <h1>Contact</h1>
            <p>Un conseil avant d’acheter, un suivi de commande ou une question sur la livraison ? Échangez avec notre équipe à Témara.</p>
        </div>
        <div class="store-contact-channels">
            <a href="tel:{{ config('storefront.phone_international') }}"><i class="far fa-phone" aria-hidden="true"></i><span>{{ config('storefront.phone') }}</span></a>
            <a href="mailto:{{ config('storefront.email') }}"><i class="far fa-envelope" aria-hidden="true"></i><span>{{ config('storefront.email') }}</span></a>
        </div>
    </header>
    <div class="store-contact">
        <section class="store-panel store-contact-message" aria-labelledby="store-message-title">
            <h2 id="store-message-title">Envoyez-nous un message</h2>
            @include('user.layouts.feedback-form', ['feedbackRoute' => route('contact.store'), 'showRecaptcha' => true])
        </section>
        <section class="store-panel store-contact-info" aria-labelledby="store-visit-title">
            <div class="store-contact-address">
                <span class="store-contact-pin"><i class="far fa-map-marker-alt" aria-hidden="true"></i></span>
                <div>
                    <h2 id="store-visit-title">La boutique à Témara</h2>
                    <address>
                        @foreach (config('storefront.address') as $line)<span>{{ $line }}</span>@endforeach
                    </address>
                </div>
            </div>
            <figure class="store-contact-map">
                <iframe src="{{ config('storefront.map_embed') }}" title="Carte de la boutique Mobidigitech à Témara"
                    width="600" height="450" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                <figcaption>
                    <a class="store-button store-button-outline" href="{{ config('storefront.map_directions') }}" target="_blank" rel="noopener noreferrer">
                        <i class="far fa-map-signs" aria-hidden="true"></i> Calculer un itinéraire <i class="far fa-external-link" aria-hidden="true"></i>
                    </a>
                </figcaption>
            </figure>
        </section>
    </div>
</main>
@endsection

@section('script')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="{{ asset('assets/user/js/mdt-contact.js') }}" defer></script>
@endsection
