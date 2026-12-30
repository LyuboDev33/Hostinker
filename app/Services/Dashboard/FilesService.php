<?php

namespace App\Services\Dashboard;

use App\Models\Dashboard\UserWebsite;
use App\Services\Admin\SSHService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use phpseclib4\Net\SFTP;
use RuntimeException;

class FilesService
{
    public function __construct(
        private readonly SSHService $sshservice
    ) {}

    /**
     * Create a new empty file.
     */
    public function createFile(UserWebsite $website, string $directory, string $name): void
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

        if ($directory !== '.') {
            $this->validatePath($directory);
        }

        $this->validatePath($name);

        if (str_contains($name, '/') || strlen($name) > 255) {
            throw new RuntimeException('Invalid file name.');
        }

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $parentPath = $directory === '.' ? $rootPath : $rootPath . '/' . $directory;

        $resolvedPath = rtrim($this->sshservice->persistentSSH($vps, $prefix . 'realpath -e -- ' . escapeshellarg($parentPath)), "\n");

        if ($resolvedPath !== $parentPath) {
            throw new RuntimeException('Invalid directory path.');
        }

        $filePath = $resolvedPath . '/' . $name;

        $command = $prefix . 'sh -c ' . escapeshellarg('set -C; : > "$1"') . ' sh ' . escapeshellarg($filePath);

        $this->sshservice->persistentSSH($vps, $command);
    }

    /**
     * Save the content of an existing file.
     */
    public function saveFile(UserWebsite $website, string $path, string $content): void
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

        $this->validatePath($path);

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $filePath = $rootPath . '/' . $path;

        $resolvedPath = rtrim($this->sshservice->persistentSSH(
            $vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($filePath)
        ), "\n");

        if ($resolvedPath !== $filePath) {
            throw new RuntimeException('Invalid file path.');
        }

        $this->sshservice->persistentSSH(
            $vps,
            $prefix . 'test -f ' . escapeshellarg($filePath)
        );

        $encodedContent = base64_encode($content);

        $command = $prefix . 'bash -o pipefail -c ' . escapeshellarg(
            'printf %s "$1" | base64 -d | tee -- "$2" > /dev/null'
        ) . ' bash ' . escapeshellarg($encodedContent) . ' ' . escapeshellarg($filePath);

        $this->sshservice->persistentSSH($vps, $command);
    }

    /**
     * Delete an existing file.
     *
     * @param UserWebsite $website
     * @param string $path
     *
     * @return void
     */
    public function deleteFile(UserWebsite $website, string $path): void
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

        $this->validatePath($path);

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $filePath = $rootPath . '/' . $path;

        $resolvedPath = rtrim($this->sshservice->persistentSSH(
            $vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($filePath)
        ), "\n");

        if ($resolvedPath !== $filePath) {
            throw new RuntimeException('Invalid file path.');
        }

        $this->sshservice->persistentSSH(
            $vps,
            $prefix . 'test -f ' . escapeshellarg($filePath)
        );

        $command = $prefix . 'rm -- ' . escapeshellarg($filePath);

        $this->sshservice->persistentSSH($vps, $command);
    }

    /**
     * Validate a relative filesystem path.
     */
    private function validatePath(string $path): void
    {
        if (
            $path === '' ||
            preg_match('/[\x00-\x1F\x7F]/', $path) ||
            array_intersect(explode('/', $path), ['', '.', '..'])
        ) {
            throw new RuntimeException('Invalid filesystem path.');
        }
    }


    /**
     * Upload a file to a directory inside the website container.
     *
     * @param UserWebsite $website
     * @param string $directory
     * @param UploadedFile $file
     * @return void
     */
    public function uploadFile(UserWebsite $website, string $directory, UploadedFile $file): void
    {
        $hosting = $website->userHosting;
        $vps = $hosting->vps;
        $containerName = $hosting->container_name;
        $domainName = $website->domain->domain_name;

        if (!$vps || !$containerName) {
            throw new RuntimeException('Missing VPS or container.');
        }

        if (!filter_var($domainName, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            throw new RuntimeException('Invalid domain name.');
        }

        if ($directory !== '.') {
            $this->validatePath($directory);
        }

        $fileName = $file->getClientOriginalName();

        $this->validatePath($fileName);

        if (str_contains($fileName, '/') || str_contains($fileName, '\\') || strlen($fileName) > 255) {
            throw new RuntimeException('Invalid file name.');
        }

        $rootPath = "/home/ubuntu/domains/{$domainName}/public_html";

        $directoryPath = $directory === '.' ? $rootPath : "{$rootPath}/{$directory}";

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $resolvedPath = trim($this->sshservice->persistentSSH(
            $vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($directoryPath)
        ));

        if ($resolvedPath !== $directoryPath) {
            throw new RuntimeException('Invalid destination directory.');
        }

        $this->sshservice->persistentSSH($vps, $prefix . 'test -d ' . escapeshellarg($directoryPath));

        $destination = "{$directoryPath}/{$fileName}";
        $temporaryPath = '/tmp/hostfox-upload-' . Str::uuid();

        $sftp = $this->sshservice->sftp($vps);

        try {

            $sftp->put($temporaryPath, $file->getRealPath(), SFTP::SOURCE_LOCAL_FILE);

            $this->sshservice->persistentSSH(
                $vps,
                $prefix . 'sh -c ' . escapeshellarg('test ! -e "$1" && test ! -L "$1"') . ' sh ' . escapeshellarg($destination)
            );

            $command = 'sudo -n lxc file push '
                . escapeshellarg($temporaryPath) . ' '
                . escapeshellarg($containerName . $destination);

            $this->sshservice->persistentSSH($vps, $command);
        } finally {

            $sftp->delete($temporaryPath);
            $sftp->disconnect();
        }
    }

    /**
     * Rename a file or directory inside a website.
     */
    public function renameFolderOrFile(
        UserWebsite $website,
        string $path,
        string $name
    ): void {

        $hosting = $website->userHosting;
        $vps = $hosting->vps;
        $containerName = $hosting->container_name;
        $domainName = $website->domain->domain_name;

        $rootPath = "/home/ubuntu/domains/{$domainName}/public_html";

        $this->validatePath($path);
        $this->validatePath($name);

        if (
            in_array($path, ['', '.'], true) ||
            in_array($name, ['', '.', '..'], true) ||
            str_contains($name, '/') ||
            strlen($name) > 255
        ) {
            throw new RuntimeException('Невалидно име или път.');
        }

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $sourcePath = $rootPath . '/' . $path;

        $resolvedPath = rtrim(
            $this->sshservice->persistentSSH(
                $vps,
                $prefix . 'realpath -e -- ' . escapeshellarg($sourcePath)
            ),
            "\n"
        );

        if (
            $resolvedPath !== $sourcePath ||
            !str_starts_with($resolvedPath, $rootPath . '/')
        ) {
            throw new RuntimeException('Невалиден път.');
        }

        $destinationPath = dirname($resolvedPath) . '/' . $name;

        $command = $prefix
            . 'sudo -u ubuntu -- mv -nT -- '
            . escapeshellarg($resolvedPath) . ' '
            . escapeshellarg($destinationPath);

        $this->sshservice->persistentSSH($vps, $command);

        $this->sshservice->persistentSSH(
            $vps,
            $prefix . 'sh -c ' . escapeshellarg(
                '[ ! -e "$1" ] && [ ! -L "$1" ] && [ -e "$2" ]'
            ) . ' sh '
                . escapeshellarg($resolvedPath) . ' '
                . escapeshellarg($destinationPath)
        );
    }
}
