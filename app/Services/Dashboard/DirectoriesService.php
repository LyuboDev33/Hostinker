<?php

namespace App\Services\Dashboard;

use App\Models\Dashboard\UserWebsite;
use App\Services\Admin\SSHService;
use RuntimeException;

class DirectoriesService
{
    public function __construct(
        private readonly SSHService $sshService
    ) {}

    /**
     * Create a directory inside a website's file structure.
     *
     * @param UserWebsite $website
     * @param string $directory
     * @param string $name
     * @return void
     */
    public function createDirectory(UserWebsite $website, string $directory, string $name): void
    {
        $hosting = $website->userHosting;
        $vps = $hosting->vps;
        $containerName = $hosting->container_name;

        $domainName = $website->domain->domain_name;

        $rootPath = "/home/ubuntu/domains/{$domainName}/public_html";

        if (!$containerName || !$vps) {
            throw new RuntimeException('Hosting container is unavailable.');
        }

        if (!filter_var($domainName, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            throw new RuntimeException('Invalid domain name.');
        }

        if (
            str_starts_with($directory, '/') ||
            in_array('..', explode('/', $directory), true) ||
            str_contains($directory, "\0")
        ) {
            throw new RuntimeException('Invalid directory path.');
        }


        $parentPath = $directory === '.'
            ? $rootPath
            : $rootPath . '/' . $directory;

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $resolvedPath = rtrim($this->sshService->persistentSSH(
            $vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($parentPath)
        ), "\n");

        if (
            $resolvedPath !== $rootPath &&
            !str_starts_with($resolvedPath, $rootPath . '/')
        ) {
            throw new RuntimeException('Directory is outside the website root.');
        }

        $newDirectory = $resolvedPath . '/' . $name;

        $command = $prefix . 'mkdir -- ' . escapeshellarg($newDirectory);

        $this->sshService->persistentSSH($vps, $command);
    }


     /**
     * Create a directory inside a website's file structure.
     *
     * @param UserWebsite $website
     * @param string $directory
     * @return void
     */
    public function deleteDirectory(UserWebsite $website, string $directory): void
    {
        $hosting = $website->userHosting;
        $vps = $hosting->vps;
        $containerName = $hosting->container_name;
        $domainName = $website->domain->domain_name;

        $rootPath = "/home/ubuntu/domains/{$domainName}/public_html";

        if (!$vps || !$containerName) {
            throw new RuntimeException('Hosting container is unavailable.');
        }

        if (!filter_var($domainName, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            throw new RuntimeException('Invalid domain name.');
        }

        if (
            empty($directory) ||
            str_contains($directory, "\0") ||
            array_intersect(explode('/', $directory), ['', '.', '..'])
        ) {
            throw new RuntimeException('Invalid directory path.');
        }

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $directoryPath = $rootPath . '/' . $directory;

        $resolvedPath = rtrim($this->sshService->persistentSSH(
            $vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($directoryPath)
        ), "\n");

        if (!str_starts_with($resolvedPath, $rootPath . '/') || $resolvedPath !== $directoryPath) {
            throw new RuntimeException('Invalid directory path.');
        }

        $this->sshService->persistentSSH(
            $vps,
            $prefix . 'test -d ' . escapeshellarg($directoryPath)
        );

        $command = $prefix . 'rm -r -- ' . escapeshellarg($directoryPath);

        $this->sshService->persistentSSH($vps, $command);
    }
}
