@php
    $cashierCartCount = array_sum(array_column(session()->get('cashier_cart', []), 'quantity'));
@endphp

<nav x-data="{ mobileOpen: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/40 sticky top-0 z-50 backdrop-blur-md bg-opacity-95 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ route('dashboard') }}" class="flex items-center group">
                <img src="{{ asset('images/logoyn.png') }}" alt="Roemah Roti"
                    class="h-8 md:h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>

            {{-- DESKTOP NAVIGATION KHUSUS KASIR --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Dashboard
                </a>

                <a href="{{ route('cashier.menu') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('cashier.menu*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Kasir POS
                </a>

                <a href="{{ route('cashier.cart') }}"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold transition {{ request()->routeIs('cashier.cart*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    <span>Keranjang</span>
                    @if ($cashierCartCount > 0)
                        <span class="px-2 py-0.5 rounded-full bg-[#93BC56] text-white text-[11px] font-bold">
                            {{ $cashierCartCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('cashier.purchase-history') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('cashier.purchase-history*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Riwayat Transaksi
                </a>
            </div>

            {{-- RIGHT ACTIONS --}}
            <div class="hidden md:flex items-center gap-3">
                <span
                    class="text-xs font-semibold text-[#486622] bg-white px-3.5 py-2 rounded-full border border-[#ABCB78]/40">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 rounded-full bg-[#ABCB78] text-xs font-bold text-white hover:bg-[#93BC56] transition shadow-xs cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <div class="flex items-center md:hidden">
                <button type="button" @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-xl bg-white border border-[#ABCB78]/40 text-black hover:text-[#93BC56] transition">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileOpen"></i>
                    <i data-lucide="x" class="w-6 h-6" x-show="mobileOpen" x-cloak></i>
                </button>
            </div>

        </div>
    </div>

    {{-- MOBILE NAVIGATION DRAWER --}}
    <div x-show="mobileOpen" x-cloak x-transition
        class="md:hidden bg-white border-t border-[#ABCB78]/30 px-5 py-4 space-y-2 shadow-lg">
        <div class="pb-3 border-b border-gray-100">
            <p class="text-xs font-bold text-black">{{ auth()->user()->name }}</p>
            <p class="text-[11px] text-[#9ABC6B] font-medium">{{ auth()->user()->email }}</p>
        </div>

        <a href="{{ route('dashboard') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('dashboard') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Dashboard
        </a>

        <a href="{{ route('cashier.menu') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('cashier.menu*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Kasir POS
        </a>

        <a href="{{ route('cashier.cart') }}"
            class="flex items-center justify-between px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('cashier.cart*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            <span>Keranjang</span>
            @if ($cashierCartCount > 0)
                <span class="px-2 py-0.5 rounded-full bg-[#93BC56] text-white text-xs font-bold">{{ $cashierCartCount }}</span>
            @endif
        </a>

        <a href="{{ route('cashier.purchase-history') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('cashier.purchase-history*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Riwayat Transaksi
        </a>

        <div class="pt-2 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full text-left px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
