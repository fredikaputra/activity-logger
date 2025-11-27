<?php

declare(strict_types=1);

namespace App\Listeners\Log\Console;

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Support\Facades\Log;

final class CommandFinishedListener implements ShouldBeEncrypted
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
    public function handle(CommandFinished $event): void
    {
        Log::info('Command finished', [$event]);
    }
}
