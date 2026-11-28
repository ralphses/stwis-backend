<?php

namespace App\Mail;

use App\Models\User;
use App\Utils\Utils;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountUpdateRequested extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $confirmationUrl;
    public string $category;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, string $confirmationUrl, string $category)
    {
        $this->category = $category;
        $this->user = $user;
        $this->confirmationUrl = $confirmationUrl;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirm Profile Update',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: $this->resolveView(),
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    private function resolveView(): string
    {
        return match ($this->category) {
            Utils::NOTIFICATION_CATEGORY_ACCOUNT_UPDATE => 'mail.account.update_profile',
            Utils::NOTIFICATION_CATEGORY_PASSWORD_UPDATE => 'mail.account.update_password',
            Utils::NOTIFICATION_CATEGORY_LOCK_ACCOUNT => 'mail.account.lock',
            Utils::NOTIFICATION_CATEGORY_DELETE_ACCOUNT => 'mail.account.delete',
            Utils::NOTIFICATION_CATEGORY_UNLOCK_ACCOUNT => 'mail.account.unlock',
            Utils::NOTIFICATION_CATEGORY_SHIPPING_DETAIL => 'mail.shipping.update',
        };
    }
}
