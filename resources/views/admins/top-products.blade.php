@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BREADCRUMB & HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#486622] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <span class="text-[#486622] font-bold">Top Produk Terlaris</span>
                </nav>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#486622] tracking-tight flex items-center gap-3">
                    <i data-lucide="trophy" class="w-8 h-8 text-amber-500"></i>
                    <span>Daftar Top Produk Terlaris</span>
                </h1>

                <p class="text-gray-600 mt-1 text-sm">
                    Menampilkan khusus produk Roemah Roti yang paling banyak terjual berdasarkan riwayat transaksi.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                    class="px-5 py-2.5 rounded-full border border-[#ABCB78] bg-white text-[#486622] font-bold text-xs hover:bg-[#EEFED7] transition inline-flex items-center gap-2 shadow-xs">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Dashboard</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="px-5 py-2.5 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white font-bold text-xs transition inline-flex items-center gap-2 shadow-xs">
                    <i data-lucide="package" class="w-4 h-4"></i>
                    <span>Semua Katalog Produk</span>
                </a>
            </div>
        </div>

        {{-- SUMMARY STRIP --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-[#ABCB78]/30 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Varian Terjual</span>
                <p class="text-2xl font-black text-[#486622] mt-2">{{ $summary['total_products'] ?? 0 }} <span class="text-sm font-semibold text-gray-500">Produk</span></p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#ABCB78]/30 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Total Unit Terjual</span>
                <p class="text-2xl font-black text-[#486622] mt-2">{{ number_format($summary['total_qty_sold'] ?? 0, 0, ',', '.') }} <span class="text-sm font-semibold text-gray-500">pcs</span></p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#ABCB78]/30 shadow-xs">
                <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Produk #1 Terlaris</span>
                <p class="text-lg font-black text-[#486622] mt-2 truncate">{{ $summary['best_product'] ?? '-' }}</p>
            </div>
        </div>

        {{-- TOP SELLING PRODUCTS TABLE --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#ABCB78]/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-lg font-extrabold text-[#486622]">Peringkat Produk Terlaris</h2>
                    <p class="text-xs text-[#9ABC6B]">Diurutkan otomatis dari volume penjualan tertinggi</p>
                </div>
                <span class="text-xs text-gray-500 font-medium">
                    Total: <strong class="text-[#486622]">{{ count($topSellingProducts) }}</strong> produk terlaris
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#486622] bg-[#EEFED7]/80 border-b border-[#ABCB78]/30 font-extrabold">
                        <tr>
                            <th class="py-4 px-5 text-center w-20">Peringkat</th>
                            <th class="py-4 px-5">Produk</th>
                            <th class="py-4 px-4">Kategori</th>
                            <th class="py-4 px-4">Harga Satuan</th>
                            <th class="py-4 px-4 text-center">Total Terjual</th>
                            <th class="py-4 px-4 text-right">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($topSellingProducts as $item)
                            @php
                                $itemImg = \App\Models\Product::resolveImageUrl($item['image'] ?? null);
                            @endphp
                            <tr class="hover:bg-[#EEFED7]/25 transition">
                                <td class="py-4 px-5 text-center">
                                    <span class="inline-flex w-8 h-8 rounded-full items-center justify-center font-black text-xs
                                        {{ $item['rank'] === 1 ? 'bg-amber-400 text-white shadow-xs' : ($item['rank'] === 2 ? 'bg-slate-300 text-slate-800' : ($item['rank'] === 3 ? 'bg-amber-600 text-white' : 'bg-[#EEFED7] text-[#486622]')) }}">
                                        #{{ $item['rank'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if ($itemImg)
                                                <img src="{{ $itemImg }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover"
                                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-7 h-7 object-contain opacity-70';">
                                            @else
                                                <i data-lucide="cake" class="w-5 h-5 text-[#93BC56]"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-gray-900">{{ $item['name'] }}</div>
                                            @if ($item['stock'] !== null)
                                                <span class="text-[11px] text-gray-500">Sisa stok: {{ $item['stock'] }} pcs</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]/40">
                                        {{ $item['category'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap font-semibold text-gray-800">
                                    Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-black text-xs">
                                        {{ number_format($item['total_qty'], 0, ',', '.') }} terjual
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right whitespace-nowrap font-black text-[#486622]">
                                    Rp {{ number_format($item['total_revenue'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-16 text-gray-400">
                                    <i data-lucide="trophy" class="w-10 h-10 mx-auto mb-2 opacity-40"></i>
                                    <p class="font-semibold text-gray-600">Belum ada produk terjual saat ini.</p>
                                    <p class="text-xs mt-1">Produk terlaris akan muncul otomatis setelah transaksi kasir tercatat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
