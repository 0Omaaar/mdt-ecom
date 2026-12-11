<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Support\StorefrontPricing;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class CartController extends Controller
{
    public function index(){
        $categories = Category::all();
        $cart = $this->getUserCart()?->applyStorefrontPrices();
        $randomProducts = Product::inRandomOrder()->take(6)->get();


        return view('user.cart.cart', compact('categories', 'cart', 'randomProducts'));
    }

    public function addToCart(Request $request, $id)
    {
        $quantity = $request->validate(['quantity' => ['required', 'integer', 'min:1']])['quantity'];

        try {
            $cart = DB::transaction(function () use ($request, $id, $quantity) {
                $owner = $request->user() ? ['user_id' => $request->user()->id] : ['session_id' => $request->session()->getId()];
                $cart = Cart::firstOrCreate($owner);
                $cart = Cart::lockForUpdate()->findOrFail($cart->id);
                $product = Product::lockForUpdate()->findOrFail($id);
                $item = CartItem::firstOrNew(['cart_id' => $cart->id, 'product_id' => $product->id]);
                $requestedQuantity = (int) $item->quantity + $quantity;
                if ($product->stock_status !== 'instock' || $requestedQuantity > $product->quantity) {
                    throw new \DomainException('La quantité disponible est insuffisante.');
                }

                $item->fill(['price' => StorefrontPricing::unitPrice($product), 'quantity' => $requestedQuantity])->save();

                return $cart->applyStorefrontPrices(persist: true);
            }, 3);
        } catch (\DomainException $exception) {
            return $request->expectsJson()
                ? response()->json(['message' => $exception->getMessage()], 422)
                : back()->with('error', $exception->getMessage());
        }

        $message = 'Produit ajouté au panier.';
        if ($request->expectsJson()) {
            return $this->drawerResponse($cart, $message);
        }

        return back()->with('success', $message);
    }

    public function removeItemFromCart(Request $request, $id)
    {
        try {
            $cart = DB::transaction(function () use ($id) {
                $cart = Cart::lockForUpdate()->findOrFail($this->getUserCart()?->id);
                $cart->items()->findOrFail($id)->delete();

                if ($cart->items()->exists()) {
                    return $cart->applyStorefrontPrices(persist: true);
                }

                $cart->delete();

                return null;
            }, 3);
        } catch (ModelNotFoundException) {
            $message = 'Cet article ne figure plus dans votre panier.';

            return $request->expectsJson()
                ? $this->drawerResponse($this->getUserCart()?->applyStorefrontPrices(), $message, 404)
                : back()->with('error', $message);
        }

        $message = 'Article supprimé du panier.';

        return $request->expectsJson()
            ? $this->drawerResponse($cart, $message)
            : back()->with('success', $message);
    }

    private function drawerResponse(?Cart $cart, string $message, int $status = 200): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'count' => $cart?->items->count() ?? 0,
            'drawer' => view('user.layouts.panier', ['cart' => $cart])->render(),
        ], $status);
    }

    public function addQuantity($id)
    {
        return $this->changeQuantity($id, 1);
    }

    public function decreaseQuantity($id)
    {
        return $this->changeQuantity($id, -1);
    }

    private function changeQuantity($id, int $step)
    {
        try {
            DB::transaction(function () use ($id, $step) {
                $cart = Cart::lockForUpdate()->findOrFail($this->getUserCart()?->id);
                $item = $cart->items()->findOrFail($id);
                $quantity = $item->quantity + $step;

                if ($quantity < 1) {
                    throw new \DomainException('Quantité minimale atteinte pour ce produit.');
                }

                if ($step > 0 && $quantity > $item->product->quantity) {
                    throw new \DomainException('Quantité maximum atteinte pour ce produit.');
                }

                $item->update(['quantity' => $quantity]);
                $cart->applyStorefrontPrices(persist: true);
            }, 3);
        } catch (ModelNotFoundException) {
            return back()->with('error', 'Cet article ne figure plus dans votre panier.');
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back();
    }

    public function getUserCart(){
        $cart = null;
        if(Auth::check()){
            $cart = Cart::where('user_id', Auth::user()->id)->first();
        }else{
            $cart = Cart::where('session_id', session()->getId())->first();
        }
        return $cart;
    }

}
