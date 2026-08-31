<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'product_id',
        'sku',
        'name',
        'short_description',
        'description',
        'price',
        'currency',
        'unit',
        'availability',
        'stock_qty',
        'category_slugs',
        'tags',
        'shipping_eligible',
        'weight_kg',
        'image',
        'specs_json',
        'compliance_json',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock_qty' => 'integer',
            'shipping_eligible' => 'boolean',
            'weight_kg' => 'float',
            'category_slugs' => 'array',
            'tags' => 'array',
            'specs_json' => 'array',
            'compliance_json' => 'array',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isPurchasable(): bool
    {
        return ! in_array($this->availability, ['out_of_stock', 'discontinued'], true);
    }

    public function maxQty(): int
    {
        if (in_array($this->availability, ['out_of_stock', 'discontinued'], true)) {
            return 0;
        }
        if ($this->availability === 'in_stock') {
            return max(0, (int) $this->stock_qty);
        }

        return 9999;
    }

    public static function makeProductId(): string
    {
        return 'p-'.bin2hex(random_bytes(4));
    }

    public function toCatalogArray(): array
    {
        return [
            'id' => $this->product_id,
            'sku' => $this->sku,
            'name' => $this->name,
            'short_description' => (string) $this->short_description,
            'description' => (string) $this->description,
            'price' => (float) $this->price,
            'currency' => $this->currency,
            'unit' => (string) $this->unit,
            'availability' => $this->availability,
            'stock_qty' => (int) $this->stock_qty,
            'category_slugs' => $this->category_slugs ?? [],
            'tags' => $this->tags ?? [],
            'shipping_eligible' => (bool) $this->shipping_eligible,
            'weight_kg' => $this->weight_kg,
            'image' => (string) $this->image,
            'specs' => $this->specs_json ?? [],
            'compliance' => $this->compliance_json ?? [],
            'status' => $this->status,
            'db_id' => $this->id,
        ];
    }

    public static function slugify(string $value): string
    {
        return Str::slug($value) ?: 'product';
    }
}
