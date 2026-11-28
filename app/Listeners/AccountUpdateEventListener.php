<?php

namespace App\Listeners;

use App\Events\AccountUpdateEvent;
use App\Mail\AccountUpdateRequested;
use App\Models\User;
use App\Notifications\AccountUpdateConfirmation;
use App\Services\NotificationRequestService;
use App\Services\UserService;
use App\Utils\Utils;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AccountUpdateEventListener
{
    protected UserService $userService;
    /**
     * Create the event listener.
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Handle the event.
     */
    public function handle(AccountUpdateEvent $event): void
    {
        $user = $this->userService->getAuthenticatedUser();
        $cacheKey = 'account_update_' . $user->id;

        // Prevent duplicate notifications by caching the request for 20 seconds
        if (!Cache::add($cacheKey, true, now()->addSeconds(20))) {
            return;
        }

        $notificationService = new NotificationRequestService();
        $data = $event->getData();
        $channel = $event->getChannel();
        $category = $event->getCategory();

        // Handle notification based on the specified channel
        if ($channel === Utils::NOTIFICATION_CHANNEL_EMAIL) {
            $this->sendEmailNotification($user, $data, $notificationService, $category);
        } else {
            $this->sendSmsNotification($user, $data, $notificationService, $category);
        }
    }

    private function sendEmailNotification($user, array $data, NotificationRequestService $notificationService, string $category): void
    {
        $data['value'] = Str::uuid()->toString();
        $notificationRequest = $notificationService->storeNotificationData($data, Utils::NOTIFICATION_CHANNEL_EMAIL, $category);
        $route = $notificationRequest->category === Utils::NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT ?
            "dashboard.settings.account.confirm.unlock" :
            "dashboard.settings.account.confirm";

        $confirmationUrl = route($route, ["hash" => Crypt::encrypt($notificationRequest->hash), 'category' => $category]);

        Mail::to($user->email)->send(new AccountUpdateRequested($user, $confirmationUrl, $category));
        Log::info("Email notification sent successfully to: $user->email.");
    }

    private function sendSmsNotification($user, array $data, NotificationRequestService $notificationService, string $category): void
    {
        $otp = random_int(100000, 999999);
        $message = $this->generateSMSMessage($user, $otp);
        $data['message'] = $message;
        $data['value'] = $otp;

        $notificationService->storeNotificationData($data, Utils::NOTIFICATION_CHANNEL_SMS, $category);
        $user->notify(new AccountUpdateConfirmation($message, $user->phone));

        Log::info("SMS notification sent with OTP $otp to $user->phone.");
    }

    private function generateSMSMessage(User $user, mixed $otp): string
    {
        Cache::put('otp_' . $user->phone, $otp, now()->addMinutes(11));

        Log::info("Otp: " . $otp);

        return
            "Your OTP is: $otp.
            Please enter this code to complete your action.
            This OTP will expire in 10 minutes.";
    }
}
