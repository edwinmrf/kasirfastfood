<?php

use App\Http\Controllers\Admin\AkunKasirController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cashier\DashboardController as CashierDashboardController;
use App\Http\Controllers\Cashier\OrderController;
use App\Http\Controllers\TransactionController;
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

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:10,1');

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
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            // Kelola Kategori
            Route::get('/kategori', [CategoryController::class, 'index'])
                ->name('kategori');
            Route::post('/kategori', [CategoryController::class, 'store'])
                ->name('kategori.store');
            Route::patch('/kategori/{category}', [CategoryController::class, 'update'])
                ->name('kategori.update');
            Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])
                ->name('kategori.destroy');

            // Kelola Menu
            Route::get('/menu', [MenuController::class, 'index'])
                ->name('menu');
            Route::get('/menu/form', [MenuController::class, 'create'])
                ->name('menu.form');
            Route::post('/menu', [MenuController::class, 'store'])
                ->name('menu.store');
            Route::patch('/menu/{menu}', [MenuController::class, 'update'])
                ->name('menu.update');
            Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])
                ->name('menu.destroy');

            // =============================================
            // KELOLA AKUN KASIR
            // =============================================

            // Menampilkan daftar akun kasir dari database
            Route::get('/akun-kasir', [AkunKasirController::class, 'index'])
                ->name('akun');

            // Halaman tambah / ubah akun kasir
            Route::get('/akun-kasir/form', [AkunKasirController::class, 'form'])
                ->name('akun.form');
            Route::post('/akun-kasir', [AkunKasirController::class, 'store'])
                ->name('akun.store');
            Route::patch('/akun-kasir/{user}', [AkunKasirController::class, 'update'])
                ->name('akun.update');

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
            Route::get('/riwayat', [TransactionController::class, 'adminIndex'])
                ->name('riwayat');

        });

    // =================================================
    // KASIR
    // =================================================

    Route::middleware(['role:kasir'])
        ->prefix('kasir')
        ->name('kasir.')
        ->group(function () {

            // Dashboard Kasir
            Route::get('/dashboard', [CashierDashboardController::class, 'index'])
                ->name('dashboard');

            // Pesanan Baru
            Route::get('/pesanan-baru', [OrderController::class, 'index'])
                ->name('pesanan');

            // Pembayaran
            Route::get('/pembayaran', [OrderController::class, 'payment'])
                ->name('pembayaran');
            Route::post('/pembayaran/preview', [OrderController::class, 'preview'])
                ->name('pembayaran.preview');
            Route::post('/pembayaran', [OrderController::class, 'store'])
                ->name('pembayaran.store');

            // Riwayat Kasir
            Route::get('/riwayat', [TransactionController::class, 'cashierIndex'])
                ->name('riwayat');

        });

    // =================================================
    // DETAIL TRANSAKSI DAN STRUK
    // =================================================

    Route::get('/transaksi/{order:order_code}', [TransactionController::class, 'show'])
        ->name('transaksi.detail');
    Route::get('/struk/{order:order_code}', [TransactionController::class, 'receipt'])
        ->name('struk.show');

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
