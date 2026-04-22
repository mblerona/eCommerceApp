<?php

namespace App\Domain\OrderManagement\Services;

use App\Domain\Cart\Models\Cart;
use App\Domain\OrderManagement\Actions\CreateOrderAction;
use App\Domain\OrderManagement\DTOs\CreateOrderDTO;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        private PaymentSimulatorService $paymentSimulator,
        private CreateOrderAction $createOrderAction,
    ) {}

    public function checkout(Cart $cart, string $paymentMethod): Order
    {
        if ($cart->items->isEmpty()) {
            throw new \Exception("Your cart is empty.");
        }

        // Validate stock
        foreach ($cart->items as $item) {
            if ($item->quantity > $item->product->stock) {
                throw new \Exception("Insufficient stock for {$item->product->name}.");
            }
        }

        $total = $cart->total();

        // Simulate payment
        $paymentSuccess = $this->paymentSimulator->process($total, $paymentMethod);

        if (!$paymentSuccess) {
            throw new \Exception("Payment failed. Orders over \$999 cannot be processed.");
        }

        return DB::transaction(function () use ($cart, $paymentMethod, $total) {
            $dto = new CreateOrderDTO(
                userId: $cart->user_id,
                status: OrderStatus::Paid,
                paymentMethod: $paymentMethod,
                total: $total,
            );

            $order = $this->createOrderAction->execute($dto, $cart);

            // Decrement stock with pessimistic lock to prevent race conditions
            foreach ($cart->items as $item) {
                $product = \App\Domain\ProductCatalog\Models\Product::lockForUpdate()
                    ->find($item->product_id);

                if ($product->stock < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$product->name}. Someone else just bought it.");
                }

                $product->decrement('stock', $item->quantity);
            }

            // Clear cart
            $cart->items()->delete();

            return $order;
        });
    }
}
