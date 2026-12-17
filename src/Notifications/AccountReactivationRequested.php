<?php

namespace Shagalni\Shared\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AccountReactivationRequested extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public string $url) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reactivate your account')
            ->greeting('Hello '.$notifiable->full_name.',')
            ->line('We received a request to reactivate your account.')
            ->action('Reactivate my account', $this->url)
            ->line('This link can be used once and expires in 24 hours.')
            ->line('If you did not request this, you can ignore this email.');
    }
}
