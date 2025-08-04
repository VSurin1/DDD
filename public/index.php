<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Infrastructure\Persistence\OrderRepository;
use Domain\Order\Service\OrderService;
use Application\Order\UseCase\CreateOrderUseCase;
use Presentation\Controller\OrderController;

$repository = new OrderRepository();
$service = new OrderService();
$useCase = new CreateOrderUseCase($repository, $service);
$controller = new OrderController($useCase);

$request = ['customerName' => 'Viktor'];
$controller->create($request);
