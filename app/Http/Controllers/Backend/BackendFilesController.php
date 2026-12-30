<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\UserWebsite;
use App\Services\Dashboard\FilesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BackendFilesController extends Controller
{
    public function __construct(
        private readonly FilesService $filesService
    ) {}

    /**
     * Create a new file.
     */
    public function createFile(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'directory' => ['required', 'string', 'max:4096'],
            'name' => ['required', 'string', 'max:255', 'not_in:.,..', 'regex:/^[^\/\x00-\x1F\x7F]+$/'],
        ]);

        $website = $this->getWebsite($domainName);

        try {

            $this->filesService->createFile(
                $website,
                $validated['directory'],
                $validated['name']
            );

            Cache::forget("file-manager:{$website->id}:{$website->user_hosting_id}:directories");

            return response()->json([
                'success' => true,
                'message' => 'The file was created successfully.',
                'redirect' => route('backend.files.show', [
                    'domainName' => $domainName,
                    'path' => $validated['directory'] === '.' ? null : $validated['directory'],
                ]),
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Unable to create file.', [
                'website_id' => $website->id,
                'directory' => $validated['directory'],
                'name' => $validated['name'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create the file.',
            ], 500);
        }
    }

    /**
     * Save the content of a file.
     */
    public function saveFile(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:4096'],
            'content' => ['present', 'nullable', 'string', 'max:43692'],
        ]);

        $website = $this->getWebsite($domainName);

        $content = base64_decode($validated['content'] ?? '', true);

        if ($content === false || strlen($content) > 32768) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid content or file exceeds 32 KB.',
            ], 422);
        }

        try {

            $this->filesService->saveFile(
                $website,
                $validated['path'],
                $content
            );

            return response()->json([
                'success' => true,
                'message' => 'File deployed successfully.',
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Unable to save file.', [
                'website_id' => $website->id,
                'path' => $validated['path'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to save the file.',
            ], 500);
        }
    }

    /**
     * Delete an existing file.
     *
     * @param Request $request
     * @param string $domainName
     */
    public function deleteFile(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:4096', 'not_in:.,..'],
        ]);

        $website = $this->getWebsite($domainName);

        try {

            $this->filesService->deleteFile($website, $validated['path']);

            Cache::forget("file-manager:{$website->id}:{$website->user_hosting_id}:directories");

            return response()->json([
                'success' => true,
                'message' => 'The file was deleted successfully.',
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Unable to delete file.', [
                'website_id' => $website->id,
                'path' => $validated['path'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to delete the file.',
            ], 500);
        }
    }

    /**
     * Rename a file or directory inside a website.
     *
     * @param Request $request
     * @param string $domainName
     *
     * @return JsonResponse
     */
    public function renameFolderOrFile(Request $request, string $domainName): JsonResponse
    {
        $validated = $request->validate([
            'path' => [
                'required',
                'string',
                'max:4096',
                'not_in:.,..',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                'not_in:.,..',
                'regex:/^[^\/\x00-\x1F\x7F]+$/',
            ],
        ]);

        $website = $this->getWebsite($domainName);

        try {

            $this->filesService->renameFolderOrFile(
                $website,
                $validated['path'],
                $validated['name']
            );

            Cache::forget(
                "file-manager:{$website->id}:{$website->user_hosting_id}:directories"
            );

            return response()->json([
                'success' => true,
                'message' => 'Преименуването беше извършено успешно.',
            ]);
        } catch (RuntimeException $exception) {

            Log::error('Unable to rename file or directory.', [
                'website_id' => $website->id,
                'path' => $validated['path'],
                'name' => $validated['name'],
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Възникна грешка при преименуването.',
            ], 500);
        }
    }



    /**
     * Retrieve the authenticated user's website.
     */
    private function getWebsite(string $domainName): UserWebsite
    {
        return UserWebsite::with(['domain', 'userHosting.vps'])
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
    }

    /**
     * Upload a file to the selected directory.
     *
     * @param Request $request
     * @param string $domainName
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadFile(Request $request, string $domainName)
    {
        $validated = $request->validate([
            'directory' => ['required', 'string', 'max:4096'],
            'file' => ['required', 'file', 'max:102400'],
        ]);

        $website = $this->getWebsite($domainName);

        try {

            $this->filesService->uploadFile(
                $website,
                $validated['directory'],
                $request->file('file')
            );

            Cache::forget("file-manager:{$website->id}:{$website->user_hosting_id}:directories");

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully.',
            ]);
        } catch (\Throwable $e) {

            Log::error('File upload failed.', [
                'website_id' => $website->id,
                'directory' => $validated['directory'],
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to upload the file.',
                'debug' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
