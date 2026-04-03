<?php

namespace App\Cart;

use App\Cart\Dto\Cart;
use App\Cart\Strategy\SessionCart;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class CartHandler
{
    public function __construct(
        #[Autowire(service: SessionCart::class)]
        private CartInterface $cartStrategy,
    ) {
    }

    public function add(Cart $cart): void
    {
        $this->cartStrategy->add($cart);
    }

    public function remove(int $productId): void
    {
        $this->cartStrategy->remove($productId);
    }

    public function update(Cart $cart): void
    {
        $this->cartStrategy->update($cart);
    }

    /**
     * @return array<int, int>
     */
    public function get(): array
    {
        return $this->cartStrategy->get();
    }

    public function clear(): void
    {
        $this->cartStrategy->clear();
    }

    public function count(): int
    {
        return $this->cartStrategy->count();
    }
}