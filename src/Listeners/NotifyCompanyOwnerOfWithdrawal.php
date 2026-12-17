<?php

namespace Shagalni\Shared\Listeners;

use Shagalni\Shared\Events\ApplicationWithdrawn;
use Shagalni\Shared\Notifications\ApplicationWithdrawn as ApplicationWithdrawnNotification;
use Throwable;

class NotifyCompanyOwnerOfWithdrawal
{
    public function handle(ApplicationWithdrawn $event): void
    {
        $owner = $event->history->application?->company?->owner;

        if ($owner !== null) {
            try {
                $owner->notify(new ApplicationWithdrawnNotification($event->history));
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
