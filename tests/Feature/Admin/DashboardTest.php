<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_dashboard_uses_saved_daily_sales_and_recent_orders(): void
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
        Order::factory()->create([
            'user_id' => $cashier->id,
            'order_code' => 'CH-000321',
            'total_price' => 70000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('CH-000321')
            ->assertSee($cashier->name)
            ->assertSee('Rp70.000')
            ->assertDontSee('Rp1.450.000');
    }
}
