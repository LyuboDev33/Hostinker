<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Models\UserHosting;
use Carbon\Carbon;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;


class StripeHostingService
{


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
            return back()->with(
                'error_noSubscription',
                'Нямате активен абонамент.'
            );
        }

        try {

            $stripe = $this->stripe();

            $subscription = $stripe->subscriptions->retrieve(
                $hosting->stripe_subscription_id
            );

            if (! in_array($subscription->status, [
                'active',
                'trialing',
                'past_due',
                'unpaid',
            ], true)) {
                return back()->with(
                    'error',
                    'Този абонамент не може да бъде прекратен.'
                );
            }

            if ($subscription->cancel_at_period_end || $subscription->cancel_at) {
                return back()->with(
                    'success',
                    'Вече сте заявили прекратяване на абонамента.'
                );
            }


            if ($subscription->schedule) {

                $schedule = $stripe->subscriptionSchedules->retrieve(
                    $subscription->schedule
                );

                $subscriptionItem = $subscription->items->data[0] ?? null;

                $currentPeriodEnd = $subscriptionItem?->current_period_end
                    ?? $subscription->current_period_end
                    ?? null;

                if (
                    $schedule->status !== 'active'
                    || ! $schedule->current_phase
                    || ! $subscriptionItem
                    || ! $currentPeriodEnd
                ) {
                    throw new \RuntimeException(
                        'Unable to determine the current subscription period.'
                    );
                }

                $stripe->subscriptionSchedules->update(
                    $schedule->id,
                    [
                        'end_behavior' => 'cancel',

                        'proration_behavior' => 'none',

                        'phases' => [
                            [
                                'items' => [
                                    [
                                        'price' => $subscriptionItem->price->id,
                                        'quantity' => $subscriptionItem->quantity ?? 1,
                                    ],
                                ],

                                'start_date' => $schedule->current_phase->start_date,

                                'end_date' => $currentPeriodEnd,

                                'proration_behavior' => 'none',
                            ],
                        ],
                    ]
                );
            } else {


                $stripe->subscriptions->update(
                    $subscription->id,
                    [
                        'cancel_at_period_end' => true,
                    ]
                );
            }

            return back()->with(
                'success',
                'Абонаментът ще бъде прекратен в края на текущия период.'
            );
        } catch (Throwable $exception) {

            report($exception);

            return back()->with(
                'error',
                'Възникна грешка при прекратяване на абонамента.'
            );
        }
    }

    /**
     * Retrieve subscription and billing information.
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
                'status' => null,
                'active' => false,
                'is_cancellation_scheduled' => false,
                'message' => 'Нямате активен абонаментен план в момента.',
            ];
        }

        $stripe = $this->stripe();
        $stripeSubscription = $stripe->subscriptions->retrieve($hosting->stripe_subscription_id);
        $subscriptionItem = $stripeSubscription->items->data[0] ?? null;
        $price = $subscriptionItem?->price;
        $interval = $price?->recurring?->interval;
        $intervalCount = $price?->recurring?->interval_count ?? 1;
        $status = $stripeSubscription->status;
        $isActive = $status === 'active';
        $currentPeriodEnd = $subscriptionItem?->current_period_end ?? $stripeSubscription->current_period_end ?? null;

        $isCancellationScheduled = ! in_array($status, ['canceled', 'incomplete_expired'], true)
            && empty($stripeSubscription->ended_at)
            && ($stripeSubscription->cancel_at_period_end || ! empty($stripeSubscription->cancel_at));

        $endsAt = $isCancellationScheduled ? ($stripeSubscription->cancel_at ?? $currentPeriodEnd) : null;
        $initialPayment = null;
        $nextPayment = null;

        try {
            $invoices = $stripe->invoices->all([
                'subscription' => $stripeSubscription->id,
                'status' => 'paid',
                'limit' => 100,
            ]);

            foreach ($invoices->autoPagingIterator() as $invoice) {
                if ($invoice->billing_reason === 'subscription_create') {
                    $initialPayment = number_format($invoice->amount_paid / 100, 2, '.', '') . ' ' . strtoupper($invoice->currency);
                    break;
                }
            }
        } catch (\Stripe\Exception\ApiErrorException $exception) {
            report($exception);
        }

        if (in_array($status, ['active', 'trialing'], true) && ! $isCancellationScheduled) {
            try {
                $upcomingInvoice = $stripe->invoices->createPreview(
                    $stripeSubscription->schedule ? ['schedule' => $stripeSubscription->schedule] : ['subscription' => $stripeSubscription->id]
                );

                $nextPayment = number_format($upcomingInvoice->amount_due / 100, 2, '.', '') . ' ' . strtoupper($upcomingInvoice->currency);
            } catch (\Stripe\Exception\ApiErrorException $exception) {
                report($exception);
            }
        }

        return [
            'has_subscription' => true,
            'hosting_id' => $hosting->id,
            'hosting_plan_id' => $hosting->hosting_plan_id,
            'name' => $hosting->hostingPlan?->name,
            'stripe_subscription_id' => $stripeSubscription->id,
            'status' => $status,
            'active' => $isActive,
            'is_cancellation_scheduled' => $isCancellationScheduled,
            'cancel_at_period_end' => $stripeSubscription->cancel_at_period_end,
            'started_at' => Carbon::createFromTimestamp($stripeSubscription->start_date)->format('d.m.Y'),
            'interval' => $interval ? $intervalCount . ' ' . $interval : null,
            'initial_payment' => $initialPayment,
            'next_payment' => $nextPayment,
            'cancelled_at' => $stripeSubscription->canceled_at ? Carbon::createFromTimestamp($stripeSubscription->canceled_at)->format('d.m.Y') : null,
            'ended_at' => $stripeSubscription->ended_at ? Carbon::createFromTimestamp($stripeSubscription->ended_at)->format('d.m.Y') : null,
            'ends_at' => $endsAt ? Carbon::createFromTimestamp($endsAt)->format('d.m.Y') : null,
            'current_period_end' => $currentPeriodEnd ? Carbon::createFromTimestamp($currentPeriodEnd)->format('d.m.Y') : null,
            'storage_gb' => $hosting->storage_gb,
            'message' => $isActive && $isCancellationScheduled && $endsAt
                ? 'Вие сте заявили прекратяване на вашия абонамент, но ресурсите ви ще останат налични до края на текущия платен период: ' . Carbon::createFromTimestamp($endsAt)->format('d.m.Y') . ' г.'
                : null,
        ];
    }
}
