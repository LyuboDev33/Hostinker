<?php

namespace App\Services\Payments;

use App\Models\Admin\HostingPlan;
use App\Models\User;
use App\Models\UserHosting;
use App\Services\LXDContainerService;
use App\Services\VPSService;
use Carbon\Carbon;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class HostingPaymentService
{

    public function __construct(
        private VPSService $vpsService,
        private LXDContainerService $lxdContainerService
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
            'status' => 'pending',
        ]);


        $userHosting->update([
            'container_name' => 'hosting-' . $userHosting->id,
        ]);

        $this->lxdContainerService->createContainer($vps, $userHosting->container_name, $hostingPlan->storage_gb);

        return redirect()->route('hosting.shared');
    }

    /**
     * Cancel a specific hosting subscription at the end
     * of its current billing period.
     *
     * Only the owner of the hosting account can cancel
     * its associated Stripe subscription.
     *
     * @param Request $request
     * @param int $hostingId
     * @return RedirectResponse
     */
    public function cancelSubscription(Request $request, int $hostingId): RedirectResponse
    {
        if (! $request->user()) {
            throw new AuthenticationException(
                'Трябва да влезете в профила си.'
            );
        }

        $hosting = UserHosting::query()
            ->where('id', $hostingId)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if (! $hosting->stripe_subscription_id) {
            return redirect()
                ->route('subscription.index')
                ->with(
                    'error_noSubscription',
                    'Нямате активен абонамент.'
                );
        }

        try {
            $stripe = $this->stripe();

            $stripe->subscriptions->update(
                $hosting->stripe_subscription_id,
                [
                    'cancel_at_period_end' => true,
                ]
            );

            return redirect()
                ->route('subscription.index')
                ->with(
                    'success',
                    'Абонаментът ще бъде прекратен в края на текущия период.'
                );
        } catch (Throwable $exception) {

            report($exception);

            return redirect()
                ->route('subscription.index')
                ->with(
                    'error',
                    'Възникна грешка при анулиране на абонамента.'
                );
        }
    }

    /**
     * Retrieve Stripe subscription information for a specific
     * hosting account belonging to the authenticated user.
     *
     * @param User $user
     * @param int $hostingId
     * @return array
     */
    public function subscriptionInformation(User $user, int $hostingId): array
    {
        $hosting = UserHosting::query()
            ->where('id', $hostingId)
            ->where('user_id', $user->id)
            ->with('hostingPlan')
            ->firstOrFail();

        if (! $hosting->stripe_subscription_id) {
            return [
                'has_subscription' => false,
                'message' => 'Нямате активен абонаментен план в момента.',
            ];
        }

        $stripeSubscription = $this->stripe()->subscriptions->retrieve(
            $hosting->stripe_subscription_id
        );

        $subscriptionItem = $stripeSubscription->items->data[0] ?? null;

        $price = $subscriptionItem?->price;

        $interval =         $price?->recurring?->interval;
        $intervalCount =    $price?->recurring?->interval_count ?? 1;
        $startedAt =        Carbon::createFromTimestamp($stripeSubscription->start_date);
        $currentPeriodEnd = $subscriptionItem?->current_period_end;
        $endsAt = $stripeSubscription->cancel_at_period_end ? $stripeSubscription->cancel_at : null;

        $isCancelledButActive =
            $stripeSubscription->cancel_at_period_end === true
            && $stripeSubscription->status === 'active';

        return [
            'has_subscription' => true,
            'hosting_id' => $hosting->id,
            'hosting_plan_id' => $hosting->hosting_plan_id,
            'name' => $hosting->hostingPlan?->name,
            'stripe_subscription_id' => $hosting->stripe_subscription_id,
            'status' => $stripeSubscription->status,
            'active' => $stripeSubscription->status === 'active',
            'started_at' => $startedAt->format('d.m.Y'),
            'interval' => $intervalCount . ' ' . $interval,
            'cancel_at_period_end' => $stripeSubscription->cancel_at_period_end,

            'cancelled_at' => $stripeSubscription->canceled_at
                ? Carbon::createFromTimestamp(
                    $stripeSubscription->canceled_at
                )->format('d.m.Y')
                : null,

            'ends_at' => $endsAt
                ? Carbon::createFromTimestamp($endsAt)->format('d.m.Y')
                : null,

            'current_period_end' => $currentPeriodEnd
                ? Carbon::createFromTimestamp(
                    $currentPeriodEnd
                )->format('d.m.Y')
                : null,

            'storage_gb' => $hosting->storage_gb,

            'message' => $isCancelledButActive && $endsAt
                ? 'В случай, че спрете абонамента си, все още ще имате достъп до системата до '
                . Carbon::createFromTimestamp($endsAt)->format('d.m.Y')
                : null,
        ];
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

            return $price->active === true
                && $price->type === 'recurring';
        } catch (Throwable $exception) {
            return false;
        }
    }
}
