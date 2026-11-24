<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Roemah Roti') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#EEFED7] min-h-screen flex flex-col text-gray-800 selection:bg-[#ABCB78] selection:text-white">

    {{-- NAVBAR --}}
    @guest
        @include('partials.navbar-public')
    @else
        @switch(auth()->user()->role)
            @case('owner')
                @include('partials.navbar-admin')
            @break

            @case('cashier')
                @include('partials.navbar-cashier')
            @break

            @case('customer')
                @include('partials.navbar-customer')
            @break

            @default
                @include('partials.navbar-public')
        @endswitch
    @endguest

    {{-- PAGE CONTENT --}}
    <main class="flex-1">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>

    @stack('scripts')

</body>

</html>
