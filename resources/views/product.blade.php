@extends('layouts.app')

@section('content')
    {{-- KATALOG PRODUK --}}
    <section x-data="{
        products: @js($products),
        activeCategory: 'All',
        search: '',
        categories: @js(array_merge(['All'], $categories)),
        selectedProduct: null,
        modalQty: 1,
        favoriteNotice: '',

        async toggleFavorite(product) {
            try {
                const res = await fetch(`/customer/favorites/${product.id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) return;
                const data = await res.json();
                product.is_favorited = Boolean(data.favorited);
                this.favoriteNotice = data.message || '';
                setTimeout(() => { this.favoriteNotice = ''; }, 2500);
            } catch (e) {
                console.error(e);
            }
        },

        get filteredProducts() {
            if (this.promoOnly) {
                return [];
            }

            return this.products.filter(product => {
                const matchesCategory =
                    this.activeCategory === 'All' ||
                    product.category === this.activeCategory;

                const matchesSearch =
                    product.name.toLowerCase().includes(this.search.toLowerCase()) ||
                    product.description.toLowerCase().includes(this.search.toLowerCase());

                return matchesCategory && matchesSearch;
            });
        }
    }" class="bg-white px-6 md:px-12 lg:px-20 pt-8 md:pt-10 pb-16 md:pb-20">

        <div class="max-w-7xl mx-auto">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                    <a href="{{ route('customer.cart.index') }}" class="font-bold underline ml-4">Lihat Keranjang</a>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            {{-- PENGANTAR KATALOG --}}
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-10">

                <div>
                    <p class="text-xs font-bold tracking-[3px] uppercase text-[#526B32]">
                        SELALU SEGAR UNTUKMU
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-black mt-3">
                        Temukan Favoritmu.
                    </h2>

                    <p class="text-sm text-gray-600 mt-3">
                        Ada sesuatu yang lezat untuk setiap selera.
                    </p>
                </div>

                {{-- PENCARIAN --}}
                <div class="w-full md:max-w-xs">
                    <div class="relative">

                        <input type="text" x-model="search" placeholder="Cari produk favoritmu..."
                            class="w-full pl-11 pr-4 py-3 rounded-full border border-[#ABCB78]
                        text-sm text-black placeholder-gray-500
                        focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">

                        <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="2" />
                            <path d="m16 16 4 4" stroke-width="2" stroke-linecap="round" />
                        </svg>

                    </div>
                </div>

            </div>


            {{-- FILTER KATEGORI --}}
            <div class="flex flex-wrap gap-3 mb-10">

                <template x-for="category in categories" :key="category">

                    <button @click="activeCategory = category; promoOnly = false"
                        :class="!promoOnly && activeCategory === category ?
                            'bg-[#93BC56] text-black border-[#93BC56]' :
                            'bg-white text-gray-700 border-gray-200 hover:border-[#93BC56] hover:text-black'"
                        class="px-6 py-2.5 rounded-full border text-sm font-semibold transition duration-200"
                        x-text="category === 'All' ? 'Semua' : category">
                    </button>

                </template>

            </div>


            {{-- JUMLAH PRODUK --}}
            <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-8">

                <p class="text-sm text-gray-600">
                    Menampilkan
                    <span class="font-bold text-black" x-text="filteredProducts.length"></span>
                    produk
                </p>

                <p class="hidden sm:block text-xs tracking-wider uppercase text-gray-500">
                    KOLEKSI Roemah Roti
                </p>

            </div>


            {{-- KARTU PROMO AKTIF (GAYA SERASI DENGAN KARTU PRODUK, FOTO UTUH) --}}
            @if (isset($promos) && $promos->isNotEmpty())
                <div class="mb-12">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                        <div>
                            <p class="text-xs font-bold tracking-[3px] uppercase text-[#526B32]">
                                PENAWARAN SPESIAL
                            </p>
                            <h3 class="text-2xl font-bold text-black mt-1">
                                Promo Sedang Berlangsung.
                            </h3>
                        </div>
                        <span class="text-xs tracking-wider uppercase text-gray-500">
                            PROMO AKTIF
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-8">
                        @foreach ($promos as $promo)
                            @php
                                $promoImg = $promo->image
                                    ? asset(str_replace('\\', '/', $promo->image))
                                    : asset('images/promo/promo1.jpeg');
                                $discText = rtrim(rtrim(number_format($promo->discount_percent, 2), '0'), '.');
                            @endphp

                            <article
                                class="group border border-[#ABCB78]/60 rounded-2xl p-4 bg-white
                                hover:border-[#93BC56] hover:shadow-lg hover:shadow-[#93BC56]/10
                                transition-all duration-300 flex flex-col h-full">

                                {{-- GAMBAR PROMO UTUH TANPA TERPOTONG --}}
                                <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-[#EEFED7] p-3 flex items-center justify-center">
                                    <img src="{{ $promoImg }}"
                                         alt="{{ $promo->title }}"
                                         class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg transition duration-500 group-hover:scale-105"
                                         onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}';">

                                    @if ((float) $promo->discount_percent > 0)
                                        <span
                                            class="absolute top-3 left-3 bg-[#93BC56] text-black
                                            px-3 py-1.5 text-[10px] font-extrabold tracking-wider rounded-full shadow-xs">
                                            Diskon {{ $discText }}%
                                        </span>
                                    @endif

                                    <span
                                        class="absolute bottom-3 right-3 bg-white/95 text-black
                                        px-3 py-1.5 text-[10px] font-semibold tracking-wide rounded-full">
                                        Promo
                                    </span>
                                </div>

                                {{-- INFORMASI PROMO --}}
                                <div class="pt-5 flex flex-col flex-1">
                                    <h4 class="text-lg font-bold text-black group-hover:text-[#526B32] transition">
                                        {{ $promo->title }}
                                    </h4>

                                    @if ($promo->description)
                                        <p class="text-sm text-gray-600 leading-relaxed mt-2">
                                            {{ $promo->description }}
                                        </p>
                                    @endif

                                    <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-200 text-xs text-gray-500">
                                        @if ($promo->start_date || $promo->end_date)
                                            <span>
                                                {{ $promo->start_date ? $promo->start_date->format('d M Y') : 'Mulai sekarang' }}
                                                –
                                                {{ $promo->end_date ? $promo->end_date->format('d M Y') : 'Seterusnya' }}
                                            </span>
                                        @else
                                            <span>Berlaku selama persediaan ada</span>
                                        @endif

                                        <span class="font-bold text-[#526B32] tracking-wide">
                                            PROMO
                                        </span>
                                    </div>
                                </div>

                            </article>
                        @endforeach
                    </div>
                </div>
            @endif


            {{-- DAFTAR PRODUK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-12">

                <template x-for="(product, index) in filteredProducts" :key="product.name">

                    <article
                        class="group border border-[#ABCB78]/60 rounded-2xl p-4
           hover:border-[#93BC56] hover:shadow-lg hover:shadow-[#93BC56]/10
           transition-all duration-300 flex flex-col h-full">

                        {{-- GAMBAR PRODUK --}}
                        <div @click="selectedProduct = product; modalQty = 1"
                             class="relative aspect-[4/5] overflow-hidden rounded-xl bg-[#EEFED7] cursor-pointer flex items-center justify-center">

                            <img :src="product.image || '{{ asset('images/logoyn.png') }}'" :alt="product.name"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                :class="!product.image ? '!w-24 !h-24 !object-contain opacity-60' : ''"
                                onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-24 h-24 object-contain opacity-60 m-auto';">

                        </div>

                        {{-- INFORMASI PRODUK --}}
                        <div class="pt-5 flex flex-col flex-1">

                            <h3 @click="selectedProduct = product; modalQty = 1"
                                class="text-lg font-bold text-black group-hover:text-[#526B32] transition cursor-pointer"
                                x-text="product.name">
                            </h3>

                            <p class="text-sm text-gray-600 leading-relaxed mt-2" x-text="product.description">
                            </p>

                            {{-- HARGA & TOMBOL KERANJANG --}}
                            <div class="flex items-center justify-between gap-3 mt-auto pt-4 border-t border-gray-200">

                                <p class="text-base font-extrabold text-black whitespace-nowrap">
                                    Rp <span x-text="Number(product.price).toLocaleString('id-ID')"></span>
                                </p>

                                    @auth
                                        @if(auth()->user()->role === 'customer')
                                            <template x-if="product.stock > 0">
                                                <form action="{{ route('customer.cart.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="product_id" :value="product.id">
                                                    <input type="hidden" name="qty" value="1">
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-bold hover:bg-[#ABCB78] transition flex items-center gap-1 shadow-sm">
                                                        + Keranjang
                                                    </button>
                                                </form>
                                            </template>
                                            <template x-if="product.stock <= 0">
                                                <span class="px-3 py-1.5 rounded-full bg-gray-100 text-gray-500 text-xs font-bold">
                                                    Habis
                                                </span>
                                            </template>
                                        @endif
                                    @endauth
                                </div>

                            </div>

                        </div>

                    </article>

                </template>

            </div>


            {{-- KONDISI KETIKA PRODUK TIDAK DITEMUKAN --}}
            <div x-show="filteredProducts.length === 0" x-cloak class="text-center py-20">

                <div class="text-5xl mb-5">🥐</div>

                <h3 class="text-xl font-bold text-black">
                    Belum ada produk di sini.
                </h3>

                <p class="text-sm text-gray-600 mt-3">
                    Maaf, produk yang kamu cari belum ditemukan.
                </p>

                <button @click="search = ''; activeCategory = 'All'"
                    class="mt-6 px-6 py-3 rounded-full bg-[#93BC56] text-black text-sm font-bold hover:bg-[#ABCB78] transition">
                    Lihat Semua Produk
                </button>

            </div>

        </div>

        {{-- MODAL DETAIL PRODUK --}}
        <div x-show="selectedProduct" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title" role="dialog" aria-modal="true">

            {{-- Backdrop --}}
            <div x-show="selectedProduct"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity"
                 @click="selectedProduct = null">
            </div>

            {{-- Modal Dialog --}}
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="selectedProduct"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-[#ABCB78]">

                    {{-- Close Button --}}
                    <button @click="selectedProduct = null"
                            type="button"
                            class="absolute top-4 right-4 z-10 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-700 flex items-center justify-center shadow-md transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-2">
                        {{-- Product Image in Modal --}}
                        <div class="relative aspect-square md:aspect-auto bg-[#EEFED7] overflow-hidden flex items-center justify-center min-h-[260px]">
                            <img :src="selectedProduct?.image" :alt="selectedProduct?.name"
                                 class="w-full h-full object-cover">
                            <span class="absolute top-4 left-4 bg-white/90 text-black px-3 py-1 text-xs font-bold rounded-full shadow-sm"
                                  x-text="selectedProduct?.category">
                            </span>
                        </div>

                        {{-- Product Info in Modal --}}
                        <div class="p-6 md:p-8 flex flex-col justify-between">
                            <div>
                                <span class="text-xs font-bold tracking-wider uppercase text-[#526B32]"
                                      x-text="selectedProduct?.category">
                                </span>

                                <h2 class="text-2xl font-bold text-black mt-1"
                                    x-text="selectedProduct?.name">
                                </h2>

                                <div class="mt-3 flex items-baseline gap-2">
                                    <span class="text-2xl font-extrabold text-[#526B32]">
                                        Rp <span x-text="Number(selectedProduct?.price).toLocaleString('id-ID')"></span>
                                    </span>
                                </div>

                                {{-- Stock Status --}}
                                <div class="mt-3 flex items-center gap-2">
                                    <template x-if="selectedProduct?.stock > 0">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-green-700 bg-green-50 px-2.5 py-1 rounded-full border border-green-200">
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            Tersedia (<span x-text="selectedProduct?.stock"></span> stok)
                                        </span>
                                    </template>
                                    <template x-if="!selectedProduct || selectedProduct?.stock <= 0">
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-red-600 bg-red-50 px-2.5 py-1 rounded-full border border-red-200">
                                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                            Stok Habis
                                        </span>
                                    </template>
                                </div>

                                {{-- Description --}}
                                <div class="mt-4">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Deskripsi</h4>
                                    <p class="text-sm text-gray-700 leading-relaxed max-h-36 overflow-y-auto"
                                       x-text="selectedProduct?.description || 'Dibuat dengan bahan-bahan pilihan berkualitas tinggi untuk menghasilkan cita rasa yang lezat dan berkesan.'">
                                    </p>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="mt-6 pt-5 border-t border-gray-100">
                                @auth
                                    @if(auth()->user()->role === 'customer')
                                        <template x-if="selectedProduct?.stock > 0">
                                            <form action="{{ route('customer.cart.store') }}" method="POST" class="space-y-4">
                                                @csrf
                                                <input type="hidden" name="product_id" :value="selectedProduct?.id">
                                                <input type="hidden" name="qty" :value="modalQty">

                                                {{-- Quantity Stepper --}}
                                                <div class="flex items-center justify-between">
                                                    <span class="text-xs font-bold uppercase tracking-wider text-gray-600">Jumlah:</span>
                                                    <div class="flex items-center border border-[#ABCB78] rounded-full overflow-hidden bg-white">
                                                        <button type="button"
                                                                @click="modalQty = Math.max(1, modalQty - 1)"
                                                                class="px-3 py-1.5 text-black hover:bg-[#EEFED7] transition">
                                                            -
                                                        </button>
                                                        <span class="px-4 text-sm font-bold text-black" x-text="modalQty"></span>
                                                        <button type="button"
                                                                @click="modalQty = Math.min(selectedProduct?.stock || 1, modalQty + 1)"
                                                                class="px-3 py-1.5 text-black hover:bg-[#EEFED7] transition">
                                                            +
                                                        </button>
                                                    </div>
                                                </div>

                                                {{-- Add to cart button --}}
                                                <button type="submit"
                                                        class="w-full py-3.5 rounded-full bg-[#93BC56] text-black font-bold text-sm hover:bg-[#ABCB78] transition shadow-md flex items-center justify-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                                    </svg>
                                                    Tambah ke Keranjang
                                                </button>
                                            </form>
                                        </template>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}"
                                       class="w-full py-3 rounded-full bg-[#93BC56] text-black font-bold text-xs hover:bg-[#ABCB78] transition flex items-center justify-center">
                                        Login untuk Membeli
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>


    {{-- AJAKAN DI BAGIAN BAWAH --}}
    <section class="bg-[#EEFED7] px-6 md:px-12 py-16">

        <div class="max-w-4xl mx-auto text-center">

            <p class="text-xs font-bold tracking-[3px] uppercase text-[#526B32]">
                SEDIKIT KEBAHAGIAAN UNTUKMU
            </p>

            <h2 class="text-3xl md:text-4xl font-bold text-black mt-5">
                Hal-hal baik selalu
                <span class="italic font-normal text-[#526B32]">lebih indah saat dibagikan.</span>
            </h2>

            <p class="text-sm text-gray-700 mt-5 leading-relaxed">
                Setiap sajian kecil terasa lebih istimewa saat dinikmati bersama orang tersayang.
            </p>

            <a href="{{ url('/#about') }}"
                class="inline-flex items-center gap-3 mt-8 px-7 py-3.5 rounded-full
            bg-[#93BC56] text-black font-bold text-sm
            hover:bg-[#ABCB78] transition">
                KENALI KAMI LEBIH DEKAT
                <span class="text-lg">→</span>
            </a>

        </div>

    </section>
@endsection