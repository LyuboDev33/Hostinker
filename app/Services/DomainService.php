<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\DomainTransfer;
use GuzzleHttp\Client;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DomainService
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
     * Get the domain
     *
     * @param string $domainName
     * @return array
     */
    public function retrieveDomainData(string $domainName): array
    {
        $response = $this->client()->get(
            "/core/v1/domains/{$domainName}",
        );

        $data = json_decode((string) $response->getBody(), true);

        return $data;
    }

    /**
     * Retrieve the current status of an external domain transfer.
     *
     * @param string $domainName
     * @return array
     */
    public function retrieveTransferStatus(string $domainName): array
    {
        $domainNaming = strtolower(trim($domainName));

        $response = $this->client()->get(
            "/core/v1/transfers/{$domainNaming}",
        );

        $data = json_decode((string) $response->getBody(), true);

        return $data;
    }

    /**
     * Update domain nameservers.
     *
     * @param string $domainName
     * @param array $nameservers
     * @return array
     */
    public function updateNameservers(string $domainName, array $nameservers): array
    {
        $response = $this->client()->post(
            "/core/v1/domains/{$domainName}:setNameservers",
            [
                'json' => [
                    'nameservers' => array_values(array_filter($nameservers)),
                ],
            ]
        );

        return json_decode((string) $response->getBody(), true);
    }

    /**
     * Check domain availability.
     *
     * @param string $domainName
     * @return array
     *
     * @throws \Exception
     */
    public function checkDomainAvailability(string $domainName)
    {
        $domainName = strtolower(trim($domainName));

        $response = $this->client()->post(
            '/core/v1/domains:checkAvailability',
            [
                'json' => [
                    'domainNames' => [$domainName],
                    'purchaseType' => 'registration',
                ],
            ]
        );

        $statusCode = $response->getStatusCode();

        $data = json_decode((string) $response->getBody(), true);

        if (
            $statusCode < 200 ||
            $statusCode >= 300
        ) {
            throw new \Exception(
                'Възникна грешка....'
            );
        }

        if (!is_array($data)) {
            throw new \Exception(
                'Получен е невалиден отговор от услугата за проверка на домейни.'
            );
        }

        if (
            isset($data['message']) &&
            $data['message'] === 'None of the submitted domains are valid'
        ) {
            throw new \Exception(
                'Моля, въведете валиден формат на домейна (.com, .net, .org и т.н.).'
            );
        }

        if (isset($data['message'])) {
            throw new \Exception(
                'Услугата за проверка на домейни върна грешка: ' . $data['message']
            );
        }

        if (
            empty($data['results']) ||
            !isset($data['results'][0])
        ) {
            throw new \Exception(
                'Отговорът от услугата не съдържа резултат за проверения домейн.'
            );
        }

        $domain = $data['results'][0];

        if (
            empty($domain['domainName']) ||
            strtolower($domain['domainName']) !== $domainName
        ) {
            throw new \Exception(
                "Върнатият домейн не съвпада с проверения домейн {$domainName}."
            );
        }

        if (
            !isset($domain['purchasable']) ||
            $domain['purchasable'] !== true
        ) {
            throw new \Exception(
                "Домейнът {$domainName} не е свободен за регистрация."
            );
        }

        return $domain;
    }

    /**
     * Register a domain.
     *
     * @param string $domainName
     * @param int $years
     * @return array
     *
     * @throws \Exception
     */
    public function registerDomain(string $domainName, int $years = 1): array
    {
        $response = $this->client()->post(
            '/core/v1/domains',
            [
                'json' => [
                    'domain' => [
                        'domainName' => $domainName,
                    ],
                    'years' => $years,
                ],
            ]
        );

        $statusCode = $response->getStatusCode();

        $data = json_decode((string) $response->getBody(), true);

        if (
            $statusCode < 200 ||
            $statusCode >= 300
        ) {
            throw new \Exception(
                "Възникна грешка при регистрацията на домейна: {$data['details']}."
            );
        }

        return [
            'status' => $statusCode,
            'response' => $data,
            'raw' => (string) $response->getBody(),
        ];
    }

    /**
     * Renew an existing domain.
     *
     * @param string $domainName
     * @param int $years
     * @param float|null $purchasePrice
     * @return array
     *
     * @throws \Exception
     */
    public function renewDomain(string $domainName, int $years = 1, ?float $purchasePrice = null): array
    {
        $data = [
            'years' => $years,
        ];

        if ($purchasePrice !== null) {
            $data['purchasePrice'] = $purchasePrice;
        }

        $response = $this->client()->post(
            "/core/v1/domains/{$domainName}:renew",
            [
                'json' => $data,
            ]
        );

        $statusCode = $response->getStatusCode();

        $result = json_decode((string) $response->getBody(), true);

        if (
            $statusCode < 200 ||
            $statusCode >= 300
        ) {
            throw new \Exception(
                "Възникна грешка при подновяването на домейна {$domainName}."
            );
        }

        return [
            'status' => $statusCode,
            'response' => $result,
            'raw' => (string) $response->getBody(),
        ];
    }

    /**
     * Update domain settings.
     *
     * @param string $domainName
     * @param bool|null $autorenewEnabled
     * @param bool|null $privacyEnabled
     * @param bool|null $locked
     * @return array
     *
     * @throws \Exception
     */
    public function updateDomain(
        string $domainName,
        ?bool $autorenewEnabled = null,
        ?bool $privacyEnabled = null,
        ?bool $locked = null
    ): array {

        $data = array_filter([
            'autorenewEnabled' => $autorenewEnabled,
            'privacyEnabled' => $privacyEnabled,
            'locked' => $locked,
        ], fn($value) => $value !== null);

        if (empty($data)) {
            throw new \Exception(
                'Няма избрани настройки за промяна.'
            );
        }

        $response = $this->client()->patch(
            "/core/v1/domains/{$domainName}",
            [
                'json' => $data,
            ]
        );

        $statusCode = $response->getStatusCode();

        $result = json_decode(
            (string) $response->getBody(),
            true
        );

        if (
            $statusCode < 200 ||
            $statusCode >= 300
        ) {
            throw new \Exception(
                "Възникна грешка при обновяването на домейна {$domainName}."
            );
        }

        return $result ?? [];
    }

    /**
     * Update domain lock status.
     *
     * @param string $domainName
     * @param bool $locked
     * @return array
     *
     * @throws \Exception
     */
    public function updateDomainLock(string $domainName, bool $locked): array
    {
        $response = $this->client()->patch(
            "/core/v1/domains/{$domainName}",
            [
                'json' => [
                    'locked' => $locked,
                ],
            ]
        );

        $statusCode = $response->getStatusCode();

        $result = json_decode(
            (string) $response->getBody(),
            true
        );

        if (
            str_contains($result['message'] ?? '', 'Domain does not support locking')
        ) {
            throw new \Exception(
                'Този домейн не поддържа функционалност за заключване и отключване.',
                $statusCode
            );
        }

        if (
            $statusCode === 409 &&
            str_contains($result['message'] ?? '', 'Domain can not be unlocked')
        ) {
            throw new \Exception(
                'Домейнът не може да бъде отключен, тъй като все още не са изминали 60 дни от регистрацията или последната промяна, която е наложила ограничението.',
                409
            );
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new \Exception(
                "Възникна грешка при промяната на заключването на домейна {$domainName}.",
                $statusCode
            );
        }

        return $result ?? [];
    }




    /**
     * Return all domain listings.
     *
     * @return array
     *
     * @throws \Exception
     */
    public function listDomains(): array
    {
        $response = $this->client()->get(
            '/core/v1/domains',
            [
                'query' => [
                    'perPage' => 250,
                    'includeRenewalPrice' => 'true',
                ],
            ]
        );

        $data = json_decode((string) $response->getBody(), true);

        return $data;
    }

    /**
     * Check domain pricing for registration years.
     *
     * @param string $domainName
     * @param array|null $years
     * @return array
     *
     * @throws \Exception
     */
    public function checkDomainPrice(string $domainName, ?array $years = null): array
    {
        $years = $years ?? range(1, 3);

        $promises = [];

        foreach ($years as $year) {
            $promises[$year] = $this->client()->getAsync(
                "/core/v1/domains/{$domainName}:getPricing",
                [
                    'query' => [
                        'years' => $year,
                    ],
                ]
            );
        }

        $responses = Utils::unwrap($promises);

        $prices = [];

        foreach ($responses as $year => $response) {
            $statusCode = $response->getStatusCode();
            $data = json_decode((string) $response->getBody(), true);

            if ($statusCode < 200 || $statusCode >= 300 || !is_array($data) || !array_key_exists('purchasePrice', $data)) {
                Log::info('Failed to retrieve domain pricing.', [
                    'domain' => $domainName,
                    'years' => $year,
                    'status' => $statusCode,
                    'response' => $data,
                ]);

                continue;
            }

            $prices[$year] = [
                'years' => (int) $year,
                'purchase_price' => $data['purchasePrice'],
                'renewal_price' => $data['renewalPrice'] ?? null,
                'transfer_price' => $data['transferPrice'] ?? null,
                'premium' => $data['premium'] ?? false,
            ];
        }

        return $prices;
    }

    /**
     * Get TLD pricing from Name.com.
     *
     * @param int $perPage
     * @param int $page
     * @param int $duration
     * @return array
     *
     * @throws \Exception
     */
    public function getTldPricing(int $perPage = 1000, int $page = 1, int $duration = 1): array
    {
        $tlds = [
            'eu',
            'net',
        ];

        $response = $this->client()->get(
            '/core/v1/tldpricing',
            [
                'query' => [
                    'perPage' => $perPage,
                    'page' => $page,
                    'duration' => $duration,
                    'tlds' => $tlds,
                ],
            ]
        );

        $data = json_decode((string) $response->getBody(), true);

        return $data;
    }

    /**
     * Check account balance.
     *
     * @return array
     */
    public function checkAccountBalance(): array
    {
        $response = $this->client()->get(
            '/core/v1/accountinfo/balance'
        );

        return json_decode((string) $response->getBody(), true);
    }

    /**
     * Synchronize the status of an external domain transfer.
     *
     * This method is executed by a cron job.
     * Pending transfers are skipped until the registrar confirms
     * that the transfer has been completed successfully.
     *
     * @param DomainTransfer $domain
     * @return void
     */
    public function synchronizeTransferStatus(DomainTransfer $domain): void
    {
        $domainData = $this->retrieveDomainData($domain->domain_name);
        $transferData = $this->retrieveTransferStatus($domain->domain_name);

        /** Skip transfers that have not been completed. */
        if (
            ($domainData['domainName'] ?? null) !== $domain->domain_name ||
            ($transferData['status'] ?? null) !== 'completed'
        ) {
            return;
        }

        $registeredDomain = Domain::where('domain_name', $domain->domain_name)
            ->where('user_id', $domain->user_id)
            ->firstOrFail();

        DB::transaction(function () use ($registeredDomain, $domain, $domainData) {

            $registeredDomain->update([
                'is_active' => true,
                'registered_at' => \Carbon\Carbon::parse($domainData['createDate'])->utc()->toDateTimeString(),
                'expires_at' => \Carbon\Carbon::parse($domainData['expireDate'])->utc()->toDateTimeString(),
            ]);

            $domain->update([
                'status' => DomainTransfer::STATUS_COMPLETED,
            ]);
        });
    }
}
