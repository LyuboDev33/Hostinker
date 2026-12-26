<?php

namespace App\Services\Admin;

use App\Models\Admin\VPS;
use App\Models\Dashboard\UserWebsite;
use App\Models\UserHosting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use phpseclib4\Net\SFTP;
use phpseclib4\Net\SSH2;
use RuntimeException;

class SSHService
{
    /**
     * Connect to the selected VPS via SSH.
     *
     * @param VPS $vps
     * @return SSH2
     *
     * @throws RuntimeException
     */
    public function ssh(VPS $vps): SSH2
    {
        $ssh = new SSH2($vps->host, $vps->port);

        if (!$ssh->login($vps->username, $vps->password)) {
            throw new RuntimeException("SSH login failed for VPS #{$vps->id}.");
        }

        return $ssh;
    }

    /**
     * Execute a command using a persistent SSH connection.
     *
     * @param VPS $vps
     * @param string $command
     * @return string
     */
    public function persistentSSH(VPS $vps, string $command): string
    {
        $result = Process::timeout(30)->run([
            'ssh',
            '-i',
            env('SSH_PRIVATE_KEY'),
            '-o',
            'IdentitiesOnly=yes',
            '-o',
            'BatchMode=yes',
            '-o',
            'StrictHostKeyChecking=yes',
            '-o',
            'ConnectTimeout=10',

            // Persistent SSH connection
            '-o',
            'ControlMaster=auto',
            '-o',
            'ControlPersist=600',
            '-o',
            'ControlPath=~/.ssh/hostfox-%C',

            // Keep the connection alive
            '-o',
            'ServerAliveInterval=30',
            '-o',
            'ServerAliveCountMax=3',

            '-p',
            (string) $vps->port,
            "{$vps->username}@{$vps->host}",
            $command,
        ]);

        if ($result->failed()) {
            throw new RuntimeException($result->errorOutput());
        }

        return $result->output();
    }

    /**
     * Execute a phpMyAdmin authentication command using a persistent SSH connection.
     *
     * Passes the authentication payload securely through stdin
     * without exposing database credentials in command-line arguments.
     *
     * @param VPS $vps
     * @param string $command
     * @param string $input
     * @return string
     *
     * @throws RuntimeException
     */

    public function persistentPhpMyAdminSSH(VPS $vps, string $command, string $input): string
    {
        $result = Process::timeout(30)->input($input)->run([
            'ssh',
            '-i',
            env('SSH_PRIVATE_KEY'),
            '-o',
            'IdentitiesOnly=yes',
            '-o',
            'BatchMode=yes',
            '-o',
            'StrictHostKeyChecking=yes',
            '-o',
            'ConnectTimeout=10',
            '-p',
            (string) $vps->port,
            "{$vps->username}@{$vps->host}",
            $command,
        ]);

        if ($result->failed()) {
            Log::error($result->errorOutput());

            throw new RuntimeException('phpMyAdmin SSH command failed.');
        }

        return $result->output();
    }

    /**
     * Validate a domain before using it in paths or commands.
     */
    private function validateDomain(string $domainName): string
    {
        $domainName = strtolower(trim($domainName));

        if (
            strlen($domainName) > 253 ||
            !filter_var($domainName, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) ||
            !str_contains($domainName, '.')
        ) {
            throw new RuntimeException('Invalid domain name.');
        }

        return $domainName;
    }



    /**
     * Configure Apache and request an SSL certificate.
     *
     * DNS must already point to this VPS.
     */
    /**
     * Generate an SSL certificate for the domain using Nginx.
     *
     * @param string $domainName
     * @param VPS $vps
     * @return void
     */
    public function createSSLCertificate(string $domainName, VPS $vps): void
    {
        $domainName = $this->validateDomain($domainName);

        $ssh = $this->ssh($vps);

        $command = 'sudo -n certbot --nginx '
            . '-d ' . escapeshellarg($domainName) . ' '
            . '-d ' . escapeshellarg("www.{$domainName}") . ' '
            . '--non-interactive --agree-tos '
            . '--email ' . escapeshellarg('contact@lubodev.com') . ' '
            . '--redirect';

        $output = $ssh->exec($command);

        if ($ssh->getExitStatus() !== 0) {
            throw new RuntimeException('SSL certificate generation failed: ' . $output);
        }
    }

    /**
     * Check whether the domain and www subdomain
     * resolve to this VPS.
     *
     * Assumes vps.host contains the public IPv4 address.
     */
    public function checkIsDomainDnsReady(string $domainName, VPS $vps): bool
    {
        $domainName = $this->validateDomain($domainName);

        $serverIp = $vps->host;

        if (!filter_var($serverIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            throw new RuntimeException('VPS host must be a public IPv4 address for this DNS check.');
        }

        $ssh = $this->ssh($vps);

        $domainResult = $ssh->exec('dig @1.1.1.1 +short ' . escapeshellarg($domainName) . ' A');

        $wwwResult = $ssh->exec('dig @1.1.1.1 +short ' . escapeshellarg("www.{$domainName}") . ' A');

        $domainIps = preg_split('/\s+/', trim($domainResult), -1, PREG_SPLIT_NO_EMPTY);

        $wwwIps = preg_split('/\s+/', trim($wwwResult), -1, PREG_SPLIT_NO_EMPTY);

        return in_array($serverIp, $domainIps, true) && in_array($serverIp, $wwwIps, true);
    }

    /**
     * Configure Apache inside the hosting container.
     *
     * @param string $domainName
     * @param UserHosting $userHosting
     * @return bool
     * @throws \RuntimeException
     */
    public function configureApache(string $domainName, UserHosting $userHosting): bool
    {
        $domainName = $this->validateDomain($domainName);

        $ssh = $this->ssh($userHosting->vps);

        $containerName = $userHosting->container_name;

        $context = [
            'domain' => $domainName,
            'container' => $containerName,
            'user_hosting_id' => $userHosting->id,
            'vps_id' => $userHosting->vps_id,
        ];

        if (empty($containerName)) {
            throw new \RuntimeException(
                "Hosting container name is missing for hosting ID: {$userHosting->id}"
            );
        }

        $documentRoot = "/home/domains/{$domainName}/public_html";
        $configPath = "/etc/apache2/sites-available/{$domainName}.conf";

        $apacheConfig = <<<APACHE
        <VirtualHost *:80>
            ServerName {$domainName}
            ServerAlias www.{$domainName}

            DocumentRoot {$documentRoot}

            <Directory {$documentRoot}>
                Options FollowSymLinks
                AllowOverride All
                Require all granted
            </Directory>

            ErrorLog \${APACHE_LOG_DIR}/{$domainName}_error.log
            CustomLog \${APACHE_LOG_DIR}/{$domainName}_access.log combined
        </VirtualHost>
        APACHE;

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        // Create the website directory.
        $output = $ssh->exec(
            $prefix . 'mkdir -p ' . escapeshellarg($documentRoot)
        );

        if ($ssh->getExitStatus() !== 0) {
            throw new \RuntimeException(
                "Failed to create website directory for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        // Create the Apache configuration inside the container.
        $output = $ssh->exec(
            'printf %s ' . escapeshellarg($apacheConfig)
                . ' | ' . $prefix . 'tee '
                . escapeshellarg($configPath) . ' > /dev/null'
        );

        if ($ssh->getExitStatus() !== 0) {
            throw new \RuntimeException(
                "Failed to create Apache configuration for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        // Enable the Apache virtual host.
        $output = $ssh->exec(
            $prefix . 'a2ensite ' . escapeshellarg("{$domainName}.conf")
        );

        if ($ssh->getExitStatus() !== 0) {
            throw new \RuntimeException(
                "Failed to enable Apache configuration for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        // Validate the Apache configuration.
        $output = $ssh->exec($prefix . 'apache2ctl configtest');

        if ($ssh->getExitStatus() !== 0) {

            $exitStatus = $ssh->getExitStatus();
            $errorOutput = $ssh->getStdError();

            // Disable the invalid Apache configuration.
            $rollbackOutput = $ssh->exec(
                $prefix . 'a2dissite ' . escapeshellarg("{$domainName}.conf")
            );

            if ($ssh->getExitStatus() !== 0) {
                throw new \RuntimeException(
                    "Invalid Apache configuration for {$domainName} "
                        . "and failed to disable it."
                        . "\nConfiguration exit status: " . $exitStatus
                        . "\nConfiguration output: " . $output
                        . "\nConfiguration error: " . $errorOutput
                        . "\nRollback exit status: " . $ssh->getExitStatus()
                        . "\nRollback output: " . $rollbackOutput
                        . "\nRollback error: " . $ssh->getStdError()
                );
            }

            throw new \RuntimeException(
                "Invalid Apache configuration for {$domainName}."
                    . "\nExit status: " . $exitStatus
                    . "\nOutput: " . $output
                    . "\nError: " . $errorOutput
            );
        }

        // Reload Apache inside the container.
        $output = $ssh->exec($prefix . 'systemctl reload apache2');

        if ($ssh->getExitStatus() !== 0) {
            throw new \RuntimeException(
                "Failed to reload Apache for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        Log::info('Apache configuration completed successfully.', $context);

        return true;
    }

    /**
     * Configure Nginx on the VPS for the selected hosting container.
     *
     * @param string $domainName
     * @param UserHosting $userHosting
     * @return bool
     * @throws RuntimeException
     */
    public function configureNginx(string $domainName, UserHosting $userHosting): bool
    {
        $domainName = $this->validateDomain($domainName);

        $ssh = $this->ssh($userHosting->vps);

        $containerName = $userHosting->container_name;

        if (empty($containerName)) {
            throw new RuntimeException(
                "Hosting container name is missing for {$domainName}."
            );
        }

        // Retrieve the container's IPv4 address.
        $command = 'sudo -n lxc list '
            . escapeshellarg($containerName)
            . ' -c 4 --format csv';

        $output = $ssh->exec($command);

        if ($ssh->getExitStatus() !== 0) {
            throw new RuntimeException(
                "Failed to retrieve container IP address for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        $containerIp = preg_split('/\s+/', trim($output))[0];

        if (!filter_var($containerIp, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            throw new RuntimeException(
                "Invalid container IPv4 address for {$domainName}."
                    . "\nContainer: " . $containerName
                    . "\nIP address: " . $containerIp
                    . "\nOutput: " . $output
            );
        }

        $configPath = "/etc/nginx/sites-enabled/{$domainName}.conf";

        // Generate the Nginx configuration.
        $nginxConfig = <<<NGINX
        server {
            listen 80;
            server_name {$domainName} www.{$domainName};

            location / {
                proxy_pass http://{$containerIp}:80;

                # Pass the original domain name
                proxy_set_header Host \$host;

                # Pass the real visitor IP and protocol details
                proxy_set_header X-Real-IP \$remote_addr;
                proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;
                proxy_set_header X-Forwarded-Proto \$scheme;
            }
        }
        NGINX;

        // Remove any existing Nginx configuration.
        $output = $ssh->exec(
            'sudo -n rm -f -- ' . escapeshellarg($configPath)
        );

        if ($ssh->getExitStatus() !== 0) {
            throw new RuntimeException(
                "Failed to remove existing Nginx configuration for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        // Create the new Nginx configuration.
        $output = $ssh->exec(
            'printf %s ' . escapeshellarg($nginxConfig)
                . ' | sudo -n tee '
                . escapeshellarg($configPath)
                . ' > /dev/null'
        );

        if ($ssh->getExitStatus() !== 0) {
            throw new RuntimeException(
                "Failed to create Nginx configuration for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        // Validate the Nginx configuration.
        $output = $ssh->exec('sudo -n nginx -t 2>&1');

        if ($ssh->getExitStatus() !== 0) {

            $exitStatus = $ssh->getExitStatus();
            $errorOutput = $ssh->getStdError();

            // Remove the invalid Nginx configuration.
            $rollbackOutput = $ssh->exec(
                'sudo -n rm -f -- ' . escapeshellarg($configPath)
            );

            if ($ssh->getExitStatus() !== 0) {
                throw new RuntimeException(
                    "Invalid Nginx configuration for {$domainName} "
                        . "and failed to remove it."
                        . "\nConfiguration exit status: " . $exitStatus
                        . "\nConfiguration output: " . $output
                        . "\nConfiguration error: " . $errorOutput
                        . "\nCleanup exit status: " . $ssh->getExitStatus()
                        . "\nCleanup output: " . $rollbackOutput
                        . "\nCleanup error: " . $ssh->getStdError()
                );
            }

            throw new RuntimeException(
                "Invalid Nginx configuration for {$domainName}."
                    . "\nExit status: " . $exitStatus
                    . "\nOutput: " . $output
                    . "\nError: " . $errorOutput
            );
        }

        // Reload Nginx.
        $output = $ssh->exec('sudo -n systemctl reload nginx');

        if ($ssh->getExitStatus() !== 0) {
            throw new RuntimeException(
                "Failed to reload Nginx for {$domainName}."
                    . "\nExit status: " . $ssh->getExitStatus()
                    . "\nOutput: " . $output
                    . "\nError: " . $ssh->getStdError()
            );
        }

        Log::info('Nginx configuration completed successfully.', [
            'domain' => $domainName,
            'container' => $containerName,
            'container_ip' => $containerIp,
            'config_path' => $configPath,
            'user_hosting_id' => $userHosting->id,
            'vps_id' => $userHosting->vps_id,
        ]);

        return true;
    }

    /**
     * Retrieve and group the contents of a website directory.
     *
     * @param UserWebsite $website
     * @return array
     */
    public function getDirectoryContents(UserWebsite $website): array
    {
        $hosting = $website->userHosting;
        $domainName = $this->validateDomain($website->domain->domain_name);
        $containerName = $hosting->container_name;

        $rootPath = "/home/domains/{$domainName}/public_html";

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $command = $prefix . 'find ' . escapeshellarg($rootPath) . ' -mindepth 1 -printf "%y|%P\n"';

        $output = $this->persistentSSH($hosting->vps, $command);

        $lines = explode("\n", trim($output));

        $files = [];

        foreach ($lines as $line) {
            if ($line === '') {
                continue;
            }

            [$type, $relativePath] = explode('|', $line, 2);

            $files[] = [
                'name' => basename($relativePath),
                'relative_path' => $relativePath,
                'type' => $type === 'd' ? 'directory' : 'file',
            ];
        }

        // Sort directories first, then alphabetically.
        usort($files, function ($a, $b) {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'directory' ? -1 : 1;
            }

            return strcasecmp($a['name'], $b['name']);
        });

        $groupedFiles = [];

        foreach ($files as $file) {
            $parent = dirname($file['relative_path']);

            $groupedFiles[$parent][] = $file;
        }


        return $groupedFiles;
    }
    /**
     * Retrieve the content of a website file.
     *
     * @param UserWebsite $website
     * @param string $path
     * @return string
     */
    public function getFileContent(UserWebsite $website, string $path): string
    {
        $hosting = $website->userHosting;
        $domainName = $this->validateDomain($website->domain->domain_name);
        $containerName = $hosting->container_name;

        $rootPath = "/home/domains/{$domainName}/public_html";

        abort_if(
            str_starts_with($path, '/') ||
                in_array('..', explode('/', $path), true) ||
                str_contains($path, "\0"),
            403
        );

        $prefix = 'sudo -n lxc exec ' . escapeshellarg($containerName) . ' -- ';

        $filePath = $rootPath . '/' . $path;

        $resolvedPath = trim($this->persistentSSH(
            $hosting->vps,
            $prefix . 'realpath -e -- ' . escapeshellarg($filePath)
        ));

        abort_unless(
            str_starts_with($resolvedPath, $rootPath . '/'),
            403
        );

        $content = $this->persistentSSH(
            $hosting->vps,
            $prefix . 'cat -- ' . escapeshellarg($resolvedPath)
        );

        return $content;
    }

    /**
     * Establish an SFTP connection to the VPS.
     *
     * @param VPS $vps
     * @return SFTP
     */
    public function sftp(VPS $vps): SFTP
    {
        $sftp = new SFTP($vps->host, (int) $vps->port, 60);

        if (!$sftp->login($vps->username, $vps->password)) {
            throw new RuntimeException("SFTP authentication failed for VPS #{$vps->id}.");
        }

        return $sftp;
    }

    /**
     *  This method is userd to update the php version on a container
     *
     * @param UserHosting $userHosting
     * @param string $version
     *
     * @return void
     */
    public function updatePhpVersion(UserHosting $userHosting, string $version): void
    {
        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- update-alternatives --set php ' . escapeshellarg('/usr/bin/php' . $version);

        $this->persistentSSH($userHosting->vps, $command);
    }
}
