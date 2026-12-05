<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/transaksi/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/transaksi', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/transaksi', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/transaksi/{sale}', [SaleController::class, 'show'])->name('sales.show');

    Route::middleware('role:owner')->group(function () {
        Route::resource('kategori', CategoryController::class)->except(['show'])->parameters(['kategori' => 'category']);
        Route::resource('produk', ProductController::class)->except(['show'])->parameters(['produk' => 'product']);
        Route::get('/laporan', [SaleController::class, 'report'])->name('sales.report');
    });
});
