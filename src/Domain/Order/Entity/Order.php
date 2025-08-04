<?php

namespace Domain\Order\Entity;

use Domain\Order\ValueObject\OrderId;

class Order
{
    private OrderId $id;

    private string $customerName;

    private \DateTimeImmutable $createdAt;

    public function __construct(OrderId $id, string $customerName)
    {
        $this->id = $id;
        $this->customerName = $customerName;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): OrderId
    {
        return $this->id;
    }

    public function getCustomerName(): string
    {
        return $this->customerName;
    }
}
