<?php

namespace App\Services;

class CheckoutService
{
    public function countries(): array
    {
        $out = [];
        foreach (config('checkout.countries') as $code) {
            $out[$code] = __('site.checkout.country.'.$code);
        }

        return $out;
    }

    public function shippingMethods(): array
    {
        $methods = [];
        foreach (config('checkout.shipping_methods') as $key => $meta) {
            $methods[$key] = [
                'label' => __('site.checkout.shipping.'.$key),
                'days_min' => $meta['days_min'],
                'days_max' => $meta['days_max'],
            ];
        }

        return $methods;
    }

    public function shippingCost(string $country, string $method, array $cartTotals): float
    {
        $country = strtoupper(trim($country));
        $method = trim($method);
        $subtotal = (float) ($cartTotals['subtotal'] ?? 0);
        $qtyTotal = (int) ($cartTotals['qty_total'] ?? 0);

        $zone = 'C';
        if (in_array($country, ['US', 'CA'], true)) {
            $zone = 'A';
        }
        if (in_array($country, ['FR', 'DE', 'GB'], true)) {
            $zone = 'B';
        }

        $base = match ($zone) {
            'A' => 7226,
            'B' => 10838,
            default => 15053,
        };

        if ($method === 'express') {
            $base += 10838;
        }

        $base += max(0, $qtyTotal - 1) * 753;

        if ($method === 'standard' && $subtotal >= 72256) {
            return 0.0;
        }

        return round($base);
    }

    public function taxRate(string $country, bool $isBusiness, ?string $vatId): float
    {
        $country = strtoupper(trim($country));
        $vatId = $vatId ? trim($vatId) : '';

        if (in_array($country, ['FR', 'DE'], true)) {
            if ($isBusiness && $vatId !== '') {
                return 0.0;
            }

            return 0.20;
        }
        if ($country === 'GB') {
            return 0.20;
        }
        if ($country === 'CA') {
            return 0.05;
        }

        return 0.0;
    }

    public function computeTotals(array $input, array $cartTotals): array
    {
        $country = strtoupper((string) ($input['shipping_country'] ?? ''));
        $method = (string) ($input['shipping_method'] ?? 'standard');
        $isBusiness = (bool) ($input['is_business'] ?? false);
        $vatId = (string) ($input['vat_id'] ?? '');

        $shipping = $this->shippingCost($country, $method, $cartTotals);
        $taxRate = $this->taxRate($country, $isBusiness, $vatId);
        $taxes = round((float) $cartTotals['subtotal'] * $taxRate);
        $total = round((float) $cartTotals['subtotal'] + $shipping + $taxes);

        return [
            'cart' => $cartTotals,
            'shipping' => $shipping,
            'tax_rate' => $taxRate,
            'taxes' => $taxes,
            'total' => $total,
            'currency' => 'XOF',
        ];
    }

    public function validateAddress(array $addr, string $prefix = ''): array
    {
        $errors = [];
        $fields = [
            'country' => __('site.addresses.country'),
            'line1' => __('site.addresses.line1'),
            'city' => __('site.addresses.city'),
            'postal_code' => __('site.addresses.postal_code'),
        ];
        foreach ($fields as $key => $label) {
            if (trim((string) ($addr[$key] ?? '')) === '') {
                $errors[$prefix.$key] = __('site.addresses.field_required', ['field' => $label]);
            }
        }

        return $errors;
    }
}
