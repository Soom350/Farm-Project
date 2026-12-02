<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusNotification;
use App\Notifications\NewOrderForAdmin;
use App\Services\OrderFulfillmentService;
use App\Services\StripeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_bank_transfer_decrements_stock_and_emails_customer(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        config(['checkout.order_admin_email' => $admin->email]);
        $user = User::factory()->create();
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->sku => 2]])
            ->post('/checkout', $this->checkoutPayload($user))
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame('pending_payment', $order->status);
        $this->assertNotNull($order->stock_decremented_at);
        $this->assertSame(8, $product->fresh()->stock_qty);
        $this->assertSame([], session('cart', []));

        Notification::assertSentTo($user, function (OrderStatusNotification $notification) use ($order) {
            return $notification->kind === 'placed' && $notification->order->is($order);
        });
        app(OrderFulfillmentService::class)->markPaid($order);
        Notification::assertSentToTimes($admin, NewOrderForAdmin::class, 1);
    }

    public function test_card_payment_is_rejected_when_stripe_is_not_configured(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();

        $this->actingAs($user)
            ->withSession(['cart' => [$product->sku => 1]])
            ->from('/checkout')
            ->post('/checkout', $this->checkoutPayload($user, 'card'))
            ->assertOk()
            ->assertSee(__('site.checkout.err_stripe_required'));

        $this->assertSame(0, Order::query()->count());
        $this->assertSame(10, $product->fresh()->stock_qty);
        $this->assertSame(1, session('cart')[$product->sku]);
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $product = $this->makeProduct(['stock_qty' => 1]);

        $this->expectException(\App\Exceptions\InsufficientStockException::class);
        app(OrderFulfillmentService::class)->assertCartStock([
            ['qty' => 5, 'product' => ['sku' => $product->sku]],
        ]);
    }

    public function test_marking_order_paid_sends_receipt_mail_once(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        config(['checkout.order_admin_email' => $admin->email]);
        $user = User::factory()->create();
        $order = $this->makeReservedOrder($user);

        $fulfillment = app(OrderFulfillmentService::class);
        $fulfillment->markPaid($order);
        $fulfillment->markPaid($order->fresh());

        Notification::assertSentToTimes($user, OrderStatusNotification::class, 1);
        Notification::assertSentToTimes($admin, NewOrderForAdmin::class, 1);
        $this->assertSame('paid', $order->fresh()->status);
    }

    public function test_admin_shipped_status_notifies_customer(): void
    {
        Notification::fake();
        $this->actingAsSupabaseAdmin();
        $user = User::factory()->create();
        $order = $this->makeReservedOrder($user, 'paid');

        $this->post('/Dashboard_d_administrateur/orders/'.$order->order_ref.'/status', ['status' => 'shipped'])
            ->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
        Notification::assertSentTo($user, function (OrderStatusNotification $notification) {
            return $notification->kind === 'shipped';
        });
    }

    public function test_cancelled_order_restocks_product(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'pending_payment', $product, 2);

        $this->assertSame(8, $product->fresh()->stock_qty);

        app(OrderFulfillmentService::class)->markCancelled($order);

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertNull($order->fresh()->stock_decremented_at);
        $this->assertSame(10, $product->fresh()->stock_qty);
    }

    public function test_delayed_payment_cannot_reopen_a_cancelled_order(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'pending_payment', $product, 2);

        app(OrderFulfillmentService::class)->markCancelled($order);
        $paid = app(OrderFulfillmentService::class)->markPaid($order->fresh(), 'cs_delayed', 'pi_delayed');

        $this->assertFalse($paid);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock_qty);
    }

    public function test_refunding_a_shipped_order_does_not_restore_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'shipped', $product, 2);

        app(OrderFulfillmentService::class)->markCancelled($order, 'refunded');

        $this->assertSame('refunded', $order->fresh()->status);
        $this->assertSame(8, $product->fresh()->stock_qty);
    }

    public function test_stripe_expired_session_cancels_and_restocks(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'pending_payment', $product, 2);

        $event = (object) [
            'type' => 'checkout.session.expired',
            'data' => (object) [
                'object' => (object) [
                    'metadata' => (object) ['order_ref' => $order->order_ref],
                    'client_reference_id' => $order->order_ref,
                ],
            ],
        ];

        app(StripeService::class)->handleEvent($event);

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock_qty);
    }

    public function test_stripe_refund_marks_order_refunded(): void
    {
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'paid', $product, 2);
        $order->update(['stripe_payment_intent_id' => 'pi_test_refund']);

        $event = (object) [
            'type' => 'charge.refunded',
            'data' => (object) [
                'object' => (object) [
                    'amount' => 1000,
                    'amount_refunded' => 1000,
                    'payment_intent' => 'pi_test_refund',
                    'metadata' => (object) ['order_ref' => $order->order_ref],
                ],
            ],
        ];

        app(StripeService::class)->handleEvent($event);

        $this->assertSame('refunded', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock_qty);
    }

    public function test_payment_failed_webhook_notifies_without_restocking(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $product = $this->makeProduct();
        $order = $this->makeReservedOrder($user, 'pending_payment', $product, 2);

        $event = (object) [
            'type' => 'payment_intent.payment_failed',
            'data' => (object) [
                'object' => (object) [
                    'id' => 'pi_failed',
                    'metadata' => (object) ['order_ref' => $order->order_ref],
                ],
            ],
        ];

        app(StripeService::class)->handleEvent($event);

        $this->assertSame('payment_failed', $order->fresh()->status);
        $this->assertSame(8, $product->fresh()->stock_qty);
        Notification::assertSentTo($user, function (OrderStatusNotification $notification) {
            return $notification->kind === 'payment_failed';
        });
    }

    public function test_cart_state_hydrates_session_items(): void
    {
        $product = $this->makeProduct();

        $this->withSession(['cart' => [$product->sku => 3]])
            ->getJson('/cart/state')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('qty_total', 3)
            ->assertJsonPath('items.0.sku', $product->sku)
            ->assertJsonPath('items.0.qty', 3);

        $this->postJson('/cart/sync', [
            'items' => [['id' => $product->product_id, 'qty' => 2, 'sku' => $product->sku]],
        ])->assertOk()->assertJsonPath('qty_total', 2)->assertJsonPath('items.0.qty', 2);
    }

    private function checkoutPayload(User $user, string $paymentMethod = 'bank_transfer'): array
    {
        return [
            'customer_email' => $user->email,
            'customer_full_name' => $user->full_name,
            'customer_phone' => $user->phone,
            'company_name' => '',
            'shipping_country' => 'US',
            'shipping_line1' => '1 Demo Street',
            'shipping_line2' => '',
            'shipping_city' => 'Demo City',
            'shipping_region' => 'CA',
            'shipping_postal_code' => '94158',
            'billing_same_as_shipping' => '1',
            'billing_country' => 'US',
            'billing_line1' => '1 Demo Street',
            'billing_city' => 'Demo City',
            'billing_postal_code' => '94158',
            'shipping_method' => 'standard',
            'payment_method' => $paymentMethod,
            'accept_terms' => '1',
            'accept_privacy' => '1',
        ];
    }

    private function makeProduct(array $overrides = []): Product
    {
        return Product::query()->create(array_merge([
            'product_id' => 'p-'.bin2hex(random_bytes(3)),
            'sku' => 'TF-'.strtoupper(bin2hex(random_bytes(3))),
            'name' => 'Okra test',
            'price' => 6.5,
            'currency' => 'USD',
            'unit' => 'kg',
            'availability' => 'in_stock',
            'stock_qty' => 10,
            'category_slugs' => ['fresh-produce'],
            'tags' => [],
            'shipping_eligible' => true,
            'weight_kg' => 1.0,
            'status' => 'active',
        ], $overrides));
    }

    private function makeReservedOrder(User $user, string $status = 'pending_payment', ?Product $product = null, int $qty = 2): Order
    {
        $product ??= $this->makeProduct();

        $order = Order::query()->create([
            'order_ref' => Order::makeRef(),
            'user_id' => $user->id,
            'status' => $status,
            'currency' => 'USD',
            'subtotal' => 13,
            'shipping' => 0,
            'taxes' => 0,
            'tax_rate' => 0,
            'total' => 13,
            'shipping_country' => 'US',
            'shipping_line1' => '1 Demo Street',
            'shipping_city' => 'Demo City',
            'shipping_postal_code' => '94158',
            'delivery_method' => 'standard',
            'delivery_estimate_days' => '5-12',
            'payment_method' => 'card',
        ]);

        OrderItem::query()->create([
            'order_id' => $order->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'unit' => $product->unit,
            'unit_price' => $product->price,
            'qty' => $qty,
            'line_total' => $product->price * $qty,
        ]);

        app(OrderFulfillmentService::class)->reserveStock($order);

        return $order->fresh(['items', 'user']);
    }
}
