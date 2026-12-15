<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_crave_house_routes_render_and_home_redirects_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));

        foreach ([
            '/login' => 'Masuk ke Crave House',
            '/register' => 'Daftar Akun Kasir',
            '/status-akun' => 'Akun Anda Belum Disetujui',
            '/error/403' => 'Error 403',
            '/error/404' => 'Halaman yang Anda Cari Tidak Ditemukan',
            '/error/500' => 'Terjadi Gangguan Saat Memproses Permintaan',
        ] as $uri => $expectedText) {
            $this->get($uri)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_admin_screens_and_transaction_views_render_for_admin(): void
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
        $order = Order::factory()->create(['user_id' => $cashier->id]);
        $menu = Menu::factory()->create();
        OrderDetail::factory()->create([
            'order_id' => $order->id,
            'menu_id' => $menu->id,
            'menu_name' => $menu->name,
        ]);

        foreach ([
            '/admin/dashboard' => 'Dashboard Admin',
            '/admin/kategori' => 'Kelola Kategori',
            '/admin/menu' => 'Kelola Menu',
            '/admin/menu/form' => 'Tambah Menu Baru',
            '/admin/akun-kasir' => 'Kelola Akun Kasir',
            '/admin/akun-kasir/form' => 'Tambah Akun Kasir',
            '/admin/riwayat' => 'Riwayat Transaksi',
            "/transaksi/{$order->order_code}" => 'Detail Transaksi',
            "/struk/{$order->order_code}" => 'Crave House',
        ] as $uri => $expectedText) {
            $this->actingAs($admin)
                ->get($uri)
                ->assertOk()
                ->assertSee($expectedText);
        }
    }

    public function test_cashier_screens_render_with_a_checkout_in_progress(): void
    {
        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'status' => 'active',
        ]);
        $category = Category::factory()->create();
        $menu = Menu::factory()->create(['category_id' => $category->id]);
        $checkout = [
            'token' => (string) Str::uuid(),
            'order_type' => 'dine_in',
            'customer_name' => null,
            'items' => [[
                'menu_id' => $menu->id,
                'menu_name' => $menu->name,
                'quantity' => 1,
                'unit_price' => $menu->price,
                'subtotal' => $menu->price,
                'note' => null,
            ]],
            'total_price' => $menu->price,
            'price_changed' => false,
        ];

        $this->actingAs($cashier)->get('/kasir/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Kasir');
        $this->actingAs($cashier)->get('/kasir/pesanan-baru')
            ->assertOk()
            ->assertSee('Pesanan Baru');
        $this->actingAs($cashier)
            ->withSession(['checkout' => $checkout])
            ->get('/kasir/pembayaran')
            ->assertOk()
            ->assertSee('Pembayaran Pesanan');
        $this->actingAs($cashier)->get('/kasir/riwayat')
            ->assertOk()
            ->assertSee('Riwayat Transaksi');
    }

    public function test_unknown_route_renders_crave_house_404_screen(): void
    {
        $this->get('/halaman-tidak-dikenal-xyz')
            ->assertNotFound()
            ->assertSee('Halaman yang Anda Cari Tidak Ditemukan');
    }
}
