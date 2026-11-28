<?php

namespace App\Listeners;

use App\Events\PasswordResetEvent;
use App\Mail\PasswordResetConfirm;
use App\Models\User;
use App\Notifications\AccountUpdateConfirmation;
use App\Services\AuthService;
use App\Utils\Utils;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PasswordResetEventListener
{

    protected AuthService $authService;
    /**
     * Create the event listener.
     */
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Handle the event.
     */
    public function handle(PasswordResetEvent $event): void
    {
        $user = $event->getUser();
        $cacheKey = 'password_reset_' . $user->id;

        // Prevent duplicate notifications by caching the request for 20 seconds
        if (!Cache::add($cacheKey, true, now()->addSeconds(20))) {
            return;
        }

        $userPreferredChannel = $user->preferred_notification_channel;
        $token = $this->authService->create($user, $event->getIdentifier());

        Log::info("Token created: " . $token);

        // Handle notification based on the specified channel
        if ($userPreferredChannel === Utils::NOTIFICATION_CHANNEL_EMAIL) {
            $this->sendEmailNotification($user, Crypt::encrypt($token));
            Log::info("Email sent : " . $token);

        } else {
            $this->sendSmsNotification($user, $token);
            Log::info("SMS sent : " . $token);
        }
    }

    private function sendEmailNotification($user, string $token): void
    {
        $confirmationUrl = route("password.reset", ["token" => $token, 'email' => $user->email]);

        Mail::to($user->email)->send(new PasswordResetConfirm($user, $confirmationUrl));
        Log::info("Email notification sent successfully to : $user->email.");
    }

    private function sendSmsNotification($user, string $otp): void
    {
        $message = $this->generateSMSMessage($user, $otp);

        $user->notify(new AccountUpdateConfirmation($message, $user->phone));

        Log::info("SMS notification sent with OTP $otp to $user->phone.");
    }

    private function generateSMSMessage(User $user, mixed $otp): string
    {
        $sep = '_';
        Cache::put("otp$sep$otp", $user->phone, now()->addMinutes(11));

        Log::info("Otp: " . $otp);

        return
            "Your OTP is: $otp.
            Please enter this code to complete your action.
            This OTP will expire in 10 minutes.";
    }
}
