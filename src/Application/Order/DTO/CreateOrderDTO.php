<?php

namespace Application\Order\DTO;

class CreateOrderDTO
{
    public string $customerName;

    public function __construct(string $customerName)
    {
        $this->customerName = $customerName;
    }
}
