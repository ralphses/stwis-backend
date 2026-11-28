<?php

namespace App\Notifications;

use App\Broadcasting\SMSChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AccountUpdateConfirmation extends Notification
{
    use Queueable;

    public string $phoneNumber;
    public string $message;

    /**
     * Create a new notification instance.
     *
     * @param string $phoneNumber
     * @param string $message
     */
    public function __construct(string $message, string $phoneNumber)
    {
        $this->message = $message;
        $this->phoneNumber = $phoneNumber;
    }
    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return [SMSChannel::class];
    }

    /**
     * Get the SMS representation of the notification.
     *
     * @param mixed $notifiable
     * @return string
     */
    public function toSms($notifiable): string
    {
        return $this->message; // The message content
    }
    /**
     * Get the route for SMS delivery.
     *
     * @param mixed $notifiable
     * @return string
     */
    public function routeNotificationForSms(mixed $notifiable): string
    {
        return $this->phoneNumber ?? $notifiable->phone; // The phone number to send the SMS to
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'phone_number' => $this->phoneNumber,
            'message' => $this->message,
        ];
    }
}
