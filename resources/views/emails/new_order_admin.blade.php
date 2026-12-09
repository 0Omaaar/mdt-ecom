@extends('emails.layout')

@section('title', 'Nouvelle commande #' . $order->id)

@section('content')
    <h1 style="font-size:24px;line-height:1.2;margin:0 0 6px;">Nouvelle commande #{{ $order->id }}</h1>
    <p style="margin:0 0 18px;color:#546052;">{{ ($order->created_at ?? now())->format('d/m/Y H:i') }}</p>

    <h2 style="font-size:17px;margin:16px 0 6px;">Coordonnées du client</h2>
    <div style="padding:12px 14px;background:#f0f3eb;">
        <strong>{{ $order->prenom }} {{ $order->nom }}</strong>
        <div>{{ $order->client_type === 'societe' ? 'Société' : 'Particulier' }}</div>
        @if ($order->client_type === 'societe')
            <div>{{ $order->company_name }} · ICE {{ $order->ice }}</div>
        @endif
        <div>{{ $order->adresse }}, {{ $order->ville }}</div>
        <div><a href="tel:{{ $order->phone }}" style="color:#35533c;">{{ $order->phone }}</a> · <a href="mailto:{{ $order->email }}" style="color:#35533c;">{{ $order->email }}</a></div>
        @if ($order->note)<p style="margin:8px 0 0;white-space:pre-line;">{{ $order->note }}</p>@endif
    </div>

    <h2 style="font-size:17px;margin:16px 0 6px;">Articles commandés</h2>
    <table width="100%" cellspacing="0" cellpadding="6" style="border-collapse:collapse;font-size:13px;">
        <thead>
            <tr style="background:#edf1e6;text-align:left;">
                <th scope="col">Produit</th><th scope="col">Qté</th><th scope="col">Prix unitaire</th><th scope="col" style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr style="border-bottom:1px solid #dce2d8;">
                    <td>{{ $item->product?->name ?? 'Produit #' . $item->product_id }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }} DH</td>
                    <td style="text-align:right;">{{ number_format($item->price * $item->quantity, 2) }} DH</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>
        <strong>Livraison</strong>
        {{ match ($order->shipping_method) {'transport' => 'Frais de transport · 50 DH', 'gratuite' => 'Livraison gratuite', default => 'Retrait en boutique'} }}
        <br><strong>Paiement</strong> {{ $order->payment_method === 'cod' || !$order->payment_method ? 'Paiement à la livraison' : strtoupper($order->payment_method) }}
    </p>
    <p style="padding:12px 14px;background:#f0f3eb;"><strong>Total de la commande</strong> {{ number_format($order->total_price, 2) }} DH</p>
    <p style="margin:18px 0 0;"><a href="{{ route('admin.orders.show', $order->id) }}" style="display:inline-block;padding:10px 15px;background:#d9f24b;color:#181b16;text-decoration:none;font-weight:bold;">Voir la commande</a></p>
@endsection
