@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ selectedOrder: null, isModalOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BRAND HEADER & GREETINGS --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/90 border border-[#ABCB78]/40 text-[#486622] text-xs font-semibold mb-2 shadow-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#93BC56] animate-pulse"></span>
                    <span>Roemah Roti</span>
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#486622] tracking-tight">
                    Ringkasan Statistik Penjualan
                </h1>

                <p class="text-gray-600 mt-1 text-sm">
                    Selamat datang kembali, <span class="font-bold text-[#486622]">{{ auth()->user()->name }}</span>! Pantau performa bisnis roti, pastry & cake Anda secara real-time.
                </p>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('admin.products.index') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#ABCB78] text-[#486622] font-bold text-xs hover:bg-[#EEFED7] transition shadow-xs">
                    <i data-lucide="package" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Kelola Produk</span>
                </a>

                <a href="{{ route('admin.reports') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white font-bold text-xs shadow-md shadow-[#93BC56]/20 transition transform hover:-translate-y-0.5">
                    <i data-lucide="chart-column-increasing" class="w-4 h-4"></i>
                    <span>Buka Laporan Lengkap</span>
                </a>
            </div>
        </div>

        {{-- FLASH ALERT MESSAGES --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-white border-l-4 border-[#93BC56] shadow-xs flex items-center justify-between text-sm text-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#EEFED7] text-[#93BC56] flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        {{-- KPI SUMMARY CARDS (4 COLUMNS) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            {{-- 1. Total Pendapatan --}}
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Pendapatan
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EEFED7] text-[#486622] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition shadow-xs">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-black text-[#486622] mt-4 tracking-tight">
                    {{ $kpi['total_revenue_formatted'] ?? 'Rp 0' }}
                </h2>

                <div class="mt-3 flex items-center text-xs font-semibold text-emerald-700 gap-1.5">
                    <i data-lucide="trending-up" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>+14.8% tren omzet</span>
                    <span class="text-gray-400 font-normal">&bull; bulan ini</span>
                </div>
            </div>

            {{-- 2. Total Pesanan --}}
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Pesanan
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EEFED7] text-[#486622] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition shadow-xs">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-black text-[#486622] mt-4 tracking-tight">
                    {{ number_format($kpi['total_orders'] ?? 0, 0, ',', '.') }} <span class="text-base font-semibold text-gray-500">Order</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-semibold text-emerald-700 gap-1.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>95% pemenuhan sukses</span>
                </div>
            </div>

            {{-- 3. Total Produk Terjual --}}
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Produk Terjual
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EEFED7] text-[#486622] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition shadow-xs">
                        <i data-lucide="package-check" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-black text-[#486622] mt-4 tracking-tight">
                    {{ number_format($kpi['total_items_sold'] ?? 0, 0, ',', '.') }} <span class="text-base font-semibold text-gray-500">Pcs</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-semibold text-[#9ABC6B] gap-1.5 truncate">
                    <i data-lucide="award" class="w-4 h-4 text-[#ABCB78]"></i>
                    <span class="text-gray-700 font-bold">Top:</span>
                    <span class="text-gray-500 truncate">Croissant & Sobek Cokelat</span>
                </div>
            </div>

            {{-- 4. Pelanggan / Transaksi Hari Ini --}}
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Transaksi Hari Ini
                    </span>
                    <div class="w-11 h-11 rounded-2xl bg-[#EEFED7] text-[#486622] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition shadow-xs">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-black text-[#486622] mt-4 tracking-tight">
                    {{ $kpi['today_transactions'] ?? 0 }} <span class="text-base font-semibold text-gray-500">Pelanggan</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-semibold text-emerald-700 gap-1.5">
                    <i data-lucide="clock" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Terupdate {{ date('H:i') }} WIB</span>
                </div>
            </div>

        </div>

        {{-- SALES STATISTICS CHART SECTION --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 lg:p-8 mb-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-[#ABCB78]/20 gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#486622] flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-[#93BC56]"></i>
                        Grafik Tren Penjualan 7 Hari Terakhir
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        Visualisasi omzet harian & volume transaksi outlet Roemah Roti
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]/40">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#93BC56]"></span>
                        Pendapatan (Rp)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7]/50 text-[#9ABC6B] border border-[#ABCB78]/30">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#ABCB78]"></span>
                        Jumlah Pesanan
                    </span>
                </div>
            </div>

            {{-- Chart Canvas Container --}}
            <div class="relative w-full h-72 sm:h-80">
                <canvas id="salesTrendChart"></canvas>
            </div>

            {{-- Chart Insight Strip --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-[#ABCB78]/20 bg-[#EEFED7]/30 p-4 rounded-2xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56] shadow-xs">
                        <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 font-medium">Puncak Penjualan</p>
                        <p class="text-sm font-bold text-[#486622]">Sabtu &bull; Rp 3.650.000</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56] shadow-xs">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 font-medium">Rata-rata Omzet Harian</p>
                        <p class="text-sm font-bold text-[#486622]">Rp 2.677.000 / hari</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56] shadow-xs">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-[11px] text-gray-500 font-medium">Waktu Transaksi Teramai</p>
                        <p class="text-sm font-bold text-[#486622]">11:00 - 16:30 WIB</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TWO COLUMNS OPERATIONAL BLOCKS: TOP PRODUK & STOK MENIPIS --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">

            {{-- BLOK 1: TOP PRODUK TERLARIS --}}
            <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-[#ABCB78]/20 mb-4">
                        <div>
                            <h2 class="text-lg font-black text-[#486622] flex items-center gap-2">
                                <i data-lucide="trophy" class="w-5 h-5 text-amber-500"></i>
                                Top Produk Terlaris
                            </h2>
                            <p class="text-xs text-[#9ABC6B]">Varian roti & pastry dengan volume penjualan tertinggi</p>
                        </div>

                        <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#93BC56] hover:text-[#486622] transition">
                            Lihat Semua
                        </a>
                    </div>

                    <div class="space-y-3">
                        @forelse ($topSellingProducts as $item)
                            <div class="p-3 rounded-2xl border border-gray-100 bg-[#EEFED7]/25 hover:bg-[#EEFED7]/50 transition flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    {{-- Rank badge --}}
                                    <div class="w-7 h-7 rounded-full flex items-center justify-center font-black text-xs shrink-0
                                        {{ $item['rank'] === 1 ? 'bg-amber-400 text-white shadow-xs' : ($item['rank'] === 2 ? 'bg-slate-300 text-slate-800' : ($item['rank'] === 3 ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-600')) }}">
                                        #{{ $item['rank'] }}
                                    </div>

                                    {{-- Thumbnail --}}
                                    <div class="w-11 h-11 rounded-xl bg-white border border-[#ABCB78]/30 overflow-hidden shrink-0 flex items-center justify-center">
                                        @php
                                            $topImg = !empty($item['image']) ? (str_starts_with($item['image'], 'http') ? $item['image'] : (str_starts_with($item['image'], 'images/') ? asset($item['image']) : asset('storage/' . ltrim($item['image'], '/')))) : null;
                                        @endphp
                                        @if ($topImg)
                                            <img src="{{ $topImg }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-6 h-6 object-contain opacity-70';">
                                        @else
                                            <i data-lucide="cake" class="w-5 h-5 text-[#93BC56]"></i>
                                        @endif
                                    </div>

                                    <div>
                                        <h4 class="text-xs font-bold text-gray-900 line-clamp-1">{{ $item['name'] }}</h4>
                                        <span class="text-[10px] text-gray-500 font-medium">{{ $item['category'] }}</span>
                                    </div>
                                </div>

                                <div class="text-right shrink-0">
                                    <span class="text-xs font-black text-[#486622] block">{{ $item['total_qty'] }} terjual</span>
                                    <span class="text-[10px] text-gray-400">Rp {{ number_format($item['total_revenue'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-6 text-xs text-gray-400">Belum ada riwayat penjualan produk.</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 text-right">
                    <a href="{{ route('admin.reports') }}" class="text-xs font-bold text-[#486622] hover:text-[#93BC56] inline-flex items-center gap-1">
                        Detail Analitik Penjualan &rarr;
                    </a>
                </div>
            </div>

            {{-- BLOK 2: PERINGATAN PRODUK STOK MENIPIS / PERLU PERHATIAN --}}
            <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 shadow-xs flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between pb-4 border-b border-[#ABCB78]/20 mb-4">
                        <div>
                            <h2 class="text-lg font-black text-[#486622] flex items-center gap-2">
                                <i data-lucide="alert-triangle" class="w-5 h-5 text-rose-500"></i>
                                Perlu Perhatian: Stok Menipis
                            </h2>
                            <p class="text-xs text-[#9ABC6B]">Produk dengan sisa stok &le; 10 yang butuh restock segera</p>
                        </div>

                        <span class="px-2.5 py-0.5 rounded-full bg-rose-50 border border-rose-200 text-rose-600 text-[10px] font-black">
                            {{ count($lowStockProducts) }} Item Kritis
                        </span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($lowStockProducts as $prod)
                            <div class="p-3 rounded-2xl border border-gray-100 bg-gray-50/60 hover:bg-white hover:border-[#ABCB78]/40 transition flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl bg-white border border-gray-200 overflow-hidden shrink-0 flex items-center justify-center">
                                        @php
                                            $lowImg = !empty($prod['image']) ? (str_starts_with($prod['image'], 'http') ? $prod['image'] : (str_starts_with($prod['image'], 'images/') ? asset($prod['image']) : asset('storage/' . ltrim($prod['image'], '/')))) : null;
                                        @endphp
                                        @if ($lowImg)
                                            <img src="{{ $lowImg }}" alt="{{ $prod['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-6 h-6 object-contain opacity-70';">
                                        @else
                                            <i data-lucide="package" class="w-5 h-5 text-gray-400"></i>
                                        @endif
                                    </div>

                                    <div>
                                        <h4 class="text-xs font-bold text-gray-900 line-clamp-1">{{ $prod['name'] }}</h4>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-[10px] text-gray-400">{{ $prod['category'] }}</span>
                                            <span class="text-[10px] font-mono text-gray-500">Rp {{ number_format($prod['price'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 shrink-0">
                                    <div class="text-right">
                                        <span class="text-xs font-black {{ $prod['stock'] <= 5 ? 'text-rose-600' : 'text-amber-600' }} block">
                                            Sisa: {{ $prod['stock'] }}
                                        </span>
                                        <span class="text-[9px] font-bold uppercase {{ $prod['stock'] <= 5 ? 'text-rose-500' : 'text-amber-500' }}">
                                            {{ $prod['stock'] <= 5 ? 'Stok Kritis' : 'Menipis' }}
                                        </span>
                                    </div>

                                    {{-- SHORTCUT CEPAT KE FORM EDIT PRODUK --}}
                                    <a href="{{ route('admin.products.edit', $prod['id']) }}"
                                        title="Perbarui Stok Sekarang"
                                        class="px-3 py-1.5 rounded-full bg-[#EEFED7] text-[#486622] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78] font-bold text-xs transition inline-flex items-center gap-1">
                                        <i data-lucide="edit-3" class="w-3 h-3"></i>
                                        <span>Update</span>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-center py-6 text-xs text-emerald-600 font-semibold">Seluruh stok produk berada dalam kondisi aman.</p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400">Total etalase: {{ $inventoryStats['total_products'] ?? 0 }} produk</span>
                    <a href="{{ route('admin.products.index', ['status' => 'low_stock']) }}" class="font-bold text-[#486622] hover:text-[#93BC56] inline-flex items-center gap-1">
                        Buka Filter Stok Menipis &rarr;
                    </a>
                </div>
            </div>

        </div>

        {{-- QUICK MANAGEMENT MENU --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 mb-8 shadow-xs">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-black text-[#486622]">
                        Pusat Operasional Roemah Roti
                    </h2>
                    <p class="text-xs text-[#9ABC6B]">Akses kilat navigasi modul inventaris, penjualan & kasir</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- 1. Katalog Produk --}}
                <a href="{{ route('admin.products.index') }}"
                    class="border border-[#ABCB78]/30 hover:border-[#93BC56] hover:bg-[#EEFED7]/40 rounded-2xl p-5 transition group relative">
                    <div class="w-10 h-10 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 flex items-center justify-center mb-3 text-[#93BC56] group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="package" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-xs text-[#486622] group-hover:text-gray-900 transition flex items-center justify-between">
                        <span>Katalog Produk</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 transition-transform group-hover:translate-x-1"></i>
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-1">Daftar menu, stok & harga</p>
                </a>

                {{-- 2. Tambah Produk Baru --}}
                <a href="{{ route('admin.products.create') }}"
                    class="border border-[#ABCB78]/30 hover:border-[#93BC56] hover:bg-[#EEFED7]/40 rounded-2xl p-5 transition group relative">
                    <div class="w-10 h-10 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 flex items-center justify-center mb-3 text-[#93BC56] group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-xs text-[#486622] group-hover:text-gray-900 transition flex items-center justify-between">
                        <span>Tambah Produk Baru</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 transition-transform group-hover:translate-x-1"></i>
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-1">Input menu varian roti baru</p>
                </a>

                {{-- 3. Laporan Penjualan --}}
                <a href="{{ route('admin.reports') }}"
                    class="border border-[#93BC56] bg-[#EEFED7]/30 hover:bg-[#EEFED7] rounded-2xl p-5 transition group relative">
                    <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-[#93BC56] text-white text-[9px] font-bold">
                        UTAMA
                    </span>
                    <div class="w-10 h-10 rounded-xl bg-[#93BC56] text-white flex items-center justify-center mb-3 shadow-xs">
                        <i data-lucide="chart-column-increasing" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-xs text-[#486622] group-hover:text-gray-900 transition flex items-center justify-between">
                        <span>Laporan Penjualan</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 transition-transform group-hover:translate-x-1"></i>
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-1">Riwayat transaksi & cetak nota</p>
                </a>

                {{-- 4. Mode Kasir --}}
                <a href="{{ route('cashier.menu') }}" target="_blank"
                    class="border border-[#ABCB78]/30 hover:border-[#93BC56] hover:bg-[#EEFED7]/40 rounded-2xl p-5 transition group relative">
                    <div class="w-10 h-10 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 flex items-center justify-center mb-3 text-[#93BC56] group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-xs text-[#486622] group-hover:text-gray-900 transition flex items-center justify-between">
                        <span>Buka Kasir POS</span>
                        <i data-lucide="external-link" class="w-3.5 h-3.5 text-gray-400"></i>
                    </h3>
                    <p class="text-[11px] text-gray-500 mt-1">Layar transaksi kasir toko</p>
                </a>
            </div>
        </div>

        {{-- RINGKASAN TRANSAKSI TERBARU --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 lg:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-[#ABCB78]/20 gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#486622] flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 text-[#93BC56]"></i>
                        Aktivitas / Transaksi Terbaru Roemah Roti
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        5 pesanan roti & kue terkini yang masuk ke sistem
                    </p>
                </div>

                <a href="{{ route('admin.reports') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#ABCB78] text-white text-xs font-bold hover:bg-[#93BC56] transition shadow-xs">
                    <span>Lihat Semua Laporan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#486622] bg-[#EEFED7]/80 border-b border-[#ABCB78]/30 font-extrabold">
                        <tr>
                            <th class="py-3.5 px-4 rounded-l-xl">Kode Invoice</th>
                            <th class="py-3.5 px-4">Pelanggan</th>
                            <th class="py-3.5 px-4">Waktu</th>
                            <th class="py-3.5 px-4">Rincian Item</th>
                            <th class="py-3.5 px-4">Metode</th>
                            <th class="py-3.5 px-4">Total</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders ?? [] as $order)
                            <tr class="hover:bg-[#EEFED7]/25 transition">
                                <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-[#486622] font-mono text-xs font-bold">
                                        <i data-lucide="file-check-2" class="w-3.5 h-3.5 text-[#93BC56]"></i>
                                        {{ $order['invoice_code'] }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-gray-800 text-xs">{{ $order['customer_name'] }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $order['customer_phone'] ?? '-' }}</div>
                                </td>

                                <td class="py-3.5 px-4 text-xs text-gray-600 whitespace-nowrap">
                                    {{ $order['datetime'] }}
                                </td>

                                <td class="py-3.5 px-4 text-xs text-gray-700 max-w-xs truncate" title="{{ $order['items_summary'] }}">
                                    {{ $order['items_summary'] }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-[#EEFED7] text-[#486622] font-bold text-xs border border-[#ABCB78]/40">
                                        {{ $order['payment_method'] }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 font-black text-gray-900 whitespace-nowrap text-xs">
                                    Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if ($order['status'] === 'Selesai')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#93BC56]"></span>
                                            Selesai
                                        </span>
                                    @elseif ($order['status'] === 'Diproses')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                            Diproses
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <button type="button"
                                        @click="selectedOrder = {{ json_encode($order) }}; isModalOpen = true"
                                        class="px-3.5 py-1.5 rounded-full bg-[#EEFED7] text-[#486622] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78] font-bold text-xs transition inline-flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-12 text-[#9ABC6B]">
                                    Belum ada transaksi hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-[#ABCB78]/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
                <p>Menampilkan 5 aktivitas pesanan terbaru.</p>
                <a href="{{ route('admin.reports') }}" class="font-bold text-[#486622] hover:text-[#93BC56] inline-flex items-center gap-1">
                    Buka Riwayat Lengkap & Ekspor Data &rarr;
                </a>
            </div>
        </div>

    </div>

    {{-- MODAL DETAIL STRUK TRANSAKSI (ITEMIZED RECEIPT) --}}
    <div x-show="isModalOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">

        <div @click.away="isModalOpen = false"
             x-show="isModalOpen"
             class="bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-[#ABCB78]/40 overflow-hidden">

            {{-- Modal Header --}}
            <div class="bg-[#EEFED7] px-6 py-5 border-b border-[#ABCB78]/30 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#9ABC6B]">
                        STRUK RINCIAN TRANSAKSI &bull; ROEMAH ROTI
                    </span>
                    <h3 class="text-xl font-black text-[#486622] font-mono mt-0.5" x-text="selectedOrder?.invoice_code"></h3>
                </div>

                <button @click="isModalOpen = false" class="w-8 h-8 rounded-full bg-white/80 hover:bg-white text-gray-500 hover:text-gray-800 flex items-center justify-center border border-[#ABCB78]/30 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
                <div class="grid grid-cols-2 gap-4 bg-[#EEFED7]/40 p-4 rounded-2xl border border-[#ABCB78]/25 text-xs">
                    <div>
                        <span class="text-gray-500 block">Nama Pelanggan:</span>
                        <span class="font-bold text-gray-800 text-sm" x-text="selectedOrder?.customer_name"></span>
                        <span class="text-gray-500 block mt-0.5" x-text="selectedOrder?.customer_phone || '-'"></span>
                    </div>

                    <div>
                        <span class="text-gray-500 block">Waktu Pembelian:</span>
                        <span class="font-semibold text-gray-800" x-text="selectedOrder?.datetime"></span>
                        <div class="mt-1">
                            <span class="font-semibold text-gray-500">Metode: </span>
                            <span class="font-bold text-[#486622]" x-text="selectedOrder?.payment_method"></span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs px-1">
                    <span class="text-gray-500">Status Pembayaran / Pesanan:</span>
                    <span class="px-3 py-1 rounded-full font-bold uppercase text-[11px]"
                          :class="{
                              'bg-[#EEFED7] text-[#486622] border border-[#ABCB78]': selectedOrder?.status === 'Selesai',
                              'bg-sky-50 text-sky-700 border border-sky-200': selectedOrder?.status === 'Diproses',
                              'bg-rose-50 text-rose-700 border border-rose-200': selectedOrder?.status === 'Dibatalkan'
                          }"
                          x-text="selectedOrder?.status"></span>
                </div>

                {{-- Itemized Table --}}
                <div>
                    <h4 class="text-xs font-bold uppercase text-[#486622] tracking-wider mb-2">
                        Rincian Item Produk Roemah Roti
                    </h4>

                    <div class="border border-[#ABCB78]/30 rounded-2xl overflow-hidden">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-[#EEFED7]/60 text-[#486622] border-b border-[#ABCB78]/25 font-bold uppercase">
                                <tr>
                                    <th class="py-2.5 px-3">Nama Produk</th>
                                    <th class="py-2.5 px-3 text-center">Qty</th>
                                    <th class="py-2.5 px-3 text-right">Harga Satuan</th>
                                    <th class="py-2.5 px-3 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="(item, idx) in selectedOrder?.items" :key="idx">
                                    <tr class="hover:bg-[#EEFED7]/20">
                                        <td class="py-2.5 px-3 font-semibold text-gray-800" x-text="item.name"></td>
                                        <td class="py-2.5 px-3 text-center font-bold text-[#486622]" x-text="'x' + item.qty"></td>
                                        <td class="py-2.5 px-3 text-right text-gray-600" x-text="'Rp ' + (item.price).toLocaleString('id-ID')"></td>
                                        <td class="py-2.5 px-3 text-right font-bold text-gray-900" x-text="'Rp ' + (item.subtotal).toLocaleString('id-ID')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Catatan --}}
                <div x-show="selectedOrder?.notes" class="bg-gray-50 p-3 rounded-xl border border-gray-200 text-xs text-gray-600">
                    <span class="font-bold text-gray-700 block mb-0.5">Catatan Khusus:</span>
                    <p x-text="selectedOrder?.notes"></p>
                </div>

                {{-- Grand Total --}}
                <div class="border-t border-[#ABCB78]/30 pt-4 space-y-1.5 text-xs">
                    <div class="flex justify-between text-base font-black text-[#486622] pt-2 border-t border-dashed border-[#ABCB78]/40">
                        <span>Grand Total:</span>
                        <span x-text="'Rp ' + (selectedOrder?.total_amount || 0).toLocaleString('id-ID')"></span>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <button type="button" onclick="window.print()" class="text-xs font-semibold text-[#486622] hover:text-[#93BC56] flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Cetak Struk
                </button>

                <button @click="isModalOpen = false" class="px-5 py-2 rounded-full bg-[#ABCB78] text-white font-bold text-xs hover:bg-[#93BC56] transition shadow-xs">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesTrendChart');
        if (!ctx) return;

        const labels = {!! json_encode($chartData['labels'] ?? []) !!};
        const revenueData = {!! json_encode($chartData['revenue'] ?? []) !!};
        const ordersData = {!! json_encode($chartData['orders_count'] ?? []) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: revenueData,
                        borderColor: '#93BC56',
                        backgroundColor: 'rgba(171, 203, 120, 0.25)',
                        borderWidth: 3,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#93BC56',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.38,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Pesanan',
                        data: ordersData,
                        borderColor: '#ABCB78',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#ABCB78',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 1,
                        pointRadius: 4,
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        titleColor: '#486622',
                        bodyColor: '#374151',
                        borderColor: '#ABCB78',
                        borderWidth: 1,
                        padding: 12,
                        boxPadding: 6,
                        usePointStyle: true,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.datasetIndex === 0) {
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                } else {
                                    label += context.parsed.y + ' Pesanan';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(171, 203, 120, 0.15)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#718096',
                            font: {
                                family: 'Figtree',
                                size: 12,
                                weight: '500'
                            }
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: {
                            color: 'rgba(171, 203, 120, 0.15)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#718096',
                            font: {
                                family: 'Figtree',
                                size: 11
                            },
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: false,
                        position: 'right',
                        grid: {
                            drawOnChartArea: false
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
