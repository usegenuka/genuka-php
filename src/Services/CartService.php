<?php

declare(strict_types=1);

namespace Genuka\Services;

class CartService
{
    private array $items = [];

    public function __construct(
        protected \Genuka\Http\Client $http
    ) {}

    public function add(array $item): self
    {
        $variantId = $item['variant_id'] ?? $item['product_id'];

        $this->items[$variantId] = [
            'product_id' => $item['product_id'],
            'variant_id' => $item['variant_id'] ?? null,
            'quantity' => $item['quantity'] ?? 1,
            'price' => $item['price'] ?? 0,
        ];

        return $this;
    }

    public function update(string $variantId, array $data): self
    {
        if (isset($this->items[$variantId])) {
            $this->items[$variantId] = array_merge($this->items[$variantId], $data);
        }

        return $this;
    }

    public function remove(string $variantId): self
    {
        unset($this->items[$variantId]);

        return $this;
    }

    public function clear(): self
    {
        $this->items = [];

        return $this;
    }

    public function retrieve(): array
    {
        return array_values($this->items);
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function total(): float
    {
        return array_reduce($this->items, function ($carry, $item) {
            return $carry + ($item['price'] * $item['quantity']);
        }, 0);
    }
}
