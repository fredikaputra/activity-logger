<?php

declare(strict_types=1);

namespace App\Listeners\Log\Cache;

use Illuminate\Cache\Events\RetrievingKey;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Support\Facades\Log;

final class RetrievingKeyListener implements ShouldBeEncrypted, ShouldQueue, ShouldQueueAfterCommit
{
    /**
     * An exclusion list of internal framework and package keys.
     *
     * @var string[]
     */
    private array $vendor = [
        'illuminate:queue:restart',
        'telescope:pause-recording',
    ];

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
    public function handle(RetrievingKey $event): void
    {
        if (! in_array($event->key, $this->vendor)) {
            Log::info('Retrieving key', [$event]);
        }
    }

    /**
     * Determine whether the listener should be queued.
     */
    public function shouldQueue(RetrievingKey $event): bool
    {
        return ! in_array($event->key, $this->vendor);
    }
}
