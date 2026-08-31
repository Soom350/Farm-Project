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

    private function makeProduct(): Product
    {
        return Product::query()->create([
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
        ]);
    }
}
