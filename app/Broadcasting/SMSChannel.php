<?php

namespace App\Broadcasting;

use AfricasTalking\SDK\AfricasTalking;
use App\Models\User;
use Exception;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class SMSChannel
{
    /**
     * Create a new channel instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user): array|bool
    {
        return isset($user->phone);
    }

    /**
     * Send the notification via SMS.
     *
     * @param mixed $notifiable
     * @param Notification $notification
     * @return void
     */
    public function send(mixed $notifiable, Notification $notification): void
    {

        if (!method_exists($notification, 'toSms')) {
            return; // Ensure the notification has a method to retrieve the SMS message.
        }

        // Use the config settings for Africa's Talking.
        $username = config('sms.africastalking.username');
        $apiKey = config('sms.africastalking.apiKey'); // Ensure the key matches your config
        $from = config('sms.africastalking.from');

        // Retrieve the phone number and message from the notification.
        $to = $notifiable->routeNotificationForSms($notifiable);
        $message = $notification->toSms($notifiable);

        try {
            $AT = new AfricasTalking($username, $apiKey);
            $sms = $AT->sms();

            // Send the SMS.
            $sms->send([
                'to' => $to,
                'from' => $from,
                'enqueue' => true,
                'message' => $message,
            ]);
        } catch (Exception $exception) {
            Log::error("Failed to send SMS: " . $exception->getMessage());
        }
    }
}
