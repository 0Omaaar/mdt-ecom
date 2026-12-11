<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public $session_id;

    public function __construct()
    {
        $this->session_id = session()->getId();
    }


    public function checkoutPage(){
        $cart = $this->getUserCart();
        $categories = Category::all();
        $randomProducts = Product::inRandomOrder()->take(6)->get();


        return view('user.cart.checkout', compact('cart', 'categories', 'randomProducts'));
    }

    public function orderCompleted(Request $request){
        $cart = $this->getUserCart();
        $categories = Category::all();
        $randomProducts = Product::inRandomOrder()->take(6)->get();


        $query = Order::forCustomer($request);
        $orderId = $request->session()->get('completed_order_id');
        $order = $orderId
            ? (clone $query)->find($orderId)
            : (clone $query)->whereDate('created_at', today())->latest('id')->first();
        $orderExists = $order !== null;

        return view('user.cart.orderCompleted', compact('cart', 'categories', 'randomProducts', 'order', 'orderExists'));
    }



    public function getUserCart(){
        $cart = null;
        if(Auth::check()){
            $cart = Cart::where('user_id', Auth::user()->id)->first();
        }else{
            $cart = Cart::where('session_id', $this->session_id)->first();
        }
        return $cart;
    }
}
