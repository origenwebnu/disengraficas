<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::post('/pedido', [OrderRequestController::class, 'store'])->name('order.store');

Route::view('/contacto', 'contact')->name('contact');

Route::prefix('admin')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('admin.orders');
        Route::patch('/pedidos/{order}', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
        Route::get('/productos', [AdminProductController::class, 'index'])->name('admin.products');
    });
});