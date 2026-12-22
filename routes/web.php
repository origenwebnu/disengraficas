<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SitePageController as AdminSitePageController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OrderRequestController;
use App\Http\Controllers\Admin\NewsPostController as AdminNewsPostController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/catalogo/{slug}', [CatalogController::class, 'show'])->name('catalog.show')->where('slug', '[A-Za-z0-9\-]+');
Route::get('/catalogo-completo', fn () => redirect('/catalogo-completo/catalogo-de-productos-59', 301))->name('catalog.legacy_root');
Route::get('/catalogo-completo/{slug}', [CatalogController::class, 'showLegacyCatalog'])
    ->where('slug', '[A-Za-z0-9\-]+')
    ->name('catalog.legacy_category');
Route::redirect('/laboratorios', '/catalogo-completo/laboratorios', 301);
Route::get('/notas-ecologicas', [NewsController::class, 'index'])->name('news.index');
Route::get('/notas-ecologicas/{slug}', [NewsController::class, 'show'])->where('slug', '[a-z0-9\-]+')->name('news.show');
Route::post('/pedido', [OrderRequestController::class, 'store'])->name('order.store');

Route::redirect('/contacto', '/contactanos', 301);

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
        Route::get('/noticias', [AdminNewsPostController::class, 'index'])->name('admin.news');
        Route::get('/noticias/{post}/editar', [AdminNewsPostController::class, 'edit'])->name('admin.news.edit');
        Route::patch('/noticias/{post}', [AdminNewsPostController::class, 'update'])->name('admin.news.update');
        Route::get('/configuracion', [AdminSiteSettingController::class, 'edit'])->name('admin.settings');
        Route::patch('/configuracion', [AdminSiteSettingController::class, 'update'])->name('admin.settings.update');
    });
});

Route::get('/{path}-detail', [CatalogController::class, 'showLegacyPath'])
    ->where('path', '.*')
    ->name('catalog.legacy');