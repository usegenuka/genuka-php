<?php

declare(strict_types=1);

namespace Genuka;

class Config
{
    public function __construct(
        public ?string $token = null,
        public string $lang = 'en',
        public ?string $companyId = null,
        public ?string $shopId = null,
        public bool $adminMode = false,
        public string $version = '2023-11',
        public ?string $domain = null,
        public string $apiBaseUrl = 'https://api.genuka.com',
        public string $timezone = 'Africa/Douala',
    ) {}

    public static function fromArray(array $config): self
    {
        return new self(
            token: $config['token'] ?? null,
            lang: $config['lang'] ?? 'en',
            companyId: $config['companyId'] ?? $config['id'] ?? null,
            shopId: $config['shopId'] ?? null,
            adminMode: $config['adminMode'] ?? false,
            version: $config['version'] ?? '2023-11',
            domain: $config['domain'] ?? null,
            apiBaseUrl: $config['apiBaseUrl'] ?? 'https://api.genuka.com',
            timezone: $config['timezone'] ?? 'Africa/Douala',
        );
    }

    public function getBaseUri(): string
    {
        $base = rtrim($this->apiBaseUrl, '/');
        $path = $this->adminMode ? "/{$this->version}/admin" : "/{$this->version}";

        return $base . $path;
    }
}
