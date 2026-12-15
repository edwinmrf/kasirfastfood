<?php

namespace Tests\Feature\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AkunKasirControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_sees_the_cashier_account_and_its_status_actions(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
        ]);
        $cashier = User::factory()->create([
            'name' => 'Kasir Menunggu',
            'email' => 'waiting-cashier@example.test',
            'role' => 'kasir',
            'is_active' => false,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.akun'))
            ->assertOk()
            ->assertSee('Kelola Akun Kasir')
            ->assertSee('Kasir Menunggu')
            ->assertSee('waiting-cashier@example.test')
            ->assertSee('Menunggu')
            ->assertSee(route('admin.akun.approve', $cashier), false);
    }

    public function test_admin_sees_an_empty_state_when_no_cashier_accounts_exist(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.akun'))
            ->assertOk()
            ->assertSee('Belum ada akun kasir terdaftar');
    }
}
