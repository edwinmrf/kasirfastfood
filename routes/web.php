<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Menampilkan halaman login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Memproses login
Route::post('/login', [AuthController::class, 'login']);

// Menampilkan halaman registrasi Kasir
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// Memproses registrasi Kasir
Route::post('/register', [AuthController::class, 'register']);

// Memproses logout pengguna
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
