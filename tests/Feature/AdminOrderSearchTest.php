<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_filter_is_kept_when_searching_by_customer(): void
    {
        $admin = User::factory()->admin()->create();
        $alice = User::factory()->create([
            'email' => 'alice@example.com',
            'full_name' => 'Alice Farmer',
        ]);
        $bob = User::factory()->create([
            'email' => 'bob@example.com',
            'full_name' => 'Bob Grower',
        ]);

        $paidAlice = $this->makeOrder($alice, 'paid', 'TF-ALICE-PAID');
        $shippedAlice = $this->makeOrder($alice, 'shipped', 'TF-ALICE-SHIP');
        $this->makeOrder($bob, 'shipped', 'TF-BOB-SHIP');

        $response = $this->actingAs($admin)->get('/admin/orders?status=shipped&q=alice');

        $response->assertOk();
        $orders = $response->viewData('orders');
        $refs = $orders->pluck('order_ref')->all();

        $this->assertContains($shippedAlice->order_ref, $refs);
        $this->assertNotContains($paidAlice->order_ref, $refs);
        $this->assertCount(1, $refs);
    }

    private function makeOrder(User $user, string $status, string $ref): Order
    {
        return Order::query()->create([
            'order_ref' => $ref,
            'user_id' => $user->id,
            'status' => $status,
            'currency' => 'USD',
            'subtotal' => 10,
            'shipping' => 0,
            'taxes' => 0,
            'tax_rate' => 0,
            'total' => 10,
            'shipping_country' => 'US',
            'shipping_line1' => '1 Demo Street',
            'shipping_city' => 'Demo City',
            'shipping_postal_code' => '00000',
            'delivery_method' => 'standard',
            'delivery_estimate_days' => '5-12',
            'payment_method' => 'card',
        ]);
    }
}
