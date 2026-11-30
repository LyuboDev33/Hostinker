<?php

namespace App\Services\Admin;

use App\Models\Admin\VPS;
use App\Services\Admin\SSHService;
use RuntimeException;

class VPSService
{
    public function __construct(private SSHService $sshService) {}

    /**
     * Check whether the VPS is accessible via SSH.
     *
     * @param VPS $vps
     * @return void
     *
     * @throws RuntimeException
     */
    private function checkConnection(VPS $vps): void
    {
        try {
            $ssh = $this->sshService->ssh($vps);

            if (!$ssh->isConnected()) {
                throw new RuntimeException('Неуспешна връзка с VPS сървъра.');
            }
        } catch (\Throwable $e) {
            throw new RuntimeException('Неуспешна връзка с VPS сървъра.', 0, $e);
        }
    }

    /**
     * Retrieve the available disk storage from the VPS in GiB.
     *
     * @param VPS $vps
     * @return int
     *
     * @throws RuntimeException
     */
    public function getAvailableStorage(VPS $vps): int
    {
        $ssh = $this->sshService->ssh($vps);

        // $output = $ssh->exec('df -B1 --output=avail / | tail -n 1');
        $output = $ssh->exec('df -B1 -h --output=avail / | tail -n 1');

        if ($output === false || $ssh->getExitStatus() !== 0) {
            throw new RuntimeException('Неуспешно извличане на дисковото пространство от VPS сървъра.');
        }

        return (int) $output - 10; // We add -10 here because we want 10GB available to be left out from the VPS
    }

    /**
     * Find a VPS with enough available storage and verify its SSH connection.
     *
     * @param int $requiredStorage
     * @return VPS
     *
     * @throws RuntimeException
     */
    public function findAvailableVPS(int $requiredStorage): VPS
    {
        $vps = VPS::query()
            ->select('vps.*')
            ->selectRaw('
                vps.capacity_gb - (
                    SELECT COALESCE(SUM(uh.storage_gb), 0)
                    FROM user_hosting AS uh
                    WHERE uh.vps_id = vps.id
                    AND uh.resources_deleted_at IS NULL
                ) AS available_storage
            ')
            ->having('available_storage', '>=', $requiredStorage)
            ->first();

        if (!$vps) {
            throw new RuntimeException('Няма достатъчно наличност на сървъра.');
        }

        $this->checkConnection($vps);

        return $vps;
    }
}
