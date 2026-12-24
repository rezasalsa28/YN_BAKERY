@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-5xl mx-auto px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold font-serif text-black">Menu Favorit</h1>
            <p class="text-sm text-gray-600 mt-1">Daftar produk yang telah Anda tandai sebagai favorit.</p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($favorites->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-10">
                @foreach($favorites as $fav)
                    @if($fav->product)
                    <article
                        class="group bg-white border border-[#ABCB78]/60 rounded-2xl p-4
                               hover:border-[#93BC56] hover:shadow-lg hover:shadow-[#93BC56]/10
                               transition-all duration-300 flex flex-col h-full">

                        {{-- Gambar Produk --}}
                        <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-[#EEFED7]">
                            @if($fav->product->image_url)
                                <img src="{{ $fav->product->image_url }}"
                                     alt="{{ $fav->product->name }}"
                                     class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-24 h-24 object-contain opacity-60 m-auto';">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <img src="{{ asset('images/logoyn.png') }}" alt="{{ $fav->product->name }}" class="w-24 h-24 object-contain opacity-60">
                                </div>
                            @endif

                            {{-- Toggle Favorit (Hapus dari favorit) --}}
                            <form action="{{ route('customer.favorites.toggle', $fav->product->id) }}"
                                  method="POST" class="absolute top-3 right-3 z-10">
                                @csrf
                                <button type="submit"
                                        class="w-9 h-9 rounded-full bg-white/95 text-red-500 shadow-sm flex items-center justify-center transition hover:scale-105"
                                        title="Hapus dari Favorit"
                                        aria-label="Hapus dari Favorit">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        {{-- Informasi Produk --}}
                        <div class="pt-5 flex flex-col flex-1">
                            @if($fav->product->category)
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span class="inline-block bg-[#EEFED7] text-[#526B32] px-2.5 py-1 text-[10px] font-bold tracking-wide rounded-full uppercase">
                                        {{ $fav->product->category->name }}
                                    </span>
                                </div>
                            @endif

                            <h3 class="text-lg font-bold text-black group-hover:text-[#526B32] transition">
                                {{ $fav->product->name }}
                            </h3>

                            @if($fav->product->description)
                                <p class="text-sm text-gray-600 leading-relaxed mt-2 line-clamp-3">
                                    {{ $fav->product->description }}
                                </p>
                            @endif

                            {{-- Harga & Tombol Keranjang --}}
                            <div class="flex items-center justify-between gap-3 mt-auto pt-4 border-t border-gray-200">
                                <p class="text-base font-extrabold text-black whitespace-nowrap">
                                    Rp {{ number_format($fav->product->price, 0, ',', '.') }}
                                </p>

                                @if($fav->product->stock > 0)
                                    <form action="{{ route('customer.cart.store') }}" method="POST" class="shrink-0">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $fav->product->id }}">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit"
                                                class="px-4 py-2 rounded-full bg-[#93BC56] text-black text-xs font-bold hover:bg-[#ABCB78] transition inline-flex items-center justify-center gap-1 whitespace-nowrap shadow-sm">
                                            + Keranjang
                                        </button>
                                    </form>
                                @else
                                    <span class="px-4 py-2 rounded-full bg-gray-100 text-gray-500 text-xs font-bold whitespace-nowrap shrink-0">
                                        Habis
                                    </span>
                                @endif
                            </div>
                        </div>
                    </article>
                    @endif
                @endforeach
            </div>

            <div class="mt-8">
                {{ $favorites->links() }}
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-2xl border border-[#ABCB78]/40 p-8 shadow-sm">
                <span class="text-5xl block mb-4">❤️</span>
                <h3 class="text-xl font-bold font-serif text-black">Belum ada menu favorit</h3>
                <p class="text-gray-500 text-sm mt-2 mb-6">Tandai produk favorit Anda saat menjelajahi katalog menu kami.</p>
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
