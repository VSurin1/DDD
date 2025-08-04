<?php

namespace Infrastructure\Persistence;

use Domain\Order\Entity\Order;
use Domain\Order\ValueObject\OrderId;
use Domain\Order\Repository\OrderRepositoryInterface;

class OrderRepository implements OrderRepositoryInterface
{
    private array $storage = [];

    public function save(Order $order): void
    {
        $this->storage[$order->getId()->getValue()] = $order;
    }

    public function findById(OrderId $id): ?Order
    {
        return $this->storage[$id->getValue()] ?? null;
    }
}
