<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;


//Login
Route::get('/login', [LoginController::class , 'index' ] )->name('login');

// Handle login submission
Route::post('/login', [LoginController::class , 'authenticate' ] );

// Handle logout
Route::post('/logout', [LoginController::class , 'logout' ] )->name('logout');


/*
* Customer Interface
*/

//Home Page
Route::get('/', function () {
    return view('customer.home');
})->name('home');

//Products Page
Route::get('/products/{category}/{sub_category}', [ProductController::class, 'index']);
Route::get('/products/{category}', [ProductController::class, 'index2']);
Route::get('/products/{category}/{sub_category}/{product_id}', [ProductController::class, 'productDetails'])->name('products.show');

//Search
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/autocomplete', [ProductController::class, 'autocomplete'])->name('products.autocomplete');


//Cart Page
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'cartCount'])->name('cart.count');

//Checkout
Route::middleware('auth')->group(function () {
    Route::get('/cart/checkout', [CartController::class, 'checkoutIndex'])
        ->name('checkout');

    Route::post('/cart/checkout/process', [CartController::class, 'checkoutProcess'])
        ->name('checkout.process');
});
Route::get('/cart/confirmation', function () { return view('customer.confirmation');})->name('confirmation');

//Profile
Route::prefix('profile')->name('profile')->middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/edit', 'editProfile')->name('.edit');
    Route::post('/edit/save', 'saveProfile')->name('.save');

    Route::prefix('address')->name('.address.')->group(function () {
        Route::post('/get', 'getAddress')->name('get');
        Route::post('/add', 'addAddress')->name('add');
        Route::post('/update', 'updateAddress')->name('update');
        Route::post('/delete', 'deleteAddress')->name('delete');
    });

    Route::get('/payment-methods', 'paymentsView')->name('.payments');
    Route::patch(
        '/payment-methods/{methodId}/default',
        'setDefaultPaymentMethod'
    )->name('.payments.methods.default');

    Route::patch(
        '/payment-preferences/default-cod',
        'setDefaultCashOnDelivery'
    )->name('.payments.default-cod');

    Route::get('/account-settings', 'settingsView')->name('.settings');
    Route::get('/security', 'securityView')->name('.security');
    Route::put('/security/password', 'updatePassword')->name('.security.password');
    Route::get('/notifications', 'notificationsView')->name('.notifications');
});

Route::get('/notifications', [ProfileController::class, 'notificationsInboxView'])
    ->middleware('auth')
    ->name('notifications');

//Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{productId}', [WishlistController::class, 'toggle'])
    ->whereNumber('productId')
    ->name('wishlist.toggle');
