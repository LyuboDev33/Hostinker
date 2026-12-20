<?php

namespace App\Services\Payments;

use App\Jobs\AssignContainerStaticIp;
use App\Jobs\CreateHostingContainer;
use App\Models\Admin\HostingPlan;
use App\Models\UserHosting;
use App\Services\Admin\VPSService;
use App\Services\Dashboard\DatabaseService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Str;
use Throwable;

class HostingPaymentService
{

    public function __construct(
        private VPSService $vpsService,
        private DatabaseService $databaseService
    ) {}

    /**
     * Return the global Stripe client.
     *
     * @return \Stripe\StripeClient
     */
    private function stripe(): \Stripe\StripeClient
    {
        return new \Stripe\StripeClient(env('STRIPE_SECRET'));
    }

    /**
     * Create a new Stripe Checkout subscription.
     *
     * The requested price must exist in Stripe and belong to
     * an active hosting plan in the platform.
     *
     * @param Request $request
     * @param string $priceId
     * @param string $plan
     * @return mixed
     */
    public function createSubscription(Request $request, string $priceId, string $plan)
    {
        if (! $request->user()) {
            return redirect()
                ->route('pricing')
                ->with(
                    'needToBeLogged',
                    'Трябва да сте регистрирани в системата'
                );
        }

        if (! $this->validateId($priceId)) {
            return redirect()->route('subscription.fail');
        }

        $hostingPlan = HostingPlan::query()
            ->where('stripe_price', $priceId)
            ->where('is_active', true)
            ->first();


        if (! $hostingPlan) {
            return redirect()
                ->route('pricing')
                ->with(
                    'paymentPlansFailed',
                    'Избраният хостинг план не е наличен.'
                );
        }

        /** This method checks whether there is available VPS space
         *  If there is no space, this methods throws an exception
         */
        try {
            $this->vpsService->findAvailableVPS($hostingPlan->storage_gb);
        } catch (\RuntimeException $e) {
            return back()->with('errorNonEnoughSpace', $e->getMessage());
        }


        $subscriptionName = 'hosting_' . Str::uuid();

        return $request->user()
            ->newSubscription($subscriptionName, $priceId)
            ->checkout([
                'success_url' => route('subscription.verify') . '?session_id={CHECKOUT_SESSION_ID}',

                'cancel_url' => route('subscription.fail'),

                'metadata' => [
                    'type' => 'hosting_subscription',
                    'category' => 'hosting',
                    'hosting_plan_id' => (string) $hostingPlan->id,
                    'user_id' => (string) $request->user()->id,
                    'subscription_name' => $subscriptionName,
                ],
            ]);
    }

    /**
     * Verify the Stripe Checkout session and create
     * the corresponding hosting account along with the LXD container on the machine.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function verifySubscription(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            throw new AuthenticationException(
                'Трябва да влезете в профила си.'
            );
        }

        $stripe = $this->stripe();

        $checkoutSession = $stripe->checkout->sessions->retrieve($request->input('session_id'));

        /** We implement all the logic only if the status is paid */
        if ($checkoutSession->payment_status !== 'paid') {
            return redirect()->route('subscription.fail');
        }

        $subscriptionId = $checkoutSession->subscription;

        if (! $subscriptionId) {
            return redirect()->route('subscription.fail');
        }

        $stripeSubscription = $stripe->subscriptions->retrieve($subscriptionId);

        $subscriptionItem = $stripeSubscription->items->data[0] ?? null;

        if (! $subscriptionItem) {
            return redirect()->route('subscription.fail');
        }

        $currentPriceId = $subscriptionItem->price->id;

        $hostingPlan = HostingPlan::where('stripe_price', $currentPriceId)->first();

        if (! $hostingPlan) {
            return redirect()->route('subscription.fail');
        }

        try {
            $vps = $this->vpsService->findAvailableVPS($hostingPlan->storage_gb);
        } catch (\RuntimeException $e) {
            return back()->with('errorNonEnoughSpace', $e->getMessage());
        }


        $schedule = $stripe->subscriptionSchedules->create([
            'from_subscription' => $stripeSubscription->id,
        ]);

        $stripe->subscriptionSchedules->update(
            $schedule->id,
            [
                'end_behavior' => 'release',

                'phases' => [
                    [
                        'items' => [
                            [
                                'price' => $hostingPlan->stripe_price,
                                'quantity' => 1,
                            ],
                        ],

                        'start_date' => $schedule->current_phase->start_date,
                        'end_date' => $schedule->current_phase->end_date,
                    ],
                    [
                        'items' => [
                            [
                                'price' => $hostingPlan->stripe_price_renewal,
                                'quantity' => 1,
                            ],
                        ],

                        'start_date' => $schedule->current_phase->end_date,

                        'duration' => [
                            'interval' => 'year',
                            'interval_count' => 1,
                        ],
                    ],
                ],

                'proration_behavior' => 'none',
            ]
        );


        $userHosting = UserHosting::create([
            'user_id' => $request->user()->id,
            'hosting_plan_id' => $hostingPlan->id,
            'vps_id' => $vps->id,
            'stripe_subscription_id' => $subscriptionId,
            'storage_gb' => $hostingPlan->storage_gb,
            'starts_at' => now(),
            'last_paid_at' => now(),
            'expires_at' => now()->addYear(),
            'status' => UserHosting::STATUS_PENDING,
        ]);


        $userHosting->update([
            'container_name' => 'hosting-user-' . $userHosting->id,
        ]);

        /** This method puts the procedure of creating the container and making the IP static in the background */
        Bus::chain([
            new CreateHostingContainer($vps, $userHosting->container_name, $hostingPlan->storage_gb),
            new AssignContainerStaticIp($vps, $userHosting->container_name),
            function () use ($userHosting) {
                UserHosting::where('id', $userHosting->id)
                    ->where('status', UserHosting::STATUS_PENDING)
                    ->update(['status' => UserHosting::STATUS_ACTIVE]);
            },
        ])->dispatch();


        return redirect()->route('backend.websites.index');
    }

    /**
     * Validate that the provided Stripe Price ID exists
     * and represents an active recurring price.
     *
     * @param string $priceId
     * @return bool
     */
    private function validateId(string $priceId): bool
    {
        try {
            $price = $this->stripe()->prices->retrieve($priceId);

            return $price->active === true && $price->type === 'recurring';
        } catch (Throwable $exception) {
            return false;
        }
    }
}
