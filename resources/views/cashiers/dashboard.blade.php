@extends('layouts.app')

@section('content')
    <div class="bg-[#F8F3EA] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8">
                <p class="text-sm text-[#987A60]">
                    Cashier Dashboard
                </p>

                <h1 class="text-3xl font-bold text-[#684936] mt-1">
                    Hello, {{ auth()->user()->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage customer orders and daily transactions.
                </p>
            </div>

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                @foreach ([['Today\'s Orders', '0', 'shopping-bag'], ['Pending Orders', '0', 'clock'], ['Completed Orders', '0', 'check-circle']] as $item)
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-[#E8DCCE]">

                        <div class="flex justify-between items-center">
                            <p class="text-sm text-gray-500">
                                {{ $item[0] }}
                            </p>

                            <i data-lucide="{{ $item[2] }}" class="w-5 h-5 text-[#987A60]"></i>
                        </div>

                        <h2 class="text-2xl font-bold text-[#684936] mt-4">
                            {{ $item[1] }}
                        </h2>

                    </div>
                @endforeach

            </div>

            {{-- CASHIER MENU --}}
            <div class="bg-white rounded-xl border border-[#E8DCCE] p-6 mb-8">

                <h2 class="text-lg font-semibold text-[#684936] mb-5">
                    Transaction Management
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach ([['All Orders', 'View all customer orders', 'receipt'], ['Payment Verification', 'Check customer payment proof', 'wallet'], ['Order Status', 'Update order processing status', 'clipboard-check']] as $menu)
                        <a href="#" class="border border-[#E8DCCE] rounded-lg p-5 hover:bg-[#F8F3EA] transition">

                            <i data-lucide="{{ $menu[2] }}" class="w-6 h-6 text-[#987A60] mb-3"></i>

                            <h3 class="font-semibold text-[#684936]">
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
            <div class="bg-white rounded-xl border border-[#E8DCCE] p-6">

                <h2 class="text-lg font-semibold text-[#684936] mb-5">
                    Recent Transactions
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">

                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-3">Order ID</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Date</th>
                                <th class="py-3">Payment</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-400">
                                    No transactions available yet.
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
@endsection
