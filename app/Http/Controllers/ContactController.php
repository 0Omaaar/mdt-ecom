<?php

namespace App\Http\Controllers;

use App\Events\NewOrder;
use App\Mail\ContactMail;
use App\Mail\NotificationMail;
use App\Mail\ReviewMail;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;


class ContactController extends Controller
{
    public $session_id;

    public function __construct()
    {
        $this->session_id = session()->getId();
    }


    public function index()
    {
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $products = Product::query();
        $brands = Brand::all();
        $randomProducts = Product::inRandomOrder()->take(6)->get();
        $cart = $this->getUserCart();


        return view('user.contact', compact(
            'categories',
            'subcategories',
            'products',
            'brands',
            'randomProducts',
            'cart'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'g-recaptcha-response' => 'required|string|max:4096',
        ], [
            'required' => 'Ce champ est obligatoire.',
            'email.email' => 'Saisissez une adresse e-mail valide.',
            'max' => 'Ce texte est trop long.',
            'g-recaptcha-response.required' => 'Complétez la vérification de sécurité.',
        ]);
        $formInput = $request->only('name', 'email', 'subject', 'message');

        try {
            $verification = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $data['g-recaptcha-response'],
                'remoteip' => $request->ip(),
            ]);
            $verified = $verification->successful() && $verification->json('success') === true;
        } catch (\Illuminate\Http\Client\ConnectionException $exception) {
            $verified = false;
        }
        if (!$verified) {
            return back()->withInput($formInput)->withErrors([
                'g-recaptcha-response' => 'La vérification a échoué. Réessayez pour envoyer votre message.',
            ]);
        }

        try {
            $contact = DB::transaction(function () use ($request, $formInput) {
                $contact = \App\Models\ContactSubmission::create($formInput + [
                    'ip_address' => $request->ip(),
                    'submitted_from_page' => mb_substr($request->headers->get('referer', ''), 0, 255),
                ]);
                Notification::create([
                    'subject' => 'new-contact',
                    'content' => 'Nouveau message reçu depuis le formulaire de contact.',
                    'subject_id' => $contact->id,
                ]);

                return $contact;
            });
        } catch (\Exception $exception) {
            report($exception);
            return back()->withInput($formInput)->with('error', 'Impossible d’enregistrer votre message. Réessayez dans un instant.');
        }

        rescue(fn () => event(new NewOrder($contact->id)));
        $adminEmail = config('mail.from.address', 'admin@mobidigitech.com');
        if ($adminEmail) {
            rescue(fn () => Mail::to($adminEmail)->send(new NotificationMail('notification-contact', $contact->email, 'Nouveau message de ' . $contact->name)));
        }

        return back()->with('success', 'Votre message a bien été envoyé.');
    }

    // admin functions

    public function admin_index()
    {
        $contacts = \App\Models\ContactSubmission::latest()->get();

        return view('admin.contact.index', compact('contacts'));
    }

    public function answerContactWithMail(Request $request, $id)
    {
        $contact = \App\Models\ContactSubmission::findOrFail($id);

        try {
            Mail::to($contact->email)->send(new ContactMail((object)$contact->toArray(), $request->response));

            $contact->status = 'Traité';
            $contact->save();

            return redirect()->back()->with('success', 'Votre Réponse est envoyée avec succès');
        } catch (\Exception $exception) {
            report($exception);
            return redirect()->back()->with('error', 'L’envoi de la réponse a rencontré une erreur.');
        }
    }

    public function destroy($id)
    {
        try {
            $contact = \App\Models\ContactSubmission::findOrfail($id);
            $contact->delete();

            return redirect()->back()->with('success', 'Message supprimé avec succès');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors de suppression de message !');
        }
    }

    public function getUserCart()
    {
        $cart = null;
        if (Auth::check()) {
            $cart = Cart::where('user_id', Auth::user()->id)->first();
        } else {
            $cart = Cart::where('session_id', $this->session_id)->first();
        }
        return $cart;
    }
}
