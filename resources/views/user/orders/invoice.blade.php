<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Facture {{ $order->invoiceNumber() }}</title>
<style>
    @page { margin: 34pt 35pt 42pt; }
    body { margin: 0; color: #142641; font: 10pt/1.45 "DejaVu Sans", sans-serif; word-wrap: break-word; }
    table { width: 100%; border-collapse: collapse; }
    td, th { vertical-align: top; }
    .right { text-align: right; }
    .head { border-bottom: 4pt solid #0063D1; padding-bottom: 14pt; margin-bottom: 18pt; }
    .head img { width: 126pt; height: auto; }
    h1 { font-size: 25pt; letter-spacing: -1pt; margin: 0; color: #102B52; }
    h2 { font-size: 10pt; margin: 0 0 6pt; color: #0063D1; }
    p { margin: 0 0 4pt; }
    .reference { font-size: 13pt; font-weight: bold; color: #102B52; }
    .muted { color: #465C76; }
    .addresses { margin-bottom: 12pt; }
    .addresses td { width: 50%; padding: 11pt; background: #F3F7FC; }
    .payment { padding: 7pt 10pt; border-left: 3pt solid #F4A238; background: #FFF3E1; margin: 0 0 15pt; }
    .lines th { padding: 7pt 6pt; background: #102B52; color: #fff; font-size: 8pt; text-align: left; }
    .lines td { padding: 7pt 6pt; border-bottom: 1pt solid #D8E3EF; }
    .lines .right { text-align: right; white-space: nowrap; }
    .lines tr { page-break-inside: avoid; }
    .totals { width: 51%; margin: 14pt 0 12pt auto; page-break-inside: avoid; }
    .totals td { padding: 5pt 8pt; }
    .total td { background: #F4A238; color: #102B52; font-weight: bold; }
    .note { margin: 12pt 0; color: #465C76; font-size: 9pt; }
    footer { border-top: 1pt solid #D8E3EF; padding-top: 9pt; color: #465C76; font-size: 8pt; }
</style>
</head>
<body>
    <div class="head">
        <table>
            <tr>
                <td>@if ($logo)<img src="{{ $logo }}" alt="Mobidigitech">@else <strong>Mobidigitech</strong>@endif</td>
                <td class="right">
                    <h1>Facture</h1>
                    <div class="reference">{{ $order->invoiceNumber() }}</div>
                    <div class="muted">Commande nº {{ $order->id }} · {{ $order->created_at?->format('d/m/Y') ?? '—' }}</div>
                    @if ($order->status === 'annulée')<strong>Commande annulée</strong>@endif
                </td>
            </tr>
        </table>
    </div>

    <table class="addresses">
        <tr>
            <td>
                <h2>Émetteur</h2>
                <p><strong>Mobidigitech</strong></p>
                @foreach (config('storefront.address') as $line)<p>{{ $line }}</p>@endforeach
                <p>{{ config('storefront.phone') }} · {{ config('storefront.email') }}</p>
                @foreach (['ICE' => 'invoice_ice', 'IF' => 'invoice_if', 'RC' => 'invoice_rc'] as $label => $key)
                    @if (config('storefront.' . $key))<p>{{ $label }} {{ config('storefront.' . $key) }}</p>@endif
                @endforeach
            </td>
            <td>
                <h2>Client</h2>
                @if ($order->company_name)<p><strong>{{ $order->company_name }}</strong></p>@endif
                <p>{{ trim($order->prenom . ' ' . $order->nom) ?: '—' }}</p>
                @if ($order->adresse || $order->ville)<p>{{ $order->adresse }} {{ $order->ville }}</p>@endif
                @if ($order->email)<p>{{ $order->email }}</p>@endif
                @if ($order->ice)<p>ICE {{ $order->ice }}</p>@endif
            </td>
        </tr>
    </table>

    <div class="payment"><strong>{{ $order->paymentLabel() }}</strong> · {{ ucfirst($order->payment_status ?: 'Non renseigné') }}</div>
    <table class="lines">
        <thead><tr><th>Article</th><th class="right">Qté</th><th class="right">Prix unitaire</th><th class="right">Montant</th></tr></thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    <td>{{ $item['name'] }}</td><td class="right">{{ $item['quantity'] }}</td>
                    <td class="right">{{ number_format((float) $item['price'], 2, ',', ' ') }} DH</td>
                    <td class="right">{{ number_format($item['price'] * $item['quantity'], 2, ',', ' ') }} DH</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Le détail des articles de cette commande archivée n’est plus disponible.</td></tr>
            @endforelse
        </tbody>
    </table>
    <table class="totals">
        <tr><td>Articles</td><td class="right">{{ number_format($order->total_price - $order->shipping_cost, 2, ',', ' ') }} DH</td></tr>
        <tr><td>Livraison</td><td class="right">{{ number_format((float) $order->shipping_cost, 2, ',', ' ') }} DH</td></tr>
        <tr class="total"><td>Total de la commande</td><td class="right">{{ number_format((float) $order->total_price, 2, ',', ' ') }} DH</td></tr>
    </table>
    <footer>Pour vos questions, contactez {{ config('storefront.email') }} en indiquant la référence {{ $order->invoiceNumber() }}.</footer>
</body>
</html>
