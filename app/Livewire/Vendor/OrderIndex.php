<?php


namespace App\Livewire\Vendor;

use App\Domain\OrderManagement\Actions\UpdateOrderStatusAction;
use App\Domain\OrderManagement\Enums\OrderStatus;
use App\Domain\OrderManagement\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class OrderIndex extends Component
{
    use WithPagination;

    public function updateStatus(string $orderId, string $newStatus): void
    {
        $order = Order::findOrFail($orderId);
        $vendorId = Auth::user()->vendor->id;

        $hasItems = $order->items()->where('vendor_id', $vendorId)->exists();

        if (!$hasItems) {
            abort(403);
        }

        try {
            (new UpdateOrderStatusAction())->execute($order, OrderStatus::from($newStatus));
            session()->flash('message', 'Order status updated.');
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $vendorId = Auth::user()->vendor->id;

        $orders = Order::with('items.product', 'user')
            ->whereHas('items', fn($q) => $q->where('vendor_id', $vendorId))
            ->latest()
            ->paginate(10);

        return view('livewire.vendor.order-index', compact('orders'))
            ->layout('layouts.app');
    }
}
