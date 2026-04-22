<?php

namespace App\Livewire\Cart;

use App\Domain\Cart\Actions\RemoveFromCartAction;
use App\Domain\Cart\Actions\UpdateCartItemAction;
use App\Domain\Cart\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartIndex extends Component
{
    // Tracks which cart item IDs are selected for checkout.
    // Defaults to all items selected so the user doesn't have
    // to manually select everything on first visit.
    public array $selectedItems = [];

    public function mount(): void
    {
        $cart = Cart::with('items')->where('user_id', Auth::id())->first();
        // Pre-select all items by default for convenience
        $this->selectedItems = $cart?->items->pluck('id')->toArray() ?? [];
    }

    public function updatedSelectedItems(): void
    {
        // Triggers re-render to recalculate selected total reactively
    }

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

        // Remove from selected if it was selected
        $this->selectedItems = array_filter(
            $this->selectedItems,
            fn($id) => $id !== $itemId
        );
    }

    public function getSelectedTotalProperty(): float
    {
        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();

        if (!$cart) return 0;

        return $cart->items
            ->filter(fn($item) => in_array($item->id, $this->selectedItems))
            ->sum(fn($item) => $item->product->price * $item->quantity);
    }

    public function proceedToCheckout(): void
    {
        if (empty($this->selectedItems)) {
            session()->flash('error', 'Please select at least one item to checkout.');
            return;
        }

        // Store selected item IDs in session so checkout knows what to process
        session(['checkout_items' => $this->selectedItems]);
        $this->redirect(route('checkout'), navigate: true);
    }

    public function render()
    {
        // TODO: Handle soft-deleted products in cart — if a vendor deletes a product
        // that a buyer has in their cart, the cart view will crash trying to access
        // $item->product->name on null. A production solution would either remove
        // orphaned cart items automatically or show a warning to the buyer that
        // the item is no longer available and block checkout for that item.

        // TODO: Price change transparency — currently the cart reflects live product
        // prices (no snapshot). If a vendor updates a price, the buyer's cart total
        // changes silently. A production solution would either snapshot the price
        // at cart-addition time and notify the buyer of changes, or show a visual
        // indicator when the price has changed since the item was added to cart.

        $cart = Cart::with('items.product.vendor')
            ->where('user_id', Auth::id())
            ->first();

        $groupedItems = $cart?->items->groupBy(
            fn($item) => $item->product->vendor->shop_name
        ) ?? collect();

        return view('livewire.cart.cart-index', compact('cart', 'groupedItems'))
            ->layout('layouts.app');
    }
}
