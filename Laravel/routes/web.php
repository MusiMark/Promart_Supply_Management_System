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
Route::get('/cart/checkout', [CartController::class, 'checkoutIndex'])->name('checkout');
Route::post('/cart/checkout/process', [CartController::class, 'checkoutProcess'])->name('checkout.process');
Route::get('/cart/confirmation', function () { return view('customer.confirmation');})->name('confirmation');

//Paymeny Gateway
Route::get('/payment', [CartController::class, 'paymentGatewayView'])->name('payment');
Route::post('/payment/process', [CartController::class, 'paymentGatewayProcess'])->name('paymentProcess');

//Profile
Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
Route::get('/profile/edit', [ProfileController::class, 'editProfile'])->name('profile.edit');
Route::post('/profile/edit/save', [ProfileController::class, 'saveProfile'])->name('profile.save');
Route::post('/profile/address/get', [ProfileController::class, 'getAddress'])->name('profile.address.get');
Route::post('/profile/address/add', [ProfileController::class, 'addAddress'])->name('profile.address.add');
Route::post('/profile/address/update', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
Route::post('/profile/address/delete', [ProfileController::class, 'deleteAddress'])->name('profile.address.delete');

//Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{productId}', [WishlistController::class, 'toggle'])
    ->whereNumber('productId')
    ->name('wishlist.toggle');
