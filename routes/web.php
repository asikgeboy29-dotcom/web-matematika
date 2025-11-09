<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

// ✅ Public route (akses tanpa login)
Route::get('/', fn () => view('auth.login'));
Route::get('/coba', fn () => view('coba'));

// ✅ Login dan Register - hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->middleware('guest')->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ✅ Logout - hanya untuk user yang login
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// ✅ Route dengan akses login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::get('/landing', fn () => view('landing'))->name('landing');


    // Fitur lihat rumus (hanya setelah login)
    Route::view('/persegi', 'persegi')->name('persegi');
    Route::view('/segitiga', 'segitiga')->name('segitiga');
    Route::view('/persegi_panjang', 'persegi_panjang')->name('persegi_panjang');
    Route::view('/layang-layang', 'layang-layang')->name('layang-layang');

    // ✅ Route admin - hanya admin
    Route::get('/admin', [AdminController::class, 'index'])->middleware(IsAdmin::class)->name('admin.dashboard');
});
