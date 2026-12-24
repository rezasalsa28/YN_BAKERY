@extends('layouts.app')

@section('content')
    <div class="bg-[#EEFED7] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-[#9ABC6B] uppercase tracking-wider">
                        Cashier Dashboard
                    </p>

                    <h1 class="text-3xl font-bold text-[#486622] mt-1">
                        Halo, {{ auth()->user()->name }}!
                    </h1>

                    <p class="text-gray-600 mt-2">
                        Kelola transaksi penjualan kasir Roemah Roti dengan cepat dan rapi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('cashier.menu') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white font-bold text-xs shadow-sm transition">
                        <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                        <span>Buka Kasir POS</span>
                    </a>

                    <a href="{{ route('cashier.purchase-history') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#ABCB78] text-[#486622] font-bold text-xs hover:bg-[#EEFED7] transition">
                        <i data-lucide="receipt" class="w-4 h-4 text-[#93BC56]"></i>
                        <span>Riwayat Transaksi</span>
                    </a>
                </div>
            </div>

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                @foreach ([['Today\'s Orders', '0', 'shopping-bag'], ['Pending Orders', '0', 'clock'], ['Completed Orders', '0', 'check-circle']] as $item)
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#ABCB78]/30">

                        <div class="flex justify-between items-center">
                            <p class="text-sm font-medium text-gray-500">
                                {{ $item[0] }}
                            </p>

                            <div class="w-10 h-10 rounded-xl bg-[#EEFED7] flex items-center justify-center">
                                <i data-lucide="{{ $item[2] }}" class="w-5 h-5 text-[#93BC56]"></i>
                            </div>
                        </div>

                        <h2 class="text-3xl font-bold text-[#93BC56] mt-4">
                            {{ $item[1] }}
                        </h2>

                    </div>
                @endforeach

            </div>

            {{-- CASHIER MENU --}}
            <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 mb-8 shadow-sm">

                <h2 class="text-lg font-bold text-[#93BC56] mb-5">
                    Transaction Management
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach ([
                        ['Kasir POS (Pilih Menu)', 'Buat transaksi penjualan baru & tambah ke keranjang', 'shopping-cart', route('cashier.menu')],
                        ['Keranjang & Pembayaran', 'Proses pembayaran pelanggan dan hitung kembalian', 'wallet', route('cashier.cart')],
                        ['Riwayat & Cetak Struk', 'Lihat riwayat transaksi kasir dan cetak struk Roemah Roti', 'receipt', route('cashier.purchase-history')],
                    ] as $menu)
                        <a href="{{ $menu[3] }}" class="border border-[#ABCB78]/30 rounded-xl p-5 hover:bg-[#EEFED7]/50 hover:border-[#ABCB78] transition group">

                            <div class="w-10 h-10 rounded-lg bg-[#EEFED7] flex items-center justify-center mb-3 group-hover:bg-[#ABCB78]/30 transition">
                                <i data-lucide="{{ $menu[2] }}" class="w-5 h-5 text-[#93BC56]"></i>
                            </div>

                            <h3 class="font-bold text-[#486622] group-hover:text-[#7A9C46] transition">
                                {{ $menu[0] }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $menu[1] }}
                            </p>

                        </a>
                    @endforeach

                </div>

            </div>

            {{-- RECENT TRANSACTIONS --}}
            <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-6 shadow-sm">

                <h2 class="text-lg font-bold text-[#93BC56] mb-5">
                    Recent Transactions
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="text-[#93BC56] bg-[#EEFED7]/50 border-b border-[#ABCB78]/30 font-semibold">
                            <tr>
                                <th class="py-3 px-4 rounded-l-lg">Order ID</th>
                                <th class="py-3 px-4">Customer</th>
                                <th class="py-3 px-4">Date</th>
                                <th class="py-3 px-4">Payment</th>
                                <th class="py-3 px-4 rounded-r-lg">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td colspan="5" class="text-center py-12 text-[#9ABC6B]">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-[#ABCB78]"></i>
                                    No transactions available yet today.
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
@endsection
