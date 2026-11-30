@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ selectedOrder: null, isModalOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- PRINT ONLY OFFICIAL HEADER --}}
        <div class="hidden print:block mb-8 pb-4 border-b-2 border-gray-800 text-center">
            <h1 class="text-2xl font-serif font-black text-gray-900 tracking-wide uppercase">
                ROEMAH ROTI &bull; LAPORAN PENJUALAN & TRANSAKSI
            </h1>
            <p class="text-xs text-gray-600 mt-1">
                Alamat Outlet: Jl. Raya Bakery No. 28 &bull; Kontak: (021) 555-ROTI &bull; Dicetak pada: {{ date('d F Y, H:i') }} WIB
            </p>
            <p class="text-xs text-gray-500 mt-0.5">
                Periode Laporan: {{ $filters['start_date'] ? Carbon\Carbon::parse($filters['start_date'])->format('d/m/Y') : 'Awal' }} s/d {{ $filters['end_date'] ? Carbon\Carbon::parse($filters['end_date'])->format('d/m/Y') : 'Hari Ini' }}
            </p>
        </div>

        {{-- BREADCRUMB & HEADER (NON-PRINT) --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4 print:hidden">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#486622] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <span class="text-[#486622] font-bold">Laporan Penjualan</span>
                </nav>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#486622] tracking-tight">
                    Laporan Penjualan & Riwayat Transaksi
                </h1>

                <p class="text-gray-600 mt-1 text-sm">
                    Pantau grafik omzet, filter data transaksi per periode, cetak laporan resmi, atau ekspor data ke Excel.
                </p>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-2.5 rounded-full border border-[#ABCB78] bg-white text-[#486622] font-bold text-xs hover:bg-[#EEFED7] transition inline-flex items-center gap-2 shadow-xs">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </a>

                {{-- CETAK LAPORAN BUTTON --}}
                <button type="button" onclick="window.print()"
                    class="px-5 py-2.5 rounded-full bg-white border border-[#486622] text-[#486622] font-bold text-xs hover:bg-[#EEFED7] transition inline-flex items-center gap-2 shadow-xs cursor-pointer">
                    <i data-lucide="printer" class="w-4 h-4 text-[#93BC56]"></i>
                    <span>Cetak Laporan</span>
                </button>

                {{-- EXPORT CSV BUTTON --}}
                <a href="{{ route('admin.reports.export', request()->query()) }}"
                    class="px-5 py-2.5 rounded-full bg-[#ABCB78] hover:bg-[#93BC56] text-white font-bold text-xs shadow-xs transition inline-flex items-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>

        {{-- FILTER & PRESETS TOOLBAR (NON-PRINT) --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 mb-8 shadow-xs print:hidden">
            {{-- Quick Presets Row --}}
            <div class="flex flex-wrap items-center gap-2 pb-4 mb-4 border-b border-[#ABCB78]/20">
                <span class="text-xs font-bold text-[#486622] flex items-center gap-1.5 mr-2">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#93BC56]"></i>
                    Preset Cepat:
                </span>

                <a href="{{ route('admin.reports', array_merge(request()->except(['preset', 'start_date', 'end_date']), ['preset' => 'today'])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ ($filters['preset'] ?? '') === 'today' ? 'bg-[#486622] text-white' : 'bg-[#EEFED7] text-[#486622] hover:bg-[#ABCB78]' }}">
                    Hari Ini
                </a>

                <a href="{{ route('admin.reports', array_merge(request()->except(['preset', 'start_date', 'end_date']), ['preset' => '7days'])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ ($filters['preset'] ?? '') === '7days' ? 'bg-[#486622] text-white' : 'bg-[#EEFED7] text-[#486622] hover:bg-[#ABCB78]' }}">
                    7 Hari Terakhir
                </a>

                <a href="{{ route('admin.reports', array_merge(request()->except(['preset', 'start_date', 'end_date']), ['preset' => 'month'])) }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ ($filters['preset'] ?? '') === 'month' ? 'bg-[#486622] text-white' : 'bg-[#EEFED7] text-[#486622] hover:bg-[#ABCB78]' }}">
                    Bulan Ini
                </a>

                <a href="{{ route('admin.reports') }}"
                    class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ empty($filters['preset']) && empty($filters['start_date']) ? 'bg-[#486622] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua Periode
                </a>
            </div>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('admin.reports') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Dari Tanggal --}}
                    <div>
                        <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Dari Tanggal
                        </label>
                        <input type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ $filters['start_date'] ?? '' }}"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white">
                    </div>

                    {{-- Sampai Tanggal --}}
                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Sampai Tanggal
                        </label>
                        <input type="date"
                            id="end_date"
                            name="end_date"
                            value="{{ $filters['end_date'] ?? '' }}"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white">
                    </div>

                    {{-- Status Pesanan --}}
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Status Transaksi
                        </label>
                        <select id="status" name="status"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white cursor-pointer">
                            <option value="Semua" {{ ($filters['status'] ?? '') === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="Selesai" {{ ($filters['status'] ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai / Terbayar</option>
                            <option value="Diproses" {{ ($filters['status'] ?? '') === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Dibatalkan" {{ ($filters['status'] ?? '') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    {{-- Search bar --}}
                    <div>
                        <label for="search" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Cari Pelanggan / Invoice
                        </label>
                        <div class="relative">
                            <input type="text"
                                id="search"
                                name="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Contoh: Siti Rahma / INV-..."
                                class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 pl-9 pr-3 text-gray-700 placeholder:text-gray-400">
                            <i data-lucide="search" class="w-4 h-4 text-[#9ABC6B] absolute left-3 top-3"></i>
                        </div>
                    </div>
                </div>

                {{-- Action Row --}}
                <div class="flex items-center justify-between pt-2">
                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-[#486622] hover:bg-[#365314] text-white text-xs font-bold transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.reports') }}"
                            class="px-4 py-2.5 rounded-full border border-[#ABCB78] text-[#486622] hover:bg-[#EEFED7] transition text-xs font-semibold inline-flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            Reset
                        </a>
                    </div>

                    <span class="text-xs text-gray-500">
                        Hasil: <strong class="text-[#486622]">{{ count($orders) }}</strong> transaksi terdata
                    </span>
                </div>
            </form>
        </div>

        {{-- SUMMARY STRIP (RINGKASAN PENDAPATAN) --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 mb-8 shadow-xs">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-gray-100">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#486622] flex items-center gap-1.5">
                    <i data-lucide="bar-chart-2" class="w-4 h-4 text-[#93BC56]"></i>
                    Ringkasan Pendapatan Periode Terpilih
                </span>
                <span class="px-3 py-1 rounded-full bg-[#EEFED7] text-[#486622] text-[11px] font-bold border border-[#ABCB78]/40">
                    Audit Keuangan Roemah Roti
                </span>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 divide-y md:divide-y-0 md:divide-x divide-[#ABCB78]/25">
                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Total Pendapatan (Omzet)</p>
                    <p class="text-2xl font-black text-[#486622] mt-1 tracking-tight">
                        Rp {{ number_format($summary['total_revenue'] ?? 0, 0, ',', '.') }}
                    </p>
                    <span class="text-[10px] text-gray-400">Pesanan berhasil terbayar</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Total Transaksi</p>
                    <p class="text-2xl font-black text-gray-900 mt-1 tracking-tight">
                        {{ $summary['total_count'] ?? 0 }} <span class="text-xs font-semibold text-gray-500">Nota</span>
                    </p>
                    <span class="text-[10px] text-gray-400">{{ $summary['completed_count'] ?? 0 }} selesai &bull; {{ ($summary['total_count'] ?? 0) - ($summary['completed_count'] ?? 0) }} pending/batal</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Total Item Terjual</p>
                    <p class="text-2xl font-black text-[#486622] mt-1 tracking-tight">
                        {{ $summary['total_items_sold'] ?? 0 }} <span class="text-xs font-semibold text-gray-500">pcs</span>
                    </p>
                    <span class="text-[10px] text-gray-400">Volume roti & kue laku</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Rata-Rata Keranjang (AOV)</p>
                    <p class="text-2xl font-black text-gray-900 mt-1 tracking-tight">
                        Rp {{ number_format($summary['average_order_value'] ?? 0, 0, ',', '.') }}
                    </p>
                    <span class="text-[10px] text-gray-400">Rerata nominal belanja</span>
                </div>
            </div>
        </div>

        {{-- GRAFIK PENJUALAN INTERAKTIF (REPORT SALES TREND CHART) --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 p-6 lg:p-8 mb-8 shadow-xs print:hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 pb-4 border-b border-[#ABCB78]/20 gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#486622] flex items-center gap-2">
                        <i data-lucide="trending-up" class="w-5 h-5 text-[#93BC56]"></i>
                        Grafik Penjualan Periode Terpilih
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        Dinamika omzet dan volume pesanan harian
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]/40">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#93BC56]"></span>
                        Pendapatan (Rp)
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7]/50 text-[#9ABC6B] border border-[#ABCB78]/30">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#ABCB78]"></span>
                        Pesanan
                    </span>
                </div>
            </div>

            <div class="relative w-full h-72">
                <canvas id="reportSalesChart"></canvas>
            </div>
        </div>

        {{-- DETAILED TRANSACTION TABLE --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 shadow-sm overflow-hidden mb-8">
            <div class="p-6 border-b border-[#ABCB78]/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#486622] flex items-center gap-2">
                        <i data-lucide="receipt" class="w-5 h-5 text-[#93BC56]"></i>
                        Riwayat Laporan Transaksi & Rincian Penjualan
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        Arsip lengkap data penjualan offline POS kasir & transaksi web Roemah Roti
                    </p>
                </div>

                <span class="text-xs text-gray-500 font-medium">
                    Total: <strong class="text-[#486622] font-bold">{{ count($orders ?? []) }}</strong> data transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#486622] bg-[#EEFED7]/80 border-b border-[#ABCB78]/30 font-extrabold">
                        <tr>
                            <th class="py-4 px-5">Kode Invoice / Transaksi</th>
                            <th class="py-4 px-5">Tanggal & Waktu</th>
                            <th class="py-4 px-5">Nama Pelanggan</th>
                            <th class="py-4 px-5">Rincian Item Produk</th>
                            <th class="py-4 px-5">Metode</th>
                            <th class="py-4 px-5">Total Pembayaran</th>
                            <th class="py-4 px-5">Status</th>
                            <th class="py-4 px-5 text-center print:hidden">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders ?? [] as $order)
                            <tr class="hover:bg-[#EEFED7]/25 transition">
                                {{-- 1. Kode Invoice --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="font-mono font-bold text-xs text-[#486622] block">
                                        {{ $order['invoice_code'] }}
                                    </span>
                                    <span class="text-[10px] text-gray-400">Order ID: #{{ $order['id'] }}</span>
                                </td>

                                {{-- 2. Tanggal & Waktu --}}
                                <td class="py-4 px-5 whitespace-nowrap text-xs text-gray-600">
                                    <div class="font-bold text-gray-800">{{ substr($order['datetime'], 0, 10) }}</div>
                                    <div class="text-[11px] text-[#9ABC6B] font-medium">{{ substr($order['datetime'], 11) }} WIB</div>
                                </td>

                                {{-- 3. Pelanggan --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="font-bold text-gray-900 text-xs">{{ $order['customer_name'] }}</div>
                                    <div class="text-[10px] text-gray-400">{{ $order['customer_phone'] ?? '-' }}</div>
                                </td>

                                {{-- 4. Rincian Item Produk --}}
                                <td class="py-4 px-5 text-xs text-gray-700 max-w-xs">
                                    <span class="line-clamp-2" title="{{ $order['items_summary'] }}">
                                        {{ $order['items_summary'] }}
                                    </span>
                                </td>

                                {{-- 5. Metode Pembayaran --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-[#EEFED7] text-[#486622] font-bold text-xs border border-[#ABCB78]/40">
                                        {{ $order['payment_method'] }}
                                    </span>
                                </td>

                                {{-- 6. Total Pembayaran --}}
                                <td class="py-4 px-5 whitespace-nowrap font-black text-gray-900 text-xs">
                                    Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                </td>

                                {{-- 7. Status Badge --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    @if ($order['status'] === 'Selesai')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#93BC56]"></span>
                                            Selesai
                                        </span>
                                    @elseif ($order['status'] === 'Diproses')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                                            Diproses
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>

                                {{-- 8. Aksi Detail --}}
                                <td class="py-4 px-5 text-center whitespace-nowrap print:hidden">
                                    <button type="button"
                                        @click="selectedOrder = {{ json_encode($order) }}; isModalOpen = true"
                                        class="px-4 py-1.5 rounded-full bg-[#EEFED7] text-[#486622] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78] font-bold text-xs transition shadow-xs inline-flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail Struk
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-16 text-gray-400">
                                    <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-2 opacity-50"></i>
                                    Tidak ada data transaksi yang cocok dengan kriteria filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer Summary --}}
            <div class="bg-gray-50/70 p-4 border-t border-[#ABCB78]/20 flex items-center justify-between text-xs text-gray-500">
                <p>
                    Dicetak &amp; diaudit resmi oleh sistem operasional <strong>Roemah Roti</strong>.
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-[#486622] font-semibold flex items-center gap-1">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#93BC56]"></i> Status Finansial Valid
                    </span>
                </div>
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
         class="fixed inset-0 z-50 overflow-y-auto bg-black/40 backdrop-blur-xs flex items-center justify-center p-4 print:hidden">

        <div @click.away="isModalOpen = false"
             x-show="isModalOpen"
             class="bg-white w-full max-w-xl rounded-3xl shadow-2xl border border-[#ABCB78]/40 overflow-hidden">

            {{-- Modal Header --}}
            <div class="bg-[#EEFED7] px-6 py-5 border-b border-[#ABCB78]/30 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#9ABC6B]">
                        STRUK PEMBELIAN &bull; ROEMAH ROTI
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
                        <span class="text-gray-500 block">Waktu Transaksi:</span>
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

                {{-- Total Calculation --}}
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
                    Cetak Struk Ini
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
        const ctx = document.getElementById('reportSalesChart');
        if (!ctx) return;

        const labels = {!! json_encode($reportChartData['labels'] ?? []) !!};
        const revenueData = {!! json_encode($reportChartData['revenue'] ?? []) !!};
        const ordersData = {!! json_encode($reportChartData['orders_count'] ?? []) !!};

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
