{{--<x-layouts.app.sidebar>--}}
{{--    <flux:main>--}}
{{--        {{ $slot }}--}}
{{--    </flux:main>--}}
{{--</x-layouts.app.sidebar>--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopWave</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">
<x-nav-bar />
{{ $slot }}
</body>
</html>
