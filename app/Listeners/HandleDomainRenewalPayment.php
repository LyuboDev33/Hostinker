<?php

namespace App\Listeners;

use App\Models\Domain;
use App\Services\DomainService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Events\WebhookReceived;

class HandleDomainRenewalPayment
{

    public function __construct(
        private DomainService $domainService,
    ) {}


    /**
     * Handle Stripe domain renewal payment events.
     *
     * @param WebhookReceived $event
     * @return void
     */
    public function handle(WebhookReceived $event): void
    {
        $payload = $event->payload;

        $paymentIntent = $payload['data']['object'] ?? [];

        /** Only handle domain renewal payments. */
        if (($paymentIntent['metadata']['type'] ?? null) !== 'domain_renewal') {
            return;
        }

        $domainId = $paymentIntent['metadata']['domain_id'] ?? null;

        if (!$domainId) {
            return;
        }

        switch ($payload['type']) {

            case 'payment_intent.succeeded':

                $this->renewDomain($domainId, $paymentIntent);

                break;

            case 'payment_intent.payment_failed':

                Log::warning('Domain renewal payment failed.', [
                    'domain_id' => $domainId,
                    'payment_intent_id' => $paymentIntent['id'],
                    'error' => $paymentIntent['last_payment_error']['message'] ?? null,
                ]);

                break;
        }
    }


    /**
     * Renew the domain after successful payment.
     *
     * @param int $domainId
     * @param array $paymentIntent
     * @return void
     */
    private function renewDomain(int $domainId, array $paymentIntent): void
    {
        $domain = DB::transaction(function () use ($domainId, $paymentIntent) {

            $domain = Domain::query()
                ->with('user')
                ->lockForUpdate()
                ->find($domainId);

            if (!$domain) {
                return null;
            }

            /** Verify that the payment belongs to the domain owner. */
            if (
                !$domain->user->stripe_id ||
                $paymentIntent['customer'] !== $domain->user->stripe_id ||
                $paymentIntent['status'] !== 'succeeded' ||
                $paymentIntent['currency'] !== 'eur' ||
                $paymentIntent['amount_received'] <= 0 ||
                $paymentIntent['amount_received'] !== $paymentIntent['amount']
            ) {
                return null;
            }

            /** Check whether this renewal cycle has already been completed. */
            $previousExpiry = $paymentIntent['metadata']['previous_expires_at'] ?? null;

            if (
                !$previousExpiry ||
                !$domain->expires_at ||
                !Carbon::parse($domain->expires_at)->equalTo(Carbon::parse($previousExpiry))
            ) {
                return null;
            }

            /** Prevent concurrent or duplicate renewal requests. */
            if ($domain->renewal_payment_intent_id) {
                return null;
            }

            $domain->renewal_payment_intent_id = $paymentIntent['id'];
            $domain->save();

            return $domain;
        });

        if (!$domain) {
            return;
        }

        try {

            /** Renew the domain through Name.com. */
            $result = $this->domainService->renewDomain(
                $domain->domain_name,
                1
            );

            $renewedDomain = $result['response']['domain'] ?? null;

            if (
                !$renewedDomain ||
                empty($renewedDomain['expireDate']) ||
                !Carbon::parse($renewedDomain['expireDate'])->gt(
                    Carbon::parse($domain->expires_at)
                )
            ) {
                throw new \RuntimeException(
                    'Неуспешно подновяване на домейна.'
                );
            }

            /** Update the domain expiration date. */
            $domain->expires_at = Carbon::parse($renewedDomain['expireDate']);
            $domain->renewal_payment_intent_id = null;
            $domain->save();

            Log::info('Domain renewed successfully.', [
                'domain_id' => $domain->id,
                'domain_name' => $domain->domain_name,
                'payment_intent_id' => $paymentIntent['id'],
                'expires_at' => $domain->expires_at,
            ]);

        } catch (\Exception $exception) {

            Log::critical('Paid domain renewal requires investigation.', [
                'domain_id' => $domain->id,
                'domain_name' => $domain->domain_name,
                'payment_intent_id' => $paymentIntent['id'],
                'error' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
