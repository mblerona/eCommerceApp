<?php

namespace App\Domain\Cart\Actions;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\ProductCatalog\Models\Product;
use Illuminate\Support\Facades\Auth;

class AddToCartAction
{
    public function execute(Product $product, int $quantity = 1): CartItem
    {
        $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($newQuantity > $product->stock) {
                throw new \Exception("Not enough stock available.");
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            if ($quantity > $product->stock) {
                throw new \Exception("Not enough stock available.");
            }

            $cartItem = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return $cartItem;
    }
}
