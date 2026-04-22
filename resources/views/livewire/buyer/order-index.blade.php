<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">My Orders</h1>

        @if($orders->count() > 0)
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">Order ID</th>
                        <th class="px-6 py-3 text-left">Date</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ substr($order->id, 0, 8) }}...</td>
                            <td class="px-6 py-4 text-gray-700">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">${{ number_format($order->total, 2) }}</td>
                            <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->status->color() }}">
                                        {{ $order->status->label() }}
                                    </span>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('buyer.orders.show', $order) }}" wire:navigate
                                   class="text-green-600 hover:underline text-xs font-medium">View</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <p class="text-gray-500 text-lg mb-4">No orders yet.</p>
                <a href="{{ route('marketplace') }}" class="text-green-600 hover:underline">Start Shopping</a>
            </div>
        @endif
    </div>
</div>
