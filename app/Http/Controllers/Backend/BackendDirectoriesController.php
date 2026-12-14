<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\UserWebsite;
use App\Services\Dashboard\DirectoriesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BackendDirectoriesController extends Controller
{
    public function __construct(
        private readonly DirectoriesService $directoriesService
    ) {}

    /**
     * Create a directory inside a website.
     *
     * @param Request $request
     * @param string $domainName
     */
    public function createDirectory(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'directory' => ['required', 'string', 'max:4096'],
            'name' => ['required', 'string', 'max:255', 'not_in:.,..', 'regex:/^[^\/\x00-\x1F\x7F]+$/'],
        ]);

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

        try {
            $this->directoriesService->createDirectory(
                $website,
                $validated['directory'],
                $validated['name']
            );

            $cacheKey = "file-manager:{$website->id}:{$website->user_hosting_id}:directories";

            Cache::forget($cacheKey);

            $redirectUrl = route('backend.files.show', [
                'domainName' => $website->domain->domain_name,
                'path' => $validated['directory'] === '.'
                    ? null
                    : $validated['directory'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Папката беше създадена успешно.',
                'redirect' => $redirectUrl,
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Failed to create website directory.', [
                'website_id' => $website->id,
                'directory' => $validated['directory'],
                'name' => $validated['name'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Възникна грешка при създаването на папката.',
            ], 500);
        }
    }


    public function deleteDirectory(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'directory' => ['required', 'string', 'max:4096', 'not_in:.,..'],
        ]);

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

        try {

            $this->directoriesService->deleteDirectory($website, $validated['directory']);

            Cache::forget("file-manager:{$website->id}:{$website->user_hosting_id}:directories");

            return response()->json([
                'success' => true,
                'message' => 'The directory was deleted successfully.',
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Unable to delete directory.', [
                'website_id' => $website->id,
                'directory' => $validated['directory'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete the directory.',
            ], 500);
        }
    }
}
