<?php

declare(strict_types=1);

namespace App\Listeners\Log\Auth;

use Illuminate\Auth\Events\OtherDeviceLogout;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class OtherDeviceLogoutListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(OtherDeviceLogout $event): void
    {
        Log::info('Other device logout', [$event]);
    }
}
