<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\VPS;
use App\Services\Admin\VPSService;
use Illuminate\Http\Request;

class VPSAdminController extends Controller
{

    /**
     * Inject the Stripe service.
     */
    public function __construct(private VPSService $vpsService) {}

    /**
     * Show all VPS servers.
     */
    public function index()
    {
        $vpsServers = VPS::query()
            ->withCount('hostingAccounts')
            ->withSum([
                'hostingAccounts as allocated_gb' => function ($query) {
                    $query->whereNull('resources_deleted_at');
                },
            ], 'storage_gb')
            ->latest()
            ->paginate(10);

        return view('admin.VPS.Index', compact('vpsServers'));
    }

    /**
     * Store a new VPS server.
     *
     * @param Request $request
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'host' => ['required', 'string', 'max:255', 'unique:vps,host'],
            'port' => ['required', 'integer', 'between:1,65535'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'capacity_gb' => ['required', 'integer', 'min:1'],
        ]);

        $vps = new VPS($validated);

        try {

            $availableStorage = $this->vpsService->getAvailableStorage($vps);

        } catch (\RuntimeException $exception) {
            return back()->withErrors(['host' => $exception->getMessage()])->withInput($request->except('password'));
        }

        if ($validated['capacity_gb'] > $availableStorage) {
            return back()->withErrors([
                'capacity_gb' => "Няма достатъчно дисково пространство. Налични: {$availableStorage} GB."
            ])->withInput($request->except('password'));
        }

        // Save the VPS only after successful validation.
        $vps->save();

        return back()->with('success', 'VPS сървърът беше добавен успешно.');
    }
}
