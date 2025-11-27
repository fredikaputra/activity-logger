<?php

declare(strict_types=1);

namespace App\Listeners\Log\Passport;

use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;
use Laravel\Passport\Events\RefreshTokenCreated;

final class RefreshTokenCreatedListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(RefreshTokenCreated $event): void
    {
        Log::info('Refresh token created', [$event]);
    }
}
