@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ selectedOrder: null, isModalOpen: false }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- BREADCRUMB & PAGE HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#93BC56] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <span class="text-[#93BC56]">Laporan & Riwayat Transaksi</span>
                </nav>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#93BC56] tracking-tight">
                    Laporan & Riwayat Transaksi Detail
                </h1>

                <p class="text-gray-600 mt-1">
                    Arsip lengkap dan audit seluruh transaksi penjualan toko YN Bakery.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-2.5 rounded-full border border-[#ABCB78] bg-white/80 text-[#93BC56] font-bold text-xs hover:bg-white transition inline-flex items-center gap-2 shadow-sm">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>

        {{-- FILTER & EXPORT BAR --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 mb-8 shadow-sm">
            <form method="GET" action="{{ route('admin.reports') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    {{-- 1. Date Range: Dari Tanggal --}}
                    <div>
                        <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-[#93BC56] mb-1.5">
                            Dari Tanggal
                        </label>
                        <div class="relative">
                            <input type="date"
                                id="start_date"
                                name="start_date"
                                value="{{ $filters['start_date'] ?? '' }}"
                                class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white" />
                        </div>
                    </div>

                    {{-- 2. Date Range: Sampai Tanggal --}}
                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-[#93BC56] mb-1.5">
                            Sampai Tanggal
                        </label>
                        <div class="relative">
                            <input type="date"
                                id="end_date"
                                name="end_date"
                                value="{{ $filters['end_date'] ?? '' }}"
                                class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white" />
                        </div>
                    </div>

                    {{-- 3. Order Status --}}
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#93BC56] mb-1.5">
                            Status Pesanan
                        </label>
                        <select id="status"
                            name="status"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-700 bg-white cursor-pointer">
                            <option value="Semua" {{ ($filters['status'] ?? '') === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                            <option value="Selesai" {{ ($filters['status'] ?? '') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="Diproses" {{ ($filters['status'] ?? '') === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Dibatalkan" {{ ($filters['status'] ?? '') === 'Dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    {{-- 4. Search bar --}}
                    <div>
                        <label for="search" class="block text-xs font-bold uppercase tracking-wider text-[#93BC56] mb-1.5">
                            Cari Pelanggan / Invoice
                        </label>
                        <div class="relative">
                            <input type="text"
                                id="search"
                                name="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Contoh: Siti Rahma / INV-..."
                                class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 pl-9 pr-3 text-gray-700 placeholder:text-gray-400" />
                            <i data-lucide="search" class="w-4 h-4 text-[#9ABC6B] absolute left-3 top-3"></i>
                        </div>
                    </div>

                </div>

                {{-- Action Buttons Row --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pt-3 border-t border-[#ABCB78]/20 gap-3">
                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-[#93BC56] text-white text-xs font-bold hover:bg-[#7D9F48] transition shadow-sm inline-flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.reports') }}"
                            class="px-4 py-2.5 rounded-full border border-[#ABCB78] text-[#93BC56] hover:bg-[#EEFED7] transition text-xs font-semibold inline-flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            Reset
                        </a>
                    </div>

                    <div>
                        {{-- Exact Accent color button specified by prompt: bg-[#ABCB78] text-white --}}
                        <a href="{{ route('admin.reports.export', request()->query()) }}"
                            class="px-5 py-2.5 rounded-full bg-[#ABCB78] text-white text-xs font-bold hover:bg-[#93BC56] transition shadow-sm inline-flex items-center gap-2">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            Export Laporan (CSV)
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- SUMMARY STRIP (QUICK TOTAL REVENUE & TRANSACTION COUNT) --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-5 mb-8 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-bold uppercase tracking-wider text-[#93BC56] flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-4 h-4 text-[#ABCB78]"></i>
                    Ringkasan Hasil Filter Aktif
                </span>
                @if(!empty($filters['start_date']) || !empty($filters['end_date']) || ($filters['status'] ?? 'Semua') !== 'Semua' || !empty($filters['search']))
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EEFED7] text-[#93BC56] text-[11px] font-bold border border-[#ABCB78]/40">
                        Filter Diterapkan
                    </span>
                @else
                    <span class="text-xs text-gray-400">Menampilkan seluruh data riwayat</span>
                @endif
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 divide-y md:divide-y-0 md:divide-x divide-[#ABCB78]/25 pt-1">
                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Total Pendapatan Terfilter</p>
                    <p class="text-xl md:text-2xl font-black text-[#93BC56] mt-1 tracking-tight">
                        Rp {{ number_format($summary['total_revenue'] ?? 0, 0, ',', '.') }}
                    </p>
                    <span class="text-[10px] text-gray-400">Hanya pesanan status 'Selesai'</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Total Transaksi Ditemukan</p>
                    <p class="text-xl md:text-2xl font-black text-gray-800 mt-1 tracking-tight">
                        {{ $summary['total_count'] ?? 0 }} <span class="text-sm font-semibold text-gray-500">Transaksi</span>
                    </p>
                    <span class="text-[10px] text-gray-400">Sesuai parameter pencarian</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Transaksi Berhasil</p>
                    <p class="text-xl md:text-2xl font-black text-[#93BC56] mt-1 tracking-tight">
                        {{ $summary['completed_count'] ?? 0 }} <span class="text-sm font-semibold text-gray-500">Selesai</span>
                    </p>
                    <span class="text-[10px] text-gray-400">Pembayaran terverifikasi</span>
                </div>

                <div class="px-2 pt-2 md:pt-0">
                    <p class="text-xs text-gray-500 font-medium">Rata-Rata Nilai Transaksi</p>
                    <p class="text-xl md:text-2xl font-black text-gray-800 mt-1 tracking-tight">
                        Rp {{ number_format($summary['average_order_value'] ?? 0, 0, ',', '.') }}
                    </p>
                    <span class="text-[10px] text-gray-400">Rata-rata per keranjang belanja</span>
                </div>
            </div>
        </div>

        {{-- DETAILED TRANSACTION TABLE --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#ABCB78]/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-xl font-extrabold text-[#93BC56] flex items-center gap-2">
                        <i data-lucide="table" class="w-5 h-5 text-[#93BC56]"></i>
                        Tabel Riwayat Transaksi Penjualan
                    </h2>
                    <p class="text-xs text-[#9ABC6B] mt-0.5 font-medium">
                        Daftar transaksi detail beserta rincian varian roti dan metode pembayaran
                    </p>
                </div>

                <span class="text-xs text-gray-500 font-medium">
                    Total: <strong class="text-[#93BC56] font-bold">{{ count($orders ?? []) }}</strong> data transaksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#93BC56] bg-[#EEFED7]/75 border-b border-[#ABCB78]/30 font-extrabold">
                        <tr>
                            <th class="py-4 px-5">Kode Transaksi / Invoice</th>
                            <th class="py-4 px-5">Tanggal & Waktu</th>
                            <th class="py-4 px-5">Nama Pelanggan</th>
                            <th class="py-4 px-5">Ringkasan Item Kue</th>
                            <th class="py-4 px-5">Metode</th>
                            <th class="py-4 px-5">Total Pembayaran</th>
                            <th class="py-4 px-5">Status</th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders ?? [] as $order)
                            <tr class="hover:bg-[#EEFED7]/25 transition">
                                {{-- 1. Kode Transaksi / Invoice --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-lg bg-[#EEFED7] flex items-center justify-center text-[#93BC56]">
                                            <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                                        </div>
                                        <div>
                                            <span class="font-mono font-bold text-xs text-gray-900 block">
                                                {{ $order['invoice_code'] }}
                                            </span>
                                            <span class="text-[10px] text-gray-400">Order ID: #{{ $order['id'] }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- 2. Tanggal & Waktu --}}
                                <td class="py-4 px-5 whitespace-nowrap text-xs text-gray-600">
                                    <div class="font-semibold text-gray-800">{{ substr($order['datetime'], 0, 10) }}</div>
                                    <div class="text-[11px] text-[#9ABC6B] font-medium">{{ substr($order['datetime'], 11) }} WIB</div>
                                </td>

                                {{-- 3. Nama Pelanggan --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <div class="font-bold text-gray-800 text-sm">{{ $order['customer_name'] }}</div>
                                    <div class="text-xs text-gray-400">{{ $order['customer_email'] ?? $order['customer_phone'] ?? '-' }}</div>
                                </td>

                                {{-- 4. Ringkasan Item Kue yang Dibeli --}}
                                <td class="py-4 px-5 text-xs text-gray-700 max-w-xs">
                                    <span class="line-clamp-2" title="{{ $order['items_summary'] }}">
                                        {{ $order['items_summary'] }}
                                    </span>
                                </td>

                                {{-- 5. Metode Pembayaran --}}
                                <td class="py-4 px-5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md bg-[#EEFED7] text-[#93BC56] font-semibold text-xs border border-[#ABCB78]/40">
                                        {{ $order['payment_method'] }}
                                    </span>
                                </td>

                                {{-- 6. Total Pembayaran --}}
                                <td class="py-4 px-5 whitespace-nowrap font-extrabold text-gray-900">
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

                                {{-- 8. Aksi: Button "Detail" --}}
                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <button type="button"
                                        @click="selectedOrder = {{ json_encode($order) }}; isModalOpen = true"
                                        class="px-4 py-1.5 rounded-full bg-[#EEFED7] text-[#93BC56] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78] font-bold text-xs transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-16 text-[#9ABC6B]">
                                    <i data-lucide="search-x" class="w-12 h-12 mx-auto mb-3 text-[#ABCB78]"></i>
                                    <p class="font-bold text-gray-700 text-base">Tidak ada transaksi yang cocok dengan filter Anda.</p>
                                    <p class="text-xs text-gray-500 mt-1">Coba ubah tanggal atau status pencarian Anda.</p>
                                    <a href="{{ route('admin.reports') }}" class="mt-4 inline-block px-4 py-2 rounded-full bg-[#ABCB78] text-white text-xs font-semibold hover:bg-[#93BC56] transition">
                                        Hapus Filter
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Table Footer Summary --}}
            <div class="bg-gray-50/70 p-4 border-t border-[#ABCB78]/20 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 gap-3">
                <p>
                    Menampilkan <strong class="text-gray-800">{{ count($orders ?? []) }}</strong> riwayat transaksi yang tersimpan.
                </p>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1 text-[#93BC56] font-semibold">
                        <i data-lucide="shield-check" class="w-4 h-4"></i> Data Finansial Terverifikasi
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
                        STRUK RINCIAN TRANSAKSI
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
                        <span class="text-gray-400 block text-[11px]" x-text="selectedOrder?.customer_email || ''"></span>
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
