<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('buyer.orders') }}" wire:navigate class="text-green-600 hover:underline text-sm">← Back to Orders</a>
            <h1 class="text-3xl font-bold text-gray-800">Order Details</h1>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Items --}}
            <div class="md:col-span-2 bg-white rounded-xl shadow p-6">
                <h2 class="font-semibold text-gray-700 mb-4">Items</h2>
                <div class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center gap-4">
                            <img src="{{ $item->product->image_url }}" class="w-12 h-12 object-cover rounded-lg" />
                            <div class="flex-1">
                                <p class="font-medium text-gray-800 text-sm">{{ $item->product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $item->vendor->shop_name }} × {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-gray-800">${{ number_format($item->price * $item->quantity, 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Summary --}}
            <div class="bg-white rounded-xl shadow p-6 space-y-4">
                <h2 class="font-semibold text-gray-700">Summary</h2>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Order ID</p>
                    <p class="font-mono text-xs text-gray-700">{{ $order->id }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Date</p>
                    <p class="text-sm text-gray-700">{{ $order->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Payment Method</p>
                    <p class="text-sm text-gray-700">{{ ucfirst(str_replace('_', ' ', $order->payment_method->value)) }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 mb-1">Status</p>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->status->color() }}">
                        {{ $order->status->label() }}
                    </span>
                </div>
                <div class="border-t pt-4">
                    <div class="flex justify-between font-bold text-gray-800">
                        <span>Total</span>
                        <span class="text-green-600">${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
