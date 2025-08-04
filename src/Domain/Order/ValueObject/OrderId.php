<?php

namespace Domain\Order\ValueObject;

class OrderId
{
    private string $value;

    public function __construct(string $value)
    {
        if (!preg_match('/^[a-zA-Z0-9\-]+$/', $value)) {
            throw new \InvalidArgumentException("Invalid Order ID");
        }

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }
}
