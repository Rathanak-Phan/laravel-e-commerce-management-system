<?php

use App\Http\Controllers\Account;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Shop;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (UI only)
|--------------------------------------------------------------------------
| Each controller has "show…" methods (UI: render a view) and action
| methods (logic: placeholders for now). Real validation, models, auth and
| role middleware will be added in the backend phase.
*/

// ---------------------------------------------------------------- Public shop
Route::get('/', [Shop\ShopController::class, 'showProducts'])->name('shop.index');
Route::redirect('/shop', '/');
Route::get('/shop/{id}', [Shop\ShopController::class, 'showProduct'])->name('shop.show');
Route::post('/shop/{id}/reviews', [Shop\ReviewController::class, 'submitReview'])->name('reviews.store');

// ------------------------------------------------------------- Authentication
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');

    Route::get('/register', 'showRegisterForm')->name('register');
    Route::post('/register', 'register');

    Route::get('/forgot-password', 'showForgotPasswordForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->name('password.email');
});


Route::middleware('auth')->group(function() {
    // ------------------------------------------------------------ Cart & wishlist
    Route::controller(Shop\CartController::class)->prefix('cart')->name('cart.')->group(function () {
        Route::get('/', 'showCart')->name('index');
        Route::delete('/', 'clearCart')->name('clear');
        Route::post('coupon', 'applyCoupon')->name('coupon');
        Route::post('{id}', 'addItem')->name('store');
        Route::patch('{id}', 'updateItemQuantity')->name('update');
        Route::delete('{id}', 'removeItem')->name('destroy');
    });

    Route::controller(Shop\WishlistController::class)->prefix('wishlist')->name('wishlist.')->group(function () {
        Route::get('/', 'showWishlist')->name('index');
        Route::post('{id}', 'addItem')->name('store');
        Route::delete('{id}', 'removeItem')->name('destroy');
    });

    // ------------------------------------------------------- Checkout & my orders
    Route::controller(Shop\CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', 'showCheckout')->name('index');
        Route::post('/', 'placeOrder')->name('place');
        Route::get('success', 'showOrderSuccess')->name('success');
    });

    Route::controller(Shop\OrderController::class)->prefix('orders')->name('orders.')->group(function () {
        Route::get('/', 'showMyOrders')->name('index');
        Route::get('{id}', 'trackOrder')->name('show');
    });

    // -------------------------------------------------------------- Notifications
    Route::controller(Account\NotificationController::class)->prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', 'showNotifications')->name('index');
        Route::post('read', 'markAllAsRead')->name('read');
    });

    // ----------------------------------------------------------- Customer account
    Route::prefix('account')->group(function () {
        Route::controller(Account\AccountController::class)->group(function () {
            Route::get('/', 'showAccount')->name('account.index');
            Route::get('addresses', 'showAddresses')->name('account.addresses');
            Route::post('addresses', 'addAddress')->name('account.addresses.store');
            Route::delete('addresses/{id}', 'removeAddress')->name('account.addresses.destroy');
        });

        Route::controller(Account\ProfileController::class)->group(function () {
            Route::get('profile', 'showProfileForm')->name('profile.edit');
            Route::put('profile', 'updateProfile')->name('profile.update');
            Route::put('profile/password', 'changePassword')->name('profile.password');
        });
    });
});

// ---------------------------------------------------------------------- Admin
Route::middleware(['auth', 'admin'])->group(function() {
    // Not linked publicly; open it by typing /admin
    Route::redirect('/admin', '/admin/dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard', [Admin\DashboardController::class, 'showDashboard'])->name('dashboard');

        Route::controller(Admin\CategoryController::class)->prefix('categories')->name('categories.')->group(function () {
            Route::get('/', 'showCategories')->name('index');
            Route::get('create', 'showCreateCategoryForm')->name('create');
            Route::post('/', 'createCategory')->name('store');
            Route::get('{category}/edit', 'showEditCategoryForm')->name('edit');
            Route::put('{category}', 'updateCategory')->name('update');
            Route::delete('{category}', 'deleteCategory')->name('destroy');
        });

        Route::controller(Admin\ProductController::class)->prefix('products')->name('products.')->group(function () {
            Route::get('/', 'showProducts')->name('index');
            Route::get('create', 'showCreateProductForm')->name('create');
            Route::post('/', 'createProduct')->name('store');
            Route::get('{product}/edit', 'showEditProductForm')->name('edit');
            Route::put('{product}', 'updateProduct')->name('update');
            Route::delete('{product}', 'deleteProduct')->name('destroy');
        });

        Route::controller(Admin\CouponController::class)->prefix('coupons')->name('coupons.')->group(function () {
            Route::get('/', 'showCoupons')->name('index');
            Route::get('create', 'showCreateCouponForm')->name('create');
            Route::post('/', 'createCoupon')->name('store');
            Route::get('{coupon}/edit', 'showEditCouponForm')->name('edit');
            Route::put('{coupon}', 'updateCoupon')->name('update');
            Route::delete('{coupon}', 'deleteCoupon')->name('destroy');
        });

        Route::controller(Admin\OrderController::class)->prefix('orders')->name('orders.')->group(function () {
            Route::get('/', 'showOrders')->name('index');
            Route::get('{order}', 'showOrder')->name('show');
            Route::patch('{order}', 'updateOrderStatus')->name('update');
        });

        Route::controller(Admin\ReviewController::class)->prefix('reviews')->name('reviews.')->group(function () {
            Route::get('/', 'showReviews')->name('index');
            Route::patch('{review}/approve', 'approveReview')->name('approve');
            Route::delete('{review}', 'deleteReview')->name('destroy');
        });

        Route::controller(Admin\InventoryController::class)->prefix('inventory')->name('inventory.')->group(function () {
            Route::get('/', 'showInventory')->name('index');
            Route::patch('{product}', 'adjustStock')->name('update');
        });

        Route::get('reports', [Admin\ReportController::class, 'showSalesReport'])->name('reports.index');

        Route::controller(Admin\NotificationController::class)->prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', 'showNotifications')->name('index');
            Route::post('read', 'markAllAsRead')->name('read');
        });
    });
});
