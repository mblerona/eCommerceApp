<?php

namespace App\Livewire\Cart;

use App\Domain\Cart\Actions\RemoveFromCartAction;
use App\Domain\Cart\Actions\UpdateCartItemAction;
use App\Domain\Cart\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartIndex extends Component
{
    public function updateQuantity(string $itemId, int $quantity): void
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $item = $cart->items()->findOrFail($itemId);

        try {
            (new UpdateCartItemAction())->execute($item, $quantity);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function removeItem(string $itemId): void
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $item = $cart->items()->findOrFail($itemId);
        (new RemoveFromCartAction())->execute($item);
    }

    public function render()
    {
        $cart = Cart::with('items.product.vendor')
            ->where('user_id', Auth::id())
            ->first();

        $groupedItems = $cart?->items->groupBy(fn($item) => $item->product->vendor->shop_name) ?? collect();

        return view('livewire.cart.cart-index', compact('cart', 'groupedItems'))
            ->layout('layouts.app');
    }
}
