<?php

declare(strict_types=1);

use App\Models\Product;

function order_url_token(string $reference): string
{
    return strtr(\Illuminate\Support\Facades\Crypt::encryptString('order:'.$reference), '+/=', '-_~');
}

function t(string $key, array $replace = []): string
{
    return __($key, $replace);
}

function money(float $amount, string $currency = 'XOF'): string
{
    $currency = strtoupper($currency) ?: 'XOF';
    if ($currency === 'XOF') {
        return number_format($amount, 0, '.', ' ').' XOF';
    }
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

function supabase_callback_url(): string
{
    $configured = rtrim((string) config('services.supabase.redirect_url'), '/');
    if ($configured !== '' && filter_var($configured, FILTER_VALIDATE_URL)) {
        return $configured;
    }

    return route('supabase.callback');
}

function site_asset(string $path): string
{
    if ($path !== '' && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//'))) {
        return $path;
    }

    $base = '';
    if (app()->bound('request')) {
        $base = rtrim((string) request()->getBasePath(), '/');
        if (str_ends_with($base, '/public')) {
            $base = substr($base, 0, -7);
        }
    }

    return $base.'/'.ltrim($path, '/');
}

function asset_or_placeholder(?string $path): string
{
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return site_asset('assets/logo/logo-icon.svg');
    }

    return site_asset($path);
}

function product_stock_status(Product|array $product): string
{
    $availability = is_array($product)
        ? (string) ($product['availability'] ?? 'in_stock')
        : (string) $product->availability;

    return availability_label($availability);
}
