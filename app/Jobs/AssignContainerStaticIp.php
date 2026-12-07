<?php

namespace App\Jobs;

use App\Models\Admin\VPS;
use App\Services\LXDContainerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class AssignContainerStaticIp implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;
    public int $timeout = 60;

    public function __construct(
        public VPS $vps,
        public string $containerName
    ) {}

    public function handle(LXDContainerService $containerService): void
    {
        $assigned = $containerService->assignStaticIp($this->vps, $this->containerName);

        if (!$assigned) {
            $this->release(10);
        }
    }
}
