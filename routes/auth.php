<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\AuthenticationOTPController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\VerifyOtpController;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Services\GeneralSettingsService;

Route::middleware('guest')->group(function () {

    Route::get('/auth/redirect', function (GeneralSettingsService $settingsService) {
        if (!$settingsService->isSocialProviderEnabled('google')) {
            return redirect()->to(rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/login?error=social_provider_disabled');
        }
        return Socialite::driver('google')->redirect();
    })->name("socialite.redirect");

    Route::get('/auth/{provider}/redirect', function (string $provider, GeneralSettingsService $settingsService) {
        if (!in_array($provider, ['google', 'facebook'], true) || !$settingsService->isSocialProviderEnabled($provider)) {
            return redirect()->to(rtrim(env('FRONTEND_URL', 'http://localhost:3000'), '/') . '/login?error=social_provider_disabled');
        }
        return Socialite::driver($provider)->redirect();
    })->name('socialite.provider.redirect');

    Route::get('/login/oauth2/code/google', [AuthenticatedSessionController::class, 'google'])
        ->name('socialite.login.google');

    Route::get('/login/oauth2/code/facebook', [AuthenticatedSessionController::class, 'facebook'])
        ->name('socialite.login.facebook');

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'handle'])
        ->name('password.email');

    Route::get('otp-verify', function () {
        return view('auth.otp-verify');
    })
        ->name('auth.otp.verification');

    Route::post('otp-verify', [AuthenticationOTPController::class, 'verify'])
        ->name('auth.otp.verification');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post("verify-otp", VerifyOtpController::class)
        ->name('verification.verify-otp');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
