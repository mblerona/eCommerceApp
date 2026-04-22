<div>

    @if(session('message'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('message') }}
        </div>
    @endif
    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50">
            {{ session('error') }}
        </div>
    @endif
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Marketplace</h1>

        {{-- Filters --}}
        <div class="flex flex-wrap gap-4 mb-8 bg-white p-4 rounded-xl shadow-sm">
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Search products..."
                class="border border-gray-300 rounded-lg px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
            />

            <select wire:model.live="vendorFilter" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <option value="">All Vendors</option>
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}">{{ $vendor->shop_name }}</option>
                @endforeach
            </select>

            <input
                wire:model.live.debounce.300ms="minPrice"
                type="number"
                placeholder="Min $"
                class="border border-gray-300 rounded-lg px-4 py-2 w-24 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
            />

            <input
                wire:model.live.debounce.300ms="maxPrice"
                type="number"
                placeholder="Max $"
                class="border border-gray-300 rounded-lg px-4 py-2 w-24 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
            />
        </div>

        {{-- Products Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden flex flex-col">
                    <img
                        src="{{ $product->image_url }}"
                        alt="{{ $product->name }}"
                        class="w-full h-36 object-cover"
                    />
                    <div class="p-3 flex flex-col flex-1">
                        <h2 class="font-semibold text-gray-800 text-sm mb-1 line-clamp-2">{{ $product->name }}</h2>
                        <p class="text-xs text-gray-500 mb-1">{{ $product->vendor->shop_name }}</p>
                        <p class="text-blue-600 font-bold text-lg">${{ number_format($product->price, 2) }}</p>
                        <p class="text-xs text-gray-400">{{ $product->stock }} in stock</p>
                        @auth
                            <button
                                wire:click="addToCart('{{ $product->id }}')"
                                class="mt-auto w-full bg-green-600 text-white py-1.5 rounded-lg hover:bg-green-700 transition text-xs font-medium">
                                Add to Cart
                            </button>
                        @else
{{--                            <a href="{{ route('login') }}"--}}
{{--                               class="mt-auto w-full bg-gray-200 text-gray-600 py-1.5 rounded-lg hover:bg-gray-300 transition text-xs font-medium text-center block">--}}
{{--                                Login to Buy--}}
{{--                            </a>--}}
                        @endauth
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-5">No products found.</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
</div>
