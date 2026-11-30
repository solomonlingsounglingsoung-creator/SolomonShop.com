
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\FrontController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\OrderController;


// ========================================
// FRONTEND SHOP ROUTES
// ========================================

// Shop Home
Route::get('/', [FrontController::class, 'shop'])
    ->name('shop');

// Shop Item Details
Route::get('/shop-item/{id}', [FrontController::class, 'shopItem'])
    ->name('shop-item');

// Shopping Cart
Route::get('/item-carts', [FrontController::class, 'carts'])
    ->name('item-carts.carts');

// Item Categories
Route::get('/item-categories/{category_id}', [FrontController::class, 'itemcategory'])
    ->name('item.categories');

// Order Now
Route::post('/order-now', [FrontController::class, 'orderNow'])
    ->name('orderNow');


// ========================================
// CHECKOUT ROUTES
// ========================================

Route::get('/checkout', [CheckoutController::class, 'checkout'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'orderNow'])
    ->name('checkout.store');


// ========================================
// BACKEND ADMIN ROUTES
// ========================================

Route::middleware(['auth', 'role:Super Admin|Admin'])
    ->prefix('backend')
    ->name('backend.')
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Items CRUD
        Route::resource('items', ItemController::class);

        // Categories CRUD
        Route::resource('categories', CategoryController::class);

        // Payments CRUD
        Route::resource('payments', PaymentController::class);


      
// ========================================
// ORDER MANAGEMENT
// ========================================

// Pending Orders
Route::get('/orders', [OrderController::class, 'orders'])
    ->name('orders');

// Accepted Orders
Route::get('/orderAccept', [OrderController::class, 'orderAccept'])
    ->name('orderAccept');

// Completed Orders
Route::get('/ordercomplete', [OrderController::class, 'ordercomplete'])
    ->name('ordercomplete');

// Order Details
Route::get('/orders/{voucher}', [OrderController::class, 'orderDetail'])
    ->name('orders.detail');

// Update Order Status
Route::put('/orders/{voucher}', [OrderController::class, 'status'])
    ->name('orders.status');

    });


// ========================================
// AUTHENTICATION ROUTES
// ========================================

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');


// ========================================
// USER PROFILE ROUTES
// ========================================

Route::middleware(['auth'])->group(function () {

    // Profile Dashboard
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // Edit Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Update Profile
    Route::put('/profile/update', [ProfileController::class, 'update'])
        ->name('profile.update');

    // My Orders
    Route::get('/my-orders', [ProfileController::class, 'orders'])
        ->name('profile.orders');

    // Change Password Page
    Route::get('/change-password', [ProfileController::class, 'password'])
        ->name('profile.password');

    // Update Password
    Route::put('/change-password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

});
