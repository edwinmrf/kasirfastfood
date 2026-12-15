<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_all_crave_house_frontend_routes_render_successfully(): void
    {
        $routes = [
            '/' => 'Masuk ke Crave House',
            '/login' => 'Masuk ke Crave House',
            '/register' => 'Daftar Akun Kasir',
            '/status-akun' => 'Akun Anda Belum Disetujui',
            '/error/403' => 'Error 403',
            '/error/404' => 'Halaman yang Anda Cari Tidak Ditemukan',
            '/error/500' => 'Terjadi Gangguan Saat Memproses Permintaan',
            '/admin/dashboard' => 'Dashboard Admin',
            '/admin/kategori' => 'Kelola Kategori',
            '/admin/menu' => 'Kelola Menu',
            '/admin/menu/form' => 'Tambah Menu Baru',
            '/admin/akun-kasir' => 'Kelola Akun Kasir',
            '/admin/akun-kasir/form' => 'Tambah Akun Kasir',
            '/admin/riwayat' => 'Riwayat Transaksi',
            '/kasir/dashboard' => 'Selamat Bertugas',
            '/kasir/pesanan-baru' => 'Pesanan Baru',
            '/kasir/pembayaran' => 'Pembayaran Pesanan',
            '/kasir/riwayat' => 'Riwayat Transaksi',
            '/transaksi/CH-000001?from=kasir' => 'Detail Transaksi',
            '/transaksi/CH-000001?from=admin' => 'Detail Transaksi',
            '/struk/CH-000001?from=kasir' => 'Crave House',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText);
        }
    }

    public function test_unknown_route_renders_crave_house_404_screen(): void
    {
        $response = $this->get('/halaman-tidak-dikenal-xyz');
        $response->assertStatus(404);
        $response->assertSee('Halaman yang Anda Cari Tidak Ditemukan');
    }
}
