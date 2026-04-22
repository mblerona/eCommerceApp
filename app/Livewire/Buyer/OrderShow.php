<?php

namespace App\Livewire\Buyer;

use App\Domain\OrderManagement\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderShow extends Component
{
    public Order $order;

    public function mount(Order $order): void
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $this->order = $order;
    }

    public function render()
    {
        return view('livewire.buyer.order-show', ['order' => $this->order->load('items.product.vendor')])
            ->layout('layouts.app');
    }
}
