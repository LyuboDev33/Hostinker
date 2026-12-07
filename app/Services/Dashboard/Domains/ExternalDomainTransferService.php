<?php

namespace App\Services\Dashboard\Domains;

use GuzzleHttp\Client;


class ExternalDomainTransferService
{

    private ?Client $client = null;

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
     * Retrieve the domain transfer authorization code.
     *
     * @param string $domainName
     * @return array
     *
     * @throws \Exception
     */
    public function getDomainAuthCode(string $domainName): array
    {
        $response = $this->client()->get("/core/v1/domains/{$domainName}:getAuthCode");

        $statusCode = $response->getStatusCode();
        $result = json_decode((string) $response->getBody(), true);

        if ($statusCode === 406 && ($result['message'] ?? null) === 'No authcode found') {
            throw new \Exception(
                'The transfer authorization code is currently unavailable. Please contact our support team for assistance in obtaining your EPP code.',
                406
            );
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new \Exception(
                $result['message'] ?? "An error occurred while retrieving the authorization code for {$domainName}.",
                $statusCode
            );
        }

        return $result ?? [];
    }


    /**
     * Initiate an external domain transfer into Name.com.
     *
     * @param string $domainName
     * @param string $authCode
     * @param bool|null $privacyEnabled
     * @param float|null $purchasePrice
     * @param array|null $contacts
     * @return array
     *
     * @throws \Exception
     */
    public function createTransferIn(
        string $domainName,
        string $authCode,
        ?bool $privacyEnabled = null,
        ?float $purchasePrice = null,
        ?array $contacts = null
    ): array {
        $payload = [
            'domainName' => $domainName,
            'authCode' => $authCode,
        ];

        if ($privacyEnabled !== null) {
            $payload['privacyEnabled'] = $privacyEnabled;
        }

        if ($purchasePrice !== null) {
            $payload['purchasePrice'] = $purchasePrice;
        }

        if (!empty($contacts)) {
            $payload['contacts'] = $contacts;
        }

        $response = $this->client()->post(
            '/core/v1/transfers',
            [
                'json' => $payload,
            ]
        );

        $statusCode = $response->getStatusCode();

        $result = json_decode(
            (string) $response->getBody(),
            true
        );

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new \Exception(
                $result['message'] ?? "Възникна грешка при стартирането на трансфера на домейна {$domainName}.",
                $statusCode
            );
        }

        return $result ?? [];
    }

    /**
     * Retrieve the domain transfer status.
     *
     * @param string $domainName
     * @return array
     */
    public function retrieveTransferStatus(string $domainName): array
    {
        $response = $this->client()->get("/core/v1/transfers/{$domainName}");

        return [
            'status_code' => $response->getStatusCode(),
            'data' => json_decode((string) $response->getBody(), true),
        ];
    }
}
