<nav x-data="{ profileOpen: false, mobileOpen: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/40 sticky top-0 z-50 backdrop-blur-md bg-opacity-95 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- BRAND LOGO (SAME AS LANDING PAGE) --}}
            <a href="{{ route('dashboard') }}" class="flex items-center group">
                <img src="{{ asset('images/logoyn.png') }}" alt="Roemah Roti"
                    class="h-8 md:h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>

            {{-- DESKTOP MAIN NAVIGATION (NO ICONS, BLACK TEXT, GREEN HOVER/ACTIVE) --}}
            <div class="hidden md:flex items-center gap-8">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Dashboard
                </a>

                {{-- Products --}}
                <a href="{{ route('admin.products.index') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('admin.products*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Produk
                </a>

                {{-- Promo --}}
                <a href="{{ route('admin.promos.index') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('admin.promos*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Promo
                </a>

                {{-- Reports --}}
                <a href="{{ route('admin.reports') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('admin.reports*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Laporan Penjualan
                </a>

                {{-- Kasir POS --}}
                <a href="{{ route('cashier.menu') }}"
                    class="text-sm font-semibold transition {{ request()->routeIs('cashier.*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
                    Kasir POS
                </a>

                {{-- Link View Shop / Landing --}}
                <a href="{{ url('/') }}" target="_blank"
                    class="text-sm font-semibold text-black hover:text-[#93BC56] transition">
                    Lihat Toko
                </a>
            </div>

            {{-- RIGHT ACTIONS: DROPDOWN PROFILE --}}
            <div class="hidden md:flex items-center gap-3">
                <div class="relative" @click.away="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white border border-[#ABCB78]/40 text-black hover:text-[#93BC56] hover:border-[#93BC56] hover:shadow-xs transition cursor-pointer">
                        
                        <div class="w-8 h-8 rounded-full bg-[#EEFED7] text-[#486622] font-black text-xs flex items-center justify-center border border-[#ABCB78]/50">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>

                        <span class="text-xs font-semibold leading-tight truncate max-w-[120px] text-black">
                            {{ auth()->user()->name }}
                        </span>

                        <i data-lucide="chevron-down" class="w-4 h-4 text-[#9ABC6B] transition-transform duration-200"
                           :class="{ 'rotate-180': profileOpen }"></i>
                    </button>

                    {{-- DROPDOWN MENU (SESUAI ATURAN TUGAS: TERDAPAT MENU LAPORAN PENJUALAN) --}}
                    <div x-show="profileOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-2.5 w-60 bg-white rounded-2xl shadow-xl border border-[#ABCB78]/30 py-2.5 z-50 overflow-hidden">
                        
                        {{-- User Header Details --}}
                        <div class="px-4 py-3 bg-[#EEFED7]/50 border-b border-[#ABCB78]/20">
                            <p class="text-xs font-bold text-black truncate">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[11px] text-[#9ABC6B] font-medium truncate">
                                {{ auth()->user()->email }}
                            </p>
                        </div>

                        <div class="py-1">
                            {{-- Laporan Penjualan (Required in dropdown) --}}
                            <a href="{{ route('admin.reports') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="chart-column-increasing" class="w-4 h-4 text-[#93BC56]"></i>
                                <div class="flex flex-col">
                                    <span>Laporan Penjualan</span>
                                    <span class="text-[10px] text-gray-400 font-normal">Riwayat transaksi & omzet</span>
                                </div>
                            </a>

                            {{-- Kelola Produk --}}
                            <a href="{{ route('admin.products.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="package" class="w-4 h-4 text-[#93BC56]"></i>
                                <div class="flex flex-col">
                                    <span>Katalog & Stok Produk</span>
                                    <span class="text-[10px] text-gray-400 font-normal">Varian roti & kue</span>
                                </div>
                            </a>

                            {{-- Kasir POS --}}
                            <a href="{{ route('cashier.menu') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="shopping-cart" class="w-4 h-4 text-[#93BC56]"></i>
                                <div class="flex flex-col">
                                    <span>Kasir POS</span>
                                    <span class="text-[10px] text-gray-400 font-normal">Transaksi & keranjang kasir</span>
                                </div>
                            </a>

                            {{-- Riwayat Kasir --}}
                            <a href="{{ route('cashier.purchase-history') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="receipt" class="w-4 h-4 text-[#93BC56]"></i>
                                <span>Riwayat Transaksi Kasir</span>
                            </a>

                            {{-- Dashboard --}}
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#93BC56]"></i>
                                <span>Dashboard</span>
                            </a>

                            {{-- Edit Profile --}}
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-black hover:bg-[#EEFED7] hover:text-[#93BC56] transition">
                                <i data-lucide="user" class="w-4 h-4 text-[#93BC56]"></i>
                                <span>Pengaturan Profil</span>
                            </a>
                        </div>

                        <div class="border-t border-[#ABCB78]/20 my-1"></div>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}" class="px-2">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer">
                                <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                                <span>Keluar / Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <div class="flex items-center md:hidden gap-2">
                <button type="button" @click="mobileOpen = !mobileOpen"
                    class="p-2 rounded-xl bg-white border border-[#ABCB78]/40 text-black hover:text-[#93BC56] hover:bg-[#EEFED7] transition">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileOpen"></i>
                    <i data-lucide="x" class="w-6 h-6" x-show="mobileOpen" x-cloak></i>
                </button>
            </div>

        </div>
    </div>

    {{-- MOBILE NAVIGATION DRAWER (NO ICONS, BLACK TEXT, GREEN HOVER/ACTIVE) --}}
    <div x-show="mobileOpen" x-cloak x-transition
        class="md:hidden bg-white border-t border-[#ABCB78]/30 px-5 py-4 space-y-2 shadow-lg">
        
        <div class="pb-3 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#EEFED7] text-[#486622] font-black text-xs flex items-center justify-center border border-[#ABCB78]/50">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-xs font-bold text-black">{{ auth()->user()->name }}</p>
                <p class="text-[11px] text-[#9ABC6B] font-medium">{{ auth()->user()->email }}</p>
            </div>
        </div>

        <a href="{{ route('dashboard') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('dashboard') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.products*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Produk
        </a>

        <a href="{{ route('admin.promos.index') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.promos*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Promo
        </a>

        <a href="{{ route('admin.reports') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.reports*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Laporan Penjualan
        </a>

        <a href="{{ route('cashier.menu') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('cashier.menu*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Kasir POS
        </a>

        <a href="{{ route('cashier.purchase-history') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('cashier.purchase-history*') ? 'text-[#93BC56]' : 'text-black hover:text-[#93BC56]' }}">
            Riwayat Transaksi Kasir
        </a>

        <a href="{{ url('/') }}" target="_blank"
            class="block px-3 py-2 rounded-xl text-sm font-semibold text-black hover:text-[#93BC56] transition">
            Lihat Toko
        </a>

        <a href="{{ route('profile.edit') }}"
            class="block px-3 py-2 rounded-xl text-sm font-semibold text-black hover:text-[#93BC56] transition">
            Pengaturan Akun
        </a>

        <div class="pt-2 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-xl transition cursor-pointer">
                    <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                    <span>Keluar / Logout</span>
                </button>
            </form>
        </div>
    </div>
</nav>