@extends('emails.layout')

@section('title', 'Nouvelle alerte produit')

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 14px;">Nouvelle alerte produit !</h1>
    @isset($productName)
        <div style="padding:14px;background:#EDF5FF;">
            @if (!empty($productImage) || !empty($productImagePath))
                @php
                    $embeddedImage = (isset($message) && !empty($productImagePath) && is_file($productImagePath))
                        ? $message->embed($productImagePath)
                        : ($productImage ?? '');
                @endphp
                <img src="{{ $embeddedImage }}" alt="{{ $productName }}" width="320" style="display:block;max-width:100%;height:auto;margin:0 auto 12px;">
            @endif
            <h2 style="font-size:19px;margin:0 0 8px;">{{ $productName }}</h2>
            <div>{!! html_entity_decode($productDescription ?? '') !!}</div>
            <p style="margin-bottom:0;"><strong>Prix</strong> {{ $productPrice }}</p>
        </div>
    @endisset
    @isset($messageContent)<p style="white-space:pre-line;">{{ $messageContent }}</p>@endisset
    @if (!empty($productUrl))
        <p style="margin:18px 0;"><a href="{{ $productUrl }}" style="display:inline-block;padding:10px 15px;background:#F4A238;color:#142641;text-decoration:none;font-weight:bold;">Découvrir le produit</a></p>
    @endif
    <p style="margin-bottom:0;">L’équipe <strong>Mobidigitech</strong></p>
@endsection
