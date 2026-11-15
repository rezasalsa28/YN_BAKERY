@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ selectedOrder: null, isModalOpen: false }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/80 border border-[#ABCB78]/40 text-[#93BC56] text-xs font-semibold mb-2">
                    <span class="w-2 h-2 rounded-full bg-[#93BC56] animate-pulse"></span>
                    Admin Dashboard &bull; Live Bakery Metrics
                </div>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#93BC56] tracking-tight">
                    Ringkasan Statistik Penjualan
                </h1>

                <p class="text-gray-600 mt-1">
                    Selamat datang kembali, <span class="font-semibold text-gray-800">{{ auth()->user()->name }}</span>! Pantau performa bisnis roti & kue Anda secara real-time.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#ABCB78] text-white font-semibold text-sm hover:bg-[#93BC56] transition shadow-sm">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    Buka Laporan Transaksi
                </a>
            </div>
        </div>

        {{-- KPI SUMMARY CARDS (4 COLUMNS) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            {{-- 1. Total Pendapatan --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Pendapatan
                    </span>
                    <div class="w-11 h-11 rounded-xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-[#93BC56] mt-4 tracking-tight">
                    {{ $kpi['total_revenue_formatted'] ?? 'Rp 0' }}
                </h2>

                <div class="mt-3 flex items-center text-xs font-medium text-emerald-600 gap-1">
                    <i data-lucide="trending-up" class="w-4 h-4 text-[#93BC56]"></i>
                    <span class="font-bold text-[#93BC56]">+14.8%</span>
                    <span class="text-gray-500">dari minggu lalu</span>
                </div>
            </div>

            {{-- 2. Total Pesanan --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Pesanan
                    </span>
                    <div class="w-11 h-11 rounded-xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-[#93BC56] mt-4 tracking-tight">
                    {{ number_format($kpi['total_orders'] ?? 0, 0, ',', '.') }} <span class="text-base font-medium text-gray-500">Pesanan</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-medium text-emerald-600 gap-1">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-[#93BC56]"></i>
                    <span class="font-bold text-[#93BC56]">94%</span>
                    <span class="text-gray-500">tingkat pemenuhan sukses</span>
                </div>
            </div>

            {{-- 3. Total Produk Terjual --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Total Produk Terjual
                    </span>
                    <div class="w-11 h-11 rounded-xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="package-check" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-[#93BC56] mt-4 tracking-tight">
                    {{ number_format($kpi['total_items_sold'] ?? 0, 0, ',', '.') }} <span class="text-base font-medium text-gray-500">Pcs</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-medium text-[#9ABC6B] gap-1">
                    <i data-lucide="award" class="w-4 h-4 text-[#ABCB78]"></i>
                    <span class="font-semibold text-gray-700">Best Seller:</span>
                    <span class="text-gray-500 truncate">Roll Cake & Sourdough</span>
                </div>
            </div>

            {{-- 4. Pelanggan / Transaksi Hari Ini --}}
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#ABCB78]/30 hover:border-[#ABCB78] hover:shadow-md transition group">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">
                        Transaksi Hari Ini
                    </span>
                    <div class="w-11 h-11 rounded-xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center group-hover:bg-[#93BC56] group-hover:text-white transition">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-[#93BC56] mt-4 tracking-tight">
                    {{ $kpi['today_transactions'] ?? 0 }} <span class="text-base font-medium text-gray-500">Pelanggan</span>
                </h2>

                <div class="mt-3 flex items-center text-xs font-medium text-emerald-600 gap-1">
                    <i data-lucide="clock" class="w-4 h-4 text-[#93BC56]"></i>
                    <span class="font-bold text-[#93BC56]">Terupdate</span>
                    <span class="text-gray-500">{{ date('H:i') }} WIB</span>
                </div>
            </div>

        </div>

        {{-- SALES STATISTICS CHART SECTION --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 lg:p-8 mb-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-[#ABCB78]/20 gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#93BC56] flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-[#93BC56]"></i>
                        Grafik Tren Penjualan 7 Hari Terakhir
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        Visualisasi omzet harian & volume transaksi toko YN Bakery
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#EEFED7] text-[#93BC56] border border-[#ABCB78]/40">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#93BC56]"></span>
                        Pendapatan (Rp)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#EEFED7]/50 text-[#9ABC6B] border border-[#ABCB78]/30">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#ABCB78]"></span>
                        Pesanan
                    </span>
                </div>
            </div>

            {{-- Chart Canvas Container --}}
            <div class="relative w-full h-72 sm:h-80">
                <canvas id="salesTrendChart"></canvas>
            </div>

            {{-- Chart Insight Strip --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6 pt-6 border-t border-[#ABCB78]/20 bg-[#EEFED7]/30 p-4 rounded-xl">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56]">
                        <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Puncak Penjualan</p>
                        <p class="text-sm font-bold text-[#93BC56]">Sabtu (Rp 3.650.000)</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56]">
                        <i data-lucide="calculator" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Rata-rata Harian</p>
                        <p class="text-sm font-bold text-[#93BC56]">Rp 2.677.000 / hari</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-white border border-[#ABCB78]/30 flex items-center justify-center text-[#93BC56]">
                        <i data-lucide="sparkles" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Waktu Belanja Teramai</p>
                        <p class="text-sm font-bold text-[#93BC56]">11:00 - 16:00 WIB</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- MANAGEMENT MENU --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 mb-8 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-lg font-bold text-[#93BC56]">
                        Menu Manajemen Toko
                    </h2>
                    <p class="text-xs text-[#9ABC6B]">Navigasi cepat operasional dan konfigurasi bakery</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @php
                    $menus = [
                        ['title' => 'Katalog Produk', 'desc' => 'Kelola varian roti, kue & harga', 'icon' => 'package', 'link' => '#'],
                        ['title' => 'Kategori Menu', 'desc' => 'Pengelompokan roti, pastry & cake', 'icon' => 'layers', 'link' => '#'],
                        ['title' => 'Kelola Pesanan', 'desc' => 'Monitor pesanan online & offline', 'icon' => 'shopping-bag', 'link' => '#'],
                        ['title' => 'Data Pelanggan', 'desc' => 'Daftar pelanggan terdaftar & riwayat', 'icon' => 'users', 'link' => '#'],
                        ['title' => 'Akun Kasir', 'desc' => 'Kelola staf operasional kasir bakery', 'icon' => 'user-check', 'link' => '#'],
                        ['title' => 'Laporan Penjualan', 'desc' => 'Laporan & riwayat transaksi detail', 'icon' => 'chart-column-increasing', 'link' => route('admin.reports'), 'highlight' => true],
                    ];
                @endphp

                @foreach ($menus as $menu)
                    <a href="{{ $menu['link'] }}"
                        class="border rounded-xl p-5 transition group relative {{ !empty($menu['highlight']) ? 'border-[#93BC56] bg-[#EEFED7]/40 hover:bg-[#EEFED7]' : 'border-[#ABCB78]/30 hover:border-[#ABCB78] hover:bg-[#EEFED7]/30' }}">
                        
                        @if(!empty($menu['highlight']))
                            <span class="absolute top-3 right-3 px-2 py-0.5 rounded-full bg-[#93BC56] text-white text-[10px] font-bold">
                                UTAMA
                            </span>
                        @endif

                        <div class="w-10 h-10 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 flex items-center justify-center mb-3 text-[#93BC56] group-hover:bg-[#93BC56] group-hover:text-white transition">
                            <i data-lucide="{{ $menu['icon'] }}" class="w-5 h-5"></i>
                        </div>

                        <h3 class="font-bold text-[#93BC56] group-hover:text-gray-900 transition flex items-center gap-1.5">
                            {{ $menu['title'] }}
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5 opacity-0 group-hover:opacity-100 transition-transform group-hover:translate-x-1"></i>
                        </h3>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $menu['desc'] }}
                        </p>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- RINGKASAN TRANSAKSI TERBARU --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 lg:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-[#ABCB78]/20 gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#93BC56] flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 text-[#93BC56]"></i>
                        Ringkasan Transaksi Terbaru
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        5 pesanan kue & roti terkini yang masuk ke sistem
                    </p>
                </div>

                <a href="{{ route('admin.reports') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#ABCB78] text-white text-xs font-bold hover:bg-[#93BC56] transition shadow-sm">
                    <span>Lihat Semua Laporan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#93BC56] bg-[#EEFED7]/70 border-b border-[#ABCB78]/30">
                        <tr>
                            <th class="py-3.5 px-4 font-bold rounded-l-xl">Kode Invoice</th>
                            <th class="py-3.5 px-4 font-bold">Pelanggan</th>
                            <th class="py-3.5 px-4 font-bold">Tanggal & Waktu</th>
                            <th class="py-3.5 px-4 font-bold">Ringkasan Item</th>
                            <th class="py-3.5 px-4 font-bold">Metode</th>
                            <th class="py-3.5 px-4 font-bold">Total</th>
                            <th class="py-3.5 px-4 font-bold">Status</th>
                            <th class="py-3.5 px-4 font-bold text-center rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders ?? [] as $order)
                            <tr class="hover:bg-[#EEFED7]/25 transition">
                                <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-[#93BC56] font-mono text-xs font-bold">
                                        <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i>
                                        {{ $order['invoice_code'] }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-semibold text-gray-800">{{ $order['customer_name'] }}</div>
                                    <div class="text-[11px] text-gray-400">{{ $order['customer_phone'] ?? '-' }}</div>
                                </td>

                                <td class="py-3.5 px-4 text-xs text-gray-600 whitespace-nowrap">
                                    {{ $order['datetime'] }}
                                </td>

                                <td class="py-3.5 px-4 text-xs text-gray-700 max-w-xs truncate" title="{{ $order['items_summary'] }}">
                                    {{ $order['items_summary'] }}
                                </td>

                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-[#EEFED7] text-[#93BC56] font-medium text-xs border border-[#ABCB78]/40">
                                        {{ $order['payment_method'] }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 font-bold text-gray-900 whitespace-nowrap">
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
                                        class="px-3.5 py-1.5 rounded-full bg-[#EEFED7] text-[#93BC56] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78] font-bold text-xs transition inline-flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-12 text-[#9ABC6B]">
                                    <i data-lucide="shopping-bag" class="w-10 h-10 mx-auto mb-2 text-[#ABCB78]"></i>
                                    Belum ada transaksi terbaru hari ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6 pt-4 border-t border-[#ABCB78]/20 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
                <p>Menampilkan 5 pesanan paling mutakhir.</p>
                <a href="{{ route('admin.reports') }}" class="font-bold text-[#93BC56] hover:text-[#ABCB78] inline-flex items-center gap-1">
                    Buka Riwayat Lengkap & Ekspor Data &rarr;
                </a>
            </div>
        </div>

    </div>

    {{-- MODAL DETAIL STRUK TRANSAKSI --}}
    <div x-show="isModalOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/40 backdrop-blur-sm flex items-center justify-center p-4">

        <div @click.away="isModalOpen = false"
             x-show="isModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-[#ABCB78]/40 overflow-hidden">

            {{-- Modal Header --}}
            <div class="bg-[#EEFED7] px-6 py-5 border-b border-[#ABCB78]/30 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#9ABC6B]">
                        RINCIAN STRUK TRANSAKSI
                    </span>
                    <h3 class="text-xl font-black text-[#93BC56] font-mono mt-0.5" x-text="selectedOrder?.invoice_code"></h3>
                </div>

                <button @click="isModalOpen = false" class="w-8 h-8 rounded-full bg-white/80 hover:bg-white text-gray-500 hover:text-gray-800 flex items-center justify-center border border-[#ABCB78]/30 transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="p-6 max-h-[70vh] overflow-y-auto space-y-5">
                {{-- Customer & Meta Info --}}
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
                            <span class="font-bold text-[#93BC56]" x-text="selectedOrder?.payment_method"></span>
                        </div>
                    </div>
                </div>

                {{-- Status --}}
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
                    <h4 class="text-xs font-bold uppercase text-[#93BC56] tracking-wider mb-2">
                        Rincian Item Kue yang Dipesan
                    </h4>

                    <div class="border border-[#ABCB78]/30 rounded-2xl overflow-hidden">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-[#EEFED7]/60 text-[#93BC56] border-b border-[#ABCB78]/25 font-bold uppercase">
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
                                        <td class="py-2.5 px-3 text-center font-bold text-[#93BC56]" x-text="'x' + item.qty"></td>
                                        <td class="py-2.5 px-3 text-right text-gray-600" x-text="'Rp ' + (item.price).toLocaleString('id-ID')"></td>
                                        <td class="py-2.5 px-3 text-right font-bold text-gray-900" x-text="'Rp ' + (item.subtotal).toLocaleString('id-ID')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Catatan Pesanan --}}
                <div x-show="selectedOrder?.notes" class="bg-gray-50 p-3 rounded-xl border border-gray-200 text-xs text-gray-600">
                    <span class="font-bold text-gray-700 block mb-0.5">Catatan Khusus:</span>
                    <p x-text="selectedOrder?.notes"></p>
                </div>

                {{-- Total Calculation --}}
                <div class="border-t border-[#ABCB78]/30 pt-4 space-y-1.5 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Rincian Item:</span>
                        <span class="font-semibold" x-text="'Rp ' + (selectedOrder?.total_amount || 0).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Pajak Restoran / PPN (0%):</span>
                        <span class="font-semibold">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-[#93BC56] pt-2 border-t border-dashed border-[#ABCB78]/40">
                        <span>Grand Total:</span>
                        <span x-text="'Rp ' + (selectedOrder?.total_amount || 0).toLocaleString('id-ID')"></span>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-between">
                <button type="button" onclick="window.print()" class="text-xs font-semibold text-[#93BC56] hover:text-[#ABCB78] flex items-center gap-1.5">
                    <i data-lucide="printer" class="w-4 h-4"></i>
                    Cetak Struk
                </button>

                <button @click="isModalOpen = false" class="px-5 py-2 rounded-full bg-[#ABCB78] text-white font-bold text-xs hover:bg-[#93BC56] transition shadow-sm">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('salesTrendChart');
        if (!ctx) return;

        const labels = {!! json_encode($chartData['labels'] ?? []) !!};
        const revenueData = {!! json_encode($chartData['revenue'] ?? []) !!};
        const ordersData = {!! json_encode($chartData['orders_count'] ?? []) !!};

        // Create Chart with Sage Green Palette (#93BC56 & #ABCB78)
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
                        titleColor: '#93BC56',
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
