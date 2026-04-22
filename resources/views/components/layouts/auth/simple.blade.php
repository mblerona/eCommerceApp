<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <style>
        input { color: #1a1a1a !important; }
        label { color: #374151 !important; }
        .text-zinc-600, .text-zinc-400 { color: #4b5563 !important; }
        h1, h2, h3, p { color: #111827; }
    </style>
</head>
<body class="min-h-screen bg-gray-50 antialiased">
<div class="flex min-h-screen">

    {{-- Left Panel --}}
    <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-green-600 to-green-800 flex-col justify-between p-10">
        <a href="{{ route('home') }}" class="text-white text-2xl font-bold">🛍 ShopWave</a>

        <div>
            <h2 class="text-4xl font-bold text-white mb-4 leading-tight">
                Your trusted<br>multi-vendor<br>marketplace
            </h2>
            <p class="text-green-100 text-lg">
                Buy from hundreds of vendors or start selling your own products today.
            </p>
        </div>

        <div class="space-y-1">
            <div class="flex items-center gap-3 text-green-100">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm">✓</div>
                <span>Secure checkout with payment simulation</span>
            </div>
            <div class="flex items-center gap-3 text-green-100">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm">✓</div>
                <span>Multi-vendor cart in one place</span>
            </div>
            <div class="flex items-center gap-3 text-green-100">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm">✓</div>
                <span>Real-time order tracking</span>
            </div>
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="w-full lg:w-1/2 flex flex-col items-center justify-center p-8 bg-white">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <a href="{{ route('home') }}" class="flex lg:hidden items-center gap-2 mb-8 justify-center">
                <span class="text-2xl font-bold text-green-600">🛍 ShopWave</span>
            </a>

            {{-- Form slot --}}
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 text-gray-800 [&_label]:text-gray-700 [&_input]:text-gray-900 [&_input::placeholder]:text-gray-400">
                {{ $slot }}
            </div>

            {{-- Back to home --}}
            <p class="text-center text-sm text-gray-500 mt-6">
                <a href="{{ route('home') }}" class="hover:text-green-600 transition">← Back to homepage</a>
            </p>
        </div>
    </div>

</div>
@fluxScripts
</body>
</html>
