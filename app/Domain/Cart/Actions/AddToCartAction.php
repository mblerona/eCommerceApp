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

    // TODO: Vendor adds their own product to cart — currently filtered from marketplace
// but a direct POST request could bypass the UI check. A production solution
// would validate in this action that the authenticated user is not the vendor
// of the product being added.

// TODO: Product status changes after cart addition — if a vendor archives or
// drafts a product after a buyer adds it to their cart, the buyer can still
// checkout that product. A production solution would validate product status
// at checkout time and reject archived/draft products.
}
