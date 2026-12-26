<?php

namespace App\Services;

use App\Models\Admin\VPS;
use GuzzleHttp\Client;
use RuntimeException;

class DNSService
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
     * Retrieve the dns records of a domain
     *
     * @param string $domainName
     * @return array
     */
    public function dnsRecords(string $domainName)
    {
        $domainNaming = strtolower(trim($domainName));

        $response = $this->client()->get(
            "/core/v1/domains/{$domainNaming}/records?perPage=500",
        );

        $data = json_decode((string) $response->getBody(), true);

        return $data;
    }

    /**
     * Create a new DNS record for a domain.
     *
     * @param string $domainName
     * @param array $record
     * @return array
     */
    public function createDNSrecord(string $domainName, array $record): array
    {
        $domainNaming = strtolower(trim($domainName));

        $response = $this->client()->post(
            "/core/v1/domains/{$domainNaming}/records",
            [
                'json' => $record,
            ]
        );

        return json_decode((string) $response->getBody(), true);
    }

    /**
     * Update an existing DNS record for a domain.
     *
     * @param string $domainName
     * @param int $recordId
     * @param array $record
     * @return array
     */
    public function updateDNSrecord(string $domainName, int $recordId, array $record): array
    {
        $domainNaming = strtolower(trim($domainName));

        $response = $this->client()->put(
            "/core/v1/domains/{$domainNaming}/records/{$recordId}",
            [
                'json' => $record,
            ]
        );

        return json_decode((string) $response->getBody(), true);
    }

    /**
     * Delete an existing DNS record.
     *
     * @param string $domainName
     * @param int $recordId
     * @return array
     */
    public function deleteDNSrecord(string $domainName, int $recordId): array
    {
        $domainNaming = strtolower(trim($domainName));

        $response = $this->client()->delete(
            "/core/v1/domains/{$domainNaming}/records/{$recordId}"
        );

        if ($response->getStatusCode() === 204) {
            return ['success' => true];
        }

        return json_decode((string) $response->getBody(), true);
    }


    /**
     * Assign the necessary Name.com nameservers to a domain.
     *
     * @param string $domainName
     * @return bool
     * @throws RuntimeException
     */
    public function assignNameservers(string $domainName): bool
    {
        $domainNaming = strtolower(trim($domainName));

        $nameservers = [
            'ns1.name.com',
            'ns2.name.com',
            'ns3.name.com',
            'ns4.name.com',
        ];

        $response = $this->client()->post(
            "/core/v1/domains/{$domainNaming}:setNameservers",
            [
                'json' => [
                    'nameservers' => $nameservers,
                ],
            ]
        );

        if (
            $response->getStatusCode() < 200 ||
            $response->getStatusCode() >= 300
        ) {
            throw new RuntimeException(
                "Failed to assign nameservers for {$domainNaming}."
                    . "\nHTTP status: " . $response->getStatusCode()
                    . "\nResponse: " . (string) $response->getBody()
            );
        }

        return true;
    }

    /**
     * Remove all existing DNS records and configure
     * the necessary DNS records for the selected VPS.
     *
     * @param string $domainName
     * @param VPS $vps
     * @return bool
     * @throws RuntimeException
     */
    public function assignNecessaryDNSRecords(string $domainName, VPS $vps): bool
    {
        $domainNaming = strtolower(trim($domainName));

        $client = $this->client();

        $endpoint = "/core/v1/domains/{$domainNaming}/records";

        if (!filter_var($vps->host, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            throw new RuntimeException(
                "Invalid VPS IPv4 address: {$vps->host}"
            );
        }

        // Retrieve all existing DNS records.
        $existingRecords = [];
        $page = 1;

        do {
            $response = $client->get($endpoint, [
                'query' => [
                    'perPage' => 500,
                    'page' => $page,
                ],
            ]);

            if ($response->getStatusCode() !== 200) {
                throw new RuntimeException(
                    "Failed to retrieve DNS records for {$domainNaming}."
                        . "\nHTTP status: " . $response->getStatusCode()
                        . "\nResponse: " . (string) $response->getBody()
                );
            }

            $data = json_decode(
                (string) $response->getBody(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            $existingRecords = array_merge(
                $existingRecords,
                $data['records'] ?? []
            );

            $page = $data['nextPage'] ?? null;
        } while (!empty($page));

        // Delete all existing DNS records.
        foreach ($existingRecords as $record) {

            if (empty($record['id'])) {
                throw new RuntimeException(
                    "Missing DNS record ID for {$domainNaming}." . "\nRecord: " . json_encode($record)
                );
            }

            $recordId = $record['id'];

            $response = $client->delete(
                "{$endpoint}/{$recordId}"
            );

            if (
                $response->getStatusCode() < 200 ||
                $response->getStatusCode() >= 300
            ) {
                throw new RuntimeException(
                    "Failed to delete DNS record {$recordId} for {$domainNaming}."
                        . "\nRecord: " . json_encode($record)
                        . "\nHTTP status: " . $response->getStatusCode()
                        . "\nResponse: " . (string) $response->getBody()
                );
            }
        }

        // Define the necessary DNS records.
        $records = [
            [
                'type' => 'A',
                'host' => '@',
                'answer' => $vps->host,
                'ttl' => 3600,
            ],
            [
                'type' => 'CNAME',
                'host' => 'www',
                'answer' => $domainNaming,
                'ttl' => 3600,
            ],
        ];

        // Create the new DNS records.
        foreach ($records as $record) {

            $response = $client->post($endpoint, [
                'json' => $record,
            ]);

            if (
                $response->getStatusCode() < 200 ||
                $response->getStatusCode() >= 300
            ) {
                throw new RuntimeException(
                    "Failed to create {$record['type']} DNS record for {$domainNaming}."
                        . "\nHost: " . $record['host']
                        . "\nAnswer: " . $record['answer']
                        . "\nHTTP status: " . $response->getStatusCode()
                        . "\nResponse: " . (string) $response->getBody()
                );
            }
        }

        return true;
    }
}
