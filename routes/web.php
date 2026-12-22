<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SitePageController as AdminSitePageController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{slug}', [CatalogController::class, 'show'])->name('catalog.show')->where('slug', '[A-Za-z0-9\-]+');
Route::post('/pedido', [OrderRequestController::class, 'store'])->name('order.store');

Route::redirect('/contacto', '/contactanos', 301);

Route::get('/{categorySlug}/{productSlug}-detail', [CatalogController::class, 'showLegacy'])
    ->where('categorySlug', '[a-z0-9\-]+')
    ->where('productSlug', '[a-z0-9\-]+')
    ->name('catalog.legacy');

Route::get('/{productSlug}-detail', [CatalogController::class, 'showLegacyShort'])
    ->where('productSlug', '[a-z0-9\-]+')
    ->name('catalog.legacy.short');

Route::prefix('admin')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/pedidos', [AdminOrderController::class, 'index'])->name('admin.orders');
        Route::patch('/pedidos/{order}', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
        Route::get('/productos', [AdminProductController::class, 'index'])->name('admin.products');
        Route::get('/productos/{product}/editar', [AdminProductController::class, 'edit'])->name('admin.products.edit');
        Route::patch('/productos/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
        Route::get('/paginas', [AdminSitePageController::class, 'index'])->name('admin.pages');
        Route::get('/paginas/{page}/editar', [AdminSitePageController::class, 'edit'])->name('admin.pages.edit');
        Route::patch('/paginas/{page}', [AdminSitePageController::class, 'update'])->name('admin.pages.update');
    });
});