<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CashierAccountManagementTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_cashier_account_with_hashed_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.akun.store'), [
                'name' => 'Raka Pratama',
                'email' => 'raka@example.test',
                'password' => 'a-strong-password',
                'password_confirmation' => 'a-strong-password',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.akun'))
            ->assertSessionHas('success', 'Akun kasir berhasil ditambahkan.');

        $cashier = User::where('email', 'raka@example.test')->firstOrFail();

        $this->assertSame('kasir', $cashier->role);
        $this->assertSame('active', $cashier->status);
        $this->assertTrue($cashier->is_active);
        $this->assertTrue(Hash::check('a-strong-password', $cashier->password));
    }

    public function test_cashier_with_orders_cannot_be_deleted(): void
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
        Order::factory()->create(['user_id' => $cashier->id]);

        $this->actingAs($admin)
            ->delete(route('admin.akun.destroy', $cashier))
            ->assertRedirect(route('admin.akun'))
            ->assertSessionHas(
                'error',
                'Akun kasir yang memiliki riwayat transaksi tidak dapat dihapus.'
            );

        $this->assertModelExists($cashier);
    }

    public function test_edit_cashier_form_is_prefilled_from_database(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'name' => 'Saved Cashier',
            'email' => 'saved@example.test',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.akun.form', ['id' => $cashier->id]))
            ->assertOk()
            ->assertSee('value="Saved Cashier"', false)
            ->assertSee('value="saved@example.test"', false)
            ->assertSee(route('admin.akun.update', $cashier));
    }

    public function test_cashier_order_count_is_available_for_account_details(): void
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
        Order::factory()->create(['user_id' => $cashier->id]);

        $this->actingAs($admin)
            ->get(route('admin.akun'))
            ->assertOk()
            ->assertSee('data-order-count="1"', false);
    }

    public function test_admin_can_search_cashier_by_name_or_email(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
            'status' => 'active',
        ]);
        User::factory()->create([
            'role' => 'kasir',
            'name' => 'Raka Pratama',
            'email' => 'raka@example.test',
            'is_active' => true,
            'status' => 'active',
        ]);
        User::factory()->create([
            'role' => 'kasir',
            'name' => 'Sinta Dewi',
            'email' => 'sinta@example.test',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.akun', ['search' => 'raka@']))
            ->assertOk()
            ->assertSee('Raka Pratama')
            ->assertDontSee('Sinta Dewi');
    }
}
