<?php

namespace App\Http\Controllers\CronJobs;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Services\DomainService;
use App\Services\Payments\DomainPaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DomainCronController extends Controller
{

    public function __construct(
        private DomainService $domainService,
        private DomainPaymentService $domainPaymentService,
    ) {}


    /**
     * Check all registered domains for upcoming renewals.
     *
     * @param Request $request
     */
    public function renewDomains(Request $request)
    {
        $secret = (string) env('CRON_JOB_SECRET');

        abort_unless($secret !== '' && hash_equals($secret, (string) $request->bearerToken()), 403);

        $domains = Domain::get();

        foreach ($domains as $domain) {

            try {

                /** Retrieve the actual domain information from Name.com. */
                $domainData = $this->domainService->retrieveDomainData($domain->domain_name);

                if (empty($domainData['expireDate'])) {
                    continue;
                }

                $expiresAt = Carbon::parse($domainData['expireDate'])->utc();

                /** Skip domains with a renewal already being processed. */
                if ($domain->renewal_payment_intent_id) {
                    continue;
                }

                /** Synchronize the domain expiration date. */
                $domain->expires_at = $expiresAt;
                $domain->save();

                /** Check whether automatic renewal is enabled. */
                if (
                    !$domain->auto_renew ||
                    !$domain->stripe_payment_method_id ||
                    !$domain->auto_renew_consented_at ||
                    !$domain->user->stripe_id
                ) {
                    continue;
                }

                /** Skip expired domains. */
                if ($expiresAt->lte(now())) {
                    continue;
                }

                /** Skip domains that have more than 30 days remaining. */
                if ($expiresAt->gt(now()->addDays(30))) {
                    continue;
                }

                /** Check the current domain renewal price. */
                $prices = $this->domainService->checkDomainPrice(
                    $domain->domain_name,
                    [1]
                );

                $renewalPrice = $prices[1]['renewal_price'] ?? null;

                if (!is_numeric($renewalPrice) || $renewalPrice <= 0) {
                    continue;
                }

                /** Convert the customer renewal price to cents. */
                $amount = (int) round($renewalPrice * 100);

                /** Reserve one payment attempt for this expiration cycle. */
                $reserved = Domain::query()
                    ->where('id', $domain->id)
                    ->where('auto_renew', true)
                    ->whereNotNull('auto_renew_consented_at')
                    ->whereNull('renewal_payment_intent_id')
                    ->where(function ($query) use ($expiresAt) {
                        $query->whereNull('renewal_attempted_for')
                            ->orWhere(
                                'renewal_attempted_for',
                                '!=',
                                $expiresAt
                            );
                    })
                    ->update([
                        'renewal_attempted_for' => $expiresAt,
                    ]);

                if (!$reserved) {
                    continue;
                }

                /** Create a unique identifier for this renewal cycle. */
                $idempotencyKey = 'domain-renewal-' .
                    $domain->id . '-' .
                    $expiresAt->timestamp;

                /** Automatically charge the saved payment method. */
                $paymentIntent = $this->domainPaymentService->renewPayment(
                    $domain,
                    $amount,
                    $idempotencyKey
                );

                Log::info('Domain renewal payment initiated.', [
                    'domain_id' => $domain->id,
                    'domain_name' => $domain->domain_name,
                    'payment_intent_id' => $paymentIntent->id,
                    'status' => $paymentIntent->status,
                ]);
            } catch (\Exception $exception) {

                Log::error('Domain automatic renewal failed.', [
                    'domain_id' => $domain->id,
                    'domain_name' => $domain->domain_name,
                    'error' => $exception->getMessage(),
                ]);

                continue;
            }
        }

        return response()->json([
            'success' => true,
            'domains_count' => $domains->count(),
        ]);
    }

    /**
     * Synchronize all pending domain transfers.
     */
    public function synchronizeDomainTransfers()
    {
        $domains = Domain::where('status', Domain::STATUSES['expecting_transfer'])->get();

        foreach ($domains as $domain) {

            try {

                $this->domainService->synchronizeTransferStatus($domain);
            } catch (\Exception $exception) {

                report($exception);
            }
        }

        return response()->json([
            'success' => true,
            'domains_checked' => $domains->count(),
        ]);
    }
}
