<?php

declare(strict_types=1);

namespace App\Listeners\Log\Cache;

use Illuminate\Cache\Events\RetrievingManyKeys;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class RetrievingManyKeysListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(RetrievingManyKeys $event): void
    {
        Log::info('Retrieving many keys', [$event]);
    }
}
