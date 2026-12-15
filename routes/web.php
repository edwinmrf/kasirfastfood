<?php

use App\Http\Controllers\Admin\AkunKasirController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// =====================================================
// HALAMAN UTAMA
// =====================================================

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

// =====================================================
// AUTENTIKASI
// =====================================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// =====================================================
// HALAMAN STATUS AKUN
// =====================================================

Route::get('/status-akun', function () {
    return view('auth.status');
})->name('status-akun');

// =====================================================
// HALAMAN ERROR
// =====================================================

Route::get('/error/{code?}', function (?string $code = '403') {
    return view('errors.crave', [
        'initialCode' => in_array($code, ['403', '404', '500'], true)
            ? $code
            : '403',
    ]);
})->name('error.page');

// =====================================================
// HALAMAN YANG MEMBUTUHKAN LOGIN
// =====================================================

Route::middleware(['auth'])->group(function () {

    // =================================================
    // ADMIN
    // =================================================

    Route::middleware(['role:admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            // Dashboard Admin
            Route::get('/dashboard', function () {
                return view('admin.dashboard');
            })->name('dashboard');

            // Kelola Kategori
            Route::get('/kategori', function () {
                return view('admin.kategori');
            })->name('kategori');

            // Kelola Menu
            Route::get('/menu', function () {
                return view('admin.menu');
            })->name('menu');

            Route::get('/menu/form', function () {
                return view('admin.menu-form');
            })->name('menu.form');

            // =============================================
            // KELOLA AKUN KASIR
            // =============================================

            // Menampilkan daftar akun kasir dari database
            Route::get('/akun-kasir', [AkunKasirController::class, 'index'])
                ->name('akun');

            // Halaman tambah / ubah akun kasir
            Route::get('/akun-kasir/form', function () {
                return view('admin.akun-form');
            })->name('akun.form');

            // Menyetujui pendaftaran akun kasir
            Route::patch(
                '/akun-kasir/{user}/approve',
                [AkunKasirController::class, 'approve']
            )->name('akun.approve');

            // Mengaktifkan / menonaktifkan akun kasir
            Route::patch(
                '/akun-kasir/{user}/toggle',
                [AkunKasirController::class, 'toggle']
            )->name('akun.toggle');

            // Menghapus akun kasir
            Route::delete(
                '/akun-kasir/{user}',
                [AkunKasirController::class, 'destroy']
            )->name('akun.destroy');

            // Riwayat Transaksi Admin
            Route::get('/riwayat', function () {
                return view('admin.riwayat');
            })->name('riwayat');

        });

    // =================================================
    // KASIR
    // =================================================

    Route::middleware(['role:kasir'])
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {

            // Dashboard Kasir
            Route::get('/dashboard', function () {
                return view('kasir.dashboard');
            })->name('dashboard');

            // Pesanan Baru
            Route::get('/pesanan-baru', function () {
                return view('kasir.pesanan-baru');
            })->name('pesanan');

            // Pembayaran
            Route::get('/pembayaran', function () {
                return view('kasir.pembayaran');
            })->name('pembayaran');

            // Riwayat Kasir
            Route::get('/riwayat', function () {
                return view('kasir.riwayat');
            })->name('riwayat');

        });

    // =================================================
    // DETAIL TRANSAKSI DAN STRUK
    // =================================================

    Route::get('/transaksi/{code?}', function (?string $code = 'CH-000001') {
        return view('shared.detail-transaksi', [
            'transactionCode' => $code ?: 'CH-000001',
        ]);
    })->name('transaksi.detail');

    Route::get('/struk/{code?}', function (?string $code = 'CH-000001') {
        return view('shared.struk', [
            'transactionCode' => $code ?: 'CH-000001',
        ]);
    })->name('struk.show');

});

// =====================================================
// HALAMAN TIDAK DITEMUKAN
// =====================================================

Route::fallback(function () {
    return response()->view(
        'errors.crave',
        ['initialCode' => '404'],
        404
    );
});
