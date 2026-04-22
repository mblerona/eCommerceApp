<?php

namespace App\Domain\OrderManagement\DTOs;

use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Enums\PaymentMethod;

readonly class CreateOrderDTO
{
    public function __construct(
        public string $userId,
        public OrderStatus $status,
        public string $paymentMethod,
        public float $total,
    ) {}
}
