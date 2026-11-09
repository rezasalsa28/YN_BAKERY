<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bakery Shop') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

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
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

    @stack('scripts')

</body>

</html>
