<?php

declare(strict_types=1);

namespace Genuka\Tests\Unit\Services;

use Genuka\Config;
use Genuka\Http\Client;
use Genuka\Services\CartService;
use PHPUnit\Framework\TestCase;

class CartServiceTest extends TestCase
{
    private CartService $cart;

    protected function setUp(): void
    {
        $config = new Config();
        $http = new Client($config);
        $this->cart = new CartService($http);
    }

    public function test_cart_starts_empty(): void
    {
        $this->assertEmpty($this->cart->retrieve());
        $this->assertEquals(0, $this->cart->count());
        $this->assertEquals(0.0, $this->cart->total());
    }

    public function test_add_item_to_cart(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 2,
            'price' => 5000,
        ]);

        $items = $this->cart->retrieve();

        $this->assertCount(1, $items);
        $this->assertEquals('prod-1', $items[0]['product_id']);
        $this->assertEquals('var-1', $items[0]['variant_id']);
        $this->assertEquals(2, $items[0]['quantity']);
        $this->assertEquals(5000, $items[0]['price']);
    }

    public function test_add_multiple_items(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $this->cart->add([
            'product_id' => 'prod-2',
            'variant_id' => 'var-2',
            'quantity' => 3,
            'price' => 2000,
        ]);

        $this->assertEquals(2, $this->cart->count());
    }

    public function test_add_same_variant_replaces_item(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 5,
            'price' => 1000,
        ]);

        $this->assertEquals(1, $this->cart->count());
        $items = $this->cart->retrieve();
        $this->assertEquals(5, $items[0]['quantity']);
    }

    public function test_update_item_quantity(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $this->cart->update('var-1', ['quantity' => 10]);

        $items = $this->cart->retrieve();
        $this->assertEquals(10, $items[0]['quantity']);
    }

    public function test_update_nonexistent_item_does_nothing(): void
    {
        $this->cart->update('nonexistent', ['quantity' => 10]);

        $this->assertEmpty($this->cart->retrieve());
    }

    public function test_remove_item(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $this->cart->remove('var-1');

        $this->assertEmpty($this->cart->retrieve());
        $this->assertEquals(0, $this->cart->count());
    }

    public function test_clear_cart(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $this->cart->add([
            'product_id' => 'prod-2',
            'variant_id' => 'var-2',
            'quantity' => 2,
            'price' => 2000,
        ]);

        $this->cart->clear();

        $this->assertEmpty($this->cart->retrieve());
        $this->assertEquals(0, $this->cart->count());
        $this->assertEquals(0.0, $this->cart->total());
    }

    public function test_total_calculates_correctly(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'variant_id' => 'var-1',
            'quantity' => 2,
            'price' => 1000,
        ]);

        $this->cart->add([
            'product_id' => 'prod-2',
            'variant_id' => 'var-2',
            'quantity' => 3,
            'price' => 500,
        ]);

        // (2 * 1000) + (3 * 500) = 2000 + 1500 = 3500
        $this->assertEquals(3500.0, $this->cart->total());
    }

    public function test_methods_return_self_for_chaining(): void
    {
        $result = $this->cart
            ->add(['product_id' => 'p1', 'variant_id' => 'v1', 'quantity' => 1, 'price' => 100])
            ->update('v1', ['quantity' => 2])
            ->remove('v1')
            ->clear();

        $this->assertInstanceOf(CartService::class, $result);
    }

    public function test_add_item_without_variant_uses_product_id(): void
    {
        $this->cart->add([
            'product_id' => 'prod-1',
            'quantity' => 1,
            'price' => 1000,
        ]);

        $items = $this->cart->retrieve();
        $this->assertCount(1, $items);
        $this->assertEquals('prod-1', $items[0]['product_id']);
        $this->assertNull($items[0]['variant_id']);
    }
}
