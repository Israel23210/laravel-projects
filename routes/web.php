<?php

use App\Http\Controllers\StorefrontController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [WebController::class, 'register'])->name('register');
    Route::post('/register', [WebController::class, 'registerStore'])->name('register.store');

    Route::get('/login', [WebController::class, 'login'])->name('login');
    Route::post('/login', [WebController::class, 'loginStore'])->name('login.store');
});

Route::get('/shop', [WebController::class, 'shopIndex'])->name('shop.index');

Route::get('/search', [WebController::class, 'shopSearch'])->name('shop.search');

Route::get('/info/{page}', [WebController::class, 'storeInfo'])->name('store.info');

Route::middleware('auth')->group(function () {
    Route::get('/account', [WebController::class, 'accountProfile'])->name('account.profile');

    Route::patch('/account', [WebController::class, 'accountUpdate'])->name('account.update');

    Route::post('/account/addresses', [WebController::class, 'accountAddressesStore'])->name('account.addresses.store');

    Route::patch('/account/addresses/{address}/default', [WebController::class, 'accountAddressesDefault'])->name('account.addresses.default');

    Route::delete('/account/addresses/{address}', [WebController::class, 'accountAddressesDestroy'])->name('account.addresses.destroy');

    Route::patch('/account/notifications', [WebController::class, 'accountNotificationsUpdate'])->name('account.notifications.update');

    Route::put('/account/password', [WebController::class, 'accountPasswordUpdate'])->name('account.password.update');

    Route::post('/wishlist/{product}', [WebController::class, 'wishlistStore'])->name('wishlist.store');

    Route::delete('/wishlist/{product}', [WebController::class, 'wishlistDestroy'])->name('wishlist.destroy');
});

Route::get('/products/{slug}', [WebController::class, 'productShow'])->name('product.show');

Route::get('/category/{category}', [WebController::class, 'categoryShow'])->name('category.show');

Route::post('/cart/items', [WebController::class, 'cartItemsStore'])->name('cart.items.store');

Route::get('/cart', [WebController::class, 'cartIndex'])->name('cart.index');

Route::patch('/cart/items/{product}', [WebController::class, 'cartItemsUpdate'])->name('cart.items.update');

Route::delete('/cart/items/{product}', [WebController::class, 'cartItemsDestroy'])->name('cart.items.destroy');

Route::get('/checkout', [WebController::class, 'checkoutCreate'])->name('checkout.create');

Route::post('/checkout', [WebController::class, 'checkoutStore'])->name('checkout.store');

Route::get('/payments/paystack/callback', [WebController::class, 'paystackCallback'])->name('paystack.callback');

Route::post('/payments/paystack/webhook', [WebController::class, 'paystackWebhook'])->name('paystack.webhook');

Route::get('/order-complete/{orderNumber}', [WebController::class, 'checkoutComplete'])->name('checkout.complete');

Route::post('/logout', [WebController::class, 'logout'])->middleware('auth')->name('logout');
