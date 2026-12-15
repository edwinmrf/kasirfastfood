<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TransactionAccessTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_cashier_cannot_view_another_cashiers_transaction(): void
    {
        $owner = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $otherCashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $order = Order::factory()->create(['user_id' => $owner->id]);
        $menu = Menu::factory()->create();
        OrderDetail::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
        ]);

        $this->actingAs($otherCashier)
            ->get("/transaksi/{$order->order_code}")
            ->assertNotFound();
    }

    public function test_receipt_uses_persisted_order_snapshots(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $order = Order::factory()->create([
            'user_id' => $cashier->id,
            'order_code' => 'CH-000411',
            'total_price' => 25000,
            'paid_amount' => 30000,
            'change_amount' => 5000,
        ]);
        $menu = Menu::factory()->create(['name' => 'Snapshot Burger']);
        OrderDetail::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => 'Snapshot Burger',
            'quantity' => 1,
            'unit_price' => 25000,
            'subtotal' => 25000,
        ]);

        $this->actingAs($admin)
            ->get("/struk/{$order->order_code}")
            ->assertOk()
            ->assertSee('CH-000411')
            ->assertSee('Snapshot Burger')
            ->assertSee('Rp25.000')
            ->assertSee('Rp30.000')
            ->assertSee($cashier->name);
    }

    public function test_transaction_detail_uses_persisted_order_snapshots(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $order = Order::factory()->create([
            'user_id' => $cashier->id,
            'order_code' => 'CH-000412',
            'total_price' => 25000,
            'paid_amount' => 30000,
            'change_amount' => 5000,
        ]);
        $menu = Menu::factory()->create(['name' => 'Detail Snapshot Burger']);
        OrderDetail::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => 'Detail Snapshot Burger',
            'quantity' => 1,
            'unit_price' => 25000,
            'subtotal' => 25000,
        ]);

        $this->actingAs($admin)
            ->get("/transaksi/{$order->order_code}")
            ->assertOk()
            ->assertSee('CH-000412')
            ->assertSee('Detail Snapshot Burger')
            ->assertSee('Rp25.000')
            ->assertSee('Rp30.000')
            ->assertSee($cashier->name);
    }

    public function test_cashier_history_contains_only_its_own_transactions(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $otherCashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        Order::factory()->create([
            'user_id' => $cashier->id,
            'order_code' => 'CH-000413',
        ]);
        Order::factory()->create([
            'user_id' => $otherCashier->id,
            'order_code' => 'CH-000414',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.riwayat'))
            ->assertOk()
            ->assertSee('CH-000413')
            ->assertDontSee('CH-000414');
    }
}
