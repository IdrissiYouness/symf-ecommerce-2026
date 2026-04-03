<?php

namespace App\Cart\Strategy;

use App\Cart\CartInterface;
use App\Cart\Dto\Cart;
use Symfony\Component\HttpFoundation\RequestStack;

final class SessionCart implements CartInterface
{
    private const SESSION_KEY = 'cart';

    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function add(Cart $cart): void
    {
        $items = $this->read();

        $productId = $cart->getProductId();
        $quantity = max(1, $cart->getQuantity());

        $items[$productId] = ($items[$productId] ?? 0) + $quantity;

        $this->write($items);
    }

    public function remove(int $productId): void
    {
        $items = $this->read();

        unset($items[$productId]);

        $this->write($items);
    }

    public function update(Cart $cart): void
    {
        $items = $this->read();

        $productId = $cart->getProductId();
        $quantity = $cart->getQuantity();

        if ($quantity <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $quantity;
        }

        $this->write($items);
    }

    public function get(): array
    {
        return $this->read();
    }

    public function clear(): void
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || !$request->hasSession()) {
            return;
        }

        $request->getSession()->remove(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->read());
    }

    /**
     * @return array<int, int>
     */
    private function read(): array
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || !$request->hasSession()) {
            return [];
        }

        /** @var array<array-key, mixed> $raw */
        $raw = $request->getSession()->get(self::SESSION_KEY, []);

        $items = [];
        foreach ($raw as $productId => $quantity) {
            $productId = (int) $productId;
            $quantity = (int) $quantity;

            if ($productId > 0 && $quantity > 0) {
                $items[$productId] = $quantity;
            }
        }

        return $items;
    }

    /**
     * @param array<int, int> $items
     */
    private function write(array $items): void
    {
        $request = $this->requestStack->getCurrentRequest();

        if (!$request || !$request->hasSession()) {
            return;
        }

        $request->getSession()->set(self::SESSION_KEY, $items);
    }
}