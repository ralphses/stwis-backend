<?php

use App\Models\Product;
use App\Models\User;
use App\Http\Controllers\{BusinessPartnerRequestController,
    CartController,
    CheckoutController,
    CouponController,
    DashboardController,
    GeneralSettingsController,
    NewsletterSubscriberController,
    OrderController,
    ProductCategoryController,
    ProductController,
    ProductReviewController,
    ReviewController,
    SettingController,
    ShopController,
    SiteController,
    SupportController,
    TransactionController,
    UserController};
use App\Http\Middleware\CheckDeletedAccount;
use App\Http\Middleware\CheckInactiveAccount;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;


// PUBLIC ROUTES
Route::get('/', [SiteController::class, 'home'])
    ->name("home");

Route::prefix('shop')->group(function () {

    Route::get('', [ShopController::class, 'index'])->name('shop');
    Route::get('/products/{productReference}', [ShopController::class, 'product'])->name("product");

    Route::prefix('cart')->group(function () {
        Route::get('', [CartController::class, 'index'])->name('cart');
        Route::post('add', [CartController::class, 'add'])->name('cart.add');
        Route::delete('remove', [CartController::class, 'destroy'])->name('cart.remove');
        Route::post('clear', [CartController::class, 'clear'])->name('cart.clear');
        Route::put('update', [CartController::class, 'update'])->name('cart.update');
    });

    Route::prefix("checkout")->group(function () {
        Route::get("", [CheckoutController::class, 'index'])->name('checkout');
        Route::get("/payment", [CheckoutController::class, 'paymentStatus'])->name('payment.success');
        Route::get('/state/lgas', [CheckoutController::class, 'stateLgas'])->name('state.lgas');
    });

    Route::prefix("order")->group(function () {
        Route::post('', [OrderController::class, 'place'])->name('order.place');
    });

    Route::post('coupon', [CouponController::class, 'apply'])->name('coupon.apply');
});


Route::view('/item', 'item')->name("item");

Route::view('/categories', 'cart')->name("categories");
Route::post('/newsletter', [NewsletterSubscriberController::class, 'subscribe'])
    ->name("newsletter.subscribe");
Route::get("product/{categoryReference}/sub-categories", [ProductCategoryController::class, 'subCategories'])->name("product.sub-categories");


// DASHBOARD ROUTES
Route::prefix('dashboard')->middleware(['auth', 'verified'])->group(function () {

    // ACCOUNT UNLOCK ROUTES
    Route::prefix('settings')->group(function () {
        Route::put("account/unlock", [SettingController::class, "unlockAccount"])
            ->name("dashboard.settings.account.unlock");

        Route::get("account/unlock", [SettingController::class, "confirm"])
            ->name("dashboard.settings.account.confirm.unlock");
    });

    // ROUTES REQUIRING CHECK MIDDLEWARES
    Route::middleware([CheckDeletedAccount::class, CheckInactiveAccount::class])->group(function () {

        Route::get("", [DashboardController::class, "index"])
            ->name("dashboard");


        // PRODUCT ROUTES
        Route::prefix("products")->group(function () {

            Route::get("", [ProductController::class, "index"])
                ->name("dashboard.products")
                ->can("viewAll", Product::class);

            Route::get("add", [ProductController::class, "create"])
                ->name("dashboard.products.create")
                ->can("create", Product::class);

            Route::post("add", [ProductController::class, "store"])
                ->name("dashboard.products.store")
                ->can("create", Product::class);

            Route::get("{reference}", [ProductController::class, "show"])
                ->name("dashboard.products.show");

            Route::get("{reference}/edit", [ProductController::class, "edit"])
                ->name("dashboard.products.edit");

            Route::put("{reference}/edit", [ProductController::class, "update"])
                ->name("dashboard.products.update");

            Route::patch("{reference}/status", [ProductController::class, "status"])
                ->name("dashboard.products.status");

            Route::post("{reference}/images", [ProductController::class, "uploadImages"])
                ->name("dashboard.products.images.store");

            Route::delete("{reference}/reviews", [ProductReviewController::class, "destroy"])
                ->name("dashboard.products.reviews.destroy")
                ->can('isSuperAdmin', User::class);

        });


        // PRODUCT CATEGORY ROUTES
        Route::prefix('categories')->group(function () {

            Route::get("", [ProductCategoryController::class, "index"])
                ->name('dashboard.products.category')
                ->can('isSuperAdmin', User::class);

            Route::get("add", function () {
                return view('dashboard.products.category.main.create');
            })
                ->name('dashboard.products.category.create')
                ->can('isSuperAdmin', User::class);

            Route::post("add", [ProductCategoryController::class, "store"])
                ->name('dashboard.products.category.create')
                ->can('isSuperAdmin', User::class);

            Route::get("{reference}", [ProductCategoryController::class, "show"])
                ->name('dashboard.products.category.show')
                ->can('isSuperAdmin', User::class);

            Route::get("{reference}/edit", [ProductCategoryController::class, "edit"])
                ->name('dashboard.products.category.update')
                ->can('isSuperAdmin', User::class);

            Route::put("{reference}/edit", [ProductCategoryController::class, "update"])
                ->name('dashboard.products.category.update')
                ->can('isSuperAdmin', User::class);

        });


        // ORDER ROUTES
        Route::prefix("orders")->group(function () {

            Route::get("", [OrderController::class, "index"])
                ->name("dashboard.orders");

            Route::get("{reference}", [OrderController::class, "show"])
                ->name("dashboard.orders.show");

            Route::post("{reference}/process", [OrderController::class, "process"])
                ->name("dashboard.orders.process")
                ->can('mainAdmin', User::class);
        });

        // TRANSACTION ROUTES
        Route::get("transactions", [TransactionController::class, "index"])
            ->name("dashboard.transactions");


        // COUPON ROUTES
        Route::prefix("coupons")->group(function () {

            Route::get("", [CouponController::class, "index"])
                ->name("dashboard.coupons")
                ->can('isSuperAdmin', User::class);

            Route::put("{reference}", [CouponController::class, "status"])
                ->name("dashboard.coupons.status")
                ->can('isSuperAdmin', User::class);

            Route::view("create", "dashboard.coupons.create")
                ->name("dashboard.coupons.create")
                ->can('isSuperAdmin', User::class);

            Route::post("store", [CouponController::class, "store"])
                ->name("dashboard.coupons.store")
                ->can('isSuperAdmin', User::class);

        });

        Route::prefix("partners")->group(function () {

            Route::get("", [BusinessPartnerRequestController::class, 'index'])
                ->name("dashboard.partners")
                ->can('isSuperAdmin', User::class);

            Route::put("approve/{reference}", [BusinessPartnerRequestController::class, 'approve'])
                ->name("dashboard.partners.approve")
                ->can('isSuperAdmin', User::class);

            Route::put("reject/{reference}", [BusinessPartnerRequestController::class, 'reject'])
                ->name("dashboard.partners.reject")
                ->can('isSuperAdmin', User::class);

            Route::get("add", [BusinessPartnerRequestController::class, 'create'])
                ->name("dashboard.partners.create")
                ->can('isCustomer', User::class);

            Route::post("add", [BusinessPartnerRequestController::class, 'store'])
                ->name("dashboard.partners.store")
                ->can('isCustomer', User::class);
        });

        // USER ROUTES
        Route::prefix("users")->group(function () {

            Route::get("{role?}", [UserController::class, "index"])
                ->name("dashboard.users")
                ->can('mainAdmin', User::class);

            Route::get("{role?}/{reference}", [UserController::class, "show"])
                ->name("dashboard.users.show")
                ->can('isSuperAdmin', User::class);

            Route::put("status/{reference}", [UserController::class, "status"])
                ->name("dashboard.users.status")
                ->can('isSuperAdmin', User::class);

            Route::delete("{reference}", [UserController::class, "destroy"])
                ->name("dashboard.users.destroy")
                ->can('isSuperAdmin', User::class);

        });


        // REVIEW ROUTES
        Route::prefix("reviews")->group(function () {

            Route::get("", [ReviewController::class, "index"])
                ->name("dashboard.reviews")
                ->can('isSuperAdmin', User::class);

            Route::delete("{reference}", [ReviewController::class, "destroy"])
                ->name("dashboard.reviews.destroy")
                ->can('isSuperAdmin', User::class);
        });


        // SETTINGS ROUTES
        Route::prefix("settings")->group(function () {

            Route::prefix("account")->group(function () {

                Route::get("", [SettingController::class, "account"])
                    ->name("dashboard.settings.account");

                Route::get("locked", fn() => view('dashboard.settings.locked-account'))
                    ->name("dashboard.settings.account.locked");

                Route::put("", [SettingController::class, "updateAccount"])
                    ->name("dashboard.settings.account");

                Route::get("/confirm", [SettingController::class, "confirm"])
                    ->name("dashboard.settings.account.confirm");

                Route::get("/confirm-otp", fn() => view("dashboard.settings.show-otp"))
                    ->name("dashboard.settings.account.show-otp");

                Route::post("/confirm-otp", [SettingController::class, "confirmWithOtp"])
                    ->name("dashboard.settings.account.confirm.otp");

                Route::post("/resend-otp", [SettingController::class, "confirmWithOtp"])
                    ->name("dashboard.settings.account.resend.otp");

                Route::put("password", [SettingController::class, "updatePassword"])
                    ->name("dashboard.settings.account.password");

                Route::put("lock", [SettingController::class, "lockAccount"])
                    ->name("dashboard.settings.account.lock");

                Route::put("delete", [SettingController::class, "deleteAccount"])
                    ->name("dashboard.settings.account.delete");


                // CUSTOMER SETTINGS ROUTES
                Route::prefix("customers")->group(function () {

                    Route::post("shipping", [SettingController::class, "shippingDetailsUpdate"])
                        ->name("dashboard.settings.customers.shipping.update");
                });


                // SUPER ADMIN SETTINGS
                Route::prefix('system')->group(function () {

                    Route::put('hero/{type}', [GeneralSettingsController::class, "updateHero"])
                        ->name("dashboard.settings.system.hero.update");
                });
            });
        });


        // SUPPORT ROUTES
        Route::prefix("support")->group(function () {

            Route::get("", [SupportController::class, "index"])
                ->name("dashboard.support");

            Route::get("create", [SupportController::class, "create"])
                ->name("dashboard.support.create");

            Route::get("view/{reference}", [SupportController::class, "show"])
                ->name("dashboard.support.show");

            Route::post("", [SupportController::class, "store"])
                ->name("dashboard.settings.support.store");

            Route::post("/close/{reference}", [SupportController::class, "close"])
                ->name("dashboard.settings.support.close");


            Route::prefix("messages")->group(function () {

                Route::post("{reference}", [SupportController::class, "addMessage"])
                    ->name("dashboard.support.message.store");
            });
        });
    });
});

//URL::forceScheme("https");

require __DIR__ . '/auth.php';
