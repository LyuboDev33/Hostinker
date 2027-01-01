<?php

namespace App\Services\Payments;

use App\Models\Domain;
use App\Models\DomainTransfer;
use App\Services\DomainService;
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

    public function __construct(
        private readonly DomainService $domainService
    ) {}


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

        $domainName = strtolower(trim($request->domain_name));

        /** Check whether the transfer has already been paid. */
        $domainTransfer = DomainTransfer::where('user_id', $user->id)
            ->where('domain_name', $domainName)
            ->first();

        if ($domainTransfer && $domainTransfer->is_paid) {
            return redirect()->route(
                'backend.domain.transfer.verify',
                ['session_id' => $domainTransfer->stripe_checkout_session_id]
            );
        }

        /** Check whether the domain already exists in our system. */
        if (Domain::where('domain_name', $domainName)->exists()) {
            return back()->with(
                'transferError',
                'Този домейн вече съществува в системата.'
            );
        }

        /** Retrieve the current transfer price from Name.com. */
        $prices = $this->domainService->checkDomainPrice($domainName, [1]);

        $transferPrice = $prices[1]['transfer_price'] ?? null;

        if (!is_numeric($transferPrice) || $transferPrice <= 0) {
            return back()->with(
                'transferError',
                'Трансферът на този домейн не е наличен.'
            );
        }

        $transferPrice = round($transferPrice, 2);

        /** Retrieve or create the domain transfer. */
        $domainTransfer = DomainTransfer::firstOrCreate(
            [
                'user_id' => $user->id,
                'domain_name' => $domainName,
            ],
            [
                'price' => $transferPrice,
                'currency' => 'eur',
                'is_paid' => false,
                'status' => DomainTransfer::STATUS_PENDING_TRANSFER,
            ]
        );

        $stripe = $this->stripe();

        /** Reuse an existing Checkout session. */
        if ($domainTransfer->stripe_checkout_session_id) {

            $existingSession = $stripe->checkout->sessions->retrieve(
                $domainTransfer->stripe_checkout_session_id
            );

            if ($existingSession->payment_status === 'paid') {
                return redirect()->route(
                    'backend.domain.transfer.verify',
                    ['session_id' => $existingSession->id]
                );
            }

            if ($existingSession->status === 'open') {

                if ($existingSession->amount_total === (int) round($transferPrice * 100)) {
                    return redirect()->away($existingSession->url);
                }

                $stripe->checkout->sessions->expire($existingSession->id);
            }

            if ($existingSession->status === 'complete') {
                return back()->with(
                    'transferError',
                    'Плащането все още се обработва.'
                );
            }
        }

        $domainTransfer->update([
            'price' => $transferPrice,
        ]);

        $customer = $user->createOrGetStripeCustomer();

        /** Domain transfer metadata. */
        $metadata = [
            'type' => 'domain_transfer',
            'category' => 'domain',
            'domain_transfer_id' => (string) $domainTransfer->id,
            'user_id' => (string) $user->id,
            'domain_name' => $domainName,
        ];

        /** Create the Stripe Checkout session. */
        $session = $stripe->checkout->sessions->create([

            'mode' => 'payment',

            'customer' => $customer->id,

            'payment_method_types' => ['card'],

            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'eur',
                        'unit_amount' => (int) round($transferPrice * 100),
                        'product_data' => [
                            'name' => 'Трансфер на домейн: ' . $domainName,
                        ],
                    ],
                    'quantity' => 1,
                ],
            ],

            'success_url' => route('backend.domain.transfer.verify')
                . '?session_id={CHECKOUT_SESSION_ID}',

            'cancel_url' => route(
                'backend.domain.transfer.cancel',
                $domainTransfer->id
            ),

            'client_reference_id' => (string) $domainTransfer->id,

            'metadata' => $metadata,

            'payment_intent_data' => [
                'metadata' => $metadata,
            ],

        ]);

        $domainTransfer->update([
            'stripe_checkout_session_id' => $session->id,
        ]);

        return redirect()->away($session->url);
    }



    /**
     * Verify the Stripe Checkout session after payment
     * and create the domain record in our system.
     *
     * @param Request $request
     * @return RedirectResponse
     */

    public function verifyPayment(Request $request): RedirectResponse
    {
        $user = $request->user();

        /** Retrieve the Stripe Checkout session. */
        $session = $this->stripe()->checkout->sessions->retrieve(
            $request->session_id
        );

        /** Check whether the payment was successful. */
        if ($session->payment_status !== 'paid') {

            return redirect()->route('backend.domain.transfer')
                ->with(
                    'transferError',
                    'Плащането все още не е потвърдено.'
                );
        }

        /** Create the domain in our system. */
        Domain::firstOrCreate(
            [
                'user_id' => $user->id,
                'domain_name' => $session->metadata->domain_name,
            ],
            [
                'status' => Domain::STATUSES['expecting_transfer'],
                'price' => $session->amount_total / 100,
                'period_in_years' => 1,
                'is_domain_locked' => true,
                'is_used' => false,
                'registered_at' => null,
                'expires_at' => null,
            ]
        );

        /** Retrieve the transfer from Stripe metadata. */
        $domainTransfer = DomainTransfer::where('user_id', $user->id)
            ->where('domain_name', $session->metadata->domain_name)
            ->findOrFail($session->metadata->domain_transfer_id);

        DB::transaction(function () use ($domainTransfer, $session, $user) {

            /** Update the domain transfer. */
            $domainTransfer = DomainTransfer::lockForUpdate()
                ->findOrFail($domainTransfer->id);

            if (!$domainTransfer->is_paid) {

                $domainTransfer->update([
                    'is_paid' => true,
                    'stripe_payment_intent_id' => $session->payment_intent,
                    'paid_at' => now(),
                    'status' => DomainTransfer::STATUS_PENDING_TRANSFER,
                ]);
            }
        });

        return redirect()
            ->route('backend.domain.transfer.epp', $domainTransfer->id)
            ->with('success', 'Плащането беше извършено успешно.');
    }
}
