<?php

namespace App\Http\Controllers;

use App\Events\NewOrder;
use App\Mail\NotificationMail;
use App\Mail\NewOrderAdminMail;
use App\Models\Cart;
use App\Models\CustomerNotification;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Support\StorefrontPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function createOrder(Request $request){
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'adresse' => 'required|string|max:2000',
            'ville' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255',
            'client_type' => 'nullable|in:particulier,societe',
            'company_name' => 'nullable|required_if:client_type,societe|string|max:255',
            'ice' => 'nullable|required_if:client_type,societe|string|max:50',
            'cin' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:2000',
            'shipping_method' => 'required|in:local,transport,gratuite',
            'payment_method' => 'required|in:cod',
            'cart_subtotal' => 'nullable|decimal:0,2|min:0',
        ]);

        try{
            DB::beginTransaction();


            $cart = $this->getUserCart();
            $cart = $cart ? Cart::lockForUpdate()->find($cart->id)?->applyStorefrontPrices() : null;
            if ($cart && $cart->items->isNotEmpty()) {
                if (isset($validated['cart_subtotal']) && StorefrontPricing::cents($validated['cart_subtotal']) !== StorefrontPricing::cents($cart->total_price)) {
                    DB::rollBack();
                    return back()->withInput()->with('error', 'Les prix du panier ont changé. Vérifiez le nouveau total avant de confirmer.');
                }

                if ($request->shipping_method === 'gratuite' && $cart->total_price < config('storefront.free_shipping_minimum')) {
                    DB::rollBack();
                    return back()->withInput()->withErrors(['shipping_method' => 'Ce panier n’est pas éligible à la livraison gratuite.']);
                }
                $shippingCost = $request->shipping_method === 'transport' ? config('storefront.shipping_fee') : 0;
                $order = new Order();
                if(Auth::check()){
                    $order->user_id = Auth::user()->id;
                }else{
                    $order->session_id = $request->session()->getId();
                }
                $order->total_price = $cart->total_price + $shippingCost;
                $order->shipping_method = $request->shipping_method;
                $order->payment_method = $request->payment_method;
                $order->client_type = $request->input('client_type', 'particulier');
                $order->company_name = $request->input('company_name');
                $order->ice = $request->input('ice');
                $order->prenom = $request->prenom;
                $order->nom = $request->nom;
                $order->adresse = $request->adresse;
                $order->ville = $request->ville;
                $order->cin = $request->input('cin');
                $order->phone = $request->phone;
                $order->email = $request->email;
                $order->shipping_cost = $shippingCost;
                $order->note = $request->note;

                $order->save();


                //send notification to admin's dash
                $notification = new Notification();
                $notification->subject = 'new-order';
                $notification->content = 'Nouvelle Commande, Cliquer ici pour plus de Détails !';
                $notification->subject_id = $order->id;
                $notification->save();

                // Preserve the purchased lines for the invoice even if the catalog changes.
                $invoiceItems = [];
                foreach ($cart->items as $item) {
                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->product_id = $item->product_id;
                    $orderItem->quantity = $item->quantity;
                    $orderItem->price = $item->price;

                    $orderItem->save();

                    $invoiceItems[] = ['name' => $item->product->name, 'quantity' => $item->quantity, 'price' => (string) $item->price];
                }

                $order->update(['invoice_items' => $invoiceItems]);
                $cart->delete();

                //ask if i need to change product quantity here or when the order is validated by admin

            }else{
                DB::rollBack();
                return redirect()->back()->with('error', 'Votre panier est vide.');
            }

            DB::commit();
            rescue(fn () => event(new NewOrder($order->id)));

            //send mail notification to admin
            try {
                $adminSetting = Setting::where('subject', 'email_notifications')->first();
                $adminEmail = ($adminSetting && !empty($adminSetting->content)) 
                    ? $adminSetting->content 
                    : config('mail.from.address', 'admin@mobidigitech.ma');
                
                if (!empty($adminEmail)) {
                    Mail::to($adminEmail)->send(new NewOrderAdminMail($order));
                }
            } catch (\Exception $mailEx) {
                Log::error('Erreur d\'envoi de l\'email de notification de commande : ' . $mailEx->getMessage());
            }

            $request->session()->put('completed_order_id', $order->id);
            return redirect()->route('order.completed');
        }catch(\Exception $e){
            DB::rollBack();
            report($e);
            return redirect()->back()->withInput()->with('error', 'Impossible d’enregistrer la commande. Réessayez dans un instant.');
        }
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



    //admin functions

    public function getOrders(){
        $orders = Order::latest()->get();

        return view('admin.orders.all-orders.index', compact('orders'));
    }

    public function showOrder($id){
        $order = Order::findOrFail($id);

        return view('admin.orders.all-orders.show', compact('order'));
    }

    public function validate($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $order = Order::lockForUpdate()->findOrFail($id);
                if ($order->status === 'validée') {
                    throw new \DomainException('Cette commande est déjà validée.');
                }
                foreach ($order->items()->orderBy('product_id')->get() as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);
                    if ($product->quantity < $item->quantity) {
                        throw new \DomainException('Quantité insuffisante pour ' . $product->name . '.');
                    }
                    $product->decrement('quantity', $item->quantity);
                }
                $order->update(['status' => 'validée', 'prepared_at' => null, 'shipped_at' => null, 'delivered_at' => null]);
                CustomerNotification::orderChanged($order);
            });

            return back()->with('success', 'Commande validée. La préparation peut commencer.');
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function cancel($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $order = Order::lockForUpdate()->findOrFail($id);
                if ($order->status === 'annulée' || $order->delivered_at) {
                    throw new \DomainException('Cette commande ne peut plus être annulée.');
                }
                if ($order->status === 'validée') {
                    foreach ($order->items()->orderBy('product_id')->get() as $item) {
                        Product::whereKey($item->product_id)->increment('quantity', $item->quantity);
                    }
                }
                $order->update(['status' => 'annulée']);
                CustomerNotification::orderChanged($order);
            });

            return back()->with('success', 'Commande annulée.');
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    public function updateDelivery(Request $request, Order $order)
    {
        $stage = $request->validate(['stage' => 'required|in:prepared,shipping,delivered'])['stage'];
        $updated = DB::transaction(function () use ($order, $stage) {
            $current = Order::lockForUpdate()->findOrFail($order->id);
            if ($current->nextDeliveryStage() !== $stage) {
                return false;
            }

            $column = match ($stage) {
                'prepared' => 'prepared_at',
                'shipping' => 'shipped_at',
                'delivered' => 'delivered_at',
            };
            $current->update([$column => now()]);
            CustomerNotification::orderChanged($current);

            return true;
        });

        return $updated
            ? back()->with('success', 'Suivi de la commande mis à jour.')
            : back()->with('error', 'L’étape a changé. Vérifiez le suivi actuel.');
    }

    public function delete($id){
        try{
            $order = Order::findOrFail($id);
            if($order->status != 'validée'){
                $order->delete();

                return redirect()->back()->with('success', 'Commande supprimée avec succès !');
            }

            return redirect()->back()->with('error', 'Une commande validée ne peut pas être supprimée !');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Une erreur s\'est produite : ' . $e->getMessage());
        }
    }

    public function cancelPayment($id){
        try{
            $order = Order::findOrFail($id);

            if ($order->payment_status == 'non payé') {
                return redirect()->back()->with('error', 'Commande déjà non Payée !');
            }

            $order->payment_status = 'non payé';
            $order->save();

            return redirect()->back()->with('success', 'Commande marquée non Payée !');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Une erreur s\'est produite : ' . $e->getMessage());
        }
    }

    public function validatePayment($id){
        try{
            $order = Order::findOrFail($id);

            if ($order->payment_status == 'payé') {
                return redirect()->back()->with('error', 'Commande déjà Payée !');
            }

            $order->payment_status = 'payé';
            $order->save();

            return redirect()->back()->with('success', 'Commande marquée Payée !');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Une erreur s\'est produite : ' . $e->getMessage());
        }
    }

    public function rembourser($id){
        try{
            $order = Order::findOrFail($id);

            if ($order->payment_status == 'remboursé') {
                return redirect()->back()->with('error', 'Commande déjà Remboursée !');
            }

            $order->payment_status = 'remboursé';
            $order->save();

            return redirect()->back()->with('success', 'Commande marquée Remboursée !');
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Une erreur s\'est produite : ' . $e->getMessage());
        }
    }
}
