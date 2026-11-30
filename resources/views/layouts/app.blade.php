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

<body
    class="font-sans antialiased bg-[#EEFED7] min-h-screen flex flex-col text-gray-800 selection:bg-[#ABCB78] selection:text-white">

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




    {{-- FLOATING WHATSAPP BUTTON: PUBLIC & CUSTOMER ONLY --}}
    @if (!auth()->check() || auth()->user()->role === 'customer')
        <a href="https://wa.me/6282134840011" target="_blank" rel="noopener noreferrer"
            aria-label="Hubungi kami melalui WhatsApp"
            class="fixed bottom-6 right-6 z-50 flex items-center justify-center
               w-14 h-14 rounded-full
               bg-[#25D366] text-white
               shadow-lg shadow-black/20
               hover:bg-[#20BA5A] hover:scale-110
               transition-all duration-300 group">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8">
                <path
                    d="M20.52 3.48A11.82 11.82 0 0 0 12.08 0C5.5 0 .15 5.35.15 11.93c0 2.1.55 4.15 1.6 5.96L.05 24l6.27-1.64a11.9 11.9 0 0 0 5.76 1.47h.01c6.58 0 11.93-5.35 11.93-11.93a11.84 11.84 0 0 0-3.5-8.42ZM12.09 21.8a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.72.97.99-3.63-.24-.37a9.85 9.85 0 0 1-1.52-5.25c0-5.45 4.44-9.89 9.9-9.89a9.82 9.82 0 0 1 7 2.9 9.83 9.83 0 0 1 2.89 7c0 5.45-4.44 9.89-9.9 9.89Zm5.43-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.68-2.08-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.48-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.87 1.22 3.07c.15.2 2.1 3.2 5.08 4.49.71.3 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.13-.27-.2-.57-.35Z" />
            </svg>
        </a>
    @endif



</body>

</html>
