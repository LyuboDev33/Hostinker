<?php

namespace App\Services\Payments;

use App\Models\Domain;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\PaymentIntent;

class DomainPaymentService
{
    /**
     * Extend the stripe class that will be used across all methods (where needed)
     *
     * @return \Stripe\StripeClient
     */
    private function stripe(): \Stripe\StripeClient
    {
        return new \Stripe\StripeClient(env('STRIPE_SECRET'));
    }


    /**
     * Create a Stripe Checkout session for a domain purchase.
     * This method is called whenever a user buys a new domain from our website
     *
     * @param Request $request
     * @param string $domainName
     * @param int $years
     * @param float $price
     *
     * @return \Stripe\Checkout\Session // Retruns a Stripe session
     */
    public function createPayment(Request $request, string $domainName, int $years, float $price): Session
    {

        $stripe = $this->stripe();

        $customer = $request->user()->createOrGetStripeCustomer();

        $metadata = [
            'type' => 'domain_registration',
            'category' => 'domain',
            'user_id' => (string) $request->user()->id,
            'domain_name' => $domainName,
            'years' => (string) $years,
            'price' => (string) $price,
            'auto_renew' => '1',
        ];

        return $stripe->checkout->sessions->create([

            'customer' => $customer->id,

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Регистрация на домейн ' . $domainName,
                        ],
                        'unit_amount' => (int) round($price * 100),
                    ],
                    'quantity' => 1,
                ],
            ],

            'mode' => 'payment',

            'payment_method_types' => ['card'],

            'payment_intent_data' => [
                'setup_future_usage' => 'off_session',
                'metadata' => $metadata,
            ],

            'client_reference_id' => (string) $request->user()->id,

            'metadata' => $metadata,

            'success_url' => route('completeDomainPayment')
                . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route('failPayment'),

        ]);
    }


    /**
     * Verify a Stripe Checkout payment whenever we attept to buy a domain
     * We check whether the payment was successful or not
     *
     * @param Request $request
     * @return array //We return an array with the payment data if it is successful
     */
    public function verifyPayment(Request $request): ?array
    {
        $stripe = $this->stripe();

        $stripeSession = $stripe->checkout->sessions->retrieve(
            $request->input('session_id')
        );

        if ($stripeSession->payment_status !== 'paid') {
            return null;
        }

        if (
            ($stripeSession->metadata->type ?? null) !== 'domain_registration' ||
            !$request->user() ||
            !$request->user()->stripe_id ||
            $stripeSession->customer !== $request->user()->stripe_id ||
            (string) $stripeSession->metadata->user_id !== (string) $request->user()->id
        ) {
            return null;
        }

        $paymentIntent = $stripe->paymentIntents->retrieve(
            $stripeSession->payment_intent
        );

        return [
            'session' => $stripeSession,
            'payment_intent' => $paymentIntent,
            'payment_method_id' => $paymentIntent->payment_method,
        ];
    }


    /**
     * Automatically charge the saved payment method for a domain renewal.
     *
     * The idempotency key prevents duplicate charges if the same payment
     * request is retried due to a network failure, timeout, or cron job failure.
     *
     * Generate a unique key using Str::random(64) for each new renewal
     * operation and reuse the same key when retrying that operation.
     *
     * @param Domain $domain // The domain being renewed.
     * @param int $amount // The renewal amount in cents.
     * @param string $idempotencyKey // The unique identifier for the renewal operation.
     *
     * @return PaymentIntent
     */
    public function renewPayment(Domain $domain, int $amount, string $idempotencyKey): PaymentIntent
    {
        return $this->stripe()->paymentIntents->create([

            'amount' => $amount,

            'currency' => 'eur',

            'customer' => $domain->user->stripe_id,

            'payment_method' => $domain->stripe_payment_method_id,

            'payment_method_types' => ['card'],

            'off_session' => true,

            'confirm' => true,

            'description' => 'Подновяване на домейн ' . $domain->domain_name,

            'metadata' => [
                'category' => 'domain',
                'type' => 'domain_renewal',
                'user_id' => (string) $domain->user_id,
                'domain_id' => (string) $domain->id,
                'domain_name' => $domain->domain_name,
                'previous_expires_at' => \Carbon\Carbon::parse($domain->expires_at)->toIso8601String(),
            ],

        ], [
            'idempotency_key' => $idempotencyKey,
        ]);
    }

    
}
