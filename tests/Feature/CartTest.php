<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_sync_cart_to_session(): void
    {
        $product = $this->makeProduct();

        $response = $this->postJson('/cart/sync', [
            'items' => [
                ['id' => $product->product_id, 'qty' => 2, 'sku' => $product->sku],
            ],
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('qty_total', 2);

        $this->assertSame(2, session('cart')[$product->sku]);
    }

    public function test_order_status_page_requires_authentication(): void
    {
        $this->get('/order-status')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_order_status_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/order-status')
            ->assertOk();
    }

    public function test_update_removes_out_of_stock_product(): void
    {
        $product = $this->makeProduct(['sku' => 'TF-OOS', 'product_id' => 'p-oos', 'availability' => 'out_of_stock', 'stock_qty' => 0]);
        session(['cart' => [$product->sku => 1]]);

        $this->post('/cart', [
            'action' => 'update',
            'sku' => $product->sku,
            'qty' => 5,
        ])->assertRedirect(route('cart'));

        $this->assertArrayNotHasKey($product->sku, session('cart', []));
    }

    public function test_update_rejects_in_stock_product_with_zero_stock(): void
    {
        $product = $this->makeProduct(['sku' => 'TF-ZERO', 'product_id' => 'p-zero', 'stock_qty' => 0]);
        session(['cart' => [$product->sku => 1]]);

        $this->post('/cart', [
            'action' => 'update',
            'sku' => $product->sku,
            'qty' => 8,
        ])->assertRedirect(route('cart'));

        $this->assertArrayNotHasKey($product->sku, session('cart', []));
    }

    public function test_update_clamps_quantity_to_available_stock(): void
    {
        $product = $this->makeProduct(['sku' => 'TF-CLAMP', 'product_id' => 'p-clamp', 'stock_qty' => 3]);

        $this->post('/cart', [
            'action' => 'update',
            'sku' => $product->sku,
            'qty' => 10,
        ])->assertRedirect(route('cart'));

        $this->assertSame(3, session('cart')[$product->sku]);
    }

    private function makeProduct(array $overrides = []): Product
    {
        return Product::query()->create(array_merge([
            'product_id' => 'p-test-1',
            'sku' => 'TF-TEST-1',
            'name' => 'Okra test',
            'short_description' => 'Test',
            'description' => 'Test',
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
}
