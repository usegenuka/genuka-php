<?php

declare(strict_types=1);

namespace Genuka\Tests\Unit\Http;

use Genuka\Config;
use Genuka\Http\Client;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    public function test_client_can_be_instantiated(): void
    {
        $config = new Config();
        $client = new Client($config);

        $this->assertInstanceOf(Client::class, $client);
    }

    public function test_get_config_returns_config(): void
    {
        $config = new Config(token: 'test-token');
        $client = new Client($config);

        $this->assertSame($config, $client->getConfig());
    }

    public function test_set_token_updates_config(): void
    {
        $config = new Config();
        $client = new Client($config);

        $client->setToken('new-token');

        $this->assertEquals('new-token', $client->getConfig()->token);
    }

    public function test_set_company_id_updates_config(): void
    {
        $config = new Config();
        $client = new Client($config);

        $client->setCompanyId('company-123');

        $this->assertEquals('company-123', $client->getConfig()->companyId);
    }

    public function test_set_shop_id_updates_config(): void
    {
        $config = new Config();
        $client = new Client($config);

        $client->setShopId('shop-456');

        $this->assertEquals('shop-456', $client->getConfig()->shopId);
    }

    public function test_set_lang_updates_config(): void
    {
        $config = new Config();
        $client = new Client($config);

        $client->setLang('fr');

        $this->assertEquals('fr', $client->getConfig()->lang);
    }
}
