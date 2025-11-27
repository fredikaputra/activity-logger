<?php

declare(strict_types=1);

namespace App\Listeners\Log\Console;

use Illuminate\Console\Events\ScheduledBackgroundTaskFinished;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\Log;

final class ScheduledBackgroundTaskFinishedListener implements ShouldBeEncrypted
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ScheduledBackgroundTaskFinished $event): void
    {
        Log::info('Scheduled background task finished', [$event]);
    }
}
