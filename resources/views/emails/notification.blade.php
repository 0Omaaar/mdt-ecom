@extends('emails.layout')

@section('title', 'Nouvelle notification')

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 14px;">Nouvelle notification</h1>
    <p>Bonjour ADMIN MDT,</p>
    @if (!empty($contact))
        <p>Vous avez reçu un nouveau message via le formulaire de contact de <strong>{{ $contact->name }}</strong> ({{ $contact->email }}).</p>
        <div style="padding:12px 14px;background:#EDF5FF;border-left:3px solid #0063D1;margin:14px 0;">
            <strong>{{ $contact->subject }}</strong>
            <p style="margin:6px 0 0;white-space:pre-line;">{{ $contact->message }}</p>
        </div>
        <p style="margin:18px 0;"><a href="{{ route('admin.contact.index') }}#message-{{ $contact->id }}" style="display:inline-block;padding:10px 15px;background:#F4A238;color:#142641;text-decoration:none;font-weight:bold;">Lire et répondre dans l’administration</a></p>
    @else
        <p>Une nouvelle notification de type <strong>{{ $content }}</strong> vous attend.</p>
        <p>Pour plus de détails, rendez-vous sur votre page d’administration.</p>
        <p style="margin:18px 0;"><a href="{{ route('admin.index') }}" style="display:inline-block;padding:10px 15px;background:#F4A238;color:#142641;text-decoration:none;font-weight:bold;">Ouvrir l’administration</a></p>
    @endif
    <p style="margin-bottom:0;">Bien cordialement,<br>L’équipe <strong>MOBIDIGITECH</strong></p>
@endsection
