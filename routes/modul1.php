<?php

use App\Http\Controllers\Owner\MenuController;
use App\Http\Controllers\Owner\KategoriMenuController;
use App\Http\Controllers\Owner\MejaController;
use App\Http\Controllers\Owner\UserController;
use App\Http\Controllers\Owner\CabangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboardDispatch'])->name('dashboard');
});

Route::prefix('owner')
    ->name('owner.')
    ->middleware(['auth', 'role:owner'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('cabang', CabangController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('meja/cetak-qr', [MejaController::class, 'printQr'])->name('meja.print-qr');
        Route::resource('meja', MejaController::class)->except(['show']);
        Route::resource('kategori', KategoriMenuController::class)->except(['show']);
        Route::patch('menu/{menu}/toggle-tersedia', [MenuController::class, 'toggleTersedia'])->name('menu.toggle-tersedia');
        Route::resource('menu', MenuController::class)->except(['show']);
    });