@extends('layouts.app')

@section('content')
@php
    $isPromoFilter = request('promo') == '1';
    $isAllActive = !request()->filled('category') && !$isPromoFilter;
@endphp

<section class="py-10 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Header & Search Bar --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-7">
            <div>
                <p class="text-[11px] font-bold tracking-[3px] text-[#4C362D] uppercase">
                    SELALU SEGAR UNTUKMU
                </p>
                <h1 class="text-4xl md:text-5xl font-bold text-black mt-1 tracking-tight">
                    Temukan Favoritmu.
                </h1>
                <p class="text-gray-500 text-sm md:text-base mt-2">
                    Ada sesuatu yang lezat untuk setiap selera.
                </p>
            </div>

            {{-- Form Search --}}
            <form method="GET" action="{{ route('product') }}" class="w-full lg:w-[340px]">
                @if(request()->filled('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if($isPromoFilter)
                    <input type="hidden" name="promo" value="1">
                @endif

                <div class="relative flex items-center">
                    <i data-lucide="search"
                       class="w-4 h-4 text-gray-400 absolute left-4 pointer-events-none"></i>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari produk favoritmu..."
                           class="w-full pl-10 pr-16 py-2.5 rounded-full bg-white border border-gray-200
                                  text-sm text-black placeholder-gray-400
                                  focus:outline-none focus:ring-2 focus:ring-[#93BC56]/40 focus:border-[#93BC56]">
                    @if(request('search') || request('category') || $isPromoFilter)
                        <a href="{{ route('product') }}"
                           class="absolute right-3 text-xs font-semibold text-gray-500 hover:text-black">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Category Pill Tabs --}}
        <div class="flex flex-wrap items-center gap-2.5 mb-6">
            {{-- Tombol Promo Spesial --}}
            <a href="{{ route('product', array_filter(['promo' => 1, 'search' => request('search')])) }}"
               class="px-5 py-2 rounded-full text-xs md:text-sm font-bold transition
                      {{ $isPromoFilter
                           ? 'bg-[#233010] text-white ring-2 ring-[#93BC56]'
                           : 'bg-[#233010] text-white hover:bg-[#344718]' }}">
                Promo Spesial
            </a>

            {{-- Tombol Semua --}}
            <a href="{{ route('product', array_filter(['search' => request('search')])) }}"
               class="px-5 py-2 rounded-full text-xs md:text-sm font-bold transition
                      {{ $isAllActive
                           ? 'bg-[#93BC56] text-black'
                           : 'bg-[#93BC56]/85 text-black hover:bg-[#93BC56]' }}">
                Semua
            </a>

            {{-- Kategori dari Database --}}
            @foreach($categories as $cat)
                @php
                    $isCatActive = request('category') === $cat->slug;
                @endphp
                <a href="{{ route('product', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}"
                   class="px-5 py-2 rounded-full text-xs md:text-sm font-medium transition border
                          {{ $isCatActive
                               ? 'bg-[#EEFED7] text-[#233010] border-[#93BC56] font-bold'
                               : 'bg-white text-gray-600 border-gray-200 hover:border-[#93BC56] hover:text-black' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        {{-- Info Jumlah Produk & Label Koleksi --}}
        <div class="flex items-center justify-between gap-4 pb-4 mb-8 border-b border-gray-100 text-xs md:text-sm">
            <p class="text-gray-500">
                Menampilkan <strong class="font-bold text-black">{{ $products->total() }}</strong> produk
            </p>
            <span class="text-[11px] font-bold tracking-[2.5px] text-gray-400 uppercase">
                KOLEKSI ROEMAH ROTI
            </span>
        </div>

        {{-- Promo Sedang Berlangsung (Harga Sebelum & Setelah Diskon + Tombol Keranjang) --}}
        @if(isset($promos) && $promos->isNotEmpty())
            <div class="mb-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <span class="text-[10px] font-bold tracking-[2.5px] uppercase text-[#4C362D]">
                            PENAWARAN SPESIAL
                        </span>
                        <h2 class="text-xl md:text-2xl font-bold text-black mt-0.5">
                            Promo Sedang Berlangsung
                        </h2>
                    </div>
                    @if($isPromoFilter)
                        <a href="{{ route('product') }}"
                           class="text-xs font-bold text-[#233010] underline hover:text-black">
                            Tampilkan Semua Produk
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($promos as $promo)
                        @php
                            $promoImg = $promo->image
                                ? asset(str_replace('\\', '/', $promo->image))
                                : asset('images/promo/promo1.jpeg');
                            $discPercent = (float) ($promo->discount_percent ?? 0);
                            $discText = rtrim(rtrim(number_format($discPercent, 2), '0'), '.');

                            $beforePrice = (float) ($promo->original_price ?? 0);
                            $afterPrice  = (float) ($promo->final_price ?? 0);

                            if ($afterPrice <= 0 && $beforePrice > 0) {
                                $afterPrice = round($beforePrice - ($beforePrice * $discPercent / 100));
                            }
                        @endphp

                        <div class="group bg-white rounded-2xl border border-gray-200 overflow-hidden
                                    hover:shadow-md transition flex flex-col justify-between p-3">
                            <div>
                                <div class="relative h-56 rounded-xl bg-[#F4F8EC] overflow-hidden flex items-center justify-center">
                                    <img src="{{ $promoImg }}"
                                         alt="{{ $promo->title }}"
                                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-20 h-20 object-contain opacity-70';">

                                    @if($discPercent > 0)
                                        <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#93BC56] text-black text-[10px] font-extrabold uppercase">
                                            Diskon {{ $discText }}%
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 mt-3.5 px-1">
                                    <span class="px-2 py-0.5 rounded-full bg-[#93BC56] text-black text-[9px] font-extrabold uppercase tracking-wide">
                                        PROMO SPESIAL
                                    </span>
                                    @if($promo->end_date)
                                        <span class="text-[10px] font-semibold text-gray-400">
                                            s/d {{ $promo->end_date->format('d M Y') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="px-1 mt-1.5">
                                    <h3 class="font-bold text-black text-base truncate">
                                        {{ $promo->title }}
                                    </h3>

                                    <p class="text-xs text-gray-500 leading-relaxed mt-1.5 line-clamp-3">
                                        {{ $promo->description ?? 'Penawaran spesial terbatas dari Roemah Roti.' }}
                                    </p>
                                </div>
                            </div>

                            {{-- Harga Sebelum & Setelah Diskon + Tombol + Keranjang --}}
                            <div class="flex items-center justify-between gap-2 px-1 pt-4 mt-2">
                                <div>
                                    @if($beforePrice > 0 && $afterPrice > 0 && $afterPrice < $beforePrice)
                                        <p class="text-[11px] text-gray-400 line-through leading-tight">
                                            Rp {{ number_format($beforePrice, 0, ',', '.') }}
                                        </p>
                                        <p class="text-black font-bold text-sm md:text-base leading-tight">
                                            Rp {{ number_format($afterPrice, 0, ',', '.') }}
                                        </p>
                                    @elseif($afterPrice > 0 || $beforePrice > 0)
                                        <p class="text-black font-bold text-sm md:text-base leading-tight">
                                            Rp {{ number_format($afterPrice > 0 ? $afterPrice : $beforePrice, 0, ',', '.') }}
                                        </p>
                                    @else
                                        <p class="text-xs font-semibold text-gray-500">
                                            Diskon {{ $discText }}%
                                        </p>
                                    @endif
                                </div>

                                @auth
                                    @if(auth()->user()->role === 'customer')
                                        <form action="{{ route('customer.cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="promo_id" value="{{ $promo->id }}">
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-bold
                                                           hover:bg-[#ABCB78] transition">
                                                <span>+ Keranjang</span>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-bold
                                              hover:bg-[#ABCB78] transition">
                                        <span>+ Keranjang</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Products Grid --}}
        @if($products->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="group bg-white rounded-2xl border border-gray-200 overflow-hidden
                                hover:shadow-md transition flex flex-col justify-between p-3">
                        <div>
                            <div class="relative h-56 rounded-xl bg-[#F4F8EC] overflow-hidden flex items-center justify-center">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-20 h-20 object-contain opacity-70';">
                                @else
                                    <span class="text-5xl">🧁</span>
                                @endif

                                @auth
                                    @if(auth()->user()->role === 'customer')
                                        <form action="{{ route('customer.favorites.toggle', $product->id) }}"
                                              method="POST"
                                              class="absolute top-3 right-3">
                                            @csrf
                                            <button type="submit"
                                                    class="w-8 h-8 rounded-full bg-white/95 shadow-xs flex items-center justify-center
                                                           text-gray-400 hover:text-red-500 transition"
                                                    title="Simpan ke Favorit">
                                                <i data-lucide="heart" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/95 shadow-xs
                                              flex items-center justify-center text-gray-400 hover:text-red-500 transition"
                                       title="Login untuk Favorit">
                                        <i data-lucide="heart" class="w-4 h-4"></i>
                                    </a>
                                @endauth
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 mt-3.5 px-1">
                                @if($product->category?->name)
                                    <span class="text-[10px] font-bold tracking-wider uppercase text-[#5C7A2B]">
                                        {{ $product->category->name }}
                                    </span>
                                @endif

                                @if(isset($promos) && $promos->isNotEmpty())
                                    <span class="px-2 py-0.5 rounded-full bg-[#93BC56] text-black text-[9px] font-extrabold uppercase tracking-wide">
                                        PROMO SPESIAL
                                    </span>
                                @endif
                            </div>

                            <div class="px-1 mt-1.5">
                                <h3 class="font-bold text-black text-base truncate">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-xs text-gray-500 leading-relaxed mt-1.5 line-clamp-4">
                                    {{ $product->description ?? 'Roti lembut dan segar yang dibuat setiap hari di Roemah Roti.' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 px-1 pt-4 mt-2">
                            <p class="text-black font-bold text-sm md:text-base">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            @auth
                                @if(auth()->user()->role === 'customer' && $product->stock > 0)
                                    <form action="{{ route('customer.cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-bold
                                                       hover:bg-[#ABCB78] transition">
                                            <span>+ Keranjang</span>
                                        </button>
                                    </form>
                                @elseif($product->stock <= 0)
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-400 text-xs font-semibold">
                                        Habis
                                    </span>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-bold
                                          hover:bg-[#ABCB78] transition">
                                    <span>+ Keranjang</span>
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-200">
                <span class="text-5xl block mb-4">🔍</span>
                <h3 class="text-xl font-bold text-black">Produk tidak ditemukan</h3>
                <p class="text-gray-500 mt-2">Coba ubah kata kunci atau filter kategori.</p>
            </div>
        @endif

    </div>
</section>
@endsection