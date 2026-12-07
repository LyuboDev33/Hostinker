<?php

namespace App\Listeners;

use App\Services\Payments\TransferDomainPaymentService;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Events\WebhookReceived;
use Stripe\Checkout\Session;

class HandleDomainTransferPayment
{
    public function __construct(
        private readonly TransferDomainPaymentService $transferDomainPaymentService
    ) {}

    public function handle(WebhookReceived $event): void
    {
        Log::info('Domain transfer webhook: event received', [
            'event_id' => $event->payload['id'] ?? null,
            'event_type' => $event->payload['type'] ?? null,
        ]);

        if (!in_array($event->payload['type'], [
            'checkout.session.completed',
            'checkout.session.async_payment_succeeded',
        ], true)) {
            return;
        }

        $checkoutSession = $event->payload['data']['object'];

        Log::info('Domain transfer webhook: checkout session received', [
            'session_id' => $checkoutSession['id'] ?? null,
            'metadata_type' => $checkoutSession['metadata']['type'] ?? null,
            'domain_transfer_id' => $checkoutSession['metadata']['domain_transfer_id'] ?? null,
            'user_id' => $checkoutSession['metadata']['user_id'] ?? null,
            'domain_name' => $checkoutSession['metadata']['domain_name'] ?? null,
            'payment_status' => $checkoutSession['payment_status'] ?? null,
            'amount_total' => $checkoutSession['amount_total'] ?? null,
            'currency' => $checkoutSession['currency'] ?? null,
            'payment_intent' => $checkoutSession['payment_intent'] ?? null,
        ]);

        if (($checkoutSession['metadata']['type'] ?? null) !== 'domain_transfer') {
            return;
        }

        if (($checkoutSession['payment_status'] ?? null) !== 'paid') {
            return;
        }

        $session = Session::constructFrom($checkoutSession);

        Log::info('Domain transfer webhook: calling markAsPaid', [
            'session_id' => $session->id,
            'domain_transfer_id' => $session->metadata->domain_transfer_id ?? null,
            'payment_status' => $session->payment_status,
        ]);

        $this->transferDomainPaymentService->markAsPaid($session);

        Log::info('Domain transfer webhook: payment successfully processed', [
            'session_id' => $session->id,
            'domain_transfer_id' => $session->metadata->domain_transfer_id ?? null,
        ]);
    }
}
