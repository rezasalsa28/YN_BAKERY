@extends('layouts.app')

@section('content')
    <div class="bg-[#EEFED7] min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 bg-[#ABCB78]/20 border border-[#93BC56] rounded-xl px-5 py-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-[#93BC56] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-[#3d5a1e] font-medium">{{ session('success') }}</span>
                </div>
            @endif

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm text-[#9ABC6B] font-medium tracking-wide">CASHIER HISTORY</p>
                    <h1 class="text-3xl font-bold text-[#93BC56] mt-1">Riwayat Pembelian</h1>
                    <p class="text-gray-500 mt-1 text-sm">Daftar rekapan transaksi pembelian kasir yang telah berhasil diproses.</p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('cashier.menu') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#93BC56] text-white font-semibold rounded-xl
                               hover:bg-[#7da64a] transition shadow-sm text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Transaksi Baru (Menu)
                    </a>
                </div>
            </div>

            {{-- STATISTICS CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
                <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider">Transaksi Hari Ini</p>
                        <div class="w-9 h-9 rounded-lg bg-[#EEFED7] flex items-center justify-center text-[#93BC56]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-[#93BC56] mt-3">{{ number_format($todayOrders, 0, ',', '.') }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total order diproses hari ini</p>
                </div>

                <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider">Pendapatan Hari Ini</p>
                        <div class="w-9 h-9 rounded-lg bg-[#EEFED7] flex items-center justify-center text-[#93BC56]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-[#93BC56] mt-3">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Akumulasi uang kasir hari ini</p>
                </div>

                <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider">Total Transaksi Kasir</p>
                        <div class="w-9 h-9 rounded-lg bg-[#EEFED7] flex items-center justify-center text-[#93BC56]">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-black text-[#93BC56] mt-3">{{ number_format($totalAllOrders, 0, ',', '.') }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Keseluruhan riwayat transaksi Anda</p>
                </div>
            </div>

            {{-- FILTER & SEARCH BAR --}}
            <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-5 mb-8 shadow-sm">
                <form method="GET" action="{{ route('cashier.purchase-history') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    {{-- Search Keyword --}}
                    <div class="md:col-span-4">
                        <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1">Cari Transaksi</label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="search" value="{{ $search }}" placeholder="No Invoice / Nama Pelanggan"
                                class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-gray-200 focus:border-[#93BC56] focus:ring-1 focus:ring-[#93BC56] text-xs transition">
                        </div>
                    </div>

                    {{-- Date From --}}
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1">Dari Tanggal</label>
                        <input type="date" name="date_from" value="{{ $dateFrom }}"
                            class="w-full px-3 py-2 rounded-xl border border-gray-200 focus:border-[#93BC56] focus:ring-1 focus:ring-[#93BC56] text-xs transition text-gray-700">
                    </div>

                    {{-- Date To --}}
                    <div class="md:col-span-3">
                        <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1">Sampai Tanggal</label>
                        <input type="date" name="date_to" value="{{ $dateTo }}"
                            class="w-full px-3 py-2 rounded-xl border border-gray-200 focus:border-[#93BC56] focus:ring-1 focus:ring-[#93BC56] text-xs transition text-gray-700">
                    </div>

                    {{-- Action Buttons --}}
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit"
                            class="flex-1 py-2 bg-[#93BC56] text-white font-semibold rounded-xl hover:bg-[#7da64a] transition text-xs shadow-sm flex items-center justify-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter
                        </button>
                        @if ($search || $dateFrom || $dateTo)
                            <a href="{{ route('cashier.purchase-history') }}"
                                class="px-3 py-2 bg-gray-100 text-gray-600 font-semibold rounded-xl hover:bg-gray-200 transition text-xs flex items-center justify-center"
                                title="Reset Filter">
                                ✕
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- ORDERS TABLE --}}
            <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 shadow-sm overflow-hidden mb-8">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#93BC56]">Daftar Riwayat Transaksi</h2>
                    <span class="text-xs text-gray-500">Menampilkan {{ $orders->count() }} dari {{ $orders->total() }} transaksi</span>
                </div>

                @if ($orders->isEmpty())
                    <div class="p-16 text-center">
                        <svg class="w-16 h-16 mx-auto text-[#ABCB78] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="text-lg font-bold text-[#93BC56]">Belum Ada Riwayat Transaksi</h3>
                        <p class="text-gray-400 text-sm mt-1">Tidak ada catatan transaksi yang sesuai dengan kriteria filter.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#EEFED7]/50 border-b border-[#ABCB78]/30 text-[11px] font-bold text-[#9ABC6B] uppercase tracking-wider">
                                    <th class="py-3.5 px-5">No. Invoice</th>
                                    <th class="py-3.5 px-5">Pelanggan</th>
                                    <th class="py-3.5 px-5">Tanggal & Waktu</th>
                                    <th class="py-3.5 px-5">Metode</th>
                                    <th class="py-3.5 px-5 text-right">Total Tagihan</th>
                                    <th class="py-3.5 px-5 text-right">Bayar / Kembalian</th>
                                    <th class="py-3.5 px-5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-sm">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-[#EEFED7]/20 transition">
                                        {{-- Invoice --}}
                                        <td class="py-4 px-5">
                                            <span class="font-mono font-bold text-[#93BC56] bg-[#EEFED7] px-2.5 py-1 rounded-md text-xs border border-[#ABCB78]/40">
                                                {{ $order->invoice_number }}
                                            </span>
                                        </td>

                                        {{-- Customer --}}
                                        <td class="py-4 px-5">
                                            <div class="font-semibold text-gray-800 text-sm">{{ $order->customer_name }}</div>
                                            @if ($order->notes)
                                                <div class="text-[11px] text-gray-400 italic truncate max-w-xs">Catatan: {{ $order->notes }}</div>
                                            @endif
                                        </td>

                                        {{-- Date --}}
                                        <td class="py-4 px-5 text-xs text-gray-500 whitespace-nowrap">
                                            <div>{{ $order->created_at->format('d M Y') }}</div>
                                            <div class="text-gray-400 text-[11px]">{{ $order->created_at->format('H:i') }} WIB</div>
                                        </td>

                                        {{-- Payment Method --}}
                                        <td class="py-4 px-5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                                {{ $order->payment_method === 'cash' ? 'bg-[#EEFED7] text-[#93BC56] border border-[#ABCB78]' : 'bg-blue-50 text-blue-600 border border-blue-200' }}">
                                                {{ strtoupper($order->payment_method) }}
                                            </span>
                                        </td>

                                        {{-- Total Amount --}}
                                        <td class="py-4 px-5 text-right font-extrabold text-gray-800">
                                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                        </td>

                                        {{-- Paid & Change --}}
                                        <td class="py-4 px-5 text-right text-xs">
                                            @if ($order->payment_method === 'cash')
                                                <div class="text-gray-700 font-medium">Byr: Rp {{ number_format($order->amount_paid, 0, ',', '.') }}</div>
                                                <div class="text-[#93BC56] font-semibold text-[11px]">Kmb: Rp {{ number_format($order->change_amount, 0, ',', '.') }}</div>
                                            @else
                                                <span class="text-blue-600 font-semibold">Lunas Non-Tunai</span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="py-4 px-5 text-center">
                                            <button type="button" onclick="showOrderDetail({{ $order->id }})"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#FFFFFF] text-[#486622] border border-[#ABCB78]
                                                       hover:bg-[#EEFED7] transition rounded-lg text-xs font-semibold shadow-sm cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                                Preview & Cetak Struk
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    @if ($orders->hasPages())
                        <div class="p-4 border-t border-gray-100 bg-[#FFFFFF]">
                            {{ $orders->links() }}
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>

    @include('partials.receipt-modal')
@endsection

@push('scripts')
    <script>
        function showOrderDetail(orderId) {
            fetch(`/cashier/orders/${orderId}`)
                .then(res => {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json();
                })
                .then(data => {
                    if (typeof window.openReceiptModal === 'function') {
                        window.openReceiptModal(data);
                    }
                })
                .catch(() => {
                    alert('Gagal mengambil data rincian transaksi.');
                });
        }

        @if (session('print_order_id'))
        document.addEventListener('DOMContentLoaded', function () {
            showOrderDetail({{ (int) session('print_order_id') }});
        });
        @endif
    </script>
@endpush
