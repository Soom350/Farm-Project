<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_ref',
        'user_id',
        'status',
        'currency',
        'subtotal',
        'shipping',
        'taxes',
        'tax_rate',
        'total',
        'shipping_country',
        'shipping_line1',
        'shipping_line2',
        'shipping_city',
        'shipping_region',
        'shipping_postal_code',
        'delivery_method',
        'delivery_estimate_days',
        'payment_method',
        'payment_card_last4',
        'stripe_checkout_session_id',
        'stripe_payment_intent_id',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'float',
            'shipping' => 'float',
            'taxes' => 'float',
            'tax_rate' => 'float',
            'total' => 'float',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(OrderDocument::class);
    }

    public static function makeRef(): string
    {
        return 'TF-'.strtoupper(bin2hex(random_bytes(4))).'-'.now()->format('YmdHis');
    }
}
