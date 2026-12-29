<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\PageController;

//Login
Route::get('/login', [LoginController::class , 'index' ] )->name('login');

// Handle login submission
Route::post('/login', [LoginController::class , 'authenticate' ] );

// Handle logout
Route::post('/logout', [LoginController::class , 'logout' ] )->name('logout');

/* ============================================================
                    ADIM INTERFACE
============================================================ */

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('');
});


/* ============================================================
                    CUSTOMER INTERFACE
============================================================ */

//Home Page
Route::get('/', function () {
    return view('customer.home');
})->name('home');

//Customer register
Route::get('/register', [LoginController::class , 'registerView' ])->name('register');
Route::post('/register', [LoginController::class , 'registerUser' ]);

//Products Page
Route::get('/products/{category:category}/{sub_category:sub_category}', [ProductController::class, 'index']);
Route::get('/products/{category:category}', [ProductController::class, 'index2']);
Route::get('/products/{category}/{sub_category}/{product}', [ProductController::class, 'productDetails'])->name('products.show');

//Search
Route::get('/search', [ProductController::class, 'search'])->name('products.search');
Route::get('/autocomplete', [ProductController::class, 'autocomplete'])->name('products.autocomplete');

//Cart Page
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'cartCount'])->name('cart.count');

//Wishlist
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::post('/wishlist/{productId}', [WishlistController::class, 'toggle'])->whereNumber('productId')->name('wishlist.toggle');


Route::middleware(['auth', 'role:customer'])->group(function () {
    //Checkout
    Route::get('/cart/checkout', [CartController::class, 'checkoutIndex'])->name('checkout');
    Route::post('/cart/checkout/process', [CartController::class, 'checkoutProcess'])->name('checkout.process');
    
    // Order
    Route::prefix('orders')->name('orders')->controller(OrderController::class)
        ->group(function () {
            Route::get('/', 'index')->name('.index');
            Route::get('/{order}', 'show')->name('.show');
            Route::get('/{order}/confirmation', 'confirmation')->name('.confirm');
            Route::patch('/{orderId}/cancel', 'cancelOrder')->name('.cancel');
            Route::post('/{orderId}/reorder', 'reOrder')->name('.reorder');
        }
    );    

    //Profile
    Route::prefix('profile')->name('profile')->controller(ProfileController::class)->group(function () {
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

        // Demo Payment Page
        Route::prefix('/payment-methods/demo')->name('.payments.demo')->group(function () {
            Route::get('', 'paymentsDemoView')->name('');
            Route::post('/add', 'paymentsDemoAdd')->name('.add');
            Route::post('/{id}/edit', 'paymentsDemoEdit')->name('.edit');
            Route::post ('/default', 'paymentsDemoDefault')->name('.default');
            Route::post ('/cod/toggle', 'paymentsDemoCodToggle')->name('.cod.toggle');
            Route::delete ('/{id}/remove', 'paymentsDemoRemove')->name('.remove');
        });

        Route::get('/account-settings', 'settingsView')->name('.settings');
        Route::get('/security', 'securityView')->name('.security');
        Route::put('/security/password', 'updatePassword')->name('.security.password');
        Route::get('/notifications', 'notificationsView')->name('.notifications');
    });

    // Notifications
    Route::get('/notifications', [ProfileController::class, 'notificationsInboxView'])
        ->middleware('auth')
        ->name('notifications')
    ;    
});


/* ============================================================
                    SELLER INTERFACE
============================================================ */
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller')->group(function () {
    Route::get('/', function () {
        return view('seller.index');
    })->name('');
});

/* ============================================================
                    SHARED PAGES
============================================================ */
// About Us
Route::get('/about-us', [PageController::class, 'aboutView'])->name('aboutus');

// Contact Us
Route::get('/contact-us', [PageController::class, 'contactView'])->name('contactus');

