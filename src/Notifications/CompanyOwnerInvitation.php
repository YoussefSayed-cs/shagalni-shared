<?php

namespace Shagalni\Shared\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyOwnerInvitation extends Notification
{
    public function __construct(public string $url) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('You have been invited to Shagalni')
            ->greeting('Hello '.$notifiable->full_name.',')
            ->line('An administrator created a company owner account for you.')
            ->line('Set your password to activate the account and open the Backoffice.')
            ->action('Set my password', $this->url)
            ->line('This link can be used once and expires in 48 hours.')
            ->line('If you were not expecting this invitation, you can ignore this email.');
    }
}
