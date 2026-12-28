<?php

namespace App\Services;

use App\Jobs\AssignContainerStaticIp;
use App\Models\Admin\VPS;
use App\Services\Admin\SSHService;
use Illuminate\Support\Facades\Log;

class LXDContainerService
{
    public function __construct(private SSHService $sshService) {}

    /**
     * Create an LXD container on the selected VPS.
     * Notes: We create an LXD container whenever a user pays
     * Check verifySubscription() method app/Services/Payments/HostingPaymentService.php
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
    }

    /**
     * Assign a static IPv4 address to the container.
     * Notes: This method is called inside app/Jobs/AssignContainerStaticIp.php
     * The idea is to assign the static ip in the background as a job
     *
     * @param VPS $vps
     * @param string $containerName
     */
    public function assignStaticIp(VPS $vps, string $containerName): bool
    {
        $ssh = $this->sshService->ssh($vps);

        // Check the container status.
        $status = trim($ssh->exec("sudo lxc list ^{$containerName}$ -c s --format csv"));

        Log::info('Container status', [
            'container' => $containerName,
            'status' => $status,
        ]);

        if (strtolower($status) !== 'running') {
            return false;
        }

        // Retrieve the automatically assigned IP address.
        $ipAddress = trim($ssh->exec("sudo lxc list ^{$containerName}$ -c 4 --format csv | awk '{print \$1}'"));

        Log::info('Container IP address retrieved', [
            'container' => $containerName,
            'ip_address' => $ipAddress,
        ]);

        // Retry if a valid IPv4 address is not available.
        if (!filter_var($ipAddress, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }

        // Assign the static IP address.
        $command = "sudo lxc config device override {$containerName} eth0 ipv4.address={$ipAddress}";

        Log::info('Assigning static IP address', ['command' => $command]);

        $result = $ssh->exec($command);
        $exitStatus = $ssh->getExitStatus();

        Log::info('Static IP assignment result', [
            'output' => $result,
            'exit_status' => $exitStatus,
        ]);

        if ($exitStatus !== 0) {
            return false;
        }

        // Create the domains folder inside the container.
        $ssh->exec("sudo lxc exec {$containerName} -- mkdir -p /home/ubuntu/domains");

        return $ssh->getExitStatus() === 0;
    }
}
