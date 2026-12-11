<?php

namespace App\Models;

use App\Support\StorefrontPricing;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function items(){
        return $this->hasMany(CartItem::class);
    }

    public function applyStorefrontPrices(bool $persist = false): self
    {
        $this->loadMissing('items.product');
        $items = $this->items->filter(fn (CartItem $item) => $item->product !== null);
        $subtotal = 0;

        foreach ($items as $item) {
            $unitCents = StorefrontPricing::unitCents($item->product);
            $item->price = StorefrontPricing::decimal($unitCents);
            $subtotal += $unitCents * $item->quantity;

            if ($persist && $item->isDirty('price')) {
                $item->save();
            }
        }

        $this->setRelation('items', $items);
        $this->total_price = StorefrontPricing::decimal($subtotal);

        if ($persist && $this->isDirty('total_price')) {
            $this->save();
        }

        return $this;
    }
}
