<?php

namespace App\Livewire\Checkout;

use App\Domain\Cart\Models\Cart;
use App\Domain\Cart\Models\CartItem;
use App\Domain\OrderManagement\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CheckoutIndex extends Component
{
    public string $paymentMethod = 'credit_card';

    public function checkout(CheckoutService $checkoutService): void
    {
        $cart = Cart::with('items.product.vendor')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            session()->flash('error', 'Your cart is empty.');
            return;
        }

        $selectedItemIds = session('checkout_items', []);

        try {
            $order = $checkoutService->checkout($cart, $this->paymentMethod, $selectedItemIds);
            session()->forget('checkout_items');
            $this->redirect(route('buyer.orders.show', $order), navigate: true);
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $cart = Cart::with('items.product.vendor')
            ->where('user_id', Auth::id())
            ->first();

        $selectedItemIds = session('checkout_items', []);

        // Fetch selected CartItem models directly from DB to avoid
        // Livewire serialization issues with Eloquent collections
        $selectedItems = CartItem::with('product.vendor')
            ->whereIn('id', $selectedItemIds)
            ->get();

        $total = $selectedItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('livewire.checkout.checkout-index', compact('cart', 'selectedItems', 'total'))
            ->layout('layouts.app');
    }
}
