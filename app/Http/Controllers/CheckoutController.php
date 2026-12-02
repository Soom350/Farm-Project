<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\OrderFulfillmentService;
use App\Services\StripeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cart,
        private CheckoutService $checkout,
        private StripeService $stripe,
        private OrderFulfillmentService $fulfillment,
    ) {}

    public function show(Request $request): View
    {
        $user = $request->user();
        $cart = $this->cart->totals();

        $values = $this->defaultValues($user);
        if (! $this->stripe->isConfigured()) {
            $values['payment_method'] = 'bank_transfer';
        }

        return view('checkout.show', [
            'cart' => $cart,
            'countries' => $this->checkout->countries(),
            'shippingMethods' => $this->checkout->shippingMethods(),
            'stripeActive' => $this->stripe->isConfigured(),
            'values' => $values,
            'errors' => [],
            'totalsPreview' => $cart['qty_total'] > 0 ? $this->checkout->computeTotals($values, $cart) : null,
            'pageSlug' => 'checkout',
        ]);
    }

    public function store(Request $request): RedirectResponse|View
    {
        $user = $request->user();
        $cart = $this->cart->totals();
        $requestedQty = array_sum($this->cart->raw());
        if ($requestedQty === 0) {
            return redirect()->route('checkout');
        }

        $values = $this->defaultValues($user);
        foreach ($values as $key => $default) {
            $values[$key] = is_bool($default)
                ? $request->boolean($key)
                : trim((string) $request->input($key, ''));
        }

        $errors = $this->validateCheckout($values);
        if ($cart['qty_total'] < $requestedQty) {
            $errors['order'] = __('site.checkout.err_stock');
        }
        $countries = $this->checkout->countries();
        $shippingMethods = $this->checkout->shippingMethods();
        $stripeActive = $this->stripe->isConfigured();

        if ($errors) {
            return view('checkout.show', [
                'cart' => $cart,
                'countries' => $countries,
                'shippingMethods' => $shippingMethods,
                'stripeActive' => $stripeActive,
                'values' => $values,
                'errors' => $errors,
                'totalsPreview' => $this->checkout->computeTotals($values, $cart),
                'pageSlug' => 'checkout',
            ]);
        }

        $totals = $this->checkout->computeTotals($values, $cart);
        $pm = $values['payment_method'];
        $useStripe = $stripeActive && $this->stripe->usesCheckout($pm);

        try {
            $order = DB::transaction(function () use ($user, $values, $totals, $pm, $shippingMethods) {
                // Start with a write so SQLite serializes checkouts before either reads stock.
                $order = Order::query()->create([
                    'order_ref' => Order::makeRef(),
                    'user_id' => $user->id,
                    'status' => 'pending_payment',
                    'currency' => $totals['currency'],
                    'subtotal' => $totals['cart']['subtotal'],
                    'shipping' => $totals['shipping'],
                    'taxes' => $totals['taxes'],
                    'tax_rate' => $totals['tax_rate'],
                    'total' => $totals['total'],
                    'shipping_country' => $values['shipping_country'],
                    'shipping_line1' => $values['shipping_line1'],
                    'shipping_line2' => $values['shipping_line2'] ?: null,
                    'shipping_city' => $values['shipping_city'],
                    'shipping_region' => $values['shipping_region'] ?: null,
                    'shipping_postal_code' => $values['shipping_postal_code'],
                    'delivery_method' => $values['shipping_method'],
                    'delivery_estimate_days' => $shippingMethods[$values['shipping_method']]['days_min'].'-'.$shippingMethods[$values['shipping_method']]['days_max'],
                    'payment_method' => $pm,
                    'payment_card_last4' => null,
                ]);

                $this->fulfillment->assertCartStock($totals['cart']['items']);
                foreach ($totals['cart']['items'] as $item) {
                    $product = $item['product'];
                    $order->items()->create([
                        'sku' => $product['sku'],
                        'name' => $product['name'],
                        'unit' => $product['unit'] ?? '',
                        'unit_price' => $product['price'],
                        'qty' => $item['qty'],
                        'line_total' => $item['line_total'],
                    ]);
                }

                $this->fulfillment->reserveStock($order);

                $user->fill([
                    'default_shipping_country' => $values['shipping_country'],
                    'default_shipping_line1' => $values['shipping_line1'],
                    'default_shipping_line2' => $values['shipping_line2'] ?: null,
                    'default_shipping_city' => $values['shipping_city'],
                    'default_shipping_region' => $values['shipping_region'] ?: null,
                    'default_shipping_postal_code' => $values['shipping_postal_code'],
                ])->save();

                return $order;
            }, attempts: 3);
        } catch (InsufficientStockException) {
            $errors['order'] = __('site.checkout.err_stock');

            return view('checkout.show', [
                'cart' => $cart,
                'countries' => $countries,
                'shippingMethods' => $shippingMethods,
                'stripeActive' => $stripeActive,
                'values' => $values,
                'errors' => $errors,
                'totalsPreview' => $totals,
                'pageSlug' => 'checkout',
            ]);
        }

        if ($useStripe) {
            $session = $this->stripe->createCheckoutSession(
                $order,
                $totals,
                route('stripe.success').'?session_id={CHECKOUT_SESSION_ID}',
                route('checkout')
            );
            if ($session && $session->url) {
                $order->update(['stripe_checkout_session_id' => $session->id]);

                return redirect()->away($session->url);
            }

            $this->fulfillment->markCancelled($order);
            $errors['order'] = __('site.checkout.err_stripe_session');

            return view('checkout.show', [
                'cart' => $cart,
                'countries' => $countries,
                'shippingMethods' => $shippingMethods,
                'stripeActive' => $stripeActive,
                'values' => $values,
                'errors' => $errors,
                'totalsPreview' => $totals,
                'pageSlug' => 'checkout',
            ]);
        }

        $this->cart->clear();
        $this->fulfillment->notifyPlaced($order);
        session(['_last_order_ref' => $order->order_ref]);

        return redirect()->route('order.confirmation', order_url_token($order->order_ref));
    }

    public function confirmation(Request $request, string $orderRef): View
    {
        $order = Order::query()
            ->where('order_ref', $orderRef)
            ->where('user_id', $request->user()->id)
            ->with('items')
            ->firstOrFail();

        return view('checkout.confirmation', [
            'order' => $order,
            'pageSlug' => 'order-confirmation',
        ]);
    }

    public function stripeSuccess(Request $request): RedirectResponse
    {
        $sessionId = (string) $request->query('session_id', '');
        $session = $this->stripe->retrieveSession($sessionId);
        if ($session && ($session->payment_status ?? '') === 'paid') {
            $ref = (string) ($session->metadata['order_ref'] ?? $session->client_reference_id ?? '');
            $intent = is_string($session->payment_intent) ? $session->payment_intent : null;
            if ($ref !== '') {
                $this->stripe->markOrderPaid($ref, $session->id, $intent);
                $this->cart->clear();
                session(['_last_order_ref' => $ref]);

                return redirect()->route('order.confirmation', order_url_token($ref));
            }
        }

        return redirect()->route('checkout');
    }

    private function defaultValues(?User $user): array
    {
        return [
            'customer_email' => (string) ($user?->email ?? ''),
            'customer_full_name' => (string) ($user?->full_name ?? ''),
            'customer_phone' => (string) ($user?->phone ?? ''),
            'company_name' => (string) ($user?->company_name ?? ''),
            'is_business' => false,
            'vat_id' => '',
            'shipping_country' => (string) ($user?->default_shipping_country ?? 'US'),
            'shipping_line1' => (string) ($user?->default_shipping_line1 ?? ''),
            'shipping_line2' => (string) ($user?->default_shipping_line2 ?? ''),
            'shipping_city' => (string) ($user?->default_shipping_city ?? ''),
            'shipping_region' => (string) ($user?->default_shipping_region ?? ''),
            'shipping_postal_code' => (string) ($user?->default_shipping_postal_code ?? ''),
            'billing_same_as_shipping' => true,
            'billing_country' => (string) ($user?->default_billing_country ?? 'US'),
            'billing_line1' => (string) ($user?->default_billing_line1 ?? ''),
            'billing_line2' => (string) ($user?->default_billing_line2 ?? ''),
            'billing_city' => (string) ($user?->default_billing_city ?? ''),
            'billing_region' => (string) ($user?->default_billing_region ?? ''),
            'billing_postal_code' => (string) ($user?->default_billing_postal_code ?? ''),
            'shipping_method' => 'standard',
            'payment_method' => 'card',
            'card_last4' => '',
            'accept_terms' => false,
            'accept_privacy' => false,
            'want_invoice' => false,
        ];
    }

    private function validateCheckout(array $values): array
    {
        $errors = [];
        if ($values['customer_full_name'] === '') {
            $errors['customer_full_name'] = __('site.checkout.err_full_name');
        }
        if ($values['customer_email'] === '' || ! filter_var($values['customer_email'], FILTER_VALIDATE_EMAIL)) {
            $errors['customer_email'] = __('site.checkout.err_email');
        }
        if ($values['customer_phone'] === '') {
            $errors['customer_phone'] = __('site.checkout.err_phone');
        }

        $errors += $this->checkout->validateAddress([
            'country' => $values['shipping_country'],
            'line1' => $values['shipping_line1'],
            'city' => $values['shipping_city'],
            'postal_code' => $values['shipping_postal_code'],
        ], 'shipping_');

        $countries = $this->checkout->countries();
        $shippingMethods = $this->checkout->shippingMethods();
        if (! isset($countries[$values['shipping_country']])) {
            $errors['shipping_country'] = __('site.checkout.err_country');
        }
        if (! isset($shippingMethods[$values['shipping_method']])) {
            $errors['shipping_method'] = __('site.checkout.err_delivery');
        }
        if (! in_array($values['payment_method'], ['card', 'bank_transfer', 'wallet'], true)) {
            $errors['payment_method'] = __('site.checkout.err_payment');
        }
        if (! $values['accept_terms']) {
            $errors['accept_terms'] = __('site.checkout.err_terms');
        }
        if (! $values['accept_privacy']) {
            $errors['accept_privacy'] = __('site.checkout.err_privacy');
        }
        if ($values['is_business'] && $values['company_name'] === '') {
            $errors['company_name'] = __('site.checkout.err_company');
        }

        $pm = $values['payment_method'];
        if ($this->stripe->usesCheckout($pm) && ! $this->stripe->isConfigured()) {
            $errors['payment_method'] = __('site.checkout.err_stripe_required');
        }

        return $errors;
    }
}
