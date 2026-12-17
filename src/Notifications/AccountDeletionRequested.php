<?php

namespace Shagalni\Shared\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountDeletionRequested extends Notification implements ShouldQueue
{
    use Queueable;

    private const GRACE_PERIOD_DAYS = 30;

    public int $tries = 3;

    public function __construct(public string $url) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function shouldSend(object $notifiable, string $channel): bool
    {
        return $notifiable->deletion_requested_at !== null;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Account Deletion Request')
            ->greeting('Hello '.$notifiable->full_name.',')
            ->line('We received your request to delete your account.')
            ->line('Your account is scheduled for deletion after '.self::GRACE_PERIOD_DAYS.' days.')
            ->action('Cancel Deletion Request', $this->url)
            ->line('This link can be used once and expires when your 30-day grace period ends.')
            ->line('If you did not request this, you can ignore this email.');
    }
}
