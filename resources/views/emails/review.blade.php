@extends('emails.layout')

@section('title', 'Réponse à votre avis')

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 14px;">Bonjour {{ $review->name }},</h1>
    <p>Merci d'avoir pris le temps de nous envoyer votre avis concernant notre produit <strong>{{ $review->product->name }}</strong>.</p>
    <div style="padding:12px 14px;background:#f0f3eb;border-left:3px solid #78936e;">
        <strong>Votre avis</strong>
        <p style="margin:6px 0;"><strong>{{ $review->subject }}</strong></p>
        <p style="margin:0;white-space:pre-line;">{{ $review->message }}</p>
    </div>
    <p>Nous avons bien pris en compte votre retour, et nous ferons de notre mieux pour améliorer notre service en fonction de vos remarques.</p>
    @if ($response)
        <h2 style="font-size:17px;margin-bottom:4px;">Notre réponse</h2>
        <p style="margin-top:0;white-space:pre-line;">{{ $response }}</p>
    @endif
    <p>Si vous avez d'autres questions ou suggestions, n'hésitez pas à nous répondre directement à cet email.</p>
    <p>Merci encore pour votre confiance et votre soutien.</p>
    <p style="margin-bottom:0;">Cordialement,<br>L'équipe de <strong>MOBIDIGITECH</strong></p>
@endsection
