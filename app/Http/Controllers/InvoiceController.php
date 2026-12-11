<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function show(Request $request, int $id)
    {
        $order = Order::forCustomer($request)->findOrFail($id);
        $items = $order->invoice_items ?? $order->items()->with('product')->get()->map(fn ($item) => [
            'name' => $item->product?->name ?? ('Produit #' . $item->product_id),
            'price' => $item->price,
            'quantity' => $item->quantity,
        ])->all();

        $logoPath = public_path('images/images/Login/newlogo.png');
        $logo = is_file($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
        $options = new Options(['isRemoteEnabled' => false, 'isPhpEnabled' => false, 'isJavascriptEnabled' => false]);
        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('user.orders.invoice', compact('order', 'items', 'logo'))->render(), 'UTF-8');
        $pdf->setPaper('A4');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Facture-' . $order->invoiceNumber() . '.pdf"',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
