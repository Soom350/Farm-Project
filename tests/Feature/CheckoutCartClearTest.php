<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutCartClearTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_page_shows_visible_acceptance_checkboxes(): void
    {
        $user = User::factory()->create();
        $product = Product::query()->create([
            'product_id' => 'p-checkboxes',
            'sku' => 'TF-CHECKBOX',
            'name' => 'Okra checkbox',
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
        ]);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->sku => 1]])
            ->get('/checkout')
            ->assertOk()
            ->assertSee('checkout-checkbox', false)
            ->assertSee('name="accept_terms"', false)
            ->assertSee('name="accept_privacy"', false)
            ->assertSee(__('site.checkout.accept_terms'), false)
            ->assertSee(__('site.checkout.accept_privacy'), false);
    }

    public function test_bank_transfer_order_clears_the_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::query()->create([
            'product_id' => 'p-checkout',
            'sku' => 'TF-CHECKOUT',
            'name' => 'Okra checkout',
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
        ]);

        $this->actingAs($user)
            ->withSession(['cart' => [$product->sku => 2]])
            ->post('/checkout', $this->checkoutPayload($user))
            ->assertRedirect();

        $order = Order::query()->first();
        $this->assertNotNull($order);
        $this->assertSame('pending_payment', $order->status);
        $this->assertSame('bank_transfer', $order->payment_method);
        $this->assertSame([], session('cart', []));
        $this->assertSame(8, $product->fresh()->stock_qty);
        $this->assertNotNull($order->stock_decremented_at);
    }

    private function checkoutPayload(User $user): array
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
            'payment_method' => 'bank_transfer',
            'accept_terms' => '1',
            'accept_privacy' => '1',
        ];
    }
}
