<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="/" class="text-2xl font-bold text-green-600">🛍 ShopWave</a>

        <div class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('marketplace') }}" class="text-gray-600 hover:text-green-600 transition">Marketplace</a>

            @auth
                <a href="{{ route('cart') }}" class="text-gray-600 hover:text-green-600 transition">🛒 Cart</a>

{{--                @if(auth()->user()->isVendor())--}}
{{--                    <a href="{{ route('vendor.products') }}" class="text-gray-600 hover:text-green-600 transition">My Products</a>--}}
{{--                    <a href="{{ route('vendor.orders') }}" class="text-gray-600 hover:text-green-600 transition">Vendor Orders</a>--}}
{{--                @endif--}}

{{--                <a href="{{ route('buyer.orders') }}" class="text-gray-600 hover:text-green-600 transition">My Orders</a>--}}
                @if(auth()->user()->isVendor())
                    <a href="{{ route('vendor.products') }}" class="text-gray-600 hover:text-green-600 transition">My Products</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-4 py-1.5 rounded-lg hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-green-600 transition">Login</a>
                <a href="{{ route('register') }}" class="bg-green-600 text-white px-4 py-1.5 rounded-lg hover:bg-green-700 transition">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>
