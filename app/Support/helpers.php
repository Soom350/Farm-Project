<?php

declare(strict_types=1);

use App\Models\Product;

function t(string $key, array $replace = []): string
{
    return __($key, $replace);
}

function money(float $amount, string $currency = 'USD'): string
{
    $currency = strtoupper($currency) ?: 'USD';
    $formatted = number_format($amount, 2, '.', ',');

    return match ($currency) {
        'USD' => '$'.$formatted,
        'EUR' => $formatted.' €',
        default => $formatted.' '.$currency,
    };
}

function availability_label(string $availability): string
{
    $key = 'catalog.avail.'.$availability;
    $label = __($key);

    return $label === $key ? $availability : $label;
}

function order_status_label(string $status): string
{
    $key = 'admin.status.'.$status;
    $label = __($key);

    return $label === $key ? $status : $label;
}

function asset_or_placeholder(?string $path): string
{
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return asset('assets/logo/logo-icon.svg');
    }

    return asset($path);
}

function product_stock_status(Product|array $product): string
{
    $availability = is_array($product)
        ? (string) ($product['availability'] ?? 'in_stock')
        : (string) $product->availability;

    return availability_label($availability);
}
