@php
    $customerCartCount = auth()->check()
        ? (int) \App\Models\Cart::where('user_id', auth()->id())->sum('qty')
        : 0;
@endphp

<nav x-data="{ open: false, profileOpen: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/40 relative z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center group">
                <img src="{{ asset('images/logoyn.png') }}" alt="Roemah Roti"
                    class="h-7 md:h-9 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>

            {{-- NAVIGATION --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}"
                    class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    Home
                </a>

                <a href="{{ route('product') }}"
                    class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    Shop
                </a>

                <a href="{{ route('customer.orders.index') }}"
                    class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    My Orders
                </a>
            </div>

            {{-- RIGHT ACTIONS --}}
            <div class="hidden md:flex items-center gap-5">

                {{-- CART --}}
                <a href="{{ route('customer.cart.index') }}"
                    class="relative inline-flex items-center justify-center text-[#93BC56] hover:text-[#ABCB78] transition p-2 rounded-full hover:bg-white/60"
                    title="Shopping Cart"
                    aria-label="Shopping Cart">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    @if ($customerCartCount > 0)
                        <span
                            class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#93BC56] text-white text-[10px] font-bold flex items-center justify-center leading-none shadow-sm">
                            {{ $customerCartCount > 99 ? '99+' : $customerCartCount }}
                        </span>
                    @endif
                </a>

                {{-- PROFILE DROPDOWN --}}
                <div class="relative">

                    <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false"
                        class="flex items-center gap-2 text-[#93BC56] hover:text-[#ABCB78] bg-white/70 px-3 py-1.5 rounded-full border border-[#ABCB78]/40 transition">

                        <span
                            class="w-8 h-8 rounded-full bg-[#ABCB78]/30 text-[#93BC56]
                                     flex items-center justify-center font-bold">
                            <i data-lucide="user-round" class="w-4 h-4"></i>
                        </span>

                        <span class="text-sm font-medium">
                            {{ Auth::user()->name }}
                        </span>

                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#9ABC6B]"></i>
                    </button>

                    {{-- DROPDOWN MENU --}}
                    <div x-show="profileOpen" x-transition x-cloak
                        class="absolute right-0 mt-3 w-56 bg-white
                                rounded-xl shadow-xl border border-[#ABCB78]/30
                                py-2">

                        <div class="px-4 py-3">
                            <p class="text-sm font-semibold text-[#93BC56]">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-[#9ABC6B] truncate">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="border-t border-[#ABCB78]/20 my-1"></div>

                        <a href="{{ route('customer.profile.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5
                                  text-sm text-gray-700 hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                            <i data-lucide="user-round" class="w-4 h-4 text-[#9ABC6B]"></i>
                            Profile Saya
                        </a>

                        <a href="{{ route('customer.orders.index') }}"
                            class="flex items-center gap-3 px-4 py-2.5
                                  text-sm text-gray-700 hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                            <i data-lucide="package" class="w-4 h-4 text-[#9ABC6B]"></i>
                            Riwayat Pemesanan
                        </a>

                        <div class="border-t border-[#ABCB78]/20 my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="w-full flex items-center gap-3
                                           px-4 py-2.5 text-sm text-red-600
                                           hover:bg-red-50 transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Log Out
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            {{-- MOBILE BUTTON --}}
            <button @click="open = !open" class="md:hidden text-[#93BC56]">
                <i data-lucide="menu" x-show="!open"></i>
                <i data-lucide="x" x-show="open"></i>
            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition x-cloak class="md:hidden bg-[#EEFED7] border-t border-[#ABCB78]/40 px-6 py-4">

        <div class="flex flex-col gap-4 text-sm text-[#93BC56]">
            <a href="{{ url('/') }}" class="hover:text-[#ABCB78]">Home</a>
            <a href="{{ route('product') }}" class="hover:text-[#ABCB78]">Shop</a>
            <a href="{{ route('customer.orders.index') }}" class="hover:text-[#ABCB78]">Riwayat Pemesanan</a>
            <a href="{{ route('customer.cart.index') }}" class="hover:text-[#ABCB78] flex items-center justify-between">
                <span>Shopping Cart</span>
                @if ($customerCartCount > 0)
                    <span class="px-2 py-0.5 rounded-full bg-[#93BC56] text-white text-[10px] font-bold">
                        {{ $customerCartCount }}
                    </span>
                @endif
            </a>
            <a href="{{ route('customer.profile.index') }}" class="hover:text-[#ABCB78]">Profile Saya</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-600 text-left font-medium">
                    Log Out
                </button>
            </form>
        </div>
    </div>

</nav>