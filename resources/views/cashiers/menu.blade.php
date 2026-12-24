@extends('layouts.app')

@section('content')
    <div class="bg-[#EEFED7] min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 bg-[#ABCB78]/20 border border-[#93BC56] rounded-xl px-5 py-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-[#93BC56] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm text-[#3d5a1e]">{{ session('success') }}</span>
                </div>
            @endif

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm text-[#9ABC6B] font-medium tracking-wide">CASHIER MENU</p>
                    <h1 class="text-3xl font-bold text-[#93BC56] mt-1">Pilih Produk</h1>
                    <p class="text-gray-500 mt-1 text-sm">Pilih produk dari menu untuk ditambahkan ke keranjang.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3 self-start md:self-auto">
                    <a href="{{ route('cashier.purchase-history') }}"
                        class="inline-flex items-center gap-2 px-4 py-3 bg-white text-[#486622] font-semibold rounded-xl
                               border border-[#ABCB78] hover:bg-[#EEFED7] transition shadow-sm text-sm">
                        <svg class="w-4 h-4 text-[#93BC56]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Riwayat Transaksi
                    </a>

                    <a href="{{ route('cashier.cart') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-[#93BC56] text-white font-semibold rounded-xl
                               hover:bg-[#7da64a] transition shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                        </svg>
                        Keranjang
                        @if ($cartCount > 0)
                            <span class="bg-white text-[#93BC56] text-xs font-bold px-2 py-0.5 rounded-full">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            {{-- SEARCH & FILTER BAR --}}
            <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/30 p-5 sm:p-6 mb-8 shadow-sm space-y-4">
                <form method="GET" action="{{ route('cashier.menu') }}" class="w-full">
                    @if ($selectedCategory)
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif

                    <label for="pos-search-input" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-2">
                        Cari Produk di Kasir POS
                    </label>

                    <div class="flex flex-col sm:flex-row items-stretch gap-3">
                        <div class="relative flex-1">
                            <svg class="w-5 h-5 text-[#9ABC6B] absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text"
                                   id="pos-search-input"
                                   name="search"
                                   value="{{ $search }}"
                                   placeholder="Ketik nama roti, pastry, kue, atau minuman..."
                                   class="w-full pl-12 pr-10 py-3.5 rounded-xl border border-[#ABCB78]/60 bg-[#F9FCF5] focus:bg-white
                                          focus:border-[#93BC56] focus:ring-2 focus:ring-[#93BC56]/25 text-sm sm:text-base text-gray-800 placeholder:text-gray-400 transition">

                            @if ($search)
                                <a href="{{ route('cashier.menu', $selectedCategory ? ['category' => $selectedCategory] : []) }}"
                                   title="Hapus pencarian"
                                   class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center text-xs font-bold transition">
                                    ✕
                                </a>
                            @endif
                        </div>

                        <button type="submit"
                                class="px-7 py-3.5 rounded-xl bg-[#93BC56] hover:bg-[#7da64a] text-white text-sm font-bold
                                       transition shadow-sm inline-flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Cari Produk</span>
                        </button>
                    </div>
                </form>

                {{-- Category Filter --}}
                <div class="pt-3 border-t border-[#ABCB78]/20 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B] mr-1">Kategori:</span>
                    <a href="{{ route('cashier.menu', $search ? ['search' => $search] : []) }}"
                       class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition
                              {{ !$selectedCategory ? 'bg-[#93BC56] text-white shadow-xs' : 'bg-[#EEFED7] text-[#486622] hover:bg-[#ABCB78]/35' }}">
                        Semua
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ route('cashier.menu', array_filter(['category' => $category->id, 'search' => $search])) }}"
                           class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition
                                  {{ $selectedCategory == $category->id ? 'bg-[#93BC56] text-white shadow-xs' : 'bg-[#EEFED7] text-[#486622] hover:bg-[#ABCB78]/35' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- PRODUCTS GRID --}}
            @if ($products->isEmpty())
                <div class="bg-[#FFFFFF] rounded-xl border border-[#ABCB78]/30 p-16 text-center shadow-sm">
                    <svg class="w-16 h-16 mx-auto text-[#ABCB78] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h3 class="text-lg font-semibold text-[#93BC56] mb-1">Produk Tidak Ditemukan</h3>
                    <p class="text-gray-400 text-sm">Tidak ada produk yang cocok dengan pencarian Anda.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        <div class="bg-[#FFFFFF] rounded-xl border border-[#ABCB78]/30 overflow-hidden
                                    hover:shadow-md hover:border-[#93BC56]/50 transition-all duration-200 group flex flex-col">

                            {{-- Product Image Placeholder --}}
                            <div class="h-40 bg-gradient-to-br from-[#EEFED7] to-[#ABCB78]/20
                                        flex items-center justify-center relative overflow-hidden">
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-16 h-16 object-contain opacity-70';">
                                @else
                                    <div class="flex flex-col items-center justify-center text-[#93BC56]">
                                        <svg class="w-12 h-12 text-[#ABCB78] group-hover:scale-110 transition-transform" fill="none"
                                             stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                  d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                        <span class="text-[9px] font-bold text-[#9ABC6B] uppercase tracking-wider mt-1">Roemah Roti</span>
                                    </div>
                                @endif

                                {{-- Category Badge --}}
                                <span class="absolute top-3 left-3 bg-[#93BC56]/90 text-white text-[10px] font-semibold
                                             px-2.5 py-1 rounded-full uppercase tracking-wide">
                                    {{ $product->category->name }}
                                </span>

                                {{-- Stock Badge --}}
                                <span class="absolute top-3 right-3 bg-white/90 text-[#93BC56] text-[10px] font-semibold
                                             px-2.5 py-1 rounded-full">
                                    Stok: {{ $product->stock }}
                                </span>
                            </div>

                            {{-- Product Info --}}
                            <div class="p-4 flex-1 flex flex-col">
                                <h3 class="font-semibold text-gray-800 text-sm leading-tight">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-xs text-gray-400 mt-1 line-clamp-2 flex-1">
                                    {{ $product->description }}
                                </p>

                                <div class="flex items-center justify-between mt-4">
                                    <span class="text-lg font-bold text-[#93BC56]">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>

                                {{-- Add to Cart Form --}}
                                <form method="POST" action="{{ route('cashier.cart.add') }}" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center gap-2">
                                        <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                            <button type="button"
                                                    onclick="this.nextElementSibling.stepDown(); this.nextElementSibling.dispatchEvent(new Event('change'))"
                                                    class="px-2.5 py-2 bg-[#EEFED7] text-[#93BC56] hover:bg-[#ABCB78]/30
                                                           transition text-sm font-bold">
                                                −
                                            </button>
                                            <input type="number" name="quantity" value="1" min="1"
                                                   max="{{ $product->stock }}"
                                                   class="w-12 text-center border-0 text-sm font-medium focus:ring-0 py-2">
                                            <button type="button"
                                                    onclick="this.previousElementSibling.stepUp(); this.previousElementSibling.dispatchEvent(new Event('change'))"
                                                    class="px-2.5 py-2 bg-[#EEFED7] text-[#93BC56] hover:bg-[#ABCB78]/30
                                                           transition text-sm font-bold">
                                                +
                                            </button>
                                        </div>

                                        <button type="submit"
                                                class="flex-1 flex items-center justify-center gap-1.5 py-2 bg-[#93BC56]
                                                       text-white text-sm font-semibold rounded-lg hover:bg-[#7da64a]
                                                       transition shadow-sm">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Tambah
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
@endsection
