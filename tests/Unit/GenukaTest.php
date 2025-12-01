<?php

declare(strict_types=1);

namespace Genuka\Tests\Unit;

use Genuka\Genuka;
use Genuka\Services\AddressService;
use Genuka\Services\ArticleService;
use Genuka\Services\BlogService;
use Genuka\Services\CartService;
use Genuka\Services\CollectionService;
use Genuka\Services\CompanyService;
use Genuka\Services\CustomerService;
use Genuka\Services\OrderService;
use Genuka\Services\PageService;
use Genuka\Services\PaymentMethodService;
use Genuka\Services\ProductService;
use Genuka\Services\ShippingService;
use Genuka\Services\ShopService;
use PHPUnit\Framework\TestCase;

class GenukaTest extends TestCase
{
    public function test_create_returns_genuka_instance(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(Genuka::class, $genuka);
    }

    public function test_create_with_config(): void
    {
        $genuka = Genuka::create([
            'token' => 'test-token',
            'lang' => 'fr',
        ]);

        $this->assertInstanceOf(Genuka::class, $genuka);
    }

    public function test_company_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(CompanyService::class, $genuka->company());
    }

    public function test_shops_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(ShopService::class, $genuka->shops());
    }

    public function test_products_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(ProductService::class, $genuka->products());
    }

    public function test_customers_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(CustomerService::class, $genuka->customers());
    }

    public function test_orders_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(OrderService::class, $genuka->orders());
    }

    public function test_collections_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(CollectionService::class, $genuka->collections());
    }

    public function test_pages_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(PageService::class, $genuka->pages());
    }

    public function test_blogs_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(BlogService::class, $genuka->blogs());
    }

    public function test_articles_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(ArticleService::class, $genuka->articles());
    }

    public function test_cart_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(CartService::class, $genuka->cart());
    }

    public function test_addresses_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(AddressService::class, $genuka->addresses());
    }

    public function test_payment_methods_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(PaymentMethodService::class, $genuka->paymentMethods());
    }

    public function test_shippings_service_available(): void
    {
        $genuka = Genuka::create();

        $this->assertInstanceOf(ShippingService::class, $genuka->shippings());
    }

    public function test_set_token(): void
    {
        $genuka = Genuka::create();
        $genuka->setToken('my-token');

        $this->assertInstanceOf(Genuka::class, $genuka);
    }

    public function test_set_company_id(): void
    {
        $genuka = Genuka::create();
        $genuka->setCompanyId('company-123');

        $this->assertEquals('company-123', $genuka->getCompanyId());
    }

    public function test_set_shop_id(): void
    {
        $genuka = Genuka::create();
        $genuka->setShopId('shop-456');

        $this->assertEquals('shop-456', $genuka->getShopId());
    }

    public function test_set_lang(): void
    {
        $genuka = Genuka::create();
        $genuka->setLang('fr');

        $this->assertInstanceOf(Genuka::class, $genuka);
    }

    public function test_get_company_id_returns_null_by_default(): void
    {
        $genuka = Genuka::create();

        $this->assertNull($genuka->getCompanyId());
    }

    public function test_get_shop_id_returns_null_by_default(): void
    {
        $genuka = Genuka::create();

        $this->assertNull($genuka->getShopId());
    }

    public function test_services_return_same_instance(): void
    {
        $genuka = Genuka::create();

        $products1 = $genuka->products();
        $products2 = $genuka->products();

        $this->assertSame($products1, $products2);
    }
}
