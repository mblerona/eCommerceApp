<?php

namespace App\Domain\OrderManagement\Actions;

use App\Domain\Cart\Models\Cart;
use App\Domain\OrderManagement\DTOs\CreateOrderDTO;
use App\Domain\OrderManagement\Models\Order;

class CreateOrderAction
{
    public function execute(CreateOrderDTO $dto, Cart $cart): Order
    {
        $order = Order::create([
            'user_id' => $dto->userId,
            'status' => $dto->status,
            'payment_method' => $dto->paymentMethod,
            'total' => $dto->total,
        ]);

        foreach ($cart->items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'vendor_id' => $item->product->vendor_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        return $order;
    }
}
