<?php

namespace App\Listeners;

use App\Events\UserRegisteredEvent;
use App\Models\User;
use App\Notifications\PhoneVerificationNotification;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class UserRegisteredEventListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(UserRegisteredEvent $event): void
    {
        $user = $event->getUser();

        if ($user->email) {
            $user->sendEmailVerificationNotification();
        }

        if ($user->phone) {
            $this->sendPhoneVerification($user);
        }
    }

    private function sendPhoneVerification(User $user): void
    {
        $phoneVerificationNotification = new PhoneVerificationNotification($this->generateSmsMessage($user), $user->phone);
        $user->notify($phoneVerificationNotification);
    }

    private function generateSmsMessage(User $user): string
    {
        $otp = rand(100000, 999999);
        Cache::put('otp_' . $user->phone, $otp, now()->addMinutes(11));

        Log::info("Otp: " . $otp);

        return
            "Your OTP for account verification is: $otp.
            Please enter this code to verify your phone number.
            This OTP will expire in 10 minutes.";
    }

}
