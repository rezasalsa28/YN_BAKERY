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
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($favorites as $fav)
                    @if($fav->product)
                    <div class="group bg-white rounded-2xl border border-[#ABCB78]/40 overflow-hidden
                                hover:shadow-md transition relative shadow-sm">

                        {{-- Remove favorite --}}
                        <form action="{{ route('customer.favorites.toggle', $fav->product->id) }}"
                              method="POST" class="absolute top-3 right-3 z-10">
                            @csrf
                            <button type="submit"
                                    class="p-2 rounded-full bg-white/90 text-red-500
                                           hover:bg-white transition shadow-sm"
                                    title="Hapus dari favorit">
                                <i data-lucide="heart" class="w-4 h-4 fill-current"></i>
                            </button>
                        </form>

                        <div class="h-44 bg-[#EEFED7] flex items-center justify-center overflow-hidden">
                            @if($fav->product->image_url)
                                <img src="{{ $fav->product->image_url }}"
                                     alt="{{ $fav->product->name }}"
                                     class="h-full w-full object-cover group-hover:scale-105 transition duration-300"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-16 h-16 object-contain opacity-70';">
                            @else
                                <span class="text-4xl">🥐</span>
                            @endif
                        </div>

                        <div class="p-4">
                            <span class="text-[11px] text-[#526B32] font-semibold uppercase tracking-wider">
                                {{ $fav->product->category->name ?? '' }}
                            </span>

                            <h3 class="font-bold text-black text-sm mt-1 truncate">
                                {{ $fav->product->name }}
                            </h3>

                            <p class="text-black font-extrabold text-sm mt-1">
                                Rp {{ number_format($fav->product->price, 0, ',', '.') }}
                            </p>

                            @if($fav->product->stock > 0)
                                <form action="{{ route('customer.cart.store') }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $fav->product->id }}">
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit"
                                            class="w-full py-2 rounded-full bg-[#93BC56] text-black text-xs font-bold
                                                   hover:bg-[#ABCB78] transition flex items-center justify-center gap-1.5 shadow-sm">
                                        <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <p class="text-xs text-red-500 mt-3 text-center font-medium">Stok habis</p>
                            @endif
                        </div>
                    </div>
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
