<?php

namespace App\Domain\Cart\Actions;

use App\Domain\Cart\Models\CartItem;

class UpdateCartItemAction
{
    public function execute(CartItem $cartItem, int $quantity): CartItem
    {
        if ($quantity > $cartItem->product->stock) {
            throw new \Exception("Not enough stock available.");
        }

        if ($quantity <= 0) {
            $cartItem->delete();
            return $cartItem;
        }

        $cartItem->update(['quantity' => $quantity]);
        return $cartItem->fresh();
    }
}
