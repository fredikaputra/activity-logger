<?php

declare(strict_types=1);

namespace App\Listeners\Log\Cache;

use Illuminate\Cache\Events\CacheFlushed;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class CacheFlushedListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(CacheFlushed $event): void
    {
        Log::info('Cache flushed', [$event]);
    }
}
