@extends('layouts.app')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="bg-[#EEFED7] px-6 md:px-12 lg:px-20 py-16 md:py-24">

        <div class="max-w-7xl mx-auto text-center">

            <p class="text-xs md:text-sm font-bold tracking-[4px] uppercase text-[#526B32]">
                FRESHLY BAKED, LOVINGLY MADE
            </p>

            <h1 class="text-4xl md:text-6xl font-bold text-black mt-5 tracking-tight">
                Our Little
                <span class="italic font-normal text-[#526B32]">Collection.</span>
            </h1>

            <p class="max-w-xl mx-auto mt-6 text-sm md:text-base text-gray-700 leading-relaxed">
                From freshly baked bread to delightful little treats,
                discover something special made just for you.
            </p>

            <div class="flex justify-center mt-8">
                <span class="w-12 h-[3px] bg-[#93BC56]"></span>
            </div>

        </div>

    </section>


    {{-- PRODUCT CATALOG --}}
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
    }" class="bg-white px-6 md:px-12 lg:px-20 py-16 md:py-20">

        <div class="max-w-7xl mx-auto">

            {{-- CATALOG INTRO --}}
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-10">

                <div>
                    <p class="text-xs font-bold tracking-[3px] uppercase text-[#526B32]">
                        MADE FRESH FOR YOU
                    </p>

                    <h2 class="text-3xl md:text-4xl font-bold text-black mt-3">
                        Find Your Favorite.
                    </h2>

                    <p class="text-sm text-gray-600 mt-3">
                        A little something for every craving.
                    </p>
                </div>

                {{-- SEARCH --}}
                <div class="w-full md:max-w-xs">
                    <div class="relative">

                        <input type="text" x-model="search" placeholder="Search your favorite..."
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


            {{-- CATEGORY FILTER --}}
            <div class="flex flex-wrap gap-3 mb-10">

                <template x-for="category in categories" :key="category">

                    <button @click="activeCategory = category"
                        :class="activeCategory === category ?
                            'bg-[#93BC56] text-black border-[#93BC56]' :
                            'bg-white text-gray-700 border-gray-200 hover:border-[#93BC56] hover:text-black'"
                        class="px-6 py-2.5 rounded-full border text-sm font-semibold transition duration-200"
                        x-text="category">
                    </button>

                </template>

            </div>


            {{-- PRODUCT COUNT --}}
            <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-8">

                <p class="text-sm text-gray-600">
                    Showing
                    <span class="font-bold text-black" x-text="filteredProducts.length"></span>
                    products
                </p>

                <p class="hidden sm:block text-xs tracking-wider uppercase text-gray-500">
                    THE LITTLE OVEN COLLECTION
                </p>

            </div>


            {{-- PRODUCT GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-12">

                <template x-for="(product, index) in filteredProducts" :key="product.name">

                    <article class="group">

                        {{-- PRODUCT IMAGE --}}
                        <div class="relative aspect-[4/5] overflow-hidden rounded-xl bg-[#EEFED7]">

                            <img :src="product.image" :alt="product.name"
                                class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                                onerror="this.style.display='none'">

                            {{-- PRODUCT LABEL --}}
                            <template x-if="product.label">

                                <span
                                    class="absolute top-4 left-4 bg-[#EEFED7] text-black
                                px-3 py-2 text-[10px] font-extrabold tracking-wider rounded-full"
                                    x-text="product.label">
                                </span>

                            </template>

                            {{-- CATEGORY --}}
                            <span
                                class="absolute bottom-4 right-4 bg-white/95 text-black
                            px-3 py-1.5 text-[10px] font-semibold tracking-wide rounded-full"
                                x-text="product.category">
                            </span>

                        </div>


                        {{-- PRODUCT INFORMATION --}}
                        <div class="pt-5">

                            <h3 class="text-lg font-bold text-black group-hover:text-[#526B32] transition"
                                x-text="product.name">
                            </h3>

                            <p class="text-sm text-gray-600 leading-relaxed mt-2 min-h-[48px]" x-text="product.description">
                            </p>

                            <div class="flex justify-between items-center mt-5 pt-4 border-t border-gray-200">

                                <p class="text-base font-extrabold text-black">
                                    Rp <span x-text="Number(product.price).toLocaleString('id-ID')"></span>
                                </p>

                                <span class="text-xs font-bold text-[#526B32] tracking-wide">
                                    FRESHLY BAKED
                                </span>

                            </div>

                        </div>

                    </article>

                </template>

            </div>


            {{-- EMPTY STATE --}}
            <div x-show="filteredProducts.length === 0" x-cloak class="text-center py-20">

                <div class="text-5xl mb-5">🥐</div>

                <h3 class="text-xl font-bold text-black">
                    Nothing here just yet.
                </h3>

                <p class="text-sm text-gray-600 mt-3">
                    We couldn't find a product matching your search.
                </p>

                <button @click="search = ''; activeCategory = 'All'"
                    class="mt-6 px-6 py-3 rounded-full bg-[#93BC56] text-black text-sm font-bold hover:bg-[#ABCB78] transition">
                    See All Products
                </button>

            </div>

        </div>

    </section>


    {{-- BOTTOM CTA --}}
    <section class="bg-[#EEFED7] px-6 md:px-12 py-16">

        <div class="max-w-4xl mx-auto text-center">

            <p class="text-xs font-bold tracking-[3px] uppercase text-[#526B32]">
                A LITTLE SOMETHING FOR YOU
            </p>

            <h2 class="text-3xl md:text-4xl font-bold text-black mt-5">
                Good things are always
                <span class="italic font-normal text-[#526B32]">worth sharing.</span>
            </h2>

            <p class="text-sm text-gray-700 mt-5 leading-relaxed">
                Every little treat is better when shared with someone you love.
            </p>

            <a href="{{ url('/#about') }}"
                class="inline-flex items-center gap-3 mt-8 px-7 py-3.5 rounded-full
            bg-[#93BC56] text-black font-bold text-sm
            hover:bg-[#ABCB78] transition">
                GET TO KNOW US
                <span class="text-lg">→</span>
            </a>

        </div>

    </section>
@endsection
