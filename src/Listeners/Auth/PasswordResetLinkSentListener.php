<?php

declare(strict_types=1);

namespace App\Listeners\Log\Auth;

use Illuminate\Auth\Events\PasswordResetLinkSent;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class PasswordResetLinkSentListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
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
    public function handle(PasswordResetLinkSent $event): void
    {
        Log::info('Password reset link sent', [$event]);
    }
}
