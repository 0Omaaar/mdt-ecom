@extends('base')

@section('seo_title', 'Contactez-nous | Mobidigitech - Support & Assistance')
@section('seo_description', 'Contactez l\'équipe Mobidigitech pour toute question, support ou renseignement. Nous sommes disponibles pour vous aider. Adresse: Rabat, Maroc.')
@section('seo_keywords', 'contact Mobidigitech, support Mobidigitech, service client Maroc, aide informatique Maroc')

@section('seo_schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Mobidigitech",
    "url": "https://mobidigitech.ma",
    "telephone": "+212-080-857-6413",
    "email": "sales@mobidigitech.com",
    "address": {
        "@type": "PostalAddress",
        "streetAddress": "Rue Alkitres 643/84 Magasin N 2 Guich Loudaya",
        "addressLocality": "Rabat",
        "addressCountry": "MA"
    },
    "hasMap": "https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13240.51951354877!2d-6.8878281!3d33.9377875"
}
</script>
@endsection

@section('content')
<main class="store-width store-page">
    @include('user.layouts.under-header', ['currentPage' => 'Contact'])
    <header class="store-page-heading"><h1>Contact</h1><p>Une question sur un produit, une livraison ou une commande ?</p></header>
    <div class="store-contact">
        <section class="store-contact-info store-panel" aria-labelledby="store-visit-title">
            <h2 id="store-visit-title">La boutique à Témara</h2>
            <address>
                <p><i class="far fa-map-marker-alt" aria-hidden="true"></i> Rue Alkitres 643/84, magasin nº 2<br>Guich Loudaya, Témara</p>
                <p><i class="far fa-phone" aria-hidden="true"></i> <a href="tel:+212808576413">080 857 64 13</a></p>
                <p><i class="far fa-envelope" aria-hidden="true"></i> <a href="mailto:sales@mobidigitech.com">sales@mobidigitech.com</a></p>
            </address>
            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d13240.51951354877!2d-6.8878281!3d33.9377875" title="Emplacement de la boutique Mobidigitech" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>
        <section class="store-panel" aria-labelledby="store-message-title">
            <h2 id="store-message-title">Envoyez-nous un message</h2>
            @include('user.layouts.feedback-form', ['feedbackRoute' => route('contact.store'), 'showRecaptcha' => true])
        </section>
    </div>
</main>
@endsection
