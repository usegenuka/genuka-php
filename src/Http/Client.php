<?php

declare(strict_types=1);

namespace Genuka\Http;

use Genuka\Config;
use Genuka\Exceptions\GenukaException;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\ResponseInterface;

class Client
{
    private GuzzleClient $client;
    private Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
        $this->client = new GuzzleClient([
            "base_uri" => $config->getBaseUri(),
            "headers" => $this->buildHeaders(),
        ]);
    }

    /**
     * @return array
     */
    private function buildHeaders(): array
    {
        $headers = [
            "Accept" => "application/json",
            "Content-Type" => "application/json",
            "Accept-Language" => $this->config->lang,
            "X-Timezone" => $this->config->timezone,
            "X-Request-ID" => $this->generateRequestId(),
        ];

        if ($this->config->token) {
            $headers["Authorization"] = "Bearer " . $this->config->token;
        }

        if ($this->config->companyId) {
            $headers["X-Company"] = $this->config->companyId;
        }

        if ($this->config->shopId) {
            $headers["X-Shop"] = $this->config->shopId;
        }

        return $headers;
    }

    private function generateRequestId(): string
    {
        return sprintf(
            "%04x%04x-%04x-%04x-%04x-%04x%04x%04x",
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
        );
    }

    public function setToken(string $token): void
    {
        $this->config->token = $token;
        $this->rebuildClient();
    }

    public function setCompanyId(string $companyId): void
    {
        $this->config->companyId = $companyId;
        $this->rebuildClient();
    }

    public function setShopId(string $shopId): void
    {
        $this->config->shopId = $shopId;
        $this->rebuildClient();
    }

    public function setLang(string $lang): void
    {
        $this->config->lang = $lang;
        $this->rebuildClient();
    }

    private function rebuildClient(): void
    {
        $this->client = new GuzzleClient([
            "base_uri" => $this->config->getBaseUri(),
            "headers" => $this->buildHeaders(),
        ]);
    }

    /**
     * @param string $uri
     * @param array $query
     * @throws GenukaException
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->request("GET", $uri, [
            RequestOptions::QUERY => $query,
        ]);
    }

    /**
     * @param string $uri
     * @param array $query
     *
     * @throws GenukaException
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->request("POST", $uri, [
            RequestOptions::JSON => $data,
        ]);
    }

    /**
     * @param string $uri
     * @param array $data
     *
     * @throws GenukaException
     */
    public function put(string $uri, array $data = []): array
    {
        return $this->request("PUT", $uri, [
            RequestOptions::JSON => $data,
        ]);
    }

    /**
     * @param string $uri
     * @param array $data
     *
     * @throws GenukaException
     */
    public function patch(string $uri, array $data = []): array
    {
        return $this->request("PATCH", $uri, [
            RequestOptions::JSON => $data,
        ]);
    }

    /**
     * @param string $uri
     * @throws GenukaException
     */
    public function delete(string $uri): array
    {
        return $this->request("DELETE", $uri);
    }

    /**
     * @param string $method
     * @param string $uri
     * @param array $options
     * @throws GenukaException
     */
    private function request(
        string $method,
        string $uri,
        array $options = [],
    ): array {
        try {
            $response = $this->client->request($method, $uri, $options);

            return $this->parseResponse($response);
        } catch (GuzzleException $e) {
            throw new GenukaException(
                $e->getMessage(),
                $e->getCode(),
                null,
                $e,
            );
        }
    }

    private function parseResponse(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();

        if (empty($body)) {
            return [];
        }

        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new GenukaException(
                "Invalid JSON response: " . json_last_error_msg(),
            );
        }

        return $data;
    }

    public function getConfig(): Config
    {
        return $this->config;
    }
}
