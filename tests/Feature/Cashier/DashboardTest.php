<?php

namespace Tests\Feature\Cashier;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_cashier_dashboard_shows_only_own_daily_sales(): void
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
            'total_price' => 70000,
        ]);
        Order::factory()->create([
            'user_id' => $otherCashier->id,
            'total_price' => 45000,
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.dashboard'))
            ->assertOk()
            ->assertSee('Rp70.000')
            ->assertDontSee('Rp45.000');
    }
}
