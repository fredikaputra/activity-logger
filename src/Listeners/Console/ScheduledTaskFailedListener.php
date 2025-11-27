<?php

declare(strict_types=1);

namespace App\Listeners\Log\Console;

use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\Log;

final class ScheduledTaskFailedListener implements ShouldBeEncrypted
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
    public function handle(ScheduledTaskFailed $event): void
    {
        Log::info('Scheduled task failed', [$event]);
    }
}
