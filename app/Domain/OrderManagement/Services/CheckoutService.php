<?php

namespace App\Domain\OrderManagement\Services;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\OrderManagement\Actions\CreateOrderAction;
use App\Domain\OrderManagement\DTOs\CreateOrderDTO;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        private PaymentSimulatorService $paymentSimulator,
        private CreateOrderAction $createOrderAction,
    ) {}

    public function checkout(Cart $cart, string $paymentMethod, array $selectedItemIds = []): Order
    {
        // Filter to only selected items, or use all if none specified
        $items = $cart->items->when(
            !empty($selectedItemIds),
            // Only checkout items the user explicitly selected,
            // allowing partial checkout without clearing the whole cart
            fn($c) => $c->filter(fn($item) => in_array($item->id, $selectedItemIds))
        );

        if ($items->isEmpty()) {
            throw new \Exception("No items selected for checkout.");
        }

        // Validate stock for selected items only
        foreach ($items as $item) {
            if ($item->quantity > $item->product->stock) {
                throw new \Exception("Insufficient stock for {$item->product->name}.");
            }
        }

        $total = $items->sum(fn($item) => $item->product->price * $item->quantity);

        $paymentSuccess = $this->paymentSimulator->process($total, $paymentMethod);

        if (!$paymentSuccess) {
            throw new \Exception("Payment failed. Orders over \$999 cannot be processed.");
        }

        return DB::transaction(function () use ($cart, $items, $paymentMethod, $total) {
            $dto = new CreateOrderDTO(
                userId: $cart->user_id,
                status: OrderStatus::Paid,
                paymentMethod: $paymentMethod,
                total: $total,
            );

            // Create order only from selected items
            $order = $this->createOrderAction->executeFromItems($dto, $items);

            foreach ($items as $item) {
                $product = \App\Domain\ProductCatalog\Models\Product::lockForUpdate()
                    ->find($item->product_id);

                if ($product->stock < $item->quantity) {
                    throw new \Exception("Insufficient stock for {$product->name}. Someone else just bought it.");
                }

                $product->decrement('stock', $item->quantity);

                // Only delete selected items from cart, leaving unselected ones intact
                $item->delete();
            }

            return $order;
        });
    }
}
