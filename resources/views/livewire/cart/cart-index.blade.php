<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Shopping Cart</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if($cart && $groupedItems->count() > 0)
            <div class="space-y-6">
                @foreach($groupedItems as $shopName => $items)
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <div class="bg-gray-50 px-6 py-3 border-b">
                            <h2 class="font-semibold text-gray-700">{{ $shopName }}</h2>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @foreach($items as $item)
                                <div class="px-6 py-4 flex items-center gap-4">
                                    {{-- Checkbox to select item for checkout --}}
                                    <input
                                        type="checkbox"
                                        wire:model.live="selectedItems"
                                        value="{{ $item->id }}"
                                        class="w-4 h-4 text-green-600 rounded"
                                    />
                                    <img src="{{ $item->product->image_url }}" class="w-16 h-16 object-cover rounded-lg" />
                                    <div class="flex-1">
                                        <h3 class="font-medium text-gray-800">{{ $item->product->name }}</h3>
                                        <p class="text-green-600 font-bold">${{ number_format($item->product->price, 2) }}</p>
                                        <p class="text-xs text-gray-400">{{ $item->product->stock }} in stock</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button
                                            wire:click="updateQuantity('{{ $item->id }}', {{ $item->quantity - 1 }})"
                                            class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center font-bold text-gray-600">
                                            −
                                        </button>
                                        <span class="w-8 text-center font-medium">{{ $item->quantity }}</span>
                                        <button
                                            wire:click="updateQuantity('{{ $item->id }}', {{ $item->quantity + 1 }})"
                                            class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center font-bold text-gray-600">
                                            +
                                        </button>
                                    </div>
                                    <p class="w-24 text-right font-semibold text-gray-800">
                                        ${{ number_format($item->product->price * $item->quantity, 2) }}
                                    </p>
                                    <button
                                        wire:click="removeItem('{{ $item->id }}')"
                                        class="text-red-400 hover:text-red-600 transition">
                                        ✕
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- Selected Total & Checkout --}}
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm text-gray-500">{{ count($selectedItems) }} item(s) selected</p>
                            <p class="text-xl font-bold text-gray-800">
                                Selected Total:
                                <span class="text-green-600">${{ number_format($this->selectedTotal, 2) }}</span>
                            </p>
                        </div>
                        <button
                            wire:click="proceedToCheckout"
                            class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition font-medium">
                            Checkout Selected →
                        </button>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow p-12 text-center">
                <p class="text-gray-500 text-lg mb-4">Your cart is empty.</p>
                <a href="{{ route('marketplace') }}" class="text-green-600 hover:underline">Browse Marketplace</a>
            </div>
        @endif
    </div>
</div>
