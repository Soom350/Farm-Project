<?php

namespace App\Services;

use App\Models\Order;
use Stripe\Checkout\Session;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeService
{
    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret'))
            && filled(config('services.stripe.key'))
            && ! str_contains((string) config('services.stripe.secret'), 'REPLACE_ME');
    }

    public function client(): StripeClient
    {
        return new StripeClient((string) config('services.stripe.secret'));
    }

    public function createCheckoutSession(Order $order, array $totals, string $successUrl, string $cancelUrl): ?Session
    {
        if (! $this->isConfigured()) {
            return null;
        }

        $currency = strtolower((string) ($totals['currency'] ?? 'usd'));
        $lineItems = [];

        foreach ((array) ($totals['cart']['items'] ?? []) as $item) {
            $product = $item['product'] ?? null;
            if (! is_array($product)) {
                continue;
            }
            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => ['name' => (string) ($product['name'] ?? 'Product')],
                    'unit_amount' => (int) round(((float) ($product['price'] ?? 0)) * 100),
                ],
                'quantity' => max(1, (int) ($item['qty'] ?? 1)),
            ];
        }

        $shipping = (float) ($totals['shipping'] ?? 0);
        if ($shipping > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => ['name' => 'Shipping'],
                    'unit_amount' => (int) round($shipping * 100),
                ],
                'quantity' => 1,
            ];
        }

        $taxes = (float) ($totals['taxes'] ?? 0);
        if ($taxes > 0) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => ['name' => 'Taxes'],
                    'unit_amount' => (int) round($taxes * 100),
                ],
                'quantity' => 1,
            ];
        }

        $params = [
            'mode' => 'payment',
            'success_url' => $successUrl,
            'cancel_url' => $cancelUrl,
            'client_reference_id' => $order->order_ref,
            'metadata' => [
                'order_ref' => $order->order_ref,
                'user_id' => (string) $order->user_id,
            ],
            'line_items' => $lineItems,
        ];

        $email = $order->user?->email;
        if ($email) {
            $params['customer_email'] = $email;
        }

        return $this->client()->checkout->sessions->create($params);
    }

    public function retrieveSession(string $sessionId): ?Session
    {
        if ($sessionId === '' || ! str_starts_with($sessionId, 'cs_')) {
            return null;
        }

        return $this->client()->checkout->sessions->retrieve($sessionId);
    }

    public function parseWebhook(string $payload, string $signature): object
    {
        return Webhook::constructEvent(
            $payload,
            $signature,
            (string) config('services.stripe.webhook_secret')
        );
    }

    public function markOrderPaid(string $orderRef, ?string $sessionId = null, ?string $paymentIntentId = null): bool
    {
        $order = Order::query()->where('order_ref', $orderRef)->first();
        if (! $order) {
            return false;
        }
        if ($order->status === 'paid') {
            return true;
        }

        $order->status = 'paid';
        if ($sessionId) {
            $order->stripe_checkout_session_id = $sessionId;
        }
        if ($paymentIntentId) {
            $order->stripe_payment_intent_id = $paymentIntentId;
        }
        $order->save();

        return true;
    }

    public function usesCheckout(string $paymentMethod): bool
    {
        return in_array($paymentMethod, ['card', 'wallet'], true);
    }
}
