<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CartApiController;
use App\Http\Controllers\Api\CheckoutApiController;
use App\Http\Controllers\Api\OrderApiController;
use App\Http\Controllers\Api\PaymentApiController;
use App\Http\Controllers\Api\ShopApiController;
use App\Http\Controllers\Api\SiteApiController;
use App\Http\Controllers\Api\AdminProductApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\TransactionApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CouponApiController;
use App\Http\Controllers\Api\ReviewApiController;
use App\Http\Controllers\Api\PartnerApiController;
use App\Http\Controllers\Api\DeliveryApiController;
use App\Http\Controllers\Api\StorefrontSettingsApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes for STWIS Web Application
|--------------------------------------------------------------------------
|
| These routes are loaded by the RouteServiceProvider / bootstrap/app.php
| and are assigned the "api" middleware group.
|
*/

// Public Storefront & General Routes
Route::get('/home', [SiteApiController::class, 'home'])->name('api.home');
Route::post('/newsletter', [SiteApiController::class, 'newsletter'])->name('api.newsletter');
Route::get('/checkout/whatsapp-config', [StorefrontSettingsApiController::class, 'whatsappConfig'])->name('api.checkout.whatsapp-config');
Route::get('/support/contact', [StorefrontSettingsApiController::class, 'supportContact'])->name('api.support.contact');

// Public Catalog Routes
Route::prefix('shop')->group(function () {
    Route::get('/', [ShopApiController::class, 'index'])->name('api.shop.index');
    Route::get('/categories', [ShopApiController::class, 'categories'])->name('api.shop.categories');
    Route::get('/categories/{reference}/sub-categories', [ShopApiController::class, 'subCategories'])->name('api.shop.subcategories');
    Route::get('/products/{reference}', [ShopApiController::class, 'product'])->name('api.shop.product');
});

// Cart Routes
Route::prefix('cart')->group(function () {
    Route::get('/', [CartApiController::class, 'index'])->name('api.cart.index');
    Route::post('/add', [CartApiController::class, 'add'])->name('api.cart.add');
    Route::put('/update', [CartApiController::class, 'update'])->name('api.cart.update');
    Route::delete('/remove', [CartApiController::class, 'remove'])->name('api.cart.remove');
    Route::post('/clear', [CartApiController::class, 'clear'])->name('api.cart.clear');
    Route::post('/coupon', [CartApiController::class, 'coupon'])->name('api.cart.coupon');
});

// Checkout Routes
Route::prefix('checkout')->group(function () {
    Route::get('/states', [CheckoutApiController::class, 'states'])->name('api.checkout.states');
    Route::get('/state-lgas', [CheckoutApiController::class, 'stateLgas'])->name('api.checkout.statelgas');
    Route::get('/summary', [CheckoutApiController::class, 'summary'])->name('api.checkout.summary');
});

// Orders
Route::prefix('orders')->group(function () {
    Route::get('/', [OrderApiController::class, 'index'])->middleware('auth')->name('api.orders.index');
    Route::post('/', [OrderApiController::class, 'place'])->middleware('throttle:10,1')->name('api.orders.place');
    Route::get('/{reference}', [OrderApiController::class, 'show'])->middleware('auth')->name('api.orders.show');
});

// Payments
Route::prefix('payment')->group(function () {
    Route::post('/initiate/{reference}', [PaymentApiController::class, 'initiate'])->middleware(['auth', 'throttle:10,1'])->name('api.payment.initiate');
    Route::get('/status/{reference}', [PaymentApiController::class, 'status'])->middleware(['auth', 'throttle:30,1'])->name('api.payment.status');
    Route::post('/retry/{reference}', [PaymentApiController::class, 'retry'])->middleware(['auth', 'throttle:10,1'])->name('api.payment.retry');
    Route::post('/webhook', [PaymentApiController::class, 'webhook'])->name('api.payment.webhook');
    Route::post('/webhooks/opay', [PaymentApiController::class, 'opayWebhook'])->name('api.payment.webhook.opay');
    Route::post('/webhooks/9psb', [PaymentApiController::class, 'ninePsbWebhook'])->name('api.payment.webhook.9psb');
});

// Delivery operations
Route::get('/delivery/{token}', [DeliveryApiController::class, 'resolve'])->name('api.delivery.resolve');
Route::post('/delivery/{token}/start', [DeliveryApiController::class, 'start'])->middleware('throttle:20,1')->name('api.delivery.start');
Route::post('/delivery/{token}/fail', [DeliveryApiController::class, 'fail'])->middleware('throttle:10,1')->name('api.delivery.fail');
Route::post('/delivery/{token}/complete', [DeliveryApiController::class, 'complete'])->middleware('throttle:10,1')->name('api.delivery.complete');
Route::post('/delivery/{token}/payment-attempt', [DeliveryApiController::class, 'createPaymentAttempt'])->middleware('throttle:10,1')->name('api.delivery.payment-attempt');
Route::get('/delivery/{token}/payment-status', [DeliveryApiController::class, 'paymentStatus'])->middleware('throttle:30,1')->name('api.delivery.payment-status');

// Authentication Routes
Route::prefix('auth')->group(function () {
    Route::get('/csrf', [AuthApiController::class, 'csrfToken'])->name('api.auth.csrf');
    Route::post('/register', [AuthApiController::class, 'register'])->middleware('throttle:5,1')->name('api.auth.register');
    Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1')->name('api.auth.login');
    Route::post('/logout', [AuthApiController::class, 'logout'])->middleware('auth')->name('api.auth.logout');
    Route::get('/user', [AuthApiController::class, 'user'])->middleware('auth')->name('api.auth.user');
    Route::post('/forgot-password', [AuthApiController::class, 'forgotPassword'])->middleware('throttle:3,10')->name('api.auth.forgotPassword');
    Route::post('/reset-password', [AuthApiController::class, 'resetPassword'])->middleware('throttle:5,10')->name('api.auth.resetPassword');
    Route::get('/social-providers', [AuthApiController::class, 'socialProviders'])->name('api.auth.social-providers');
});

// User Orders Route (accessible with token, session or header verification)
Route::get('/user/orders', [OrderApiController::class, 'index'])->middleware('auth')->name('api.user.orders');
Route::post('/orders/{reference}/delivery-otp', [DeliveryApiController::class, 'generateCustomerOtp'])->middleware(['auth', 'throttle:5,10'])->name('api.orders.delivery-otp');

// Authenticated User Routes
Route::prefix('user')->middleware('auth')->group(function () {
    Route::put('/profile', [UserApiController::class, 'updateProfile'])->name('api.user.profile.update');
    Route::put('/password', [UserApiController::class, 'updatePassword'])->name('api.user.password.update');
    Route::get('/support', [UserApiController::class, 'supportTickets'])->name('api.user.support');
    Route::post('/support', [UserApiController::class, 'createTicket'])->name('api.user.support.create');
});

// Admin Users & Products Routes
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
    Route::put('/storefront-settings', [StorefrontSettingsApiController::class, 'update'])->name('api.admin.storefront-settings.update');
    Route::get('/social-providers', [StorefrontSettingsApiController::class, 'socialProviders'])->name('api.admin.social-providers');
    Route::put('/social-providers', [StorefrontSettingsApiController::class, 'updateSocialProviders'])->name('api.admin.social-providers.update');
    Route::get('/support-settings', [StorefrontSettingsApiController::class, 'supportSettings'])
        ->can('isSuperAdmin', \App\Models\User::class)
        ->name('api.admin.support-settings');
    Route::put('/support-settings', [StorefrontSettingsApiController::class, 'updateSupportSettings'])
        ->can('isSuperAdmin', \App\Models\User::class)
        ->name('api.admin.support-settings.update');
    Route::get('/orders', [OrderApiController::class, 'index'])->name('api.admin.orders.index');
    Route::put('/orders/{reference}/status', [OrderApiController::class, 'updateStatus'])->name('api.admin.orders.updateStatus');
    Route::put('/orders/{reference}', [OrderApiController::class, 'updateStatus'])->name('api.admin.orders.update');
    Route::post('/orders/{reference}/delivery/assign', [DeliveryApiController::class, 'assign'])->name('api.admin.delivery.assign');
    Route::post('/orders/{reference}/delivery/revoke', [DeliveryApiController::class, 'revoke'])->name('api.admin.delivery.revoke');
    Route::get('/orders/{reference}/delivery/timeline', [DeliveryApiController::class, 'timeline'])->name('api.admin.delivery.timeline');
    Route::post('/orders/{reference}/delivery/reissue-link', [DeliveryApiController::class, 'reissueLink'])->name('api.admin.delivery.reissue-link');
    Route::get('/users', [UserApiController::class, 'index'])->name('api.admin.users');
    Route::put('/users/{reference}', [UserApiController::class, 'updateUser'])->name('api.admin.users.update');
    Route::put('/users/{reference}/status', [UserApiController::class, 'toggleStatus'])->name('api.admin.users.status');

    // Admin Transactions
    Route::get('/transactions', [TransactionApiController::class, 'index'])->name('api.admin.transactions');

    // Admin Categories & Subcategories
    Route::get('/categories', [CategoryApiController::class, 'index'])->name('api.admin.categories.index');
    Route::post('/categories', [CategoryApiController::class, 'storeCategory'])->name('api.admin.categories.store');
    Route::delete('/categories/{reference}', [CategoryApiController::class, 'deleteCategory'])->name('api.admin.categories.destroy');
    Route::post('/subcategories', [CategoryApiController::class, 'storeSubcategory'])->name('api.admin.subcategories.store');
    Route::delete('/subcategories/{reference}', [CategoryApiController::class, 'deleteSubcategory'])->name('api.admin.subcategories.destroy');

    // Admin Coupons
    Route::get('/coupons', [CouponApiController::class, 'index'])->name('api.admin.coupons.index');
    Route::post('/coupons', [CouponApiController::class, 'store'])->name('api.admin.coupons.store');
    Route::put('/coupons/{reference}/status', [CouponApiController::class, 'toggleStatus'])->name('api.admin.coupons.status');
    Route::delete('/coupons/{reference}', [CouponApiController::class, 'destroy'])->name('api.admin.coupons.destroy');

    // Admin Products Catalog
    Route::get('/products', [AdminProductApiController::class, 'index'])->name('api.admin.products');
    Route::post('/products', [AdminProductApiController::class, 'store'])->name('api.admin.products.store');
    Route::put('/products/{reference}', [AdminProductApiController::class, 'update'])->name('api.admin.products.update');
    Route::delete('/products/{reference}', [AdminProductApiController::class, 'destroy'])->name('api.admin.products.destroy');

    // Admin Reviews Moderation
    Route::get('/reviews', [ReviewApiController::class, 'index'])->name('api.admin.reviews.index');
    Route::delete('/reviews/{reference}', [ReviewApiController::class, 'destroy'])->name('api.admin.reviews.destroy');

    // Admin Business Partners
    Route::get('/partners', [PartnerApiController::class, 'index'])->name('api.admin.partners.index');
    Route::put('/partners/{reference}', [PartnerApiController::class, 'updateStatus'])->name('api.admin.partners.update');
});

// Partner-owned product catalog routes
Route::prefix('partner')->middleware(['auth', \App\Http\Middleware\EnsurePartner::class])->group(function () {
    Route::get('/products', [AdminProductApiController::class, 'index'])->name('api.partner.products');
    Route::post('/products', [AdminProductApiController::class, 'store'])->name('api.partner.products.store');
    Route::put('/products/{reference}', [AdminProductApiController::class, 'update'])->name('api.partner.products.update');
});

// Public Customer Reviews & Storefront Submissions
Route::get('/reviews', [ReviewApiController::class, 'index'])->name('api.reviews.index');
Route::post('/reviews', [ReviewApiController::class, 'store'])->middleware('throttle:5,10')->name('api.reviews.store');
Route::delete('/reviews/{reference}', [ReviewApiController::class, 'destroy'])->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->name('api.reviews.destroy');

// Public Partner Application Submissions
Route::post('/partners/add', [PartnerApiController::class, 'store'])
    ->middleware(['auth', \App\Http\Middleware\EnsureCustomer::class, 'throttle:3,10'])
    ->name('api.partners.store');



