@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-4xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl font-bold font-serif text-black">Keranjang Belanja</h1>
                <p class="text-sm text-gray-600 mt-1">{{ $cartItems->count() }} item di keranjang Anda</p>
            </div>

            {{-- Quick Actions --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('customer.orders.index') }}"
                   class="flex items-center gap-2 px-4 py-2 rounded-full border border-[#ABCB78]
                          text-xs font-semibold text-black bg-white hover:bg-[#EEFED7] transition">
                    <i data-lucide="package" class="w-4 h-4 text-[#526B32]"></i>
                    Riwayat Pemesanan
                </a>
                <a href="{{ route('customer.favorites.index') }}"
                   class="flex items-center gap-2 px-4 py-2 rounded-full border border-[#ABCB78]
                          text-xs font-semibold text-black bg-white hover:bg-[#EEFED7] transition">
                    <i data-lucide="heart" class="w-4 h-4 text-red-500"></i>
                    Menu Favorit
                </a>
            </div>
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

        @if($cartItems->count())
            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-5 flex items-center gap-5 shadow-sm">

                        {{-- Product image --}}
                        <div class="w-20 h-20 bg-[#EEFED7] rounded-xl flex-shrink-0 flex items-center justify-center overflow-hidden">
                            @if($item->product->image_url)
                                <img src="{{ $item->product->image_url }}"
                                     alt="{{ $item->product->name }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-10 h-10 object-contain opacity-70';">
                            @else
                                <span class="text-2xl">🥐</span>
                            @endif
                        </div>

                        {{-- Product info --}}
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-black truncate">
                                {{ $item->product->name }}
                            </h3>
                            <p class="text-[#526B32] font-bold text-sm mt-1">
                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Qty control --}}
                        <form action="{{ route('customer.cart.update', $item->id) }}" method="POST"
                              class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <div class="flex items-center border border-[#ABCB78] rounded-full overflow-hidden bg-white">
                                <button type="submit" name="qty" value="{{ max(1, $item->qty - 1) }}"
                                        class="px-2.5 py-1 text-black hover:bg-[#EEFED7] transition">
                                    <i data-lucide="minus" class="w-3 h-3"></i>
                                </button>
                                <span class="px-3 text-sm font-semibold text-black">{{ $item->qty }}</span>
                                <button type="submit" name="qty"
                                        value="{{ min($item->product->stock, $item->qty + 1) }}"
                                        class="px-2.5 py-1 text-black hover:bg-[#EEFED7] transition">
                                    <i data-lucide="plus" class="w-3 h-3"></i>
                                </button>
                            </div>
                        </form>

                        {{-- Subtotal --}}
                        <div class="text-right min-w-[100px]">
                            <p class="text-xs text-gray-500">Subtotal</p>
                            <p class="font-bold text-black">
                                Rp {{ number_format($item->product->price * $item->qty, 0, ',', '.') }}
                            </p>
                        </div>

                        {{-- Delete --}}
                        <form action="{{ route('customer.cart.destroy', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 hover:text-red-600 transition p-2"
                                    title="Hapus item">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>

                    </div>
                @endforeach
            </div>

            {{-- Total & Checkout --}}
            <div class="mt-8 bg-white rounded-2xl border border-[#ABCB78]/40 p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wider font-semibold">Total Belanja</p>
                        <p class="text-2xl font-bold font-serif text-black mt-1">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </p>
                    </div>

                    <a href="{{ route('customer.checkout.index') }}"
                       class="px-8 py-3 rounded-full bg-[#93BC56] text-black font-bold text-sm
                              hover:bg-[#ABCB78] transition flex items-center gap-2 shadow-sm">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        Checkout
                    </a>
                </div>
            </div>

        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-[#ABCB78]/40 p-8 shadow-sm">
                <span class="text-5xl block mb-4">🛒</span>
                <h3 class="text-xl font-bold font-serif text-black">Keranjang Anda masih kosong</h3>
                <p class="text-gray-500 text-sm mt-2 mb-6">Yuk mulai belanja produk-produk lezat kami!</p>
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
