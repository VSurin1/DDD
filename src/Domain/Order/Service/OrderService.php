<?php

namespace Domain\Order\Service;

class OrderService
{
    public function validateCustomerName(string $name): void
    {
        if (strlen($name) < 3) {
            throw new \InvalidArgumentException("Customer name too short");
        }
    }
}
