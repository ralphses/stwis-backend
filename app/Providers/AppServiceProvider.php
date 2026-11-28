<?php

namespace App\Providers;

use App\Auth\CustomPasswordTokenRepository;
use App\Events\AccountUpdateEvent;
use App\Events\PasswordResetEvent;
use App\Events\ProductCategoryDeletedEvent;
use App\Events\UserRegisteredEvent;
use App\Http\Middleware\CheckDeletedAccount;
use App\Http\Middleware\CheckInactiveAccount;
use App\Listeners\AccountUpdateEventListener;
use App\Listeners\PasswordResetEventListener;
use App\Listeners\ProductCategoryDeletedEventListener;
use App\Listeners\UserRegisteredEventListener;
use Illuminate\Auth\Passwords\TokenRepositoryInterface;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Google\Provider;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // MySQL installations with a 1000-byte index limit cannot index
        // Laravel's default 255-character utf8mb4 strings. Keep indexed
        // string columns within the 191-character / 764-byte limit.
        Schema::defaultStringLength(191);

        Event::listen(UserRegisteredEvent::class, UserRegisteredEventListener::class);
        Event::listen(AccountUpdateEvent::class, AccountUpdateEventListener::class);
        Event::listen(PasswordResetEvent::class, PasswordResetEventListener::class);
        Event::listen(ProductCategoryDeletedEvent::class, ProductCategoryDeletedEventListener::class);

        Event::listen(function (SocialiteWasCalled $event) {
            $event->extendSocialite('google', Provider::class);
        });

    }
}
