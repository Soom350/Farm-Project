<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    public function raw(): array
    {
        $cart = session('cart', []);
        if (! is_array($cart)) {
            $cart = [];
        }

        $out = [];
        foreach ($cart as $sku => $qty) {
            if (! is_string($sku)) {
                continue;
            }
            $n = (int) $qty;
            if ($n <= 0) {
                continue;
            }
            $out[$sku] = $n;
        }

        session(['cart' => $out]);

        return $out;
    }

    public function setRaw(array $raw): void
    {
        $clean = [];
        foreach ($raw as $sku => $qty) {
            if (! is_string($sku)) {
                continue;
            }
            $sku = trim($sku);
            if ($sku === '') {
                continue;
            }
            $n = (int) $qty;
            if ($n <= 0) {
                continue;
            }
            $clean[$sku] = $n;
        }
        session(['cart' => $clean]);
    }

    public function add(string $sku, int $qty): void
    {
        $sku = trim($sku);
        if ($sku === '' || $qty <= 0) {
            return;
        }

        $product = Product::query()->where('sku', $sku)->first();
        if (! $product) {
            return;
        }

        $current = $this->raw();
        $existing = (int) ($current[$sku] ?? 0);
        $next = $this->allowedQty($product, $existing + $qty);

        if ($next <= 0) {
            unset($current[$sku]);
        } else {
            $current[$sku] = $next;
        }

        $this->setRaw($current);
    }

    public function update(string $sku, int $qty): void
    {
        $sku = trim($sku);
        $current = $this->raw();
        if ($sku === '') {
            return;
        }

        if ($qty <= 0) {
            unset($current[$sku]);
            $this->setRaw($current);

            return;
        }

        $product = Product::query()->where('sku', $sku)->first();
        $next = $product ? $this->allowedQty($product, $qty) : 0;
        if ($next <= 0) {
            unset($current[$sku]);
        } else {
            $current[$sku] = $next;
        }
        $this->setRaw($current);
    }

    public function clear(): void
    {
        session(['cart' => []]);
    }

    public function itemsDetailed(): array
    {
        $items = [];
        foreach ($this->raw() as $sku => $qty) {
            $product = Product::query()->where('sku', $sku)->first();
            if (! $product) {
                continue;
            }
            $qty = $this->allowedQty($product, $qty);
            if ($qty <= 0) {
                continue;
            }
            $catalog = $product->toCatalogArray();
            $items[] = [
                'sku' => $sku,
                'qty' => $qty,
                'product' => $catalog,
                'model' => $product,
                'line_total' => $catalog['price'] * $qty,
            ];
        }

        return $items;
    }

    public function totals(): array
    {
        $items = $this->itemsDetailed();
        $subtotal = 0.0;
        $qtyTotal = 0;
        foreach ($items as $item) {
            $subtotal += (float) $item['line_total'];
            $qtyTotal += (int) $item['qty'];
        }

        return [
            'items' => $items,
            'qty_total' => $qtyTotal,
            'subtotal' => round($subtotal, 2),
        ];
    }

    public function syncFromClient(array $items): array
    {
        $rawCart = [];
        $errors = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $id = trim((string) ($item['id'] ?? ''));
            $sku = trim((string) ($item['sku'] ?? ''));
            $qty = (int) ($item['qty'] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            $product = $id !== ''
                ? Product::query()->where('product_id', $id)->first()
                : null;
            if (! $product && $sku !== '') {
                $product = Product::query()->where('sku', $sku)->first();
            }
            if (! $product) {
                $ref = $id !== '' ? $id : $sku;
                if ($ref !== '') {
                    $errors[] = __('site.cart.unknown_product', ['id' => $ref]);
                }
                continue;
            }
            $qty = $this->allowedQty($product, $qty);
            if ($qty <= 0) {
                continue;
            }
            $rawCart[$product->sku] = $qty;
        }

        $this->setRaw($rawCart);

        return $errors;
    }

    private function allowedQty(Product $product, int $qty): int
    {
        if ($qty <= 0 || ! $product->isPurchasable()) {
            return 0;
        }

        $max = $product->maxQty();
        if ($max <= 0) {
            return 0;
        }

        return min($qty, $max);
    }

    public function clientState(array $errors = []): array
    {
        $totals = $this->totals();
        $items = [];
        foreach ($totals['items'] as $item) {
            $product = $item['product'];
            $items[] = [
                'id' => $product['id'],
                'sku' => $product['sku'],
                'qty' => $item['qty'],
                'name' => $product['name'],
                'price' => $product['price'],
                'unit' => $product['unit'],
                'stock' => $product['stock_qty'],
                'availability' => $product['availability'],
                'image' => asset_or_placeholder($product['image'] ?? ''),
                'description' => $product['short_description'] ?? '',
                'remove_label' => __('site.cart.remove', ['name' => $product['name']]),
            ];
        }

        return [
            'ok' => $errors === [],
            'errors' => $errors,
            'items' => $items,
            'qty_total' => $totals['qty_total'],
            'subtotal' => $totals['subtotal'],
            'currency' => 'XOF',
        ];
    }
}
