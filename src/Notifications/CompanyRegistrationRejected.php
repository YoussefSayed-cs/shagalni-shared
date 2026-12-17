<?php

namespace Shagalni\Shared\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Shagalni\Shared\Models\Company;

class CompanyRegistrationRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public Company $company, public string $portalUrl, public string $reason) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your company registration was rejected')
            ->greeting('Hello '.$notifiable->full_name.',')
            ->line('Unfortunately, the registration of "'.$this->company->name.'" was rejected.')
            ->line('Reason: '.$this->reason)
            ->line('You can edit your company details and resubmit your registration through the Job Seeker Portal.')
            ->action('Open Job Seeker Portal', $this->portalUrl);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'company_registration_rejected',
            'company_id' => $this->company->id,
            'company_name' => $this->company->name,
            'message' => 'Your company registration was rejected.',
            'rejection_reason' => $this->reason,
            'url' => $this->portalUrl,
        ];
    }
}
