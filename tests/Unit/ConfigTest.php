<?php

declare(strict_types=1);

namespace Genuka\Tests\Unit;

use Genuka\Config;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    public function test_default_values(): void
    {
        $config = new Config();

        $this->assertNull($config->token);
        $this->assertEquals('en', $config->lang);
        $this->assertNull($config->companyId);
        $this->assertNull($config->shopId);
        $this->assertFalse($config->adminMode);
        $this->assertEquals('2023-11', $config->version);
        $this->assertNull($config->domain);
        $this->assertEquals('https://api.genuka.com', $config->apiBaseUrl);
        $this->assertEquals('Africa/Douala', $config->timezone);
    }

    public function test_custom_values(): void
    {
        $config = new Config(
            token: 'test-token',
            lang: 'fr',
            companyId: 'company-123',
            shopId: 'shop-456',
            adminMode: true,
            version: '2024-01',
            domain: 'test.genuka.com',
            apiBaseUrl: 'https://custom-api.genuka.com',
            timezone: 'Europe/Paris',
        );

        $this->assertEquals('test-token', $config->token);
        $this->assertEquals('fr', $config->lang);
        $this->assertEquals('company-123', $config->companyId);
        $this->assertEquals('shop-456', $config->shopId);
        $this->assertTrue($config->adminMode);
        $this->assertEquals('2024-01', $config->version);
        $this->assertEquals('test.genuka.com', $config->domain);
        $this->assertEquals('https://custom-api.genuka.com', $config->apiBaseUrl);
        $this->assertEquals('Europe/Paris', $config->timezone);
    }

    public function test_from_array_with_defaults(): void
    {
        $config = Config::fromArray([]);

        $this->assertNull($config->token);
        $this->assertEquals('en', $config->lang);
        $this->assertEquals('2023-11', $config->version);
    }

    public function test_from_array_with_custom_values(): void
    {
        $config = Config::fromArray([
            'token' => 'my-token',
            'lang' => 'fr',
            'companyId' => 'comp-id',
            'shopId' => 'shop-id',
            'adminMode' => true,
            'version' => '2024-01',
            'domain' => 'shop.genuka.com',
            'apiBaseUrl' => 'https://api.test.com',
            'timezone' => 'Africa/Lagos',
        ]);

        $this->assertEquals('my-token', $config->token);
        $this->assertEquals('fr', $config->lang);
        $this->assertEquals('comp-id', $config->companyId);
        $this->assertEquals('shop-id', $config->shopId);
        $this->assertTrue($config->adminMode);
        $this->assertEquals('2024-01', $config->version);
        $this->assertEquals('shop.genuka.com', $config->domain);
        $this->assertEquals('https://api.test.com', $config->apiBaseUrl);
        $this->assertEquals('Africa/Lagos', $config->timezone);
    }

    public function test_from_array_supports_id_alias(): void
    {
        $config = Config::fromArray([
            'id' => 'company-from-id',
        ]);

        $this->assertEquals('company-from-id', $config->companyId);
    }

    public function test_company_id_takes_precedence_over_id(): void
    {
        $config = Config::fromArray([
            'id' => 'from-id',
            'companyId' => 'from-company-id',
        ]);

        $this->assertEquals('from-company-id', $config->companyId);
    }

    public function test_get_base_uri_without_admin_mode(): void
    {
        $config = new Config(
            apiBaseUrl: 'https://api.genuka.com',
            version: '2023-11',
            adminMode: false,
        );

        $this->assertEquals('https://api.genuka.com/2023-11', $config->getBaseUri());
    }

    public function test_get_base_uri_with_admin_mode(): void
    {
        $config = new Config(
            apiBaseUrl: 'https://api.genuka.com',
            version: '2023-11',
            adminMode: true,
        );

        $this->assertEquals('https://api.genuka.com/2023-11/admin', $config->getBaseUri());
    }

    public function test_get_base_uri_trims_trailing_slash(): void
    {
        $config = new Config(
            apiBaseUrl: 'https://api.genuka.com/',
            version: '2023-11',
        );

        $this->assertEquals('https://api.genuka.com/2023-11', $config->getBaseUri());
    }
}
