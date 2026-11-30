@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-3xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-[#EEFED7] mb-4 text-[#526B32]">
                <i data-lucide="credit-card" class="w-8 h-8"></i>
            </div>
            <h1 class="text-3xl font-bold font-serif text-black">Upload Bukti Pembayaran</h1>
            <p class="text-sm text-gray-600 mt-2">
                Nomor Pesanan: <span class="font-bold text-[#526B32]">{{ $order->order_number }}</span>
            </p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Order Summary Card --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/40 mb-6 overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-[#ABCB78]/30 bg-[#EEFED7]/50">
                <h2 class="font-bold text-black text-sm uppercase tracking-wider">Ringkasan Pesanan</h2>
            </div>

            <div class="divide-y divide-[#ABCB78]/20">
                @foreach($order->items as $item)
                    <div class="px-6 py-3 flex items-center justify-between text-sm">
                        <div>
                            <span class="text-black font-semibold">{{ $item->product_name }}</span>
                            <span class="text-gray-400 ml-2">&times; {{ $item->qty }}</span>
                        </div>
                        <span class="font-bold text-black">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="px-6 py-4 border-t-2 border-[#93BC56] bg-[#EEFED7]/30 flex items-center justify-between">
                <span class="font-bold text-black text-sm uppercase tracking-wider">Total Pembayaran</span>
                <span class="text-xl font-bold font-serif text-black">
                    Rp {{ number_format($order->total, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Payment Status --}}
        @if($order->payment_proof)
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center mb-6 shadow-sm">
                <i data-lucide="check-circle" class="w-12 h-12 text-green-500 mx-auto mb-3"></i>
                <h3 class="text-lg font-bold text-green-800">Bukti Pembayaran Sudah Diunggah</h3>
                <p class="text-xs text-green-600 mt-1">Pesanan Anda sedang diverifikasi oleh tim kami.</p>
                <div class="mt-4">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}"
                         alt="Bukti Pembayaran"
                         class="max-w-xs mx-auto rounded-xl border border-green-200 shadow-sm">
                </div>
            </div>
        @else
            {{-- Upload Form --}}
            <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-6 shadow-sm">
                <h3 class="font-bold text-black mb-1">Upload Screenshot Bukti Transfer</h3>
                <p class="text-xs text-gray-500 mb-4">
                    Silakan transfer ke rekening berikut lalu unggah screenshot bukti transfer Anda.
                </p>

                {{-- Bank Info --}}
                <div class="bg-[#EEFED7]/60 rounded-xl p-4 mb-6 border border-[#ABCB78]">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#526B32] mb-2">Rekening Tujuan Transfer:</p>
                    <p class="text-sm font-semibold text-black">Bank BCA &mdash; <span class="font-mono font-bold text-lg text-black">1234567890</span></p>
                    <p class="text-xs text-gray-700">a.n. <span class="font-bold text-black">Roemah Roti Bakery</span></p>
                    <p class="text-base text-black font-extrabold mt-3">
                        Nominal Transfer: <span class="text-[#526B32]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </p>
                </div>

                <form action="{{ route('customer.checkout.uploadProof', $order->id) }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-2">
                            Pilih File Bukti Pembayaran
                        </label>
                        <input type="file" name="payment_proof" accept="image/*" required
                               class="w-full border border-[#ABCB78] rounded-xl p-3 text-sm text-black
                                      file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                      file:text-xs file:font-bold file:bg-[#93BC56] file:text-black
                                      hover:file:bg-[#ABCB78] outline-none">
                        <p class="text-[11px] text-gray-500 mt-1.5">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>

                        @error('payment_proof')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 rounded-full bg-[#93BC56] text-black font-bold text-sm
                                   hover:bg-[#ABCB78] transition flex items-center justify-center gap-2 shadow-sm">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        @endif

        {{-- Back to Orders --}}
        <div class="text-center mt-6">
            <a href="{{ route('customer.orders.index') }}"
               class="text-xs font-semibold text-gray-600 hover:text-black transition underline">
                &larr; Kembali ke Riwayat Pesanan
            </a>
        </div>

    </div>
</section>
@endsection
