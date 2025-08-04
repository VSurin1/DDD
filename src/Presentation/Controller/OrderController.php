<?php

namespace Presentation\Controller;

use Application\Order\UseCase\CreateOrderUseCase;
use Application\Order\DTO\CreateOrderDTO;

class OrderController
{
    private CreateOrderUseCase $useCase;

    public function __construct(CreateOrderUseCase $useCase)
    {
        $this->useCase = $useCase;
    }

    public function create(array $request): void
    {
        $dto = new CreateOrderDTO($request['customerName']);
        $this->useCase->execute($dto);
        echo "✅ Order created successfully for {$dto->customerName}\n";
    }
}
