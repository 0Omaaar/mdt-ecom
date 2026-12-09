@extends('emails.layout')

@section('title', 'Nouvelle notification')

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 14px;">Nouvelle notification</h1>
    <p>Bonjour ADMIN MDT,</p>
    <p>Une nouvelle notification de type <strong>{{ $content }}</strong> vous attend.</p>
    <p>Pour plus de détails, rendez-vous sur votre page d’administration.</p>
    <p style="margin:18px 0;"><a href="{{ route('admin.index') }}" style="display:inline-block;padding:10px 15px;background:#d9f24b;color:#181b16;text-decoration:none;font-weight:bold;">Ouvrir l’administration</a></p>
    <p style="margin-bottom:0;">Bien cordialement,<br>L’équipe <strong>MOBIDIGITECH</strong></p>
@endsection
