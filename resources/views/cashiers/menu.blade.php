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

                <a href="{{ route('cashier.cart') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-[#93BC56] text-white font-semibold rounded-xl
                           hover:bg-[#7da64a] transition shadow-sm self-start md:self-auto">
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

            {{-- SEARCH & FILTER BAR --}}
            <div class="bg-[#FFFFFF] rounded-xl border border-[#ABCB78]/30 p-5 mb-8 shadow-sm">
                <form method="GET" action="{{ route('cashier.menu') }}" class="flex flex-col md:flex-row gap-4">
                    {{-- Search --}}
                    <div class="flex-1 relative">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" name="search" value="{{ $search }}"
                               placeholder="Cari nama produk..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-gray-200 focus:border-[#93BC56]
                                      focus:ring-[#93BC56] focus:ring-1 text-sm transition">
                    </div>

                    {{-- Category Filter --}}
                    <div class="flex flex-wrap gap-2 items-center">
                        <a href="{{ route('cashier.menu') }}"
                           class="px-4 py-2.5 rounded-lg text-sm font-medium transition
                                  {{ !$selectedCategory ? 'bg-[#93BC56] text-white shadow-sm' : 'bg-[#EEFED7] text-[#93BC56] hover:bg-[#ABCB78]/30' }}">
                            Semua
                        </a>

                        @foreach ($categories as $category)
                            <a href="{{ route('cashier.menu', ['category' => $category->id, 'search' => $search]) }}"
                               class="px-4 py-2.5 rounded-lg text-sm font-medium transition
                                      {{ $selectedCategory == $category->id ? 'bg-[#93BC56] text-white shadow-sm' : 'bg-[#EEFED7] text-[#93BC56] hover:bg-[#ABCB78]/30' }}">
                                {{ $category->name }}
                            </a>
                        @endforeach

                        <button type="submit"
                                class="px-4 py-2.5 rounded-lg bg-[#9ABC6B] text-white text-sm font-medium
                                       hover:bg-[#8aac5b] transition">
                            Cari
                        </button>
                    </div>
                </form>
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
