<?php

namespace Tests\Feature\Cashier;

use App\Models\Category;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_is_redirected_to_login_before_starting_payment(): void
    {
        $this->post('/kasir/pembayaran/preview')
            ->assertRedirect(route('login'));
    }

    public function test_cashier_cannot_preview_an_empty_cart(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);

        $this->actingAs($cashier)
            ->post('/kasir/pembayaran/preview', [])
            ->assertSessionHasErrors(['checkout_token', 'items', 'order_type']);
    }

    public function test_cashier_can_save_cash_checkout_only_once(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $menu = Menu::factory()->create(['price' => 25000]);
        $token = (string) Str::uuid();

        $this->actingAs($cashier)
            ->post(route('kasir.pembayaran.preview'), [
                'checkout_token' => $token,
                'order_type' => 'dine_in',
                'customer_name' => 'Meja 4',
                'items' => [[
                    'menu_id' => $menu->id,
                    'quantity' => 2,
                    'expected_price' => 25000,
                    'note' => 'Tanpa acar',
                ]],
            ])
            ->assertRedirect(route('kasir.pembayaran'));

        $payload = [
            'checkout_token' => $token,
            'payment_method' => 'cash',
            'paid_amount' => 60000,
        ];

        $this->post(route('kasir.pembayaran.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->post(route('kasir.pembayaran.store'), $payload)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'user_id' => $cashier->id,
            'checkout_token' => $token,
            'order_type' => 'dine_in',
            'customer_name' => 'Meja 4',
            'payment_method' => 'cash',
            'total_price' => 50000,
            'paid_amount' => 60000,
            'change_amount' => 10000,
        ]);
        $this->assertDatabaseHas('order_details', [
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
            'quantity' => 2,
            'unit_price' => 25000,
            'subtotal' => 50000,
            'note' => 'Tanpa acar',
        ]);
        $this->assertDatabaseCount('orders', 1);
    }

    public function test_payment_page_renders_server_checkout_snapshot(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $token = (string) Str::uuid();

        $this->actingAs($cashier)
            ->withSession(['checkout' => [
                'token' => $token,
                'order_type' => 'take_away',
                'customer_name' => 'Budi',
                'items' => [[
                    'menu_id' => 999,
                    'menu_name' => 'Server Snapshot Burger',
                    'quantity' => 1,
                    'unit_price' => 31000,
                    'subtotal' => 31000,
                    'note' => null,
                ]],
                'total_price' => 31000,
                'price_changed' => false,
            ]])
            ->get(route('kasir.pembayaran'))
            ->assertOk()
            ->assertSee('Server Snapshot Burger')
            ->assertSee('Rp31.000')
            ->assertSee('Budi');
    }

    public function test_non_cash_checkout_requires_confirmation_before_saving(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $menu = Menu::factory()->create(['price' => 25000]);
        $token = (string) Str::uuid();
        $checkout = [
            'token' => $token,
            'order_type' => 'dine_in',
            'customer_name' => null,
            'items' => [[
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'quantity' => 1,
                'unit_price' => 25000,
                'subtotal' => 25000,
                'note' => null,
            ]],
            'total_price' => 25000,
            'price_changed' => false,
        ];

        $this->actingAs($cashier)
            ->withSession(['checkout' => $checkout])
            ->post(route('kasir.pembayaran.store'), [
                'checkout_token' => $token,
                'payment_method' => 'non_cash',
            ])
            ->assertSessionHasErrors('non_cash_confirmed');

        $this->assertDatabaseCount('orders', 0);

        $this->post(route('kasir.pembayaran.store'), [
            'checkout_token' => $token,
            'payment_method' => 'non_cash',
            'non_cash_confirmed' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'checkout_token' => $token,
            'payment_method' => 'non_cash',
            'paid_amount' => 25000,
        ]);
    }

    public function test_cashier_order_screen_receives_saved_catalog_and_checkout_token(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create(['name' => 'Database Category']);
        Menu::factory()->create([
            'category_id' => $category->id,
            'name' => 'Database Menu Item',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.pesanan'))
            ->assertOk()
            ->assertSee('Database Category')
            ->assertSee('Database Menu Item')
            ->assertSee('checkout_token');
    }

    public function test_changed_price_requires_cashier_confirmation_before_checkout(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $menu = Menu::factory()->create(['price' => 25000]);
        $token = (string) Str::uuid();

        $this->actingAs($cashier)
            ->post(route('kasir.pembayaran.preview'), [
                'checkout_token' => $token,
                'order_type' => 'dine_in',
                'items' => [[
                    'menu_id' => $menu->id,
                    'quantity' => 1,
                    'expected_price' => 20000,
                ]],
            ])
            ->assertRedirect(route('kasir.pembayaran'))
            ->assertSessionHas('checkout.price_changed', true)
            ->assertSessionHas('checkout.total_price', 25000);

        $this->post(route('kasir.pembayaran.store'), [
            'checkout_token' => $token,
            'payment_method' => 'cash',
            'paid_amount' => 30000,
        ])->assertSessionHasErrors('accept_price_changes');

        $this->assertDatabaseCount('orders', 0);

        $this->post(route('kasir.pembayaran.store'), [
            'checkout_token' => $token,
            'payment_method' => 'cash',
            'paid_amount' => 30000,
            'accept_price_changes' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'checkout_token' => $token,
            'total_price' => 25000,
            'paid_amount' => 30000,
        ]);
    }
}
