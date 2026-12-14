<?php

namespace App\Http\Controllers;

use App\Mail\NewsletterMail;
use App\Models\Newsletter;
use App\Models\Product;
use App\Support\CatalogImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function index()
    {
        $newsletters = Newsletter::latest()->get();
        $products = Product::with('images')->orderBy('name')->get();

        return view('admin.newsletters.index', compact('newsletters', 'products'));
    }


    public function store(Request $request)
    {
        try {
            $newsletter = new Newsletter();
            $newsletter->email = $request->email;
            $newsletter->save();

            return redirect()->back()->with('success', 'Votre Email est enregistré avec succès, merci !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors d\'ajout de votre email !');
        }
    }

    public function sendMail(Request $request)
    {
        $input = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'emails' => 'required|string',
            'message' => 'nullable|string',
        ]);
        $recipients = array_values(array_unique(array_filter(
            array_map('trim', explode(',', $input['emails'])),
            fn (string $email) => $email !== ''
        )));
        Validator::make(['recipients' => $recipients], [
            'recipients' => 'required|array|min:1',
            'recipients.*' => 'required|email',
        ], ['recipients.*.email' => 'Une adresse de la sélection est invalide.'])->validate();

        $sent = 0;
        try {
            $product = Product::findOrFail($input['product_id']);
            $productData = [
                'productName' => $product->name,
                'productImage' => CatalogImages::thumbnail($product),
                'productImagePath' => CatalogImages::thumbnailPath($product),
                'productDescription' => $product->brief_description,
                'productPrice' => number_format((float) $product->price, 2, ',', ' ') . ' DH',
                'messageContent' => $input['message'] ?? null,
                'productUrl' => route('product', $product->id),
            ];

            foreach ($recipients as $email) {
                Mail::to($email)->send(new NewsletterMail($productData));
                ++$sent;
            }

            $status = count($recipients) === 1
                ? 'E-mail envoyé avec succès.'
                : count($recipients) . ' e-mails envoyés avec succès.';

            return $request->expectsJson()
                ? response()->json(['message' => $status])
                : redirect()->back()->with('success', $status);
        } catch (\Exception $exception) {
            report($exception);
            $message = $sent
                ? "L’envoi a été interrompu après {$sent} envoi(s). Vérifiez la sélection avant de réessayer."
                : 'L’envoi de la newsletter a rencontré une erreur.';

            return $request->expectsJson()
                ? response()->json(['message' => $message, 'sent' => $sent], 500)
                : redirect()->back()->with('error', $message);
        }
    }


    public function destroy(Request $request, $id)
    {
        try {
            $newsletter = Newsletter::findOrfail($id);
            $newsletter->delete();

            $message = 'Adresse retirée de la newsletter.';
            return $request->expectsJson()
                ? response()->json(['message' => $message])
                : redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            $message = 'L’adresse n’a pas pu être retirée de la newsletter.';
            return $request->expectsJson()
                ? response()->json(['message' => $message], 409)
                : redirect()->back()->with('error', $message);
        }
    }
}
