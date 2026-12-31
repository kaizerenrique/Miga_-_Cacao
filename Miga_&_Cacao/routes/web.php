<?php

use App\Http\Controllers\AccountDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ClientOrderController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/catalogo', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/productos/{product:slug}', [CatalogController::class, 'show'])->name('products.show');
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::get('/mis-pedidos', [ClientOrderController::class, 'index'])->name('account.orders.index');
    Route::post('/mis-pedidos/{order}/repetir', [ClientOrderController::class, 'repeat'])->name('account.orders.repeat');
    Route::get('/pedidos/{order}/confirmacion', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/pedidos/{order}/pagos/{payment}/comprobante', [PaymentProofController::class, 'show'])
        ->name('orders.payments.proof');

    Route::get('/dashboard', [AccountDashboardController::class, 'index'])->name('dashboard');
});
