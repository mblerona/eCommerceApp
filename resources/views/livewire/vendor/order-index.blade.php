<div>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Vendor Orders</h1>

        @if(session('message'))
            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('message') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
        @endif

        @if($orders->count() > 0)
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">Order ID</th>
                        <th class="px-6 py-3 text-left">Buyer</th>
                        <th class="px-6 py-3 text-left">Items</th>
                        <th class="px-6 py-3 text-left">Total</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Action</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ substr($order->id, 0, 8) }}...</td>
                            <td class="px-6 py-4 text-gray-700">{{ $order->user->name }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $order->items->count() }} item(s)</td>
                            <td class="px-6 py-4 font-semibold text-gray-800">${{ number_format($order->total, 2) }}</td>
                            <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->status->color() }}">
                                        {{ $order->status->label() }}
                                    </span>
                            </td>
                            <td class="px-6 py-4">
                                @php $next = match($order->status->value) {
                                        'paid' => 'shipped',
                                        'shipped' => 'delivered',
                                        default => null
                                    }; @endphp
                                @if($next)
                                    <button
                                        wire:click="updateStatus('{{ $order->id }}', '{{ $next }}')"
                                        wire:confirm="Mark as {{ ucfirst($next) }}?"
                                        class="bg-green-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-green-700 transition">
                                        Mark {{ ucfirst($next) }}
                                    </button>
                                @else
                                    <span class="text-gray-400 text-xs">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <p class="text-gray-500">No orders yet.</p>
            </div>
        @endif
    </div>
</div>
