@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="min-h-[580px] bg-[#EEFED7] flex items-center relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 w-full relative z-10">

            <div class="max-w-2xl">
                <p class="text-sm font-semibold tracking-[3px] text-[#9ABC6B] mb-5 uppercase">
                    FRESHLY BAKED, LOVINGLY MADE
                </p>

                <h1 class="text-5xl md:text-6xl font-extrabold text-[#93BC56] leading-tight">
                    A Little Taste of Happiness.
                </h1>

                <p class="text-gray-700 mt-6 text-lg leading-relaxed">
                    Discover freshly baked treats made with love,
                    quality ingredients, and a refreshing touch of sweetness.
                </p>

                <div class="mt-8 flex items-center gap-4">
                    <a href="#shop"
                        class="inline-block px-8 py-3.5 rounded-full bg-[#ABCB78] text-white font-semibold shadow-md hover:bg-[#93BC56] transition transform hover:-translate-y-0.5">
                        Explore Our Menu
                    </a>
                    <a href="#about"
                        class="inline-block px-7 py-3 rounded-full border border-[#ABCB78] text-[#93BC56] bg-white/60 font-semibold hover:bg-white transition">
                        Our Story
                    </a>
                </div>
            </div>

        </div>
        {{-- Subtle decorative background accents --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#ABCB78]/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/3 w-80 h-80 rounded-full bg-[#93BC56]/15 blur-2xl pointer-events-none"></div>
    </section>


    {{-- ABOUT SECTION --}}
    <section id="about" class="py-24 bg-white border-y border-[#ABCB78]/20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">

            <p class="text-sm font-semibold tracking-[3px] text-[#9ABC6B] uppercase">
                OUR STORY
            </p>

            <h2 class="text-3xl md:text-4xl font-bold text-[#93BC56] mt-3">
                Made with Love, Baked with Care.
            </h2>

            <p class="max-w-2xl mx-auto text-gray-600 mt-6 leading-relaxed text-base">
                Every little treat has its own story.
                We believe that good bakery products begin with
                pure ingredients, traditional warmth, and a whole lot of love.
            </p>

        </div>
    </section>


    {{-- SHOP SECTION (DENGAN CAROUSEL GESER KE SAMPING) --}}
    <section id="shop" class="py-24 bg-[#EEFED7]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-12">
                <p class="text-sm font-semibold tracking-[3px] text-[#9ABC6B] uppercase">
                    OUR MENU
                </p>

                <h2 class="text-3xl md:text-4xl font-bold text-[#93BC56] mt-3">
                    Fresh from Our Oven
                </h2>

                <p class="text-gray-600 mt-3">
                    Discover something delicious for your day. Geser ke samping untuk melihat pilihan lainnya.
                </p>
            </div>

            {{-- Container Carousel dengan Alpine.js --}}
            <div x-data="{ 
                scroll(direction) {
                    const container = $refs.carousel;
                    const scrollAmount = 320; // Ukuran lebar card + gap
                    container.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
                }
            }" class="relative px-2 md:px-8">

                {{-- Tombol Panah Kiri --}}
                <button @click="scroll(-1)" class="absolute -left-2 md:left-0 top-1/2 -translate-y-1/2 z-10 bg-white border border-[#ABCB78]/40 p-3 rounded-full shadow-md text-[#93BC56] hover:bg-[#EEFED7] focus:outline-none hidden md:flex items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>

                {{-- Daftar Card Produk (Bisa Digeser Horizontal) --}}
                <div x-ref="carousel" class="flex overflow-x-auto space-x-6 pb-6 pt-2 scroll-smooth no-scrollbar snap-x snap-mandatory">
                    @php
                        // Jika $products belum dikirim dari controller, gunakan data dummy/kategori agar halaman tidak error
                        $displayProducts = isset($products) && count($products) > 0 ? $products : [
                            (object)['name' => 'Bread & Toast', 'price' => 25000, 'image' => null, 'description' => 'Explore our handcrafted, melt-in-your-mouth selections.'],
                            (object)['name' => 'Cakes & Pastries', 'price' => 45000, 'image' => null, 'description' => 'Explore our handcrafted, melt-in-your-mouth selections.'],
                            (object)['name' => 'Cookies & Treats', 'price' => 30000, 'image' => null, 'description' => 'Explore our handcrafted, melt-in-your-mouth selections.'],
                            (object)['name' => 'Choco Croissant', 'price' => 22000, 'image' => null, 'description' => 'Freshly baked chocolate croissant with crispy layers.'],
                            (object)['name' => 'Cheese Soft Bun', 'price' => 18000, 'image' => null, 'description' => 'Fluffy bread filled with melted creamy cheese.'],
                        ];
                    @endphp

                    @foreach ($displayProducts as $product)
                        <div class="min-w-[280px] max-w-[280px] bg-white rounded-2xl p-6 text-center border border-[#ABCB78]/30 shadow-sm hover:shadow-lg hover:border-[#ABCB78] transition transform hover:-translate-y-1 flex-shrink-0 snap-start flex flex-col justify-between">

                            <div>
                                <div class="h-40 bg-[#EEFED7]/60 rounded-xl mb-6 flex flex-col items-center justify-center border border-[#ABCB78]/20 overflow-hidden relative">
                                    @if(isset($product->image) && $product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <i data-lucide="cake" class="w-10 h-10 text-[#93BC56] mb-2"></i>
                                        <span class="text-[#9ABC6B] text-xs font-semibold tracking-wider uppercase">
                                            Fresh Daily
                                        </span>
                                    @endif
                                </div>

                                <h3 class="text-xl font-bold text-[#93BC56]">
                                    {{ $product->name }}
                                </h3>

                                <p class="text-amber-600 font-bold mt-1 text-base">
                                    @if(isset($product->price))
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    @endif
                                </p>

                                <p class="text-sm text-gray-600 mt-2">
                                    {{ $product->description ?? 'Explore our handcrafted, melt-in-your-mouth selections.' }}
                                </p>
                            </div>

                            <div class="mt-6">
                                <a href="#contact" class="w-full block py-2.5 px-4 rounded-xl bg-[#ABCB78] text-white text-sm font-semibold hover:bg-[#93BC56] transition shadow-sm">
                                    Pesan Sekarang
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Tombol Panah Kanan --}}
                <button @click="scroll(1)" class="absolute -right-2 md:right-0 top-1/2 -translate-y-1/2 z-10 bg-white border border-[#ABCB78]/40 p-3 rounded-full shadow-md text-[#93BC56] hover:bg-[#EEFED7] focus:outline-none hidden md:flex items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

            </div>

        </div>
    </section>


    {{-- CONTACT SECTION --}}
    <section id="contact" class="py-24 bg-white border-t border-[#ABCB78]/20">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">

            <p class="text-sm font-semibold tracking-[3px] text-[#9ABC6B] uppercase">
                GET IN TOUCH
            </p>

            <h2 class="text-3xl md:text-4xl font-bold text-[#93BC56] mt-3">
                We'd Love to Hear from You.
            </h2>

            <p class="text-gray-600 mt-4 max-w-lg mx-auto">
                Have questions or special cake orders for an event? Send us a greeting anytime!
            </p>

            <div class="mt-8 flex justify-center gap-4">
                <a href="mailto:hello@ynbakery.com"
                    class="px-6 py-3 rounded-full bg-[#ABCB78] text-white font-semibold hover:bg-[#93BC56] transition shadow-sm">
                    Contact Our Bakers
                </a>
            </div>

        </div>
    </section>
@endsection
