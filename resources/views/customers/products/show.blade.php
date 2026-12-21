@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#F8F3EA] min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-8">
            <a href="{{ route('customer.dashboard') }}" class="hover:text-[#684936]">Home</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <a href="{{ route('customer.products.index') }}" class="hover:text-[#684936]">Menu</a>
            <i data-lucide="chevron-right" class="w-3 h-3"></i>
            <span class="text-[#684936] font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            {{-- Image --}}
            <div class="bg-white rounded-2xl border border-[#E8DCCE] overflow-hidden">
                <div class="h-80 md:h-[450px] bg-[#F3E8D8] flex items-center justify-center">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}"
                             alt="{{ $product->name }}"
                             class="h-full w-full object-cover"
                             onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-28 h-28 object-contain opacity-70';">
                    @else
                        <span class="text-8xl">🧁</span>
                    @endif
                </div>
            </div>

            {{-- Detail --}}
            <div>
                <span class="inline-block bg-[#EDE2D2] text-[#684936] text-xs font-semibold
                             px-3 py-1 rounded-full mb-3">
                    {{ $product->category->name ?? 'Uncategorized' }}
                </span>

                <h1 class="text-3xl font-bold text-[#684936]">{{ $product->name }}</h1>

                <p class="text-3xl font-bold text-[#B17A50] mt-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                {{-- Status stok --}}
                <div class="flex items-center gap-3 mt-4">
                    @if($product->stock > 0)
                        <span class="flex items-center gap-1 text-green-600 text-sm font-medium">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            Tersedia ({{ $product->stock }} tersisa)
                        </span>
                    @else
                        <span class="flex items-center gap-1 text-red-500 text-sm font-medium">
                            <i data-lucide="x-circle" class="w-4 h-4"></i>
                            Stok Habis
                        </span>
                    @endif
                </div>

                {{-- Deskripsi --}}
                <div class="mt-6">
                    <h3 class="font-semibold text-[#684936] mb-2">Deskripsi</h3>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $product->description ?? 'Tidak ada deskripsi.' }}
                    </p>
                </div>

                @auth
                    @if(auth()->user()->role === 'customer')
                        <div class="mt-8 space-y-3">
                            {{-- Add to cart --}}
                            @if($product->stock > 0)
                                <form action="{{ route('customer.cart.store') }}" method="POST"
                                      class="flex items-center gap-3">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                                    <div class="flex items-center border border-[#E8DCCE] rounded-full overflow-hidden">
                                        <button type="button" onclick="decrementQty()"
                                                class="px-3 py-2 text-[#684936] hover:bg-[#F3E8D8] transition">
                                            <i data-lucide="minus" class="w-4 h-4"></i>
                                        </button>
                                        <input type="number" name="qty" id="qtyInput" value="1" min="1"
                                               max="{{ $product->stock }}"
                                               class="w-14 text-center border-0 text-sm focus:ring-0">
                                        <button type="button" onclick="incrementQty({{ $product->stock }})"
                                                class="px-3 py-2 text-[#684936] hover:bg-[#F3E8D8] transition">
                                            <i data-lucide="plus" class="w-4 h-4"></i>
                                        </button>
                                    </div>

                                    <button type="submit"
                                            class="flex-1 py-3 rounded-full bg-[#684936] text-white
                                                   font-medium hover:bg-[#846044] transition flex items-center
                                                   justify-center gap-2">
                                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                        Tambah ke Keranjang
                                    </button>
                                </form>
                            @endif

                            {{-- Favorit toggle --}}
                            <form action="{{ route('customer.favorites.toggle', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-3 rounded-full border
                                               {{ $isFavorited ? 'border-red-300 text-red-500 bg-red-50' : 'border-[#E8DCCE] text-[#684936]' }}
                                               font-medium hover:bg-[#F3E8D8] transition flex items-center
                                               justify-center gap-2">
                                    <i data-lucide="heart" class="w-4 h-4 {{ $isFavorited ? 'fill-current' : '' }}"></i>
                                    {{ $isFavorited ? 'Hapus dari Favorit' : 'Tambahkan ke Favorit' }}
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>

        {{-- Related Products --}}
        @if($related->count())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-[#684936] mb-6">Produk Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($related as $item)
                    <a href="{{ route('customer.products.show', $item->slug) }}"
                       class="group bg-white rounded-xl border border-[#E8DCCE] overflow-hidden
                              hover:shadow-lg transition">
                        <div class="h-40 bg-[#F3E8D8] flex items-center justify-center">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}"
                                     alt="{{ $item->name }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-16 h-16 object-contain opacity-70';">
                            @else
                                <span class="text-3xl">🧁</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-[#684936] truncate group-hover:text-[#B17A50] transition">
                                {{ $item->name }}
                            </h3>
                            <p class="text-[#B17A50] font-bold mt-1">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

@push('scripts')
<script>
    function decrementQty() {
        const input = document.getElementById('qtyInput');
        if (parseInt(input.value) > 1) input.value = parseInt(input.value) - 1;
    }
    function incrementQty(max) {
        const input = document.getElementById('qtyInput');
        if (parseInt(input.value) < max) input.value = parseInt(input.value) + 1;
    }
</script>
@endpush
@endsection
