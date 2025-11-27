<?php

declare(strict_types=1);

namespace App\Listeners\Log\Console;

use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\Log;

final class ScheduledTaskStartingListener implements ShouldBeEncrypted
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
    public function handle(ScheduledTaskStarting $event): void
    {
        Log::info('Scheduled task starting', [$event]);
    }
}
