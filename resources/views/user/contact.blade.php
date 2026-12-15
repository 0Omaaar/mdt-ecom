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
@php
    $recaptchaConfigured = filled(config('services.recaptcha.key')) && filled(config('services.recaptcha.secret'));
@endphp
<main class="store-width store-page store-contact-page">
    @include('user.layouts.under-header', ['currentPage' => 'Contact'])

    <section class="store-contact-hero" aria-labelledby="contact-page-title">
        <div class="store-contact-hero-copy">
            <span class="store-contact-eyebrow">
                <i class="far fa-headset" aria-hidden="true"></i> Service client · Témara & Maroc
            </span>
            <h1 id="contact-page-title">Contactez <span>Mobidigitech</span></h1>
            <p>Un conseil avant d’acheter, un suivi de commande ou une question sur la livraison ? Échangez directement avec notre équipe.</p>
        </div>

        <div class="store-contact-quickgrid" aria-label="Moyens de contact directs">
            <a class="store-contact-quickcard" href="tel:{{ config('storefront.phone_international') }}">
                <span class="store-contact-quickicon"><i class="far fa-phone-alt" aria-hidden="true"></i></span>
                <span class="store-contact-quickbody">
                    <small>Téléphone</small>
                    <strong>{{ config('storefront.phone') }}</strong>
                    <span>Lun – Sam · 09h00 – 18h00</span>
                </span>
            </a>

            <div class="store-contact-quickcard store-contact-quickcard-email">
                <a class="store-contact-quicklink" href="mailto:{{ config('storefront.email') }}">
                    <span class="store-contact-quickicon"><i class="far fa-envelope" aria-hidden="true"></i></span>
                    <span class="store-contact-quickbody">
                        <small>E-mail direct</small>
                        <strong>{{ config('storefront.email') }}</strong>
                        <span>Réponse rapide par e-mail</span>
                    </span>
                </a>
                <button type="button" class="store-contact-copy" data-copy-email="{{ config('storefront.email') }}" aria-label="Copier l’adresse e-mail {{ config('storefront.email') }}">
                    <i class="far fa-copy" aria-hidden="true"></i>
                    <span>Copier</span>
                </button>
            </div>

            <a class="store-contact-quickcard" href="#store-visit-title">
                <span class="store-contact-quickicon store-contact-quickicon-warm"><i class="far fa-map-marker-alt" aria-hidden="true"></i></span>
                <span class="store-contact-quickbody">
                    <small>Boutique physique</small>
                    <strong>{{ config('storefront.location') }}</strong>
                    <span>Retrait gratuit sur place</span>
                </span>
            </a>
        </div>
    </section>

    <div class="store-contact">
        <section class="store-panel store-contact-message" aria-labelledby="store-message-title">
            <header class="store-contact-panel-head">
                <span class="store-contact-pin store-contact-pin-blue"><i class="far fa-paper-plane" aria-hidden="true"></i></span>
                <div>
                    <h2 id="store-message-title">Envoyez-nous un message</h2>
                    <p>Sélectionnez un sujet et détaillez votre demande. Notre équipe vous répond par e-mail.</p>
                </div>
            </header>

            @if (session()->has('success'))
                <div class="store-contact-confirmation" role="status">
                    <i class="far fa-check-circle" aria-hidden="true"></i>
                    <div>
                        <strong>Message transmis avec succès</strong>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @include('user.layouts.feedback-form', ['feedbackRoute' => route('contact.store'), 'showRecaptcha' => true])
        </section>

        <section class="store-panel store-contact-info" aria-labelledby="store-visit-title">
            <div class="store-contact-address">
                <span class="store-contact-pin"><i class="far fa-store" aria-hidden="true"></i></span>
                <div class="store-contact-address-copy">
                    <div class="store-contact-address-top">
                        <h2 id="store-visit-title">La boutique à Témara</h2>
                        <span class="store-contact-badge">Retrait & SAV</span>
                    </div>
                    <address>
                        @foreach (config('storefront.address') as $line)<span>{{ $line }}</span>@endforeach
                    </address>
                </div>
            </div>

            <div class="store-contact-highlights">
                <div class="store-contact-highlight">
                    <i class="far fa-clock" aria-hidden="true"></i>
                    <div>
                        <small>Horaires d’ouverture</small>
                        <strong>Lun – Sam · 09h00 – 18h00</strong>
                    </div>
                </div>
                <div class="store-contact-highlight">
                    <i class="far fa-truck" aria-hidden="true"></i>
                    <div>
                        <small>Livraison & Retrait</small>
                        <strong>Témara, Rabat & tout le Maroc</strong>
                    </div>
                </div>
            </div>

            <figure class="store-contact-map">
                <div class="store-contact-map-frame">
                    <iframe src="{{ config('storefront.map_embed') }}" title="Carte de la boutique Mobidigitech à Témara"
                        width="600" height="450" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
                <figcaption>
                    <a class="store-button" href="{{ config('storefront.map_directions') }}" target="_blank" rel="noopener noreferrer">
                        <i class="far fa-directions" aria-hidden="true"></i> Calculer un itinéraire
                    </a>
                    @if (config('storefront.review_url'))
                        <a class="store-button store-button-outline" href="{{ config('storefront.review_url') }}" target="_blank" rel="noopener noreferrer">
                            <i class="far fa-star" aria-hidden="true"></i> Avis Google
                        </a>
                    @endif
                </figcaption>
            </figure>

            <aside class="store-contact-assist" aria-label="Suivi et assistance">
                <div>
                    <strong>Déjà client ou suivi de commande ?</strong>
                    <p>{{ auth()->check() ? 'Accédez à vos tickets d’assistance ou suivez vos commandes en direct.' : 'Connectez-vous pour suivre vos commandes ou ouvrir un ticket d’assistance.' }}</p>
                </div>
                <a class="store-button store-button-accent" href="{{ auth()->check() ? route('support.index') : route('login') }}">
                    <i class="far {{ auth()->check() ? 'fa-comments' : 'fa-user' }}" aria-hidden="true"></i>
                    {{ auth()->check() ? 'Assistance en ligne' : 'Mon compte' }}
                </a>
            </aside>
        </section>
    </div>
</main>
@endsection

@section('script')
    @if ($recaptchaConfigured)
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    <script src="{{ asset('assets/user/js/mdt-contact.js') }}" defer></script>
@endsection
