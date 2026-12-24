@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#F8F3EA] min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#684936]">Menu Kami</h1>
            <p class="text-gray-500 mt-1">Temukan roti, kue, dan pastri segar favorit Anda.</p>
        </div>

        {{-- Search & Filter --}}
        <div class="flex flex-col md:flex-row gap-4 mb-8">
            <form method="GET" action="{{ route('customer.products.index') }}"
                  class="flex flex-1 gap-3">

                {{-- Search --}}
                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari produk..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-full border border-[#E8DCCE]
                                  bg-white text-sm focus:ring-[#B17A50] focus:border-[#B17A50]">
                </div>

                {{-- Category filter --}}
                <select name="category"
                        onchange="this.form.submit()"
                        class="rounded-full border border-[#E8DCCE] bg-white text-sm px-4 py-2.5
                               text-[#684936] focus:ring-[#B17A50] focus:border-[#B17A50]">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}"
                                {{ request('category') === $cat->slug ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        class="px-5 py-2.5 rounded-full bg-[#684936] text-white text-sm
                               hover:bg-[#846044] transition">
                    Cari
                </button>
            </form>
        </div>

        {{-- Promo Sedang Berlangsung (di antara Search & Filter dan Products Grid) --}}
        @if(isset($promos) && $promos->isNotEmpty())
            <div class="mb-10">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-xs text-[#987A60] font-semibold uppercase tracking-wider">
                            Penawaran Spesial
                        </span>
                        <h2 class="text-xl font-bold text-[#684936]">
                            Promo Sedang Berlangsung
                        </h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($promos as $promo)
                        @php
                            $promoImg = $promo->image
                                ? asset(str_replace('\\', '/', $promo->image))
                                : asset('images/promo/promo1.jpeg');
                            $discText = rtrim(rtrim(number_format($promo->discount_percent, 2), '0'), '.');
                        @endphp

                        <div class="group bg-white rounded-xl border border-[#E8DCCE] overflow-hidden
                                    hover:shadow-lg transition flex flex-col justify-between">
                            <div>
                                <div class="relative h-48 bg-[#F3E8D8] flex items-center justify-center p-3 overflow-hidden">
                                    <img src="{{ $promoImg }}"
                                         alt="{{ $promo->title }}"
                                         class="max-h-full max-w-full w-auto h-auto object-contain rounded-lg"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}';">

                                    @if((float) $promo->discount_percent > 0)
                                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#B17A50] text-white text-xs font-bold">
                                            Diskon {{ $discText }}%
                                        </span>
                                    @endif
                                </div>

                                <div class="p-5">
                                    <span class="text-xs text-[#987A60] font-medium">
                                        Promo Aktif
                                    </span>

                                    <h3 class="font-semibold text-[#684936] mt-1">
                                        {{ $promo->title }}
                                    </h3>

                                    @if($promo->description)
                                        <p class="text-xs text-gray-500 mt-1.5 line-clamp-2">
                                            {{ $promo->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            @if($promo->start_date || $promo->end_date)
                                <div class="px-5 pb-4 pt-2 border-t border-[#E8DCCE]/60 text-xs text-[#987A60]">
                                    Berlaku:
                                    {{ $promo->start_date ? $promo->start_date->format('d M Y') : 'Mulai sekarang' }}
                                    –
                                    {{ $promo->end_date ? $promo->end_date->format('d M Y') : 'Seterusnya' }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Products Grid --}}
        @if($products->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="group bg-white rounded-xl border border-[#E8DCCE] overflow-hidden
                                hover:shadow-lg transition">
                        <a href="{{ route('customer.products.show', $product->slug) }}">
                            <div class="h-48 bg-[#F3E8D8] flex items-center justify-center overflow-hidden">
                                @if($product->image_url)
                                    <img src="{{ $product->image_url }}"
                                         alt="{{ $product->name }}"
                                         class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-20 h-20 object-contain opacity-70';">
                                @else
                                    <span class="text-5xl">🧁</span>
                                @endif
                            </div>
                        </a>

                        <div class="p-5">
                            <span class="text-xs text-[#987A60] font-medium">
                                {{ $product->category->name ?? '' }}
                            </span>

                            <a href="{{ route('customer.products.show', $product->slug) }}">
                                <h3 class="font-semibold text-[#684936] mt-1 truncate
                                           group-hover:text-[#B17A50] transition">
                                    {{ $product->name }}
                                </h3>
                            </a>

                            <p class="text-[#B17A50] font-bold text-lg mt-2">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>

                            <div class="flex items-center justify-between mt-3">
                                <span class="text-xs {{ $product->stock > 0 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                                </span>

                                @auth
                                    @if(auth()->user()->role === 'customer' && $product->stock > 0)
                                        <form action="{{ route('customer.cart.store') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="qty" value="1">
                                            <button type="submit"
                                                    class="p-2 rounded-full bg-[#684936] text-white
                                                           hover:bg-[#846044] transition"
                                                    title="Tambah ke Keranjang">
                                                <i data-lucide="plus" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-20">
                <span class="text-5xl block mb-4">🔍</span>
                <h3 class="text-xl font-semibold text-[#684936]">Produk tidak ditemukan</h3>
                <p class="text-gray-500 mt-2">Coba ubah kata kunci atau filter kategori.</p>
            </div>
        @endif

    </div>
</section>
@endsection