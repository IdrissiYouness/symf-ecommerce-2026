<?php

namespace App\Cart\Dto;

final class Cart
{
    public function __construct(
        private int $productId,
        private int $quantity = 1,
    ) {
        if ($this->quantity < 1) {
            $this->quantity = 1;
        }
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}