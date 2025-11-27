<?php

declare(strict_types=1);

namespace App\Listeners\Log\HttpClient;

use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Http\Client\Events\ConnectionFailed;
use Illuminate\Support\Facades\Log;

final class ConnectionFailedListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(ConnectionFailed $event): void
    {
        Log::error('Connection failed', [$event]);
    }
}
