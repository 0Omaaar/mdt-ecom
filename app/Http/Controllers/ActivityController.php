<?php

namespace App\Http\Controllers;

use App\Models\CustomerNotification;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($request->routeIs('admin.activity.*')) {
            $through = $user->admin_notifications_read_id;
            $items = Notification::latest('id')->limit(12)->get();
            $unread = Notification::where('id', '>', $through)->count();
            $data = $items->map(fn (Notification $item) => [
                'id' => $item->id,
                'title' => match ($item->subject) {
                    'new-order' => 'Commande reçue',
                    'new-support' => 'Assistance client',
                    'new-contact' => 'Message reçu',
                    'new-product', 'update-product' => 'Catalogue',
                    default => 'Activité',
                },
                'text' => $item->content,
                'kind' => match ($item->subject) {
                    'new-order' => 'order',
                    'new-contact' => 'contact',
                    'new-support' => 'support',
                    default => 'catalog',
                },
                'url' => $this->adminLink($item),
                'read' => $item->id <= $through,
                'date' => $item->created_at?->locale('fr')->diffForHumans(),
            ]);

            return response()->json(['items' => $data, 'unread' => $unread])->header('Cache-Control', 'private, no-store');
        }

        $query = CustomerNotification::where('user_id', $user->id);
        $items = (clone $query)->latest('id')->limit(12)->get();
        $unread = (clone $query)->whereNull('read_at')->count();
        $orders = Order::where('user_id', $user->id)->whereIn('id', $items->where('kind', 'order')->pluck('subject_id'))->get();
        $ordersById = $orders->keyBy('id');
        $data = $items->map(fn (CustomerNotification $item) => [
            'id' => $item->id,
            'title' => $item->kind === 'order' ? 'Suivi de commande' : 'Assistance',
            'text' => $item->content,
            'kind' => $item->kind,
            'url' => $item->kind === 'order'
                ? route('my-orders') . '#commande-' . $item->subject_id
                : route('support.show', $item->subject_id),
            'read' => $item->read_at !== null,
            'date' => $item->created_at?->locale('fr')->diffForHumans(),
            'order' => $item->kind === 'order' && ($order = $ordersById->get($item->subject_id)) ? [
                'id' => $order->id,
                'stage' => $order->deliveryStage(),
                'label' => $order->deliveryLabel(),
            ] : null,
        ]);

        return response()->json(['items' => $data, 'unread' => $unread])->header('Cache-Control', 'private, no-store');
    }

    public function read(Request $request)
    {
        $through = $request->validate(['through' => 'required|integer|min:1'])['through'];
        if ($request->routeIs('admin.activity.*')) {
            $limit = min($through, (int) Notification::max('id'));
            User::whereKey($request->user()->id)->where('admin_notifications_read_id', '<', $limit)
                ->update(['admin_notifications_read_id' => $limit]);
        } else {
            CustomerNotification::where('user_id', $request->user()->id)->where('id', '<=', $through)
                ->whereNull('read_at')->update(['read_at' => now()]);
        }

        return response()->noContent();
    }

    private function adminLink(Notification $item): ?string
    {
        return match ($item->subject) {
            'new-contact' => route('admin.contact.index') . ($item->subject_id ? '#message-' . $item->subject_id : ''),
            'new-order' => $item->subject_id ? route('admin.orders.show', $item->subject_id) : null,
            'new-support' => $item->subject_id ? route('admin.support.show', $item->subject_id) : null,
            'new-product', 'update-product' => $item->subject_id ? route('admin.products.show', $item->subject_id) : null,
            default => null,
        };
    }
}
