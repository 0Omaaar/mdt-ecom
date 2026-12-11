<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers;

use App\Mail\ReviewMail;
use App\Models\Product;
use App\Models\Review;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ReviewController extends Controller
{
    public function index(){
        $reviews = Review::orderBy('created_at', 'DESC')->get();

        return view('admin.reviews.index', compact('reviews'));
    }



    public function store(Request $request, $id){
        try{
            $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            ]);

            $review = new Review();
            $review->name = $request->name;
            $review->email = $request->email;
            $review->subject = $request->subject;
            $review->message = $request->message;

            $product = Product::findOrFail($id);
            $review->product_id = $product->id;

            $review->save();

            return redirect()->back()->with('success', 'Votre Avis est envoyé avec succès, merci !');
        } catch(Exception $e) {
            return redirect()->back()->with('error', 'Une erreur est survenue lors d ajout de votre avis !');
        }
    }

    public function answerReviewWithMail(Request $request, $id){
        $review = Review::findOrFail($id);

        try {
            Mail::to($review->email)->send(new ReviewMail($review, $request->response));

            $review->status = 'Traité';
            $review->save();

            return redirect()->back()->with('success', 'Votre Réponse est envoyée avec succès');
        } catch (Exception $exception) {
            report($exception);
            return redirect()->back()->with('error', 'L’envoi de la réponse a rencontré une erreur.');
        }
    }

    public function destroy($id){
        try{
            $review = Review::findOrfail($id);
            $review->delete();

            return redirect()->back()->with('success', 'Avis supprimé avec succès');
        }catch(Exception $e){
            return redirect()->back()->with('error', 'Une erreur est survenue lors de suppression d avis !');
        }
    }
}
