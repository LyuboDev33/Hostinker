<?php

namespace App\Jobs;

use App\Models\Admin\VPS;
use App\Services\Admin\SSHService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Throwable;

class ConfigureWebsite implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;

    public function __construct(
        public string $domainName,
        public VPS $vps
    ) {}

    public function handle(SSHService $sshService): void
    {
        if (!$sshService->checkIsDomainDnsReady($this->domainName, $this->vps)) {

            Log::info('DNS is not ready for domain: ' . $this->domainName);

          $this->release(300);

            return;
        }

        Log::info('DNS is ready for domain: ' . $this->domainName);

        // Generate the SSL certificate here once the dns is propagated.
        $sshService->createSSLCertificate($this->domainName, $this->vps);
    }

    /**
     * Handle a job failure.
     */
    public function failed(?Throwable $exception): void
    {
        Log::error('ConfigureWebsite job failed', [
            'domain' => $this->domainName,
            'vps_id' => $this->vps->id,
            'error' => $exception?->getMessage(),
            'file' => $exception?->getFile(),
            'line' => $exception?->getLine(),
            'trace' => $exception?->getTraceAsString(),
        ]);
    }
}
