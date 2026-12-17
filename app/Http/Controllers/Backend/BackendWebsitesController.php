<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Jobs\ConfigureWebsite;
use App\Models\Dashboard\UserWebsite;
use App\Models\Domain;
use App\Models\UserHosting;
use App\Services\Admin\SSHService;
use App\Services\DNSService;
use App\Services\HostingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BackendWebsitesController extends Controller
{
    public function __construct(
        private SSHService $sshService,
        private HostingService $hostingService,
        private DNSService $domainService
    ) {}


    public function createWebsiteView(UserHosting $userHosting)
    {

        $availableDomains = Domain::where([
            'user_id' => Auth::id(),
            'status' => Domain::STATUSES['active'],
            'is_used' => false,
        ])->get();

        return view('Backend.websites.create-website', [
            'availableDomains' => $availableDomains,
            'userHosting' => $userHosting,
        ]);
    }

    public function createWordPressView(UserHosting $userHosting)
    {
        abort_unless($userHosting->user_id === Auth::id(), 403);
        abort_unless($userHosting->status === UserHosting::STATUS_ACTIVE, 403);

        $availableDomains = Domain::where([
            'user_id' => Auth::id(),
            'status' => Domain::STATUSES['active'],
            'is_used' => false,
        ])->get();

        return view('Backend.websites.create-website', [
            'availableDomains' => $availableDomains,
            'userHosting' => $userHosting,
        ]);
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

        return view('Backend.websites.show', [
            'website' => $domain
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

        $rootPath = "/home/domains/{$website->domain->domain_name}/public_html";

        $cacheKey = "file-manager:{$website->id}:{$website->user_hosting_id}:directories";

        $files = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($website) {
            return $this->sshService->getDirectoryContents($website);
        });

        if ($path !== null) {
            $path = trim($path, '/');

            $directoryExists = collect($files[dirname($path)] ?? [])
                ->contains(function ($item) use ($path) {
                    return $item['type'] === 'directory'
                        && $item['relative_path'] === $path;
                });

            abort_unless($directoryExists, 404);
        }

        foreach ($files as &$group) {
            foreach ($group as &$item) {
                $item['is_open'] = $item['type'] === 'directory'
                    && $path !== null
                    && ($path === $item['relative_path'] || str_starts_with($path, $item['relative_path'] . '/'));
            }

            unset($item);
        }

        unset($group);

        return view('Backend.websites.files', [
            'website' => $website,
            'domain' => $website->domain,
            'files' => $files,
            'rootPath' => $rootPath,
        ]);
    }

    /**
     * Show the content of a website file.
     *
     * @param string $domainName
     * @param string $path
     */
    public function showFileContent(string $domainName, string $path)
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
     */
    public function connectEmptyWebsite(Request $request, UserHosting $userHosting): RedirectResponse
    {
        abort_unless($userHosting->user_id === Auth::id(), 403);
        abort_unless($userHosting->status === UserHosting::STATUS_ACTIVE, 403);

        $request->validate([
            'domain' => ['required', 'integer']
        ]);

        $domain = Domain::where([
            'id' => $request->domain,
            'user_id' => Auth::id(),
            'status' => Domain::STATUSES['active']
        ])->firstOrFail();

        if ($domain->is_used) {
            return back()->with('error', 'Този домейн вече е свързан с уебсайт.');
        }

        $domain->domain_name = strtolower(preg_replace('/\s+/', '', $domain->domain_name));

        if (!filter_var($domain->domain_name, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)) {
            return back()->with('error', 'Invalid domain name.');
        }

        // Configure Apache inside the hosting container.
        $this->sshService->configureApache($domain->domain_name, $userHosting);

        // Configure Nginx on the VPS.
        $this->sshService->configureNginx($domain->domain_name, $userHosting);

        // Assign the necessary DNS records.
        $this->domainService->assignNecessaryDNSRecords($domain->domain_name, $userHosting->vps);

        DB::transaction(function () use ($domain, $userHosting) {
            UserWebsite::create([
                'user_id' => Auth::id(),
                'domain_id' => $domain->id,
                'user_hosting_id' => $userHosting->id,
                'type' => UserWebsite::TYPE_CUSTOM,
                'status' => UserWebsite::STATUS_PENDING,
            ]);

            $domain->update(['is_used' => true]);
        });

        // Wait for DNS propagation and generate the SSL certificate.
        ConfigureWebsite::dispatch($domain->domain_name, $userHosting->vps);

        return back()->with('success', 'Уебсайтът е конфигуриран успешно. Изчаква се активирането на SSL сертификата.');
    }
}
