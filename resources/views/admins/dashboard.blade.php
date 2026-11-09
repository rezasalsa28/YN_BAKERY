@extends('layouts.app')

@section('content')
    <div class="bg-[#F8F3EA] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="mb-8">
                <p class="text-sm text-[#987A60]">
                    Admin Dashboard
                </p>

                <h1 class="text-3xl font-bold text-[#684936] mt-1">
                    Welcome, {{ auth()->user()->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage your bakery business from here.
                </p>
            </div>

            {{-- STATISTICS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                @foreach ([['Total Products', '0', 'package'], ['Total Orders', '0', 'shopping-bag'], ['Total Customers', '0', 'users'], ['Total Revenue', 'Rp 0', 'wallet']] as $item)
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

            {{-- MANAGEMENT MENU --}}
            <div class="bg-white rounded-xl border border-[#E8DCCE] p-6 mb-8">
                <h2 class="text-lg font-semibold text-[#684936] mb-5">
                    Management
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach ([['Products', 'Manage bakery products', 'package'], ['Categories', 'Manage product categories', 'layers'], ['Orders', 'View and manage customer orders', 'shopping-bag'], ['Customers', 'View registered customers', 'users'], ['Cashiers', 'Manage cashier accounts', 'user-round'], ['Reports', 'View sales reports', 'chart-column']] as $menu)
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

            {{-- RECENT ORDERS --}}
            <div class="bg-white rounded-xl border border-[#E8DCCE] p-6">
                <div class="flex justify-between items-center mb-5">
                    <h2 class="text-lg font-semibold text-[#684936]">
                        Recent Orders
                    </h2>

                    <a href="#" class="text-sm text-[#987A60]">
                        View All
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-3">Order ID</th>
                                <th class="py-3">Customer</th>
                                <th class="py-3">Date</th>
                                <th class="py-3">Total</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="5" class="text-center py-10 text-gray-400">
                                    No orders available yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
