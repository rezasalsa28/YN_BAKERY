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


    {{-- SHOP SECTION --}}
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
                    Discover something delicious for your day.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                @foreach (['Bread & Toast', 'Cakes & Pastries', 'Cookies & Treats'] as $category)
                    <div class="bg-white rounded-2xl p-8 text-center border border-[#ABCB78]/30 shadow-sm hover:shadow-lg hover:border-[#ABCB78] transition transform hover:-translate-y-1">

                        <div class="h-40 bg-[#EEFED7]/60 rounded-xl mb-6 flex flex-col items-center justify-center border border-[#ABCB78]/20">
                            <i data-lucide="cake" class="w-10 h-10 text-[#93BC56] mb-2"></i>
                            <span class="text-[#9ABC6B] text-xs font-semibold tracking-wider uppercase">
                                Fresh Daily
                            </span>
                        </div>

                        <h3 class="text-xl font-bold text-[#93BC56]">
                            {{ $category }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-2">
                            Explore our handcrafted, melt-in-your-mouth selections.
                        </p>

                        <button class="mt-5 text-sm font-semibold text-[#93BC56] hover:text-[#ABCB78] inline-flex items-center gap-1">
                            Browse Collection &rarr;
                        </button>

                    </div>
                @endforeach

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
