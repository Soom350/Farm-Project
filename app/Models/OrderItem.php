<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'sku',
        'name',
        'unit',
        'unit_price',
        'qty',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'float',
            'qty' => 'integer',
            'line_total' => 'float',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
