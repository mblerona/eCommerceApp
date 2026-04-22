<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopWave — Marketplace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800">

{{-- Navbar --}}
<nav class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="/" class="text-2xl font-bold text-green-600">🛍 ShopWave</a>

        <div class="flex items-center gap-6 text-sm font-medium">
            <a href="{{ route('marketplace') }}" class="text-gray-600 hover:text-green-600 transition">Marketplace</a>

            @auth
                <a href="{{ route('cart') }}" class="text-gray-600 hover:text-green-600 transition">🛒 Cart</a>

                @if(auth()->user()->isVendor())
                    <a href="{{ route('vendor.products') }}" class="text-gray-600 hover:text-green-600 transition">My Products</a>
                @endif

{{--                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-green-600 transition">Dashboard</a>--}}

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

{{-- Hero --}}
<section class="bg-gradient-to-br from-green-50 to-white py-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-5xl font-extrabold text-gray-900 mb-4">
            Your <span class="text-green-600">Multi-Vendor</span> Marketplace
        </h1>
        <p class="text-xl text-gray-500 mb-8">
            Browse thousands of products from independent vendors. Fresh deals every day.
        </p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('marketplace') }}"
               class="bg-green-600 text-white px-8 py-3 rounded-xl text-lg font-semibold hover:bg-green-700 transition shadow-md">
                Browse Marketplace
            </a>
            @guest
                <a href="{{ route('register') }}"
                   class="border-2 border-green-600 text-green-600 px-8 py-3 rounded-xl text-lg font-semibold hover:bg-green-50 transition">
                    Start Selling
                </a>
            @endguest
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-16 px-4 bg-white">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
        <div class="p-6 rounded-2xl bg-green-50">
            <div class="text-4xl mb-3">🏪</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Multiple Vendors</h3>
            <p class="text-gray-500 text-sm">Shop from dozens of independent vendors all in one place.</p>
        </div>
        <div class="p-6 rounded-2xl bg-green-50">
            <div class="text-4xl mb-3">🛒</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Smart Cart</h3>
            <p class="text-gray-500 text-sm">Add items from multiple vendors, managed in one cart.</p>
        </div>
        <div class="p-6 rounded-2xl bg-green-50">
            <div class="text-4xl mb-3">⚡</div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Fast Checkout</h3>
            <p class="text-gray-500 text-sm">Simple and secure checkout with instant order confirmation.</p>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="bg-gray-50 border-t border-gray-100 py-6 text-center text-sm text-gray-400">
    © 2026 ShopWave. Built with Laravel & Livewire.
</footer>

</body>
</html>
