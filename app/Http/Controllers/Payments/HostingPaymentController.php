<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Services\Payments\HostingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class HostingPaymentController extends Controller
{
    /**
     * Inject the Stripe service.
     */
    public function __construct(private HostingPaymentService $hostingPaymentService)
    {
    }

    /**
     * Verify a successful Stripe Checkout payment.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function verifySubscription(Request $request)
    {
        return $this->hostingPaymentService->verifySubscription($request);
    }

    /**
     * Create a new Stripe subscription.
     *
     * @param Request $request
     * @param string $priceId
     * @param string $plan
     * @return Response
     */
    public function createSubscription(Request $request, string $priceId, string $plan)
    {
        return $this->hostingPaymentService->createSubscription($request, $priceId, $plan);
    }

    /**
     * Show the payment failed page.
     *
     * @return  \Illuminate\View\View
     */
    public function fail()
    {
        return view('errors.SubscriptionFailed');
    }
}
