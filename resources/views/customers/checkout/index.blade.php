@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <nav class="flex items-center gap-2 text-sm text-gray-500 mb-4">
                <a href="{{ route('customer.cart.index') }}" class="hover:text-black">Keranjang</a>
                <i data-lucide="chevron-right" class="w-3 h-3"></i>
                <span class="text-black font-semibold">Checkout</span>
            </nav>
            <h1 class="text-3xl font-bold font-serif text-black">Ringkasan Pesanan</h1>
            <p class="text-sm text-gray-600 mt-1">Periksa kembali pesanan Anda sebelum melanjutkan.</p>
        </div>

        {{-- Flash messages --}}
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Order Summary --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/40 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-[#ABCB78]/30 bg-[#EEFED7]/50">
                <h2 class="font-bold text-black text-sm uppercase tracking-wider">Detail Item</h2>
            </div>

            <div class="divide-y divide-[#ABCB78]/20">
                @foreach($cartItems as $item)
                    <div class="px-6 py-4 flex items-center gap-4">
                        <div class="w-14 h-14 bg-[#EEFED7] rounded-xl flex-shrink-0 flex items-center justify-center overflow-hidden">
                            @if($item->product->image_url)
                                <img src="{{ $item->product->image_url }}"
                                     alt="{{ $item->product->name }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-8 h-8 object-contain opacity-70';">
                            @else
                                <span class="text-xl">🥐</span>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-black text-sm truncate">{{ $item->product->name }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ $item->qty }} × Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="font-bold text-black text-sm">
                            Rp {{ number_format($item->product->price * $item->qty, 0, ',', '.') }}
                        </p>
                    </div>
                @endforeach
            </div>

            {{-- Total --}}
            <div class="px-6 py-4 border-t-2 border-[#93BC56] bg-[#EEFED7]/30">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-black text-sm uppercase tracking-wider">Total Pembayaran</span>
                    <span class="text-2xl font-bold font-serif text-black">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Notes & Submit --}}
        <form action="{{ route('customer.checkout.store') }}" method="POST" class="mt-6">
            @csrf

            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-6 mb-6 shadow-sm">
                <label class="block font-bold text-black text-sm mb-2">
                    Catatan Pesanan (opsional)
                </label>
                <textarea name="notes" rows="3"
                          placeholder="Contoh: Tolong bungkus terpisah, atau tanpa gula berlebih..."
                          class="w-full border border-[#ABCB78] rounded-xl p-3 text-sm text-black
                                 focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">{{ old('notes') }}</textarea>
            </div>

            {{-- Info box --}}
            <div class="bg-[#EEFED7]/70 border border-[#ABCB78] rounded-2xl p-4 mb-6">
                <div class="flex gap-3">
                    <i data-lucide="info" class="w-5 h-5 text-[#526B32] flex-shrink-0 mt-0.5"></i>
                    <div class="text-xs text-[#26351D] leading-relaxed">
                        <p class="font-bold mb-1">Informasi Pembayaran</p>
                        <p>Setelah pesanan dibuat, Anda akan diarahkan ke halaman upload bukti transfer.
                           Jika Anda keluar sebelum mengunggah, Anda dapat menyelesaikannya kapan saja melalui
                           <strong>Riwayat Pemesanan</strong>.</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('customer.cart.index') }}"
                   class="px-6 py-3 rounded-full border border-[#ABCB78] text-black bg-white
                          hover:bg-[#EEFED7] transition text-xs font-semibold">
                    &larr; Kembali ke Keranjang
                </a>

                <button type="submit"
                        class="flex-1 py-3.5 rounded-full bg-[#93BC56] text-black font-bold text-sm
                               hover:bg-[#ABCB78] transition flex items-center justify-center gap-2 shadow-sm">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Buat Pesanan & Bayar
                </button>
            </div>
        </form>

    </div>
</section>
@endsection
