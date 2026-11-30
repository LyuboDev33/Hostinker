<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\UserHosting;
use App\Services\Dashboard\StripeHostingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Stripe\Exception\ApiErrorException;

class BackendHostingController extends Controller
{
    public function __construct(
        private readonly StripeHostingService $stripeHostingService
    ) {}

    /**
     * Display all hosting plans belonging to the authenticated user.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $hostingPlans = UserHosting::query()
            ->with('hostingPlan')
            ->where('user_id', $request->user()->id)
            ->where('status', '!=', UserHosting::STATUS_DELETED)
            ->orderByDesc('id')
            ->get();

        $activeHostingCount = $hostingPlans
            ->where('status', UserHosting::STATUS_ACTIVE)
            ->count();

        $hasActiveHosting = $activeHostingCount > 0;

        $totalHostingCount = $hostingPlans->count();

        $totalStorageGb = $hostingPlans->sum('storage_gb');

        return view('Backend.Hosting.Index', compact(
            'hostingPlans',
            'hasActiveHosting',
            'activeHostingCount',
            'totalHostingCount',
            'totalStorageGb'
        ));
    }


    /**
     * Display information about a specific hosting plan
     * and its associated Stripe subscription.
     *
     * @param Request $request
     * @param int $id
     * @return View
     */
    public function show(Request $request, int $id): View
    {
        $hosting = UserHosting::query()
            ->with('hostingPlan')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        $subscription = null;
        $subscriptionError = null;

        try {
            $subscription = $this->stripeHostingService
                ->subscriptionInformation($request->user(), $id);
        } catch (ApiErrorException $exception) {

            report($exception);

            $subscriptionError = 'В момента не можем да заредим информацията за вашия абонамент. Моля, опитайте отново по-късно.';
        }

        // dd($subscription);

        return view('Backend.hosting.Show', [
            'hosting' => $hosting,
            'subscription' => $subscription,
            'subscriptionError' => $subscriptionError,
        ]);
    }

    /**
     * Cancel the hosting subscription at the end
     * of the current billing period.
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function cancel(Request $request, int $id): RedirectResponse
    {
        return $this->stripeHostingService->cancelSubscription($request, $id);
    }
}
