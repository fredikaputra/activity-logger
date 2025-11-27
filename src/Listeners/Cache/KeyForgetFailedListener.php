<?php

declare(strict_types=1);

namespace App\Listeners\Log\Cache;

use Illuminate\Cache\Events\KeyForgetFailed;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class KeyForgetFailedListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(KeyForgetFailed $event): void
    {
        Log::info('Key forget failed', [$event]);
    }
}
