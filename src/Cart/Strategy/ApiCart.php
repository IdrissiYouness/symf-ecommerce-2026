<?php

namespace App\Cart\Strategy;

use App\Cart\CartInterface;
use App\Cart\Dto\Cart;

final class ApiCart implements CartInterface
{
    public function add(Cart $cart): void
    {
        dd('ApiCart::add', $cart);
    }

    public function remove(int $productId): void
    {
        dd('ApiCart::remove', $productId);
    }

    public function update(Cart $cart): void
    {
        dd('ApiCart::update', $cart);
    }

    public function get(): array
    {
        dd('ApiCart::get');
    }

    public function clear(): void
    {
        dd('ApiCart::clear');
    }

    public function count(): int
    {
        dd('ApiCart::count');
    }
}