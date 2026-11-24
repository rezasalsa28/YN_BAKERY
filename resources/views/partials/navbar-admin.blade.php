<nav x-data="{ profileOpen: false, mobileOpen: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/40 sticky top-0 z-50 backdrop-blur-md bg-opacity-95 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- BRAND LOGO & IDENTITY --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/logoyn.png') }}" alt="Roemah Roti Logo"
                    class="h-9 md:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105"
                    onerror="this.style.display='none'">
                
                <div class="flex flex-col">
                    <span class="text-xl md:text-2xl font-serif font-black tracking-tight text-[#486622] group-hover:text-[#93BC56] transition leading-none">
                        Roemah Roti.
                    </span>
                    <div class="flex items-center gap-1.5 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#93BC56] animate-pulse"></span>
                        <span class="text-[9px] tracking-[2.5px] uppercase font-bold text-[#9ABC6B]">
                            ADMIN PANEL
                        </span>
                    </div>
                </div>
            </a>

            {{-- DESKTOP MAIN NAVIGATION --}}
            <div class="hidden md:flex items-center gap-7">
                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold transition flex items-center gap-2 py-1.5 px-3 rounded-full {{ request()->routeIs('dashboard') ? 'bg-white text-[#486622] shadow-xs font-bold border border-[#ABCB78]/50' : 'text-[#486622]/80 hover:text-[#486622] hover:bg-white/50' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Dashboard</span>
                </a>

                {{-- Products --}}
                <a href="{{ route('admin.products.index') }}"
                    class="text-sm font-semibold transition flex items-center gap-2 py-1.5 px-3 rounded-full {{ request()->routeIs('admin.products*') ? 'bg-white text-[#486622] shadow-xs font-bold border border-[#ABCB78]/50' : 'text-[#486622]/80 hover:text-[#486622] hover:bg-white/50' }}">
                    <i data-lucide="package" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Produk</span>
                </a>

                {{-- Reports --}}
                <a href="{{ route('admin.reports') }}"
                    class="text-sm font-semibold transition flex items-center gap-2 py-1.5 px-3 rounded-full {{ request()->routeIs('admin.reports*') ? 'bg-white text-[#486622] shadow-xs font-bold border border-[#ABCB78]/50' : 'text-[#486622]/80 hover:text-[#486622] hover:bg-white/50' }}">
                    <i data-lucide="chart-column-increasing" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Laporan Penjualan</span>
                </a>

                {{-- Link View Shop / Landing --}}
                <a href="{{ url('/') }}" target="_blank"
                    class="text-xs font-semibold text-[#9ABC6B] hover:text-[#486622] transition flex items-center gap-1 px-2.5 py-1 rounded-full border border-dashed border-[#ABCB78]/40 hover:border-[#93BC56] hover:bg-white/40">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>Lihat Toko</span>
                </a>
            </div>

            {{-- RIGHT ACTIONS: DROPDOWN PROFILE ADMIN --}}
            <div class="hidden md:flex items-center gap-3">
                <div class="relative" @click.away="profileOpen = false">
                    <button type="button" @click="profileOpen = !profileOpen"
                        class="flex items-center gap-3 px-3 py-1.5 rounded-full bg-white border border-[#ABCB78]/40 text-[#486622] hover:border-[#93BC56] hover:shadow-xs transition cursor-pointer">
                        
                        <div class="w-8 h-8 rounded-full bg-[#EEFED7] text-[#486622] font-black text-xs flex items-center justify-center border border-[#ABCB78]/50">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>

                        <div class="flex flex-col text-left">
                            <span class="text-xs font-bold leading-tight truncate max-w-[120px]">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="text-[10px] text-[#9ABC6B] font-semibold leading-none">
                                Administrator
                            </span>
                        </div>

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
                         class="absolute right-0 mt-2.5 w-64 bg-white rounded-2xl shadow-xl border border-[#ABCB78]/30 py-2.5 z-50 overflow-hidden">
                        
                        {{-- User Header Details --}}
                        <div class="px-4 py-3 bg-[#EEFED7]/50 border-b border-[#ABCB78]/20">
                            <p class="text-xs font-bold text-[#486622] truncate">
                                {{ auth()->user()->name }}
                            </p>
                            <p class="text-[11px] text-[#9ABC6B] font-medium truncate">
                                {{ auth()->user()->email }}
                            </p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-[#ABCB78]/30 text-[#486622] text-[10px] font-bold">
                                Role: Owner / Admin Toko
                            </span>
                        </div>

                        <div class="py-1">
                            {{-- Laporan Penjualan (Required in dropdown) --}}
                            <a href="{{ route('admin.reports') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-[#EEFED7] hover:text-[#486622] transition">
                                <i data-lucide="chart-column-increasing" class="w-4 h-4 text-[#93BC56]"></i>
                                <div class="flex flex-col">
                                    <span>Laporan Penjualan</span>
                                    <span class="text-[10px] text-gray-400 font-normal">Riwayat transaksi & omzet</span>
                                </div>
                            </a>

                            {{-- Kelola Produk --}}
                            <a href="{{ route('admin.products.index') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-[#EEFED7] hover:text-[#486622] transition">
                                <i data-lucide="package" class="w-4 h-4 text-[#93BC56]"></i>
                                <div class="flex flex-col">
                                    <span>Katalog & Stok Produk</span>
                                    <span class="text-[10px] text-gray-400 font-normal">CRUD varian roti & kue</span>
                                </div>
                            </a>

                            {{-- Dashboard Admin --}}
                            <a href="{{ route('dashboard') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-[#EEFED7] hover:text-[#486622] transition">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#93BC56]"></i>
                                <span>Dashboard Statistik</span>
                            </a>

                            {{-- Edit Profile --}}
                            <a href="{{ route('profile.edit') }}"
                                class="flex items-center gap-3 px-4 py-2.5 text-xs font-semibold text-gray-700 hover:bg-[#EEFED7] hover:text-[#486622] transition">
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
                    class="p-2 rounded-xl bg-white border border-[#ABCB78]/40 text-[#486622] hover:bg-[#EEFED7] transition">
                    <i data-lucide="menu" class="w-6 h-6" x-show="!mobileOpen"></i>
                    <i data-lucide="x" class="w-6 h-6" x-show="mobileOpen" x-cloak></i>
                </button>
            </div>

        </div>
    </div>

    {{-- MOBILE NAVIGATION DRAWER --}}
    <div x-show="mobileOpen" x-cloak x-transition
        class="md:hidden bg-white border-t border-[#ABCB78]/30 px-5 py-4 space-y-2 shadow-lg">
        
        <div class="pb-3 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-[#EEFED7] text-[#486622] font-black text-xs flex items-center justify-center border border-[#ABCB78]/50">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-[#9ABC6B] font-semibold">Administrator Roemah Roti</p>
            </div>
        </div>

        <a href="{{ route('dashboard') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-gray-700 hover:bg-[#EEFED7]">
            <i data-lucide="layout-dashboard" class="w-4 h-4 text-[#93BC56]"></i>
            Dashboard
        </a>

        <a href="{{ route('admin.products.index') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-gray-700 hover:bg-[#EEFED7]">
            <i data-lucide="package" class="w-4 h-4 text-[#93BC56]"></i>
            Manajemen Produk
        </a>

        <a href="{{ route('admin.reports') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-gray-700 hover:bg-[#EEFED7]">
            <i data-lucide="chart-column-increasing" class="w-4 h-4 text-[#93BC56]"></i>
            Laporan Penjualan
        </a>

        <a href="{{ route('profile.edit') }}"
            class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-bold text-gray-700 hover:bg-[#EEFED7]">
            <i data-lucide="user" class="w-4 h-4 text-[#93BC56]"></i>
            Pengaturan Akun
        </a>

        <div class="pt-2 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 rounded-xl">
                    <i data-lucide="log-out" class="w-4 h-4 text-rose-500"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</nav>
