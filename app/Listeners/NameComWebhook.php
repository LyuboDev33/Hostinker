<?php

namespace App\Listeners;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class NameComWebhook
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
     * Register Name.com webhook subscriptions.
     *
     * @return JsonResponse
     */
    public function subscribe(): JsonResponse
    {
        $webhookUrl = env('NAME_COM_WEBHOOK_URL');

        if (!$webhookUrl) {
            return response()->json([
                'success' => false,
                'message' => 'Name.com webhook URL is not configured.',
            ], 500);
        }

        $response = $this->subscribeToWebhook(
            'domain.transfer_out.status_change',
            $webhookUrl
        );

        return response()->json(
            $response,
            $response['http_status']
        );
    }


    /**
     * Subscribe to a Name.com webhook notification.
     *
     * @param string $eventName
     * @param string $url
     * @return array
     */
    public function subscribeToWebhook(
        string $eventName,
        string $url
    ): array {
        $response = $this->client()->post(
            '/core/v1/notifications',
            [
                'json' => [
                    'eventName' => $eventName,
                    'url' => $url,
                    'active' => true,
                ],
            ]
        );

        $data = json_decode(
            (string) $response->getBody(),
            true
        );

        Log::info('Name.com: webhook subscription response', [
            'event_name' => $eventName,
            'url' => $url,
            'http_status' => $response->getStatusCode(),
            'response' => $data,
        ]);

        return [
            'http_status' => $response->getStatusCode(),
            'data' => $data,
        ];
    }


    /**
     * Receive incoming Name.com webhook notifications.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function handle(Request $request): JsonResponse
    {
        $payload = $request->json()->all();

        $headerValue = $request->header('X-NAMECOM-SIGNATURE');

        $apiToken = env('NAME_COM_API');
        $webhookUrl = env('NAME_COM_WEBHOOK_URL');

        if (!$apiToken || !$webhookUrl) {
            Log::error('Name.com: webhook configuration is missing');

            return response()->json([
                'success' => false,
                'message' => 'Webhook configuration error.',
            ], 500);
        }

        if (!$headerValue) {
            return response()->json([
                'success' => false,
                'message' => 'Missing webhook signature.',
            ], 401);
        }

        /**
         * Verify the HMAC signature.
         */
        try {

            $isValid = $this->verifyHmacSignature(
                $payload,
                $headerValue,
                $apiToken,
                $webhookUrl
            );

            if (!$isValid) {
                Log::warning('Name.com: invalid webhook signature');

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid webhook signature.',
                ], 401);
            }
        } catch (InvalidArgumentException $exception) {

            Log::warning('Name.com: webhook verification failed', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Webhook verification failed.',
            ], 401);
        }

        /**
         * The webhook signature is valid.
         */
        Log::info('Name.com: verified webhook received', [
            'payload' => $payload,
        ]);

        /**
         * Determine which event has occurred.
         */
        switch ($payload['eventName'] ?? null) {

            case 'domain.transfer_out.status_change':

                $this->handleTransferOutStatusChange($payload);

                break;

            default:

                Log::warning('Name.com: unhandled webhook event', [
                    'event_name' => $payload['eventName'] ?? null,
                ]);

                break;
        }

        return response()->json([
            'success' => true,
            'message' => 'Webhook received successfully.',
        ], 200);
    }


    /**
     * Verify the Name.com HMAC signature.
     *
     * Based on the official Name.com PHP example.
     *
     * @param mixed $payload
     * @param string $headerValue
     * @param string $apiToken
     * @param string $webhookUrl
     * @param int $maxAgeSeconds
     * @return bool
     */
    private function verifyHmacSignature(
        $payload,
        string $headerValue,
        string $apiToken,
        string $webhookUrl,
        int $maxAgeSeconds = 300
    ): bool {

        // Parse the header value: signature,timestamp,nonce
        $parts = explode(',', $headerValue);

        if (count($parts) !== 3) {
            throw new InvalidArgumentException(
                'Invalid header format'
            );
        }

        list($signaturePart, $timestamp, $nonce) = $parts;

        // Validate timestamp format
        if (!ctype_digit($timestamp)) {
            throw new InvalidArgumentException(
                'Invalid timestamp format'
            );
        }

        // Validate timestamp
        $currentTime = time();

        if (abs($currentTime - (int) $timestamp) > $maxAgeSeconds) {
            throw new InvalidArgumentException(
                'Signature timestamp is outside the allowed window'
            );
        }

        // Parse the signature to extract algorithm and value
        if (strpos($signaturePart, '=') === false) {
            throw new InvalidArgumentException(
                'Invalid signature format'
            );
        }

        list($algorithm, $signatureValue) = explode(
            '=',
            $signaturePart,
            2
        );

        // Validate the hashing algorithm
        if ($algorithm !== 'sha256') {
            throw new InvalidArgumentException(
                'Unsupported hashing algorithm'
            );
        }

        // Convert payload to array and sort keys
        if (!is_array($payload)) {
            $payload = (array) $payload;
        }

        ksort($payload, SORT_STRING);

        // JSON encode the sorted payload
        $jsonPayload = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES
        );

        if ($jsonPayload === false) {
            throw new InvalidArgumentException(
                'Invalid JSON payload'
            );
        }

        // Combine URL and payload as done in signature generation
        $signatureData = $webhookUrl . '|' . $jsonPayload;

        // Compute expected signature
        $expectedSignature = hash_hmac(
            $algorithm,
            $signatureData,
            $apiToken,
            true
        );

        $expectedHex = bin2hex($expectedSignature);

        // Compare signatures using timing-safe comparison
        return hash_equals(
            $expectedHex,
            $signatureValue
        );
    }


    /**
     * Handle outbound domain transfer status changes.
     *
     * @param array $payload
     * @return void
     */
    private function handleTransferOutStatusChange(
        array $payload
    ): void {

        $domainName = $payload['domainName'] ?? null;
        $status = $payload['status'] ?? null;
        $registryClientId = $payload['registryClientId'] ?? null;

        if (!$domainName || !$status) {

            Log::warning('Name.com: invalid outbound transfer payload', [
                'payload' => $payload,
            ]);

            return;
        }

        switch ($status) {

            case 'initiated':

                Log::info('Name.com: outbound domain transfer initiated', [
                    'domain_name' => $domainName,
                    'registry_client_id' => $registryClientId,
                ]);

                // TODO: Mark the outbound transfer as pending.

                break;


            case 'completed':

                Log::info('Name.com: outbound domain transfer completed', [
                    'domain_name' => $domainName,
                    'registry_client_id' => $registryClientId,
                ]);

                // TODO: Mark the outbound transfer as completed.

                break;


            case 'canceled':

                Log::info('Name.com: outbound domain transfer canceled', [
                    'domain_name' => $domainName,
                    'registry_client_id' => $registryClientId,
                ]);

                // TODO: Mark the outbound transfer as canceled.

                break;


            default:

                Log::warning('Name.com: unknown outbound transfer status', [
                    'domain_name' => $domainName,
                    'status' => $status,
                ]);

                break;
        }
    }

    /**
     * Retrieve all Name.com webhook subscriptions.
     *
     * @return JsonResponse
     */
    public function retrieveAllWebhookSubscriptions(): JsonResponse
    {
        $response = $this->client()->get(
            '/core/v1/notifications'
        );

        $data = json_decode(
            (string) $response->getBody(),
            true
        );

        Log::info('Name.com: webhook subscriptions retrieved', [
            'http_status' => $response->getStatusCode(),
            'response' => $data,
        ]);

        return response()->json([
            'http_status' => $response->getStatusCode(),
            'data' => $data,
        ], $response->getStatusCode());
    }

    /**
     * Update an existing Name.com webhook subscription.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function updateWebhookSubscription(int $id): JsonResponse
    {
        $webhookUrl = env('NAME_COM_WEBHOOK_URL');

        $response = $this->client()->put(
            "/core/v1/notifications/{$id}",
            [
                'json' => [
                    'url' => $webhookUrl,
                    'active' => true,
                ],
            ]
        );

        $data = json_decode(
            (string) $response->getBody(),
            true
        );

        Log::info('Name.com: webhook subscription updated', [
            'subscription_id' => $id,
            'url' => $webhookUrl,
            'http_status' => $response->getStatusCode(),
            'response' => $data,
        ]);

        return response()->json([
            'http_status' => $response->getStatusCode(),
            'data' => $data,
        ], $response->getStatusCode());
    }
}
