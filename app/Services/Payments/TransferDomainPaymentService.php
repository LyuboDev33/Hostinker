<?php

namespace App\Services\Payments;

use App\Models\DomainTransfer;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;

class TransferDomainPaymentService
{
    private Client $client;

    /**
     * Get the Name.com API client.
     *
     * @return Client
     */
    private function client(): Client
    {
        $username = env('NAME_COM_USERNAME');
        $token = env('NAME_COM_API');
        $link = env('NAME_COM_API_URL');

        $credentials = base64_encode($username . ':' . $token);

        $this->client = new Client([
            'base_uri' => rtrim($link, '/'),
            'timeout' => 30,
            'http_errors' => false,
            'headers' => [
                'Authorization' => 'Basic ' . $credentials,
            ],
        ]);

        return $this->client;
    }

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
     * Initiate an external domain transfer to Name.com.
     *
     * @param string $domainName
     * @param string $authCode
     * @param float|null $purchasePrice
     * @return array
     */
    public function createExternalTransfer(
        string $domainName,
        string $authCode,
        ?float $purchasePrice = null
    ): array {
        $domainNaming = strtolower(trim($domainName));

        $payload = [
            'domainName' => $domainNaming,
            'authCode' => $authCode,
            'privacyEnabled' => true,
        ];

        if ($purchasePrice !== null) {
            $payload['purchasePrice'] = $purchasePrice;
        }

        Log::info('Name.com: initiating external domain transfer', [
            'domain_name' => $domainNaming,
            'purchase_price' => $purchasePrice,
        ]);

        try {
            $response = $this->client()->post(
                '/core/v1/transfers',
                [
                    'json' => $payload,
                ]
            );
        } catch (GuzzleException $exception) {
            Log::error('Name.com: external transfer connection failed', [
                'domain_name' => $domainNaming,
            ]);

            throw new \RuntimeException(
                'Възникна проблем при връзката с регистратора. Необходимо е да се провери статусът на трансфера.'
            );
        }

        $data = json_decode((string) $response->getBody(), true);

        Log::info('Name.com: external transfer response received', [
            'domain_name' => $domainNaming,
            'http_status' => $response->getStatusCode(),
            'order' => $data['order'] ?? null,
            'total_paid' => $data['totalPaid'] ?? null,
            'transfer_status' => $data['transfer']['status'] ?? null,
            'warning_statuses' => $data['warnings']['statuses'] ?? [],
        ]);

        if ($response->getStatusCode() !== 200) {
            Log::error('Name.com: external domain transfer failed', [
                'domain_name' => $domainNaming,
                'http_status' => $response->getStatusCode(),
            ]);

            throw new \RuntimeException(
                'Трансферът на домейна не беше потвърден от регистратора.'
            );
        }

        if (
            !is_array($data) ||
            !isset($data['order'], $data['totalPaid'], $data['transfer']['status']) ||
            strcasecmp($data['transfer']['domainName'] ?? '', $domainNaming) !== 0
        ) {
            throw new \RuntimeException(
                'Получен е неочакван отговор от регистратора.'
            );
        }

        Log::info('Name.com: external domain transfer created', [
            'domain_name' => $domainNaming,
            'order' => $data['order'],
            'total_paid' => $data['totalPaid'],
            'transfer_status' => $data['transfer']['status'],
        ]);

        return $data;
    }

    /**
     * Create a Stripe Checkout session for a domain transfer.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function createPayment(Request $request): RedirectResponse
    {
        $request->validate([
            'domain_name' => 'required|string|max:253',
        ]);

        $user = $request->user();

        $domainTransfer = DomainTransfer::where('user_id', $user->id)
            ->where('domain_name', strtolower(trim($request->domain_name)))
            ->firstOrFail();

        if ($domainTransfer->is_paid) {
            return redirect()->route('backend.domain.transfer.epp', $domainTransfer->id);
        }

        $customer = $user->createOrGetStripeCustomer();

        $session = $this->stripe()->checkout->sessions->create([
            'mode' => 'payment',
            'customer' => $customer->id,
            'payment_method_types' => ['card'],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => $domainTransfer->currency,
                        'unit_amount' => (int) round((float) $domainTransfer->price * 100),
                        'product_data' => [
                            'name' => 'Трансфер на домейн: ' . $domainTransfer->domain_name,
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],
            'success_url' => route('backend.domain.transfer.verify') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('backend.domain.transfer.cancel', $domainTransfer->id),
            'client_reference_id' => (string) $domainTransfer->id,
            'metadata' => [
                'type' => 'domain_transfer',
                'domain_transfer_id' => (string) $domainTransfer->id,
                'user_id' => (string) $user->id,
                'domain_name' => $domainTransfer->domain_name,
            ],
        ]);

        $domainTransfer->update([
            'stripe_checkout_session_id' => $session->id,
        ]);

        return redirect()->away($session->url);
    }



    /**
     * Verify the Stripe Checkout session after payment.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function verifyPayment(Request $request): RedirectResponse
    {
        $request->validate([
            'session_id' => 'required|string|max:255',
        ]);

        $domainTransfer = DomainTransfer::where('stripe_checkout_session_id', $request->session_id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($domainTransfer->is_paid) {
            return redirect()->route('backend.domain.transfer.epp', $domainTransfer->id);
        }

        $session = $this->stripe()->checkout->sessions->retrieve($domainTransfer->stripe_checkout_session_id);

        if ($session->payment_status !== 'paid') {
            return redirect()->route('backend.domain.transfer')
                ->with('domainTransferId', $domainTransfer->id)
                ->with('transferError', 'Плащането все още не е потвърдено.');
        }

        if (
            $session->mode !== 'payment' ||
            ($session->metadata->type ?? null) !== 'domain_transfer' ||
            (string) $session->metadata->domain_transfer_id !== (string) $domainTransfer->id ||
            (int) $session->amount_total !== (int) round((float) $domainTransfer->price * 100) ||
            strtolower($session->currency) !== strtolower($domainTransfer->currency) ||
            !$session->payment_intent
        ) {
            abort(403, 'Invalid domain transfer payment.');
        }

        $domainTransfer->update([
            'is_paid' => true,
            'stripe_payment_intent_id' => $session->payment_intent,
            'paid_at' => now(),
            'status' => DomainTransfer::STATUS_AWAITING_EPP,
        ]);

        return redirect()->route('backend.domain.transfer.epp', $domainTransfer->id)
            ->with('success', 'Плащането беше извършено успешно.');
    }
}
