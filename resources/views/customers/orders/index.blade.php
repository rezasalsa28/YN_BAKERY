@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold font-serif text-black">Riwayat Pemesanan</h1>
            <p class="text-sm text-gray-600 mt-1">Daftar transaksi dan pesanan yang pernah Anda lakukan.</p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter Status --}}
        @php
            $filterTabs = [
                ''           => 'Semua',
                'pending'    => 'Menunggu Pembayaran',
                'paid'       => 'Sudah Dibayar',
                'processing' => 'Sedang Diproses',
                'ready'      => 'Siap Diambil',
                'completed'  => 'Selesai',
                'cancelled'  => 'Dibatalkan',
            ];
            $activeStatus = $status ?? request('status', '');
        @endphp
        <div class="flex flex-wrap gap-2 mb-6">
            @foreach($filterTabs as $tabKey => $tabLabel)
                <a href="{{ $tabKey === '' ? route('customer.orders.index') : route('customer.orders.index', ['status' => $tabKey]) }}"
                   class="px-4 py-2 rounded-full text-xs font-semibold border transition
                          {{ $activeStatus === $tabKey ? 'bg-[#93BC56] text-black border-[#93BC56]' : 'bg-white text-gray-600 border-[#ABCB78]/50 hover:bg-[#EEFED7]' }}">
                    {{ $tabLabel }}
                </a>
            @endforeach
        </div>

        @if($orders->count())
            <div class="space-y-4">
                @foreach($orders as $order)
                    <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-5 shadow-sm">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            {{-- Order info --}}
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="font-bold text-black text-base">
                                        {{ $order->order_number }}
                                    </h3>

                                    @php
                                        $statusColors = [
                                            'pending'    => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                            'paid'       => 'bg-blue-100 text-blue-800 border-blue-300',
                                            'processing' => 'bg-purple-100 text-purple-800 border-purple-300',
                                            'ready'      => 'bg-teal-100 text-teal-800 border-teal-300',
                                            'completed'  => 'bg-green-100 text-green-800 border-green-300',
                                            'cancelled'  => 'bg-red-100 text-red-800 border-red-300',
                                        ];
                                        $statusLabels = [
                                            'pending'    => 'Menunggu Pembayaran',
                                            'paid'       => 'Sudah Dibayar',
                                            'processing' => 'Sedang Diproses',
                                            'ready'      => 'Siap Diambil',
                                            'completed'  => 'Selesai',
                                            'cancelled'  => 'Dibatalkan',
                                        ];
                                    @endphp

                                    <span class="text-xs font-bold px-3 py-1 rounded-full border
                                                 {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-300' }}">
                                        {{ $statusLabels[$order->status] ?? $order->status }}
                                    </span>
                                </div>

                                <div class="text-xs text-gray-500 space-y-0.5">
                                    <p>{{ $order->items->count() }} item &bull;
                                       <span class="font-bold text-black">Rp {{ number_format($order->total, 0, ',', '.') }}</span></p>
                                    <p>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</p>
                                </div>

                                {{-- Item preview --}}
                                <div class="mt-2.5 flex flex-wrap gap-1.5">
                                    @foreach($order->items->take(3) as $item)
                                        <span class="text-xs bg-[#EEFED7] text-[#26351D] px-2.5 py-1 rounded-md font-medium">
                                            {{ $item->product_name }}
                                        </span>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <span class="text-xs text-gray-400 self-center">
                                            +{{ $order->items->count() - 3 }} lainnya
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex items-center gap-2">
                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                   class="px-4 py-2 rounded-full border border-[#ABCB78] text-xs
                                          font-semibold text-black bg-white hover:bg-[#EEFED7] transition">
                                    Detail
                                </a>

                                @if($order->status === 'pending' && !$order->payment_proof)
                                    <a href="{{ route('customer.checkout.payment', $order->id) }}"
                                       class="px-5 py-2 rounded-full bg-[#93BC56] text-xs font-bold text-black
                                              hover:bg-[#ABCB78] transition shadow-sm whitespace-nowrap">
                                        Bayar Sekarang
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-[#ABCB78]/40 p-8 shadow-sm">
                <span class="text-5xl block mb-4">📦</span>
                <h3 class="text-xl font-bold font-serif text-black">Belum ada pesanan</h3>
                <p class="text-gray-500 text-sm mt-2 mb-6">Yuk mulai jelajahi menu lezat kami!</p>
                <a href="{{ route('product') }}"
                   class="inline-block px-7 py-3 rounded-full bg-[#93BC56] text-black
                          hover:bg-[#ABCB78] transition text-xs font-bold shadow-sm">
                    Jelajahi Menu
                </a>
            </div>
        @endif

    </div>
</section>
@endsection
