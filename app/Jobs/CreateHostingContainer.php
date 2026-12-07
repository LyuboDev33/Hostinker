<?php

namespace App\Jobs;

use App\Models\Admin\VPS;
use App\Services\LXDContainerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreateHostingContainer implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;
    public int $timeout = 60;
    public int $backoff = 10;

    public function __construct(
        public VPS $vps,
        public string $containerName,
        public int $storageGb
    ) {}

    public function handle(LXDContainerService $containerService): void
    {
        $containerService->createContainer($this->vps, $this->containerName, $this->storageGb);
    }
}
