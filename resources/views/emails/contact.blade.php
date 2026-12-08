@extends('emails.layout')

@section('title', 'Réponse à votre message')

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 14px;">Bonjour {{ $contact->name }},</h1>
    <p>Merci de nous avoir contacté à propos de <strong>{{ $contact->subject }}</strong>.</p>
    <div style="padding:12px 14px;background:#EDF5FF;border-left:3px solid #0063D1;">
        <strong>Votre message</strong>
        <p style="margin:6px 0 0;white-space:pre-line;">{{ $contact->message }}</p>
    </div>
    <p>Nous avons bien pris en compte votre message et nous nous engageons à y répondre dans les plus brefs délais.</p>
    @if ($response)
        <h2 style="font-size:17px;margin-bottom:4px;">Notre réponse</h2>
        <p style="margin-top:0;white-space:pre-line;">{{ $response }}</p>
    @endif
    <p>Si vous avez d'autres questions, n'hésitez pas à répondre directement à cet e-mail.</p>
    <p>Merci encore pour votre confiance, et à très bientôt !</p>
    <p style="margin-bottom:0;">Cordialement,<br>L'équipe de <strong>MOBIDIGITECH</strong></p>
@endsection
