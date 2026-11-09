@extends('layouts.app')

@section('content')
    {{-- HERO SECTION --}}
    <section class="min-h-[600px] bg-[#F8F3EA] flex items-center">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-20 w-full">

            <div class="max-w-2xl">
                <p class="text-sm tracking-[3px] text-[#987A60] mb-5">
                    FRESHLY BAKED, LOVINGLY MADE
                </p>

                <h1 class="text-5xl md:text-6xl font-bold text-[#684936] leading-tight">
                    A Little Taste of Happiness.
                </h1>

                <p class="text-[#846044] mt-6 text-lg leading-relaxed">
                    Discover freshly baked treats made with love,
                    quality ingredients, and a little touch of sweetness.
                </p>

                <a href="#shop"
                    class="inline-block mt-8 px-8 py-3 rounded-full bg-[#684936] text-white hover:bg-[#846044] transition">
                    Explore Our Menu
                </a>
            </div>

        </div>
    </section>


    {{-- ABOUT SECTION --}}
    <section id="about" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">

            <p class="text-sm tracking-[3px] text-[#987A60]">
                OUR STORY
            </p>

            <h2 class="text-3xl font-bold text-[#684936] mt-3">
                Made with Love, Baked with Care.
            </h2>

            <p class="max-w-2xl mx-auto text-gray-500 mt-6 leading-relaxed">
                Every little treat has its own story.
                We believe that good bakery products begin with
                quality ingredients and a whole lot of love.
            </p>

        </div>
    </section>


    {{-- SHOP SECTION --}}
    <section id="shop" class="py-24 bg-[#F8F3EA]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            <div class="text-center mb-12">
                <p class="text-sm tracking-[3px] text-[#987A60]">
                    OUR MENU
                </p>

                <h2 class="text-3xl font-bold text-[#684936] mt-3">
                    Fresh from Our Oven
                </h2>

                <p class="text-gray-500 mt-3">
                    Discover something delicious for your day.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @foreach (['Bread & Toast', 'Cakes & Pastries', 'Cookies & Treats'] as $category)
                    <div class="bg-white rounded-xl p-8 text-center border border-[#E8DCCE]">

                        <div class="h-36 bg-[#F3E8D8] rounded-lg mb-5 flex items-center justify-center">
                            <span class="text-[#987A60] text-sm">
                                Product Image
                            </span>
                        </div>

                        <h3 class="text-lg font-semibold text-[#684936]">
                            {{ $category }}
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Explore our delicious selection.
                        </p>

                    </div>
                @endforeach

            </div>

        </div>
    </section>


    {{-- CONTACT SECTION --}}
    <section id="contact" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center">

            <p class="text-sm tracking-[3px] text-[#987A60]">
                GET IN TOUCH
            </p>

            <h2 class="text-3xl font-bold text-[#684936] mt-3">
                We'd Love to Hear from You.
            </h2>

            <p class="text-gray-500 mt-5">
                Have questions or want to know more about our bakery?
            </p>

        </div>
    </section>
@endsection
