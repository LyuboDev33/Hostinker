<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\ConfigureWebsite;
use App\Models\Admin\VPS;
use App\Models\Dashboard\UserDatabase;
use App\Models\Dashboard\UserWebsite;
use App\Models\Domain;
use App\Models\DomainTransfer;
use App\Models\UserHosting;
use App\Services\Admin\SSHService;
use App\Services\DNSService;
use App\Services\HostingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BackendWebsitesController extends Controller
{
    public function __construct(
        private SSHService $sshService,
        private HostingService $hostingService,
        private DNSService $dnsService,
    ) {}


    /**
     * Return the view where we create websites
     *
     * @param UserHosting $userHosting
     * @return View
     */

    public function createWebsiteView(UserHosting $userHosting)
    {
        $availableDomains = Domain::where([
            'user_id' => Auth::id(),
            'is_active' => true,
            'is_used' => false,
        ])->get();

        return view('Backend.websites.create-website', [
            'availableDomains' => $availableDomains,
            'userHosting' => $userHosting,
        ]);
    }

    /**
     * Create a wordpress website
     *
     * @param UserHosting $userHosting
     * @return RedirectResponse
     */
    public function createWordPressView(UserHosting $userHosting)
    {
        abort_unless($userHosting->user_id === Auth::id(), 403);
        abort_unless($userHosting->status === UserHosting::STATUS_ACTIVE, 403);

        $availableDomains = Domain::where([
            'user_id' => Auth::id(),
            'is_active' => true,
            'is_used' => false,
        ])->get();

        return view('Backend.websites.create-wordpress-website', [
            'availableDomains' => $availableDomains,
            'userHosting' => $userHosting,
        ]);
    }

    /**
     * Show the SSH page view.
     *
     * @param Request $request
     * @return View
     */
    public function sshAccess(Request $request, string $domainName): View
    {
        $website = Domain::where('domain_name', $domainName)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $userHosting = UserHosting::with('vps')
            ->where('user_id', $request->user()->id)
            ->where('status', UserHosting::STATUS_ACTIVE)
            ->firstOrFail();

        return view('Backend.websites.ssh-access', [
            'website' => $website,
            'userHosting' => $userHosting,
            'sshUsername' => 'ubuntu',
        ]);
    }

    /**
     * Enable SSH access for the selected hosting instance.
     *
     * @param UserHosting $userHosting
     * @return RedirectResponse
     */
    public function enableSSH(UserHosting $userHosting): RedirectResponse
    {

        try {

            DB::transaction(function () use ($userHosting) {

                $vps = VPS::lockForUpdate()
                    ->findOrFail($userHosting->vps_id);

                $userHosting = UserHosting::lockForUpdate()
                    ->findOrFail($userHosting->id);

                if ($userHosting->ssh_port !== null) {
                    return;
                }

                /** Generate the next SSH port. */
                $lastPort = UserHosting::where('vps_id', $vps->id)
                    ->max('ssh_port');

                $sshPort = max(65003, (int) $lastPort + 1);

                if ($sshPort > 65535) {
                    throw new \RuntimeException('Няма свободни SSH портове.');
                }

                $containerName = escapeshellarg($userHosting->container_name);

                /** Assign website directory ownership to the SSH user. */
                $this->sshService->persistentSSH(
                    $vps,
                    "sudo -n lxc exec {$containerName} -- chown -R ubuntu:ubuntu /home/ubuntu/domains"
                );

                /** Attempt to create the SSH proxy. */
                try {

                    $this->sshService->persistentSSH(
                        $vps,
                        "sudo -n lxc config device add {$containerName} ssh proxy "
                            . "listen=tcp:0.0.0.0:{$sshPort} connect=tcp:127.0.0.1:22"
                    );
                } catch (\RuntimeException $exception) {

                    /** If the device already exists, retrieve its port. */
                    if (!str_contains($exception->getMessage(), 'The device already exists')) {
                        throw $exception;
                    }

                    $existingPort = $this->sshService->persistentSSH(
                        $vps,
                        "sudo -n lxc config device get {$containerName} ssh listen"
                    );

                    $sshPort = filter_var(
                        str_replace('tcp:0.0.0.0:', '', trim($existingPort)),
                        FILTER_VALIDATE_INT
                    );

                    if (!$sshPort || $sshPort > 65535 || $sshPort < 1) {
                        throw new \RuntimeException('Невалиден SSH порт.');
                    }
                }

                /** Allow the port through the firewall. */
                $this->sshService->persistentSSH(
                    $vps,
                    "sudo -n ufw allow {$sshPort}/tcp"
                );

                /** Save the SSH port. */
                $userHosting->update([
                    'ssh_port' => $sshPort,
                ]);
            });

            return back()->with(
                'success',
                'SSH достъпът беше конфигуриран успешно.'
            );
        } catch (\Exception $exception) {

            report($exception);

            return back()->with(
                'error',
                'Възникна грешка при конфигурирането на SSH достъпа.'
            );
        }
    }


    /**
     * Update the SSH password for the selected hosting instance.
     *
     * @param Request $request
     * @param UserHosting $userHosting
     * @return RedirectResponse
     */
    public function updateSSHPassword(
        Request $request,
        UserHosting $userHosting
    ): RedirectResponse {


        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'max:128',
                'confirmed',
                'not_regex:/[\r\n\x00]/',
            ],
        ]);

        try {

            if ($userHosting->ssh_port === null) {
                throw new \RuntimeException('SSH достъпът не е активиран.');
            }

            $vps = $userHosting->vps;

            $containerName = escapeshellarg($userHosting->container_name);

            /** Update the password inside the container. */
            $this->sshService->persistentPhpMyAdminSSH(
                $vps,
                "sudo -n lxc exec {$containerName} --mode=non-interactive -- chpasswd",
                "ubuntu:" . $validated['password'] . "\n"
            );

            return back()->with(
                'success',
                'SSH паролата беше променена успешно.'
            );
        } catch (\Exception $exception) {

            report($exception);

            return back()->with(
                'error',
                'Възникна грешка при промяната на SSH паролата.'
            );
        }
    }

    /*
     * Retrieve all websites belonging to the authenticated user,
     * including the hosting account and hosting plan associated
     * with each website.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $hostings = UserHosting::with(['hostingPlan', 'websites.domain'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $hasHosting = $this->hostingService->userHasHosting();

        return view('Backend.websites.Index', [
            'hostings' => $hostings,
            'hasHosting' => $hasHosting,
        ]);
    }

    /**
     * Show a specific domain.
     *
     * @param string $domainName
     */
    public function show(string $domainName)
    {
        $domain = Domain::where('domain_name', $domainName)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $domainTransfer = DomainTransfer::where('domain_name', $domainName)
            ->where('user_id', Auth::id())
            ->first();

        $transferMessage = null;

        switch ($domainTransfer?->status) {

            case DomainTransfer::STATUS_PENDING_TRANSFER:
                $transferMessage = 'Трансферът на вашия домейн все още е в процес на обработка.';
                break;

            case DomainTransfer::STATUS_COMPLETED:
                $transferMessage = 'Трансферът на вашия домейн беше завършен успешно.';
                break;
        }

        return view('Backend.websites.show', [
            'website' => $domain,
            'transferMessage' => $transferMessage,
        ]);
    }

    /**
     * Show the PHP configuration.
     *
     * @param string $domainName
     */
    public function phpConfig(string $domainName)
    {
        $website = UserWebsite::with(['domain', 'userHosting.vps'])
            ->where('user_id', Auth::id())
            ->whereHas('domain', fn($query) => $query->where('domain_name', $domainName))
            ->whereHas('userHosting', fn($query) => $query->where('user_id', Auth::id())->where('status', 'active'))
            ->firstOrFail();

        $userHosting = $website->userHosting;

        abort_unless($userHosting->vps && $userHosting->container_name, 404);

        $command = 'sudo -n lxc exec ' . escapeshellarg($userHosting->container_name)
            . ' -- php -r ' . escapeshellarg('echo PHP_MAJOR_VERSION . "." . PHP_MINOR_VERSION;');

        $currentVersion = trim($this->sshService->persistentSSH($userHosting->vps, $command));

        return view('Backend.websites.php-configuration', [
            'website' => $website->domain,
            'userHosting' => $userHosting,
            'currentVersion' => $currentVersion,
        ]);
    }


    /**
     * Update the PHP configuration of the hosting container.
     *
     * @param Request $request
     * @param UserHosting $userHosting
     */
    public function updatePhpConfig(Request $request, UserHosting $userHosting)
    {
        $validated = $request->validate([
            'php_version' => ['required', 'string', 'regex:/^\d+\.\d+$/'],
        ]);

        $userHosting->load('vps');



        try {
            $this->sshService->updatePhpVersion($userHosting, $validated['php_version']);

            return back()->with('success', 'PHP version has been successfully updated to ' . $validated['php_version'] . '.');
        } catch (\Throwable $e) {

            Log::error('Unable to update PHP version.', [
                'hosting_id' => $userHosting->id,
                'container_name' => $userHosting->container_name,
                'php_version' => $validated['php_version'],
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Unable to update the PHP version. Please contact support.');
        }
    }

    /**
     * Show the website file manager.
     *
     * @param string $domainName
     * @param string|null $path
     */
    public function showFileManager(string $domainName, ?string $path = null)
    {

        $website = UserWebsite::with(['domain', 'userHosting.vps'])
            ->where('user_id', Auth::id())
            ->whereHas('domain', function ($query) use ($domainName) {
                $query->where('domain_name', $domainName)
                    ->where('user_id', Auth::id());
            })
            ->whereHas('userHosting', function ($query) {
                $query->where('user_id', Auth::id())
                    ->where('status', 'active');
            })
            ->firstOrFail();

        $rootPath = "/home/ubuntu/domains/{$website->domain->domain_name}/public_html";

        $files = $this->sshService->getDirectoryContents($website, $path);

        $currentPath = trim($path ?? '', '/');
        $parentPath = $currentPath !== '' ? dirname($currentPath) : null;

        if ($parentPath === '.') {
            $parentPath = '';
        }

        // Generate directory breadcrumbs.
        $breadcrumbs = [];
        $breadcrumbPath = '';

        foreach (explode('/', $currentPath) as $segment) {
            if ($segment === '') {
                continue;
            }

            $breadcrumbPath = $breadcrumbPath === ''
                ? $segment
                : "{$breadcrumbPath}/{$segment}";

            $breadcrumbs[] = [
                'name' => $segment,
                'path' => $breadcrumbPath,
            ];
        }

        return view('Backend.websites.files', [
            'website' => $website,
            'domain' => $website->domain,
            'files' => $files,
            'rootPath' => $rootPath,
            'currentPath' => $currentPath,
            'parentPath' => $parentPath,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    /**
     * Show the content of a website file.
     *
     * @param Request $request
     * @param string $domainName
     */
    public function showFileContent(Request $request, string $domainName)
    {

        $path = $request->query('path');

        $website = UserWebsite::with(['domain', 'userHosting.vps'])
            ->where('user_id', Auth::id())
            ->whereHas('domain', function ($query) use ($domainName) {
                $query->where('domain_name', $domainName)
                    ->where('user_id', Auth::id());
            })
            ->whereHas('userHosting', function ($query) {
                $query->where('user_id', Auth::id())
                    ->where('status', 'active');
            })
            ->firstOrFail();

        $fileContent = $this->sshService->getFileContent($website, $path);

        $segments = explode('/', $path);
        $fileName = array_pop($segments);

        $breadcrumbs = [];
        $directoryPath = '';

        foreach ($segments as $segment) {
            $directoryPath = ltrim($directoryPath . '/' . $segment, '/');

            $breadcrumbs[] = [
                'name' => $segment,
                'path' => $directoryPath,
            ];
        }

        return view('Backend.websites.file-content', [
            'website' => $website,
            'domain' => $website->domain,
            'fileContent' => $fileContent,
            'currentPath' => $path,
            'breadcrumbs' => $breadcrumbs,
            'fileName' => $fileName,
        ]);
    }

    /**
     * Connect an available domain to an empty website.
     *
     * @param Request $request
     * @param UserHosting $userHosting
     */
    public function connectEmptyWebsite(Request $request, UserHosting $userHosting): RedirectResponse
    {
        $request->validate([
            'domain' => ['required', 'integer']
        ]);

        $domain = Domain::where([
            'id' => $request->domain,
            'user_id' => Auth::id(),
            'is_active' => true,
        ])->firstOrFail();

        if ($domain->is_used) {
            return back()->with('error', 'Този домейн вече е свързан с уебсайт.');
        }

        $domain->domain_name = strtolower(preg_replace('/\s+/', '', $domain->domain_name));

        if (!filter_var($domain->domain_name, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return back()->with('error', 'Невалидно име на домейн.');
        }

        // Configure Apache inside the hosting container.
        if (!$this->sshService->configureApache($domain->domain_name, $userHosting)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на Apache.'
            );
        }

        // Configure Nginx on the VPS.
        if (!$this->sshService->configureNginx($domain->domain_name, $userHosting)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на Nginx.'
            );
        }

        // Assign the necessary Name.com nameservers.
        if (!$this->dnsService->assignNameservers($domain->domain_name)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на неймсървърите.'
            );
        }

        // Assign the necessary DNS records.
        if (!$this->dnsService->assignNecessaryDNSRecords($domain->domain_name, $userHosting->vps)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на DNS записите.'
            );
        }

        DB::transaction(function () use ($domain, $userHosting) {
            UserWebsite::create([
                'user_id' => Auth::id(),
                'domain_id' => $domain->id,
                'user_hosting_id' => $userHosting->id,
                'type' => UserWebsite::TYPE_CUSTOM,
                'status' => UserWebsite::STATUS_ACTIVE,
            ]);

            $domain->update(['is_used' => true]);
        });

        // Wait for DNS propagation and generate the SSL certificate.
        ConfigureWebsite::dispatch($domain->domain_name, $userHosting->vps);

        return back()->with(
            'success',
            'Уебсайтът е конфигуриран успешно. Изчаква се активирането на SSL сертификата.'
        );
    }


    /**
     * Connect an available domain and install a WordPress website.
     *
     * @param Request $request
     * @param UserHosting $userHosting
     * @return RedirectResponse
     */
    public function connectWordPressWebsite(
        Request $request,
        UserHosting $userHosting
    ): RedirectResponse {
        $request->validate([
            'domain' => ['required', 'integer'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string', 'min:8', 'max:128'],
            'language' => ['required', 'in:en_US'],
        ]);

        abort_unless(
            $userHosting->user_id === Auth::id() &&
                $userHosting->status === 'active',
            403
        );

        $domain = Domain::where([
            'id' => $request->domain,
            'user_id' => Auth::id(),
            'is_active' => true
        ])->firstOrFail();

        if ($domain->is_used) {
            return back()->with(
                'errorConfig',
                'Този домейн вече е свързан с уебсайт.'
            );
        }

        $domain->domain_name = strtolower(
            preg_replace('/\s+/', '', $domain->domain_name)
        );

        if (!filter_var($domain->domain_name, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return back()->with(
                'errorConfig',
                'Невалидно име на домейн.'
            );
        }

        // Configure Apache inside the hosting container.
        if (!$this->sshService->configureApache($domain->domain_name, $userHosting)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на Apache.'
            );
        }

        // Install WordPress inside the hosting container.
        try {
            $database = $this->sshService->installWordPress(
                $domain->domain_name,
                $userHosting,
                $request->admin_email,
                $request->admin_password,
            );
        } catch (\RuntimeException $exception) {
            dd($exception);
            return back()->with(
                'errorConfig',
                'Възникна грешка при инсталирането на WordPress.'
            );
        }

        // Configure Nginx on the VPS.
        if (!$this->sshService->configureNginx($domain->domain_name, $userHosting)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на Nginx.'
            );
        }

        // Assign the necessary Name.com nameservers.
        if (!$this->dnsService->assignNameservers($domain->domain_name)) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на неймсървърите.'
            );
        }

        // Assign the necessary DNS records.
        if (!$this->dnsService->assignNecessaryDNSRecords(
            $domain->domain_name,
            $userHosting->vps
        )) {
            return back()->with(
                'errorConfig',
                'Възникна грешка при конфигурирането на DNS записите.'
            );
        }

        DB::transaction(function () use ($domain, $userHosting, $database) {
            $website = UserWebsite::create([
                'user_id' => Auth::id(),
                'domain_id' => $domain->id,
                'user_hosting_id' => $userHosting->id,
                'type' => UserWebsite::TYPE_WORDPRESS,
                'status' => UserWebsite::STATUS_ACTIVE,
            ]);

            // Register the WordPress database inside HostFOX.
            UserDatabase::create([
                'user_id' => Auth::id(),
                'user_website_id' => $website->id,
                'database_name' => $database['database_name'],
                'database_username' => $database['database_username'],
                'database_password' => $database['database_password'],
            ]);

            $domain->update(['is_used' => true]);
        });

        // Wait for DNS propagation and generate the SSL certificate.
        ConfigureWebsite::dispatch(
            $domain->domain_name,
            $userHosting->vps
        );

        return back()->with(
            'success',
            'WordPress е инсталиран успешно. Изчаква се активирането на SSL сертификата.'
        );
    }
}
