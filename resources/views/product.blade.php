@extends('layouts.app')

@section('content')
    {{-- KATALOG PRODUK --}}
    <section x-data="{
        products: @js($products),
        activeCategory: 'All',
        search: '',
        categories: @js(array_merge(['All'], $categories)),
    
        get filteredProducts() {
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

                    <button @click="activeCategory = category"
                        :class="activeCategory === category ?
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


            {{-- DAFTAR PRODUK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-12">

                <template x-for="(product, index) in filteredProducts" :key="product.name">

                    <article
                        class="group border border-[#ABCB78]/60 rounded-2xl p-4
           hover:border-[#93BC56] hover:shadow-lg hover:shadow-[#93BC56]/10
           transition-all duration-300 flex flex-col h-full">

                        {{-- GAMBAR PRODUK --}}
                        <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-[#EEFED7] flex items-center justify-center">

                            <img :src="product.image || '{{ asset('images/logoyn.png') }}'" :alt="product.name"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                :class="!product.image ? '!w-24 !h-24 !object-contain opacity-60' : ''"
                                onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-24 h-24 object-contain opacity-60 m-auto';">

                            {{-- LABEL PRODUK --}}
                            <template x-if="product.label">
                                <span
                                    class="absolute top-4 left-4 bg-[#EEFED7] text-black
                       px-3 py-2 text-[10px] font-extrabold tracking-wider rounded-full"
                                    x-text="product.label">
                                </span>
                            </template>

                            {{-- KATEGORI --}}
                            <span
                                class="absolute bottom-4 right-4 bg-white/95 text-black
                                px-3 py-1.5 text-[10px] font-semibold tracking-wide rounded-full"
                                x-text="product.category">
                            </span>

                        </div>

                        {{-- INFORMASI PRODUK --}}
                        <div class="pt-5 flex flex-col flex-1">

                            <h3 class="text-lg font-bold text-black group-hover:text-[#526B32] transition"
                                x-text="product.name">
                            </h3>

                            <p class="text-sm text-gray-600 leading-relaxed mt-2" x-text="product.description">
                            </p>

                            {{-- HARGA & LABEL --}}
                            <div class="flex justify-between items-center mt-auto pt-4 border-t border-gray-200">

                                <p class="text-base font-extrabold text-black">
                                    Rp <span x-text="Number(product.price).toLocaleString('id-ID')"></span>
                                </p>

                                <span class="text-xs font-bold text-[#526B32] tracking-wide"
                                    x-text="['Coffee', 'Non Coffee'].includes(product.category)
                                        ? 'SEGAR UNTUKMU'
                                        : 'DIBUAT DENGAN CINTA'">
                                </span>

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
