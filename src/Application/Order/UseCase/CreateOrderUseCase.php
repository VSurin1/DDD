<?php

namespace Application\Order\UseCase;

use Application\Order\DTO\CreateOrderDTO;
use Domain\Order\Entity\Order;
use Domain\Order\ValueObject\OrderId;
use Domain\Order\Repository\OrderRepositoryInterface;
use Domain\Order\Service\OrderService;

class CreateOrderUseCase
{
    private OrderRepositoryInterface $repository;

    private OrderService $service;

    public function __construct(OrderRepositoryInterface $repository, OrderService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function execute(CreateOrderDTO $dto): void
    {
        $this->service->validateCustomerName($dto->customerName);
        $order = new Order(new OrderId(uniqid()), $dto->customerName);
        $this->repository->save($order);
    }
}
