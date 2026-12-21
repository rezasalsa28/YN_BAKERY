@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('customer.orders.index') }}" class="hover:text-black">Riwayat Pesanan</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-black font-semibold">{{ $order->order_number }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold font-serif text-black">Detail Pesanan</h1>
                <p class="text-sm text-gray-600 mt-1">Nomor: {{ $order->order_number }}</p>
            </div>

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

            <span class="text-xs font-bold px-4 py-1.5 rounded-full border self-start sm:self-auto
                         {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700 border-gray-300' }}">
                {{ $statusLabels[$order->status] ?? $order->status }}
            </span>
        </div>

        {{-- Order Info --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-4 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Tanggal Pesanan</p>
                <p class="font-bold text-black text-sm mt-1">
                    {{ $order->created_at->translatedFormat('d M Y, H:i') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-4 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Pembayaran</p>
                <p class="font-bold font-serif text-[#526B32] text-lg mt-1">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </p>
            </div>
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-4 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Status Pembayaran</p>
                <p class="font-bold text-black text-sm mt-1">
                    @if($order->paid_at)
                        Dibayar {{ $order->paid_at->translatedFormat('d M Y, H:i') }}
                    @else
                        Belum Terbayar
                    @endif
                </p>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/40 overflow-hidden mb-6 shadow-sm">
            <div class="px-6 py-4 border-b border-[#ABCB78]/30 bg-[#EEFED7]/50">
                <h2 class="font-bold text-black text-sm uppercase tracking-wider">Item Pesanan</h2>
            </div>

            <div class="divide-y divide-[#ABCB78]/20">
                @foreach($order->items as $item)
                    <div class="px-6 py-4 flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#EEFED7] rounded-xl flex-shrink-0 flex items-center justify-center overflow-hidden">
                            @if($item->product && $item->product->image_url)
                                <img src="{{ $item->product->image_url }}"
                                     alt="{{ $item->product_name }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-8 h-8 object-contain opacity-70';">
                            @else
                                <span class="text-xl">🥐</span>
                            @endif
                        </div>

                        <div class="flex-1">
                            <h3 class="font-bold text-black text-sm">{{ $item->product_name }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-bold text-black text-sm">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t-2 border-[#93BC56] bg-[#EEFED7]/30 flex items-center justify-between">
                <span class="font-bold text-black text-sm uppercase tracking-wider">Total</span>
                <span class="text-xl font-bold font-serif text-black">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Notes --}}
        @if($order->notes)
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-5 mb-6 shadow-sm">
                <h3 class="font-bold text-black text-xs uppercase tracking-wider mb-2">Catatan Pesanan</h3>
                <p class="text-gray-700 text-sm leading-relaxed">{{ $order->notes }}</p>
            </div>
        @endif

        {{-- Payment Proof --}}
        @if($order->payment_proof)
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-5 mb-6 shadow-sm">
                <h3 class="font-bold text-black text-xs uppercase tracking-wider mb-3">Bukti Pembayaran</h3>
                <img src="{{ asset('storage/' . $order->payment_proof) }}"
                     alt="Bukti Pembayaran"
                     class="max-w-sm rounded-xl border border-gray-200 shadow-sm">
            </div>
        @endif

        {{-- Action Buttons --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('customer.orders.index') }}"
               class="px-6 py-2.5 rounded-full border border-[#ABCB78] text-black bg-white
                      hover:bg-[#EEFED7] transition text-xs font-semibold">
                &larr; Kembali
            </a>

            @if($order->status === 'pending' && !$order->payment_proof)
                <a href="{{ route('customer.checkout.payment', $order->id) }}"
                   class="px-6 py-2.5 rounded-full bg-[#93BC56] text-black font-bold
                          hover:bg-[#ABCB78] transition text-xs shadow-sm">
                    Upload Bukti Pembayaran
                </a>
            @endif
        </div>

    </div>
</section>
@endsection
