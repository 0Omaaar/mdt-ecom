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
        $products = Product::all();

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
        $recipients = array_unique(array_map('trim', explode(',', $input['emails'])));
        Validator::make(['recipients' => $recipients], [
            'recipients.*' => 'required|email',
        ], ['recipients.*.email' => 'Une adresse de la sélection est invalide.'])->validate();

        try {
            $product = Product::findOrFail($input['product_id']);
            $productData = [
                'productName' => $product->name,
                'productImage' => CatalogImages::thumbnail($product),
                'productDescription' => $product->brief_description,
                'productPrice' => $product->price,
                'messageContent' => $input['message'] ?? null,
                'productUrl' => route('product', $product->id),
            ];

            foreach ($recipients as $email) {
                Mail::to($email)->queue(new NewsletterMail($productData));
            }

            return redirect()->back()->with('success', 'E-mail mis en file d’envoi.');
        } catch (\Exception $exception) {
            report($exception);
            return redirect()->back()->with('error', 'L’envoi de la newsletter a rencontré une erreur.');
        }
    }


    public function destroy($id)
    {
        try {
            $newsletter = Newsletter::findOrfail($id);
            $newsletter->delete();

            return redirect()->back()->with('success', 'Email supprimé avec succès');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de suppression d\'email !');
        }
    }
}
