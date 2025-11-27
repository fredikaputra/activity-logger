<?php

declare(strict_types=1);

namespace App\Listeners\Log\Console;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\Log;

final class CommandStartingListener implements ShouldBeEncrypted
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
    public function handle(CommandStarting $event): void
    {
        Log::info('Command starting', [$event]);
    }
}
