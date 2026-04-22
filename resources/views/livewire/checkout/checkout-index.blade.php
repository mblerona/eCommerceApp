<div>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Checkout</h1>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-6">
                {{ session('error') }}
            </div>
        @endif

        @if($cart && $cart->items->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                {{-- Order Summary --}}
                <div class="md:col-span-2 space-y-4">
                    <div class="bg-white rounded-xl shadow p-6">
                        <h2 class="font-semibold text-gray-700 mb-4">Order Summary</h2>
                        <div class="divide-y divide-gray-100">
                            @foreach($cart->items as $item)
                                <div class="py-3 flex items-center gap-4">
                                    <img src="{{ $item->product->image_url }}" class="w-12 h-12 object-cover rounded-lg" />
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-800 text-sm">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $item->product->vendor->shop_name }} × {{ $item->quantity }}</p>
                                    </div>
                                    <p class="font-semibold text-gray-800">${{ number_format($item->product->price * $item->quantity, 2) }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Payment --}}
                <div class="space-y-4">
                    <div class="bg-white rounded-xl shadow p-6">
                        <h2 class="font-semibold text-gray-700 mb-4">Payment</h2>

                        <div class="space-y-3 mb-6">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" wire:model="paymentMethod" value="credit_card" class="text-green-600" />
                                <span class="text-sm text-gray-700">💳 Credit Card</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="radio" wire:model="paymentMethod" value="wallet" class="text-green-600" />
                                <span class="text-sm text-gray-700">👛 Wallet</span>
                            </label>
                        </div>

                        <div class="border-t pt-4 mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-2">
                                <span>Subtotal</span>
                                <span>${{ number_format($cart->total(), 2) }}</span>
                            </div>
                            <div class="flex justify-between font-bold text-lg text-gray-800">
                                <span>Total</span>
                                <span class="text-green-600">${{ number_format($cart->total(), 2) }}</span>
                            </div>
                        </div>

                        @if($cart->total() > 999)
                            <div class="bg-yellow-50 text-yellow-700 text-xs p-3 rounded-lg mb-4">
                                ⚠️ Orders over $999 will be declined.
                            </div>
                        @endif

                        <button
                            wire:click="checkout"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50 cursor-not-allowed"
                            class="w-full bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                            <span wire:loading.remove>Place Order</span>
                            <span wire:loading>Processing...</span>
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
