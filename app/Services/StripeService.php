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
            && filled(config('services.stripe.webhook_secret'))
            && ! str_contains((string) config('services.stripe.webhook_secret'), 'REPLACE_ME')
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

        $currency = strtolower((string) ($totals['currency'] ?? $order->currency));
        $minorUnits = $currency === 'xof' ? 1 : 100;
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
                    'unit_amount' => (int) round(((float) ($product['price'] ?? 0)) * $minorUnits),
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
                    'unit_amount' => (int) round($shipping * $minorUnits),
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
                    'unit_amount' => (int) round($taxes * $minorUnits),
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
            'payment_intent_data' => [
                'metadata' => [
                    'order_ref' => $order->order_ref,
                    'user_id' => (string) $order->user_id,
                ],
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

    public function handleEvent(object $event): void
    {
        match ($event->type) {
            'checkout.session.completed' => $this->onCheckoutCompleted($event->data->object),
            'checkout.session.async_payment_succeeded' => $this->onCheckoutCompleted($event->data->object),
            'checkout.session.expired' => $this->onCheckoutExpired($event->data->object),
            'checkout.session.async_payment_failed' => $this->onPaymentFailedFromSession($event->data->object),
            'payment_intent.payment_failed' => $this->onPaymentIntentFailed($event->data->object),
            'charge.refunded' => $this->onChargeRefunded($event->data->object),
            default => null,
        };
    }

    public function markOrderPaid(string $orderRef, ?string $sessionId = null, ?string $paymentIntentId = null): bool
    {
        $order = $this->findOrder($orderRef);
        if (! $order) {
            return false;
        }

        return $this->fulfillment()->markPaid($order, $sessionId, $paymentIntentId);
    }

    public function usesCheckout(string $paymentMethod): bool
    {
        return in_array($paymentMethod, ['card', 'wallet'], true);
    }

    private function onCheckoutCompleted(object $session): void
    {
        $orderRef = $this->orderRefFromSession($session);
        if ($orderRef === '') {
            return;
        }
        if (($session->payment_status ?? '') !== 'paid') {
            return;
        }
        $intent = is_string($session->payment_intent ?? null) ? $session->payment_intent : null;
        $this->markOrderPaid($orderRef, $session->id ?? null, $intent);
    }

    private function onCheckoutExpired(object $session): void
    {
        $order = $this->findOrder($this->orderRefFromSession($session));
        if (! $order || in_array($order->status, ['paid', 'shipped', 'delivered'], true)) {
            return;
        }
        $this->fulfillment()->markCancelled($order);
    }

    private function onPaymentFailedFromSession(object $session): void
    {
        $order = $this->findOrder($this->orderRefFromSession($session));
        if ($order) {
            $this->fulfillment()->markPaymentFailed($order);
        }
    }

    private function onPaymentIntentFailed(object $intent): void
    {
        $order = $this->findOrderByPaymentIntent($intent);
        if ($order) {
            $this->fulfillment()->markPaymentFailed($order);
        }
    }

    private function onChargeRefunded(object $charge): void
    {
        $refunded = (int) ($charge->amount_refunded ?? 0);
        $amount = (int) ($charge->amount ?? 0);
        if ($amount > 0 && $refunded < $amount) {
            return;
        }

        $intentId = is_string($charge->payment_intent ?? null) ? $charge->payment_intent : null;
        $order = $intentId
            ? Order::query()->where('stripe_payment_intent_id', $intentId)->first()
            : null;
        if (! $order) {
            $order = $this->findOrder((string) ($charge->metadata->order_ref ?? ''));
        }
        if ($order) {
            $this->fulfillment()->markCancelled($order, 'refunded');
        }
    }

    private function orderRefFromSession(object $session): string
    {
        return (string) ($session->metadata->order_ref ?? $session->client_reference_id ?? '');
    }

    private function findOrder(string $orderRef): ?Order
    {
        $orderRef = trim($orderRef);
        if ($orderRef === '') {
            return null;
        }

        return Order::query()->where('order_ref', $orderRef)->first();
    }

    private function findOrderByPaymentIntent(object $intent): ?Order
    {
        $ref = (string) ($intent->metadata->order_ref ?? '');
        $order = $this->findOrder($ref);
        if ($order) {
            return $order;
        }
        $id = (string) ($intent->id ?? '');
        if ($id === '') {
            return null;
        }

        return Order::query()->where('stripe_payment_intent_id', $id)->first();
    }

    private function fulfillment(): OrderFulfillmentService
    {
        return app(OrderFulfillmentService::class);
    }
}
