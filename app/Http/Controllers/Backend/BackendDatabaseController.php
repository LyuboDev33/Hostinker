<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\UserDatabase;
use App\Models\Dashboard\UserWebsite;
use App\Services\Admin\SSHService;
use App\Services\Dashboard\DatabaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class BackendDatabaseController extends Controller
{
    public function __construct(
        private readonly DatabaseService $databaseService,
        private readonly SSHService $sshService
    ) {}


    /**
     * Show the database view.
     *
     * @param string $domainName
     */
    public function database(string $domainName)
    {
        $website = UserWebsite::with(['domain', 'databases'])
            ->where('user_id', Auth::id())
            ->whereRelation('domain', 'domain_name', $domainName)
            ->firstOrFail();

        return view('Backend.websites.databases', [
            'website' => $website->domain,
            'userWebsite' => $website,
            'databases' => $website->databases,
        ]);
    }


    /**
     * Retrieve the authenticated user's website.
     */
    private function getWebsite(string $domainName): UserWebsite
    {
        return UserWebsite::with(['domain', 'userHosting.vps'])
            ->where('user_id', Auth::id())
            ->whereRelation('domain', 'domain_name', $domainName)
            ->whereRelation('userHosting', 'user_id', Auth::id())
            ->whereRelation('userHosting', 'status', 'active')
            ->firstOrFail();
    }

    /**
     * Create a new MySQL database.
     */
    public function createDatabase(Request $request, string $domainName)
    {
        $website = $this->getWebsite($domainName);

        $userHosting = $website->userHosting;

        $validated = $request->validate([
            'database_name' => ['required', 'string', 'alpha_dash:ascii', 'regex:/\A[a-zA-Z0-9_]+\z/', 'max:40'],
            'database_username' => ['required', 'string', 'alpha_dash:ascii', 'regex:/\A[a-zA-Z0-9_]+\z/', 'max:16'],
            'database_password' => ['required', 'string', 'min:8', 'max:128'],
        ]);

        $databaseName = 'w' . $website->id . '_' . $validated['database_name'];
        $username = 'w' . $website->id . '_' . $validated['database_username'];

        $exists = $website->databases()
            ->where(function ($query) use ($databaseName, $username) {
                $query->where('database_name', $databaseName)
                    ->orWhere('database_username', $username);
            })
            ->exists();

        if ($exists) {
            return back()->with('error', 'Базата данни или потребителят вече съществува.');
        }


        try {

            $created = $this->databaseService->createDatabase(
                $userHosting,
                $databaseName,
                $username,
                $validated['database_password']
            );

            if (!$created) {
                return back()->with('error', 'Базата данни или потребителят не бяха създадени успешно на MySQL сървъра.');
            }

            $website->databases()->create([
                'user_id' => Auth::id(),
                'database_name' => $databaseName,
                'database_username' => $username,
                'database_password' => $validated['database_password'],
            ]);

            return back()->with('success', 'Базата данни беше създадена успешно.');
        } catch (Throwable $e) {

            Log::error('Database creation failed.', [
                'website_id' => $website->id,
                'database_name' => $databaseName,
            ]);

            return back()->with('error', 'Възникна грешка при създаването на базата данни.');
        }
    }

    /**
     * Update the MySQL database user's password.
     */
    public function updateDatabase(Request $request, string $domainName, UserDatabase $database)
    {
        $website = $this->getWebsite($domainName);

        abort_unless(
            $database->user_website_id === $website->id &&
                $database->user_id === Auth::id(),
            403
        );

        $validated = $request->validate([
            'database_password' => ['required', 'string', 'min:8', 'max:128'],
        ]);

        try {

            $this->databaseService->updateDatabase(
                $website->userHosting,
                $database->database_username,
                $validated['database_password']
            );

            $database->update([
                'database_password' => $validated['database_password'],
            ]);

            return back()->with('success', 'Паролата на базата данни беше обновена успешно.');
        } catch (Throwable $e) {

            Log::error('Database update failed.', [
                'database_id' => $database->id,
                'website_id' => $website->id,
            ]);

            return back()->with('error', 'Възникна грешка при обновяването на паролата.');
        }
    }

    /**
     * Delete the MySQL database and its user.
     */
    public function deleteDatabase(string $domainName, UserDatabase $database)
    {
        $website = $this->getWebsite($domainName);

        abort_unless(
            $database->user_website_id === $website->id &&
                $database->user_id === Auth::id(),
            403
        );

        try {

            $deleted = $this->databaseService->deleteDatabase(
                $website->userHosting,
                $database->database_name,
                $database->database_username
            );

            if (!$deleted) {
                return back()->with('error', 'Базата данни или потребителят не бяха изтрити успешно от MySQL сървъра.');
            }

            $database->delete();

            return back()->with('success', 'Базата данни и нейният потребител бяха изтрити успешно.');
        } catch (Throwable $e) {

            Log::error('Database deletion failed.', [
                'database_id' => $database->id,
                'website_id' => $website->id,
            ]);

            return back()->with('error', 'Възникна грешка при изтриването на базата данни.');
        }
    }

    /**
     * Automatically authenticate the user into phpMyAdmin.
     *
     * @param string $domainName
     * @param UserDatabase $database
     */
    public function phpMyAdmin(string $domainName, UserDatabase $database)
    {
        $website = $this->getWebsite($domainName);

        abort_unless(
            $database->user_website_id === $website->id &&
                $database->user_id === Auth::id(),
            403
        );

        $userHosting = $website->userHosting;

        $token = Str::random(64);

        $payload = json_encode([
            'token' => $token,
            'username' => $database->database_username,
            'password' => $database->database_password
        ], JSON_THROW_ON_ERROR);

        $command = 'sudo -n lxc exec ' .
            escapeshellarg($userHosting->container_name) .
            ' --mode=non-interactive -- runuser -u www-data -- php /usr/share/phpmyadmin/signon.php';

        $this->sshService->persistentPhpMyAdminSSH($userHosting->vps, $command, $payload);

        return redirect()->away(
            'https://dbmanager-phpmyadmin.hostfox.net/signon.php?' .
                http_build_query([
                    'token' => $token,
                    'container' => $userHosting->container_name
                ])
        );
    }
}
