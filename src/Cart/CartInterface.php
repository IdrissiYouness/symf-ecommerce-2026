<?php

namespace App\Cart;

use App\Cart\Dto\Cart;

interface CartInterface
{
    public function add(Cart $cart): void;

    public function remove(int $productId): void;

    public function update(Cart $cart): void;

    /**
     * @return array<int, int> productId => quantity
     */
    public function get(): array;

    public function clear(): void;

    public function count(): int;
}