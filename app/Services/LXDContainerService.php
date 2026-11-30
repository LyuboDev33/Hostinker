<?php

namespace App\Services;

use App\Models\Admin\VPS;
use App\Services\Admin\SSHService;

class LXDContainerService
{
    public function __construct(private SSHService $sshService) {}

    /**
     * Create an LXD container on the selected VPS.
     *
     * @param VPS $vps
     * @param string $containerName
     * @param int $storageGb
     *
     * @return void
     */
    public function createContainer(VPS $vps, string $containerName, int $storageGb): void
    {
        $ssh = $this->sshService->ssh($vps);

        // Clone the existing template container.
       $ssh->exec("sudo lxc copy lxc-template {$containerName}");

        // Assign the purchased storage.
        $ssh->exec("sudo lxc config device override {$containerName} root size={$storageGb}GiB");

        // Start the cloned container.
        $ssh->exec("sudo lxc start {$containerName}");

        // Create the domains folder inside the container.
        $ssh->exec("sudo lxc exec {$containerName} -- mkdir -p /home/domains");
    }
}
