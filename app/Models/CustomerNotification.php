<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerNotification extends Model
{
    protected $guarded = [];

    public static function orderChanged(Order $order): void
    {
        if ($order->user_id) {
            self::create([
                'user_id' => $order->user_id,
                'kind' => 'order',
                'subject_id' => $order->id,
                'content' => 'Commande #' . $order->id . ' · ' . $order->deliveryLabel(),
            ]);
        }
    }
}
