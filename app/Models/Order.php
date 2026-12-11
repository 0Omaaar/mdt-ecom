<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'invoice_items' => 'array',
            'prepared_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function scopeForCustomer($query, Request $request)
    {
        return $request->user()
            ? $query->where('user_id', $request->user()->id)
            : $query->whereNull('user_id')->where('session_id', $request->session()->getId());
    }

    public function deliveryStage(): string
    {
        return match (true) {
            $this->status === 'annulée' => 'cancelled',
            $this->status !== 'validée' => 'waiting',
            $this->delivered_at !== null => 'delivered',
            $this->shipped_at !== null => 'shipping',
            $this->prepared_at !== null => 'prepared',
            default => 'preparing',
        };
    }

    public function deliveryLabel(?string $stage = null): string
    {
        $pickup = $this->shipping_method === 'local';

        return match ($stage ?? $this->deliveryStage()) {
            'waiting' => 'En attente',
            'preparing' => 'En préparation',
            'prepared' => $pickup ? 'Prête au retrait' : 'Préparée',
            'shipping' => 'En cours de livraison',
            'delivered' => $pickup ? 'Retirée en boutique' : 'Livrée',
            'cancelled' => 'Annulée',
        };
    }

    public function deliverySteps(): array
    {
        $steps = ['waiting', 'preparing', 'prepared', 'shipping', 'delivered'];

        return $this->shipping_method === 'local' ? array_values(array_diff($steps, ['shipping'])) : $steps;
    }

    public function nextDeliveryStage(): ?string
    {
        return match ($this->deliveryStage()) {
            'preparing' => 'prepared',
            'prepared' => $this->shipping_method === 'local' ? 'delivered' : 'shipping',
            'shipping' => 'delivered',
            default => null,
        };
    }

    public function invoiceNumber(): string
    {
        return sprintf('MDT-%s-%06d', $this->created_at?->format('Y') ?? '0000', $this->id);
    }

    public function paymentLabel(): string
    {
        return match ($this->payment_method) {
            'cod' => 'Paiement à la livraison',
            'card' => 'Carte bancaire',
            'bank_transfer' => 'Virement bancaire',
            default => $this->payment_method ?: 'Non renseigné',
        };
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function items(){
        return $this->hasMany(OrderItem::class);
    }

    
}
