<?php

namespace Shagalni\Shared\Listeners;

use Shagalni\Shared\Events\ApplicationSubmitted;
use Shagalni\Shared\Notifications\NewApplicationSubmitted;
use Throwable;

class NotifyCompanyOwnerOfNewApplication
{
    public function handle(ApplicationSubmitted $event): void
    {
        $owner = $event->application->company?->owner;

        if ($owner !== null) {
            try {
                $owner->notify(NewApplicationSubmitted::forApplication($event->application));
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
