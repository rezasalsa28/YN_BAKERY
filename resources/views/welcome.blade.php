@extends('layouts.app')

@section('content')
    {{-- ==========================================
    FULL WIDTH PROMO CAROUSEL
=========================================== --}}

    <section class="relative w-full overflow-hidden">

        <div id="promoCarousel" class="relative w-full h-[66.67vh] min-h-[400px] max-h-[850px]">


            {{-- SLIDE 1 --}}
            <div class="promo-slide absolute inset-0 transition-opacity duration-700 opacity-100 z-10"
                style="background: linear-gradient(90deg, rgba(20,27,15,.88) 0%, rgba(20,27,15,.65) 45%, rgba(20,27,15,.12) 100%), linear-gradient(0deg, rgba(20,27,15,.25), transparent 45%), url('{{ asset('images/promo/promo-1.jpg') }}') center/cover;">

                <div class="h-full max-w-7xl mx-auto px-7 md:px-16 lg:px-20 flex items-center">

                    <div class="max-w-2xl text-white">

                        <div class="inline-flex items-center gap-3 mb-7">
                            <span class="w-8 h-[2px] bg-[#ABCB78]"></span>
                            <span class="text-xs md:text-sm font-bold tracking-[4px] uppercase text-[#EEFED7]">
                                THE LITTLE OVEN
                            </span>
                        </div>

                        <p class="text-xs md:text-sm font-semibold tracking-[3px] uppercase text-[#ABCB78] mb-5">
                            A LITTLE MOMENT OF HAPPINESS
                        </p>

                        <h2 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-[1.08] tracking-tight">
                            Made with love,
                            <span class="block italic font-normal text-[#ABCB78]">
                                baked for you.
                            </span>
                        </h2>

                        <p class="mt-7 text-sm md:text-lg text-white/90 leading-relaxed max-w-lg">
                            Every little treat has a story. Find your new favorite
                            and make an ordinary day feel a little more special.
                        </p>

                        <a href="{{ url('/products') }}"
                            class="group inline-flex items-center gap-5 mt-9 px-7 py-4 bg-[#EEFED7] text-black text-sm font-bold tracking-wide rounded-full hover:bg-[#ABCB78] transition-all duration-300">
                            EXPLORE OUR PRODUCTS
                            <span class="text-xl group-hover:translate-x-1 transition-transform">→</span>
                        </a>

                        <p class="mt-10 text-[10px] md:text-xs tracking-[3px] uppercase text-white/70">
                            FRESHLY BAKED · MADE WITH LOVE
                        </p>

                    </div>
                </div>
            </div>


            {{-- SLIDE 2 --}}
            <div class="promo-slide absolute inset-0 transition-opacity duration-700 opacity-0 pointer-events-none"
                style="background: linear-gradient(90deg, rgba(20,27,15,.88) 0%, rgba(20,27,15,.65) 45%, rgba(20,27,15,.12) 100%), linear-gradient(0deg, rgba(20,27,15,.25), transparent 45%), url('{{ asset('images/promo/promo-2.jpg') }}') center/cover;">

                <div class="h-full max-w-7xl mx-auto px-7 md:px-16 lg:px-20 flex items-center">

                    <div class="max-w-2xl text-white">

                        <div class="inline-flex items-center gap-3 mb-7">
                            <span class="w-8 h-[2px] bg-[#ABCB78]"></span>
                            <span class="text-xs md:text-sm font-bold tracking-[4px] uppercase text-[#EEFED7]">
                                THE LITTLE OVEN
                            </span>
                        </div>

                        <p class="text-xs md:text-sm font-semibold tracking-[3px] uppercase text-[#ABCB78] mb-5">
                            MADE FOR YOUR CELEBRATIONS
                        </p>

                        <h2 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-[1.08] tracking-tight">
                            A reason to celebrate,
                            <span class="block italic font-normal text-[#ABCB78]">
                                a cake to remember.
                            </span>
                        </h2>

                        <p class="mt-7 text-sm md:text-lg text-white/90 leading-relaxed max-w-lg">
                            From little surprises to life's biggest moments,
                            let our handcrafted cakes be part of your sweetest memories.
                        </p>

                        <a href="{{ url('/products') }}"
                            class="group inline-flex items-center gap-5 mt-9 px-7 py-4 bg-[#EEFED7] text-black text-sm font-bold tracking-wide rounded-full hover:bg-[#ABCB78] transition-all duration-300">
                            DISCOVER OUR CAKES
                            <span class="text-xl group-hover:translate-x-1 transition-transform">→</span>
                        </a>

                        <p class="mt-10 text-[10px] md:text-xs tracking-[3px] uppercase text-white/70">
                            CELEBRATE EVERY LITTLE THING
                        </p>

                    </div>
                </div>
            </div>


            {{-- SLIDE 3 --}}
            <div class="promo-slide absolute inset-0 transition-opacity duration-700 opacity-0 pointer-events-none"
                style="background: linear-gradient(90deg, rgba(20,27,15,.88) 0%, rgba(20,27,15,.65) 45%, rgba(20,27,15,.12) 100%), linear-gradient(0deg, rgba(20,27,15,.25), transparent 45%), url('{{ asset('images/promo/promo-3.jpg') }}') center/cover;">

                <div class="h-full max-w-7xl mx-auto px-7 md:px-16 lg:px-20 flex items-center">

                    <div class="max-w-2xl text-white">

                        <div class="inline-flex items-center gap-3 mb-7">
                            <span class="w-8 h-[2px] bg-[#ABCB78]"></span>
                            <span class="text-xs md:text-sm font-bold tracking-[4px] uppercase text-[#EEFED7]">
                                THE LITTLE OVEN
                            </span>
                        </div>

                        <p class="text-xs md:text-sm font-semibold tracking-[3px] uppercase text-[#ABCB78] mb-5">
                            FRESH FROM OUR OVEN
                        </p>

                        <h2 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold leading-[1.08] tracking-tight">
                            Warm moments,
                            <span class="block italic font-normal text-[#ABCB78]">
                                fresh beginnings.
                            </span>
                        </h2>

                        <p class="mt-7 text-sm md:text-lg text-white/90 leading-relaxed max-w-lg">
                            Discover the comfort of freshly baked goodness.
                            Made with care, ready to bring a little joy to your day.
                        </p>

                        <a href="{{ url('/products') }}"
                            class="group inline-flex items-center gap-5 mt-9 px-7 py-4 bg-[#EEFED7] text-black text-sm font-bold tracking-wide rounded-full hover:bg-[#ABCB78] transition-all duration-300">
                            FIND YOUR FAVORITE
                            <span class="text-xl group-hover:translate-x-1 transition-transform">→</span>
                        </a>

                        <p class="mt-10 text-[10px] md:text-xs tracking-[3px] uppercase text-white/70">
                            A LITTLE SWEETNESS EVERY DAY
                        </p>

                    </div>
                </div>
            </div>



            {{-- PREVIOUS / NEXT --}}
            <button id="promoPrev"
                class="absolute left-5 md:left-10 top-1/2 -translate-y-1/2 z-20 w-11 h-11 md:w-14 md:h-14 rounded-full bg-[#FFFFFF]/80 backdrop-blur text-black text-2xl hover:bg-[#FFFFFF] transition">
                ‹
            </button>

            <button id="promoNext"
                class="absolute right-5 md:right-10 top-1/2 -translate-y-1/2 z-20 w-11 h-11 md:w-14 md:h-14 rounded-full bg-[#FFFFFF]/80 backdrop-blur text-black text-2xl hover:bg-[#FFFFFF] transition">
                ›
            </button>


            {{-- SLIDE INDICATORS --}}
            <div class="absolute bottom-8 left-0 right-0 z-20 flex justify-center gap-3">

                <button class="promo-dot w-8 h-2 rounded-full bg-[#FFFFFF] transition" aria-label="Slide 1"></button>

                <button class="promo-dot w-2 h-2 rounded-full bg-[#FFFFFF]/50 transition" aria-label="Slide 2"></button>

                <button class="promo-dot w-2 h-2 rounded-full bg-[#FFFFFF]/50 transition" aria-label="Slide 3"></button>

            </div>

        </div>

    </section>


    {{-- ==========================================
    CAROUSEL JAVASCRIPT
=========================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const slides = document.querySelectorAll('.promo-slide');
            const dots = document.querySelectorAll('.promo-dot');
            const prev = document.getElementById('promoPrev');
            const next = document.getElementById('promoNext');
            const carousel = document.getElementById('promoCarousel');

            let current = 0;
            let autoplay;

            function showSlide(index) {

                current = (index + slides.length) % slides.length;

                slides.forEach((slide, i) => {
                    const active = i === current;

                    slide.classList.toggle('opacity-100', active);
                    slide.classList.toggle('opacity-0', !active);
                    slide.classList.toggle('z-10', active);
                    slide.classList.toggle('z-0', !active);
                    slide.classList.toggle('pointer-events-none', !active);
                });

                dots.forEach((dot, i) => {
                    dot.classList.toggle('w-8', i === current);
                    dot.classList.toggle('w-2', i !== current);
                    dot.classList.toggle('bg-[#FFFFFF]', i === current);
                    dot.classList.toggle('bg-[#FFFFFF]/50', i !== current);
                });
            }

            function startAutoplay() {
                stopAutoplay();
                autoplay = setInterval(() => {
                    showSlide(current + 1);
                }, 5000);
            }

            function stopAutoplay() {
                clearInterval(autoplay);
            }

            prev.addEventListener('click', () => {
                showSlide(current - 1);
                startAutoplay();
            });

            next.addEventListener('click', () => {
                showSlide(current + 1);
                startAutoplay();
            });

            dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    showSlide(i);
                    startAutoplay();
                });
            });

            carousel.addEventListener('mouseenter', stopAutoplay);
            carousel.addEventListener('mouseleave', startAutoplay);

            // Mobile swipe support
            let touchStartX = 0;

            carousel.addEventListener('touchstart', e => {
                touchStartX = e.changedTouches[0].screenX;
            }, {
                passive: true
            });

            carousel.addEventListener('touchend', e => {
                const touchEndX = e.changedTouches[0].screenX;
                const difference = touchStartX - touchEndX;

                if (Math.abs(difference) > 50) {
                    showSlide(current + (difference > 0 ? 1 : -1));
                    startAutoplay();
                }
            }, {
                passive: true
            });

            startAutoplay();

        });
    </script>




    {{-- ==========================================
    FEATURED COLLECTION
=========================================== --}}
    <section id="shop" class="bg-[#FFFFFF] py-24 md:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- SECTION HEADING --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>
                    <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                        BAKED FOR YOUR HAPPINESS
                    </p>

                    <h2 class="text-4xl md:text-6xl font-bold text-black mt-4 leading-tight">
                        The Little <br>
                        <span class="font-normal italic text-black">Favorites.</span>
                    </h2>
                </div>

                <div class="max-w-sm">
                    <p class="text-gray-500 leading-relaxed">
                        From freshly baked bread to delightful little treats,
                        discover the things that make our bakery special.
                    </p>

                    <a href="{{ url('/products') }}"
                        class="inline-flex items-center gap-3 mt-5 text-sm font-bold text-black border-b border-[#ABCB78] pb-2 hover:gap-5 transition-all">
                        EXPLORE ALL PRODUCTS
                        <span>→</span>
                    </a>
                </div>

            </div>


            {{-- PRODUCT SHOWCASE --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                {{-- MAIN FEATURED PRODUCT --}}
                <div class="md:col-span-7 group">

                    <a href="{{ url('/products') }}" class="block">

                        <div class="relative h-[400px] md:h-[570px] bg-[#EEFED7] overflow-hidden">

                            <img src="{{ asset('images/products/bread.jpg') }}" alt="Freshly Baked Bread"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                onerror="this.style.display='none'">

                            <div class="absolute top-6 left-6">
                                <span
                                    class="bg-[#FFFFFF] px-4 py-2 text-[10px] font-bold tracking-[2px] text-black uppercase">
                                    Our Best Seller
                                </span>
                            </div>

                            <div
                                class="absolute bottom-6 right-6 w-12 h-12 rounded-full bg-[#FFFFFF] flex items-center justify-center text-black text-xl group-hover:bg-[#ABCB78] group-hover:text-white transition">
                                ↗
                            </div>

                        </div>

                        <div class="flex justify-between items-start mt-6 gap-4">
                            <div>
                                <p class="text-xs text-black font-bold tracking-[2px] uppercase">
                                    BREAD & TOAST
                                </p>

                                <h3 class="text-2xl md:text-3xl font-bold text-black mt-2">
                                    Freshly Baked Bread
                                </h3>

                                <p class="text-gray-500 text-sm mt-2">
                                    Soft, warm, and freshly made every day.
                                </p>
                            </div>

                            <span class="text-2xl text-black">01</span>
                        </div>

                    </a>

                </div>


                {{-- SECONDARY PRODUCTS --}}
                <div class="md:col-span-5 flex flex-col gap-10">

                    {{-- CAKE --}}
                    <a href="{{ url('/products') }}" class="group block">

                        <div class="relative h-[270px] md:h-[350px] bg-[#EEFED7] overflow-hidden">

                            <img src="{{ asset('images/products/cake.jpg') }}" alt="Sweet Little Cakes"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                onerror="this.style.display='none'">

                            <div
                                class="absolute bottom-5 right-5 w-11 h-11 rounded-full bg-[#FFFFFF] flex items-center justify-center text-black group-hover:bg-[#ABCB78] group-hover:text-white transition">
                                ↗
                            </div>

                        </div>

                        <div class="flex justify-between items-start mt-5">
                            <div>
                                <p class="text-xs text-black font-bold tracking-[2px] uppercase">
                                    CAKES & PASTRIES
                                </p>

                                <h3 class="text-xl md:text-2xl font-bold text-black mt-2">
                                    Sweet Little Cakes
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    A little sweetness for every occasion.
                                </p>
                            </div>

                            <span class="text-xl text-black">02</span>
                        </div>

                    </a>


                    {{-- COOKIES --}}
                    <a href="{{ url('/products') }}" class="group block">

                        <div class="relative h-[270px] md:h-[350px] bg-[#EEFED7] overflow-hidden">

                            <img src="{{ asset('images/products/cookies.jpg') }}" alt="Homemade Cookies"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                onerror="this.style.display='none'">

                            <div
                                class="absolute bottom-5 right-5 w-11 h-11 rounded-full bg-[#FFFFFF] flex items-center justify-center text-black group-hover:bg-[#ABCB78] group-hover:text-white transition">
                                ↗
                            </div>

                        </div>

                        <div class="flex justify-between items-start mt-5">
                            <div>
                                <p class="text-xs text-black font-bold tracking-[2px] uppercase">
                                    COOKIES & TREATS
                                </p>

                                <h3 class="text-xl md:text-2xl font-bold text-black mt-2">
                                    Homemade Cookies
                                </h3>

                                <p class="text-sm text-gray-500 mt-2">
                                    Small bites, big happiness.
                                </p>
                            </div>

                            <span class="text-xl text-black">03</span>
                        </div>

                    </a>

                </div>

            </div>

        </div>
    </section>



    {{-- ==========================================
    BRAND STORY
=========================================== --}}

    <section id="about" class="bg-[#93BC56] text-black overflow-hidden">

        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[650px]">

            {{-- IMAGE --}}
            <div class="relative min-h-[400px] lg:min-h-full overflow-hidden">

                <img src="{{ asset('images/about/bakery-story.jpg') }}" alt="The Little Oven Bakery"
                    class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">

                <div class="absolute inset-0 bg-black/10"></div>

                <div class="absolute bottom-8 left-8 md:left-12">
                    <span class="text-white text-xs tracking-[4px] font-bold uppercase drop-shadow">
                        EST. WITH LOVE
                    </span>
                </div>

            </div>


            {{-- STORY CONTENT --}}
            <div class="flex items-center px-8 py-20 md:px-16 lg:px-20">

                <div class="max-w-lg">

                    {{-- SECTION LABEL --}}
                    <p class="text-xs tracking-[4px] font-extrabold text-black uppercase">
                        A LITTLE ABOUT US
                    </p>

                    {{-- HEADING --}}
                    <h2 class="text-4xl md:text-5xl font-bold leading-tight mt-7 text-gray">
                        It's the little things that make life
                        <span class="italic font-normal text-black"> sweeter.</span>
                    </h2>

                    {{-- DECORATIVE LINE --}}
                    <div class="w-16 h-[3px] bg-[#FFFFFF] mt-9"></div>

                    {{-- DESCRIPTION --}}
                    <p class="text-black leading-[1.9] mt-8">
                        At The Little Oven, we believe that happiness
                        can be found in the simplest things.
                        A warm loaf of bread, a freshly baked pastry,
                        or a little treat shared with someone you love.
                    </p>

                    <p class="text-black leading-[1.9] mt-5">
                        Every creation reflects our passion for baking,
                        our dedication to quality, and our love for
                        making everyday moments a little more special.
                    </p>

                    {{-- LINK --}}
                    <a href="#outlet"
                        class="inline-flex items-center gap-4 mt-10 text-sm font-extrabold tracking-wider text-black hover:gap-6 transition-all">
                        DISCOVER OUR STORY
                        <span class="text-xl">→</span>
                    </a>


                    {{-- BRAND VALUES --}}
                    <div class="grid grid-cols-2 gap-8 border-t border-black/30 mt-14 pt-8">

                        <div>
                            <span class="text-2xl font-bold text-black">01.</span>

                            <h3 class="font-bold text-black mt-3">
                                Freshness First
                            </h3>

                            <p class="text-xs text-black mt-2 leading-relaxed">
                                Freshly made treats for everyday happiness.
                            </p>
                        </div>

                        <div>
                            <span class="text-2xl font-bold text-black">02.</span>

                            <h3 class="font-bold text-black mt-3">
                                Made with Love
                            </h3>

                            <p class="text-xs text-black mt-2 leading-relaxed">
                                Every little detail deserves care.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>




    {{-- ==========================================
    OUR OUTLET
=========================================== --}}
    <section id="outlet" class="bg-[#EEFED7] py-24 md:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- HEADING --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>
                    <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                        COME SAY HELLO
                    </p>

                    <h2 class="text-4xl md:text-6xl font-bold text-black mt-4">
                        Find Your Way <br>
                        <span class="italic font-normal text-black">to Happiness.</span>
                    </h2>
                </div>

                <p class="text-gray-500 leading-relaxed max-w-sm">
                    Good things are even better when shared.
                    Visit our bakery and let us make your day a little sweeter.
                </p>

            </div>


            {{-- LOCATION CONTENT --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                {{-- MAP --}}
                <div class="lg:col-span-7 h-[350px] md:h-[470px] overflow-hidden bg-[#EEFED7]">

                    <iframe src="https://www.google.com/maps?q=Alamat%20Outlet%20Kamu&output=embed" width="100%"
                        height="100%" style="border:0;" allowfullscreen loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>


                {{-- LOCATION DETAILS --}}
                <div class="lg:col-span-5 flex flex-col justify-between py-2 lg:pl-8">

                    <div>

                        <p class="text-xs font-bold tracking-[3px] text-black uppercase">
                            THE LITTLE OVEN
                        </p>

                        <h3 class="text-3xl font-bold text-black mt-5">
                            Our Main Outlet.
                        </h3>

                        <p class="text-gray-500 leading-relaxed mt-5">
                            Your neighborhood bakery, bringing freshly baked
                            goodness closer to you.
                        </p>


                        {{-- ADDRESS --}}
                        <div class="border-t border-[#ABCB78] mt-10 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="map-pin"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Visit Us
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                                        Your outlet address goes here.
                                        Add your complete street and city details.
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- OPENING HOURS --}}
                        <div class="border-t border-[#ABCB78] mt-7 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="clock"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Opening Hours
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Monday – Sunday
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        08:00 AM – 09:00 PM
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- CONTACT --}}
                        <div class="border-t border-[#ABCB78] mt-7 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="phone"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Get in Touch
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2">
                                        +62 XXX XXXX XXXX
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>


                    <a href="https://www.google.com/maps/search/?api=1&query=Alamat+Outlet+Kamu" target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-3 w-full mt-10 py-4 bg-[#93BC56] text-black text-sm font-semibold hover:bg-[#ABCB78] transition">

                        GET DIRECTIONS

                    </a>

                </div>

            </div>

        </div>

    </section>



    {{-- ==========================================
    FINAL BRAND MESSAGE
=========================================== --}}
    <section class="bg-[#FFFFFF] py-24 md:py-32 text-center relative overflow-hidden">

        <div class="max-w-3xl mx-auto px-6 relative z-10">

            <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                A LITTLE NOTE FROM US
            </p>

            <h2 class="text-4xl md:text-6xl font-bold text-black mt-7 leading-tight">
                Life is better with a little
                <span class="italic font-normal text-black"> sweetness.</span>
            </h2>

            <p class="text-gray-600 mt-7 leading-relaxed max-w-xl mx-auto">
                Thank you for making us part of your little moments.
                We can't wait to bake something wonderful for you.
            </p>

            <a href="{{ url('/products') }}"
                class="inline-flex items-center gap-4 mt-9 px-9 py-4 bg-[#93BC56] text-black text-sm font-bold hover:bg-[#ABCB78] transition">
                FIND YOUR FAVORITE
                <span>→</span>
            </a>

        </div>

        {{-- DECORATIVE ELEMENTS --}}
        <div class="absolute -top-24 -left-20 w-72 h-72 rounded-full border border-[#ABCB78]/20"></div>
        <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full border border-[#ABCB78]/20"></div>

    </section>
@endsection
