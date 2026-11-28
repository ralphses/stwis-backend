<?php

namespace App\Utils;

use App\Models\Product;

class CartItem
{
    private Product $product;
    private int $quantity;
    private int $maxQuantity;
    private float $amount;

    public function __construct(Product $product, int $quantity, int $maxQuantity) {
        $this->product = $product;
        $this->quantity = $quantity;
        $this->maxQuantity = $maxQuantity;

        $this->amount = $this->resolveAmount();
    }

    public function getProduct(): Product {
        return $this->product;
    }

    public function getQuantity(): int {
        return $this->quantity;
    }

    private function resolveAmount(): float|int
    {
        return $this->product->price * $this->quantity;
    }

    public function getAmount(): float|int
    {
        return $this->amount;
    }

    public function getSubTotal(): float|int
    {
        return $this->amount;
    }

    public function getMaxQuantity(): int
    {
        return $this->maxQuantity;
    }

}
