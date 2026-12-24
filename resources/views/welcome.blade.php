@extends('layouts.app')

@section('content')

    {{-- ==========================================
    PROMO CAROUSEL (TEKS DI KIRI, GAMBAR DI KANAN)
=========================================== --}}
    @php
        $hasDbPromos = isset($promos) && $promos->isNotEmpty();
        $defaultSlide = [
            'badge' => 'Roemah Roti · YN Cake & Bakery',
            'kicker' => 'FRESHLY BAKED EVERYDAY',
            'title_top' => 'Roti yang Enak.',
            'title_bottom' => 'Selalu Punya Cerita.',
            'description' => 'Setiap roti dibuat dengan sepenuh hati untuk menemani momen sederhana dan menghadirkan kebahagiaan di setiap gigitan.',
            'footer_text' => 'DIBUAT SEGAR · DINIKMATI BERSAMA',
            'image' => asset('images/promo/promo1.jpeg'),
        ];
    @endphp

    <section class="relative w-full overflow-hidden bg-[#EEFED7]">

        <div id="promoCarousel" class="relative w-full min-h-[520px] lg:h-[68vh] lg:max-h-[820px] bg-[#EEFED7]">

            @if ($hasDbPromos)
                @foreach ($promos as $index => $promo)
                    @php
                        $slideImg = $promo->image
                            ? asset(str_replace('\\', '/', $promo->image))
                            : asset('images/promo/promo1.jpeg');
                        $discText = rtrim(rtrim(number_format($promo->discount_percent, 2), '0'), '.');
                        $periodText = ($promo->start_date || $promo->end_date)
                            ? 'BERLAKU: ' .
                                ($promo->start_date ? $promo->start_date->format('d M Y') : 'MULAI SEKARANG') .
                                ' - ' .
                                ($promo->end_date ? $promo->end_date->format('d M Y') : 'SETERUSNYA')
                            : 'PROMO SPESIAL · YN CAKE & BAKERY';
                    @endphp

                    <div class="promo-slide {{ $index === 0 ? 'relative opacity-100 z-10' : 'absolute inset-0 opacity-0 z-0 pointer-events-none' }} w-full h-full transition-opacity duration-700 bg-[#EEFED7]">
                        <div class="h-full max-w-7xl mx-auto px-12 sm:px-16 lg:px-20 py-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                            {{-- TEKS DI SAMPING KIRI --}}
                            <div class="text-black text-left">
                                <span
                                    class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#93BC56]/25 border border-[#93BC56] text-black text-[10px] md:text-xs font-bold tracking-widest uppercase mb-4">
                                    <span class="w-2 h-2 rounded-full bg-[#93BC56]"></span>
                                    Promo Aktif · YN Cake & Bakery
                                </span>

                                <p class="text-xs md:text-sm font-bold tracking-[3px] uppercase text-[#4C362D] mb-2">
                                    PENAWARAN SPESIAL
                                </p>

                                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-[1.1] text-black">
                                    {{ $promo->title }}
                                    @if ((float) $promo->discount_percent > 0)
                                        <span class="block italic font-normal text-[#4C362D] mt-1">
                                            Diskon {{ $discText }}%
                                        </span>
                                    @endif
                                </h1>

                                @if ($promo->description)
                                    <p class="mt-4 text-xs sm:text-sm md:text-base text-gray-600 leading-relaxed max-w-xl">
                                        {{ $promo->description }}
                                    </p>
                                @endif

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <a href="{{ url('/product') }}"
                                        class="group inline-flex items-center gap-3 px-6 py-3 bg-[#93BC56] text-black text-xs font-bold tracking-wider rounded-full hover:bg-[#ABCB78] transition-all duration-300">
                                        JELAJAHI MENU KAMI
                                        <span class="text-base group-hover:translate-x-1 transition-transform">→</span>
                                    </a>

                                    <a href="#about"
                                        class="inline-flex items-center gap-2 px-5 py-3 border border-[#ABCB78] bg-white text-black text-xs font-bold rounded-full hover:bg-[#93BC56]/20 transition">
                                        Cerita Kami
                                    </a>
                                </div>

                                <p class="mt-5 text-[9px] md:text-[10px] tracking-[3px] uppercase text-gray-500">
                                    {{ $periodText }}
                                </p>
                            </div>

                            {{-- GAMBAR DI SAMPING KANAN (UTUH TANPA TERPOTONG) --}}
                            <div class="relative h-[260px] sm:h-[340px] lg:h-[420px] w-full rounded-2xl bg-white border border-[#ABCB78] p-3 sm:p-4 flex items-center justify-center overflow-hidden shadow-sm">
                                <img src="{{ $slideImg }}"
                                     alt="{{ $promo->title }}"
                                     class="max-w-full max-h-full w-auto h-auto object-contain rounded-xl"
                                     onerror="this.onerror=null; this.src='{{ asset('images/promo/promo1.jpeg') }}';">

                                @if ((float) $promo->discount_percent > 0)
                                    <span
                                        class="absolute top-3 right-3 px-3.5 py-1.5 rounded-full bg-[#93BC56] text-black text-xs font-black tracking-wide shadow-xs">
                                        HEMAT {{ $discText }}%
                                    </span>
                                @endif
                            </div>

                        </div>
                    </div>
                @endforeach
            @else
                <div class="promo-slide relative opacity-100 z-10 w-full h-full transition-opacity duration-700 bg-[#EEFED7]">
                    <div class="h-full max-w-7xl mx-auto px-12 sm:px-16 lg:px-20 py-10 grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                        {{-- TEKS DI SAMPING KIRI --}}
                        <div class="text-black text-left">
                            <span
                                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#93BC56]/25 border border-[#93BC56] text-black text-[10px] md:text-xs font-bold tracking-widest uppercase mb-4">
                                <span class="w-2 h-2 rounded-full bg-[#93BC56]"></span>
                                {{ $defaultSlide['badge'] }}
                            </span>

                            <p class="text-xs md:text-sm font-bold tracking-[3px] uppercase text-[#4C362D] mb-2">
                                {{ $defaultSlide['kicker'] }}
                            </p>

                            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-[1.1] text-black">
                                {{ $defaultSlide['title_top'] }}
                                <span class="block italic font-normal text-[#4C362D] mt-1">
                                    {{ $defaultSlide['title_bottom'] }}
                                </span>
                            </h1>

                            <p class="mt-4 text-xs sm:text-sm md:text-base text-gray-600 leading-relaxed max-w-xl">
                                {{ $defaultSlide['description'] }}
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="{{ url('/product') }}"
                                    class="group inline-flex items-center gap-3 px-6 py-3 bg-[#93BC56] text-black text-xs font-bold tracking-wider rounded-full hover:bg-[#ABCB78] transition-all duration-300">
                                    JELAJAHI MENU KAMI
                                    <span class="text-base group-hover:translate-x-1 transition-transform">→</span>
                                </a>

                                <a href="#about"
                                    class="inline-flex items-center gap-2 px-5 py-3 border border-[#ABCB78] bg-white text-black text-xs font-bold rounded-full hover:bg-[#93BC56]/20 transition">
                                    Cerita Kami
                                </a>
                            </div>

                            <p class="mt-5 text-[9px] md:text-[10px] tracking-[3px] uppercase text-gray-500">
                                {{ $defaultSlide['footer_text'] }}
                            </p>
                        </div>

                        {{-- GAMBAR DI SAMPING KANAN (UTUH TANPA TERPOTONG) --}}
                        <div class="relative h-[260px] sm:h-[340px] lg:h-[420px] w-full rounded-2xl bg-white border border-[#ABCB78] p-3 sm:p-4 flex items-center justify-center overflow-hidden shadow-sm">
                            <img src="{{ $defaultSlide['image'] }}"
                                 alt="{{ $defaultSlide['title_top'] }}"
                                 class="max-w-full max-h-full w-auto h-auto object-contain rounded-xl">
                        </div>

                    </div>
                </div>
            @endif

            {{-- TOMBOL SEBELUMNYA / BERIKUTNYA --}}
            <button id="promoPrev" aria-label="Promo sebelumnya"
                class="absolute left-3 md:left-6 top-1/2 -translate-y-1/2 z-20 w-9 h-9 md:w-12 md:h-12 rounded-full bg-white border border-[#ABCB78] text-black text-xl hover:bg-[#93BC56] transition">
                ‹
            </button>

            <button id="promoNext" aria-label="Promo berikutnya"
                class="absolute right-3 md:right-6 top-1/2 -translate-y-1/2 z-20 w-9 h-9 md:w-12 md:h-12 rounded-full bg-white border border-[#ABCB78] text-black text-xl hover:bg-[#93BC56] transition">
                ›
            </button>

            {{-- INDIKATOR SLIDE DINAMIS --}}
            @php
                $slideCount = $hasDbPromos ? $promos->count() : 1;
            @endphp
            <div class="absolute bottom-5 left-0 right-0 z-20 flex justify-center gap-3">
                @for ($i = 0; $i < $slideCount; $i++)
                    <button class="promo-dot h-2 rounded-full transition {{ $i === 0 ? 'w-8 bg-[#93BC56]' : 'w-2 bg-[#ABCB78]/50' }}"
                        aria-label="Slide {{ $i + 1 }}"></button>
                @endfor
            </div>

        </div>

    </section>



    {{-- ==========================================
    JAVASCRIPT CAROUSEL
=========================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const slides = document.querySelectorAll('.promo-slide');
            const dots = document.querySelectorAll('.promo-dot');
            const prev = document.getElementById('promoPrev');
            const next = document.getElementById('promoNext');
            const carousel = document.getElementById('promoCarousel');

            if (!slides.length || !dots.length || !prev || !next || !carousel) {
                return;
            }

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
                    dot.classList.toggle('bg-[#93BC56]', i === current);
                    dot.classList.toggle('bg-[#ABCB78]/50', i !== current);
                });
            }

            function stopAutoplay() {
                clearInterval(autoplay);
            }

            function startAutoplay() {
                stopAutoplay();

                if (slides.length <= 1) {
                    return;
                }

                autoplay = setInterval(() => {
                    showSlide(current + 1);
                }, 5000);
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
    KOLEKSI PILIHAN
=========================================== --}}

    <section id="shop" class="bg-[#FFFFFF] py-24 md:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- JUDUL BAGIAN --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>
                    <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                        DIBUAT UNTUK KEBAHAGIAANMU
                    </p>

                    <h2 class="text-4xl md:text-6xl font-bold text-black mt-4 leading-tight">
                        Favorit <br>
                        <span class="font-normal italic text-black">Pilihan Kami.</span>
                    </h2>
                </div>

                <div class="max-w-sm">
                    <p class="text-gray-500 leading-relaxed">
                        Dari roti yang baru dipanggang hingga berbagai kudapan lezat,
                        temukan sajian istimewa yang menjadi bagian dari cerita toko kami.
                    </p>

                    <a href="{{ url('/product') }}"
                        class="inline-flex items-center gap-3 mt-5 text-sm font-bold text-black border-b border-[#ABCB78] pb-2 hover:gap-5 transition-all">
                        LIHAT SEMUA PRODUK
                        <span>→</span>
                    </a>
                </div>

            </div>


            {{-- TAMPILAN PRODUK --}}
            @if ($featuredProducts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                    {{-- PRODUK UTAMA --}}
                    @php
                        $mainProduct = $featuredProducts->first();
                        $mainImg = $mainProduct->image_url ?? ($mainProduct->image ? asset(str_replace('\\', '/', $mainProduct->image)) : null);
                    @endphp

                    <div class="md:col-span-7 group">

                        <a href="{{ url('/product') }}" class="block">

                            <div class="relative h-[400px] md:h-[570px] bg-[#EEFED7] overflow-hidden rounded-2xl flex items-center justify-center">

                                @if ($mainImg)
                                    <img src="{{ $mainImg }}"
                                        alt="{{ $mainProduct->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                        onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-28 h-28 object-contain opacity-70';">
                                @else
                                    <div class="flex flex-col items-center justify-center text-[#93BC56] p-6 text-center">
                                        <i data-lucide="cake" class="w-16 h-16 mb-2"></i>
                                        <span class="text-xs font-bold text-[#9ABC6B] uppercase tracking-wider">Roemah Roti</span>
                                    </div>
                                @endif

                                <div class="absolute top-6 left-6">
                                    <span
                                        class="bg-[#FFFFFF] px-4 py-2 text-[10px] font-bold tracking-[2px] text-black uppercase shadow-xs rounded-full">
                                        Produk Unggulan
                                    </span>
                                </div>

                                <div
                                    class="absolute bottom-6 right-6 w-12 h-12 rounded-full bg-[#FFFFFF] flex items-center justify-center text-black text-xl group-hover:bg-[#ABCB78] group-hover:text-white transition shadow-sm">
                                    ↗
                                </div>

                            </div>

                            <div class="flex justify-between items-start mt-6 gap-4">

                                <div>
                                    <p class="text-xs text-black font-bold tracking-[2px] uppercase">
                                        {{ $mainProduct->category?->name ?? 'Produk Kami' }}
                                    </p>

                                    <h3 class="text-2xl md:text-3xl font-bold text-black mt-2">
                                        {{ $mainProduct->name }}
                                    </h3>

                                    <p class="text-gray-500 text-sm mt-2">
                                        {{ $mainProduct->description }}
                                    </p>
                                </div>

                                <span class="text-2xl text-black">01</span>

                            </div>

                        </a>

                    </div>


                    {{-- PRODUK LAINNYA --}}
                    <div class="md:col-span-5 flex flex-col gap-10">

                        @foreach ($featuredProducts->skip(1) as $product)
                            @php
                                $prodImg = $product->image_url ?? ($product->image ? asset(str_replace('\\', '/', $product->image)) : null);
                            @endphp
                            <a href="{{ url('/product') }}" class="group block">

                                <div class="relative h-[270px] md:h-[350px] bg-[#EEFED7] overflow-hidden rounded-2xl flex items-center justify-center">

                                    @if ($prodImg)
                                        <img src="{{ $prodImg }}"
                                            alt="{{ $product->name }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                            onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-24 h-24 object-contain opacity-70';">
                                    @else
                                        <div class="flex flex-col items-center justify-center text-[#93BC56] p-4 text-center">
                                            <i data-lucide="cake" class="w-12 h-12 mb-1"></i>
                                            <span class="text-[10px] font-bold text-[#9ABC6B] uppercase tracking-wider">Roemah Roti</span>
                                        </div>
                                    @endif

                                    <div
                                        class="absolute bottom-5 right-5 w-11 h-11 rounded-full bg-[#FFFFFF] flex items-center justify-center text-black group-hover:bg-[#ABCB78] group-hover:text-white transition shadow-sm">
                                        ↗
                                    </div>

                                </div>

                                <div class="flex justify-between items-start mt-5 gap-4">

                                    <div>
                                        <p class="text-xs text-black font-bold tracking-[2px] uppercase">
                                            {{ $product->category?->name ?? 'Produk Kami' }}
                                        </p>

                                        <h3 class="text-xl md:text-2xl font-bold text-black mt-2">
                                            {{ $product->name }}
                                        </h3>

                                        <p class="text-sm text-gray-500 mt-2">
                                            {{ $product->description }}
                                        </p>
                                    </div>

                                    <span class="text-xl text-black">
                                        {{ str_pad($loop->iteration + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                </div>

                            </a>
                        @endforeach

                    </div>

                </div>
            @else
                <div class="py-20 text-center bg-[#EEFED7]">
                    <p class="text-gray-600">
                        Produk favorit kami akan segera hadir!
                    </p>
                </div>
            @endif

        </div>

    </section>



    {{-- ==========================================
    CERITA KAMI
=========================================== --}}

    <section id="about" class="bg-[#93BC56] overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12 md:py-20">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">

                {{-- GAMBAR COLLAGE --}}
                <div class="p-5 md:p-8 lg:p-10 flex items-center">

                    <div class="w-full flex flex-col gap-4">

                        {{-- FOTO UTAMA --}}
                        <div class="relative overflow-hidden rounded-[28px] bg-[#EEFED7]">
                            <img src="{{ asset('images/fototoko1.jpeg') }}" alt="Suasana Roemah Roti"
                                class="w-full h-[280px] md:h-[350px] object-cover" onerror="this.style.display='none'">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>

                            <div class="absolute bottom-6 left-6">
                                <span class="text-white text-xs tracking-[4px] font-bold uppercase drop-shadow">
                                    DIRACIK DENGAN CINTA
                                </span>
                            </div>
                        </div>

                        {{-- FOTO PENDUKUNG --}}
                        <div class="grid grid-cols-2 gap-4">

                            <div class="overflow-hidden rounded-[24px] bg-[#EEFED7]">
                                <img src="{{ asset('images/fototoko2.jpeg') }}" alt="Detail suasana Roemah Roti"
                                    class="w-full h-[170px] md:h-[210px] object-cover" onerror="this.style.display='none'">
                            </div>

                            <div class="overflow-hidden rounded-[24px] bg-[#EEFED7]">
                                <img src="{{ asset('images/fototoko3.jpeg') }}" alt="Aktivitas di Roemah Roti"
                                    class="w-full h-[170px] md:h-[210px] object-cover" onerror="this.style.display='none'">
                            </div>

                        </div>

                    </div>

                </div>


                {{-- KONTEN CERITA --}}
                <div class="flex items-center px-8 py-16 md:px-16 lg:px-16 xl:px-20">

                    <div class="max-w-xl">

                        {{-- LABEL --}}
                        <p class="text-xs tracking-[4px] font-extrabold text-[#EEFED7] uppercase">
                            SEDIKIT CERITA TENTANG KAMI
                        </p>

                        {{-- JUDUL --}}
                        <h2 class="text-4xl md:text-5xl font-bold leading-tight mt-7 text-[#FFFFFF]">
                            Hal-hal sederhana yang membuat hidup terasa
                            <span class="italic font-normal text-[#4C362D]">
                                lebih manis.
                            </span>
                        </h2>

                        {{-- GARIS DEKORATIF --}}
                        <div class="w-16 h-[3px] bg-[#4C362D] mt-9 rounded-full"></div>

                        {{-- DESKRIPSI --}}
                        <p class="text-[#FFFFFF] leading-[1.9] mt-8">
                            Di Roemah Roti, kami percaya bahwa kebahagiaan
                            bisa ditemukan dalam hal-hal sederhana.
                            Sepotong roti hangat, pastry yang baru dipanggang,
                            atau kudapan kecil yang dinikmati bersama orang tersayang.
                        </p>

                        <p class="text-[#EEFED7] leading-[1.9] mt-5">
                            Setiap sajian mencerminkan kecintaan kami pada dunia
                            baking, komitmen terhadap kualitas, dan keinginan
                            untuk menjadikan setiap momen sehari-hari terasa lebih istimewa.
                        </p>

                        {{-- TAUTAN --}}
                        <a href="#outlet"
                            class="inline-flex items-center gap-4 mt-9 text-sm font-extrabold tracking-wider text-[#4C362D] hover:gap-6 transition-all duration-300">
                            KENALI CERITA KAMI
                            <span class="text-xl">→</span>
                        </a>


                        {{-- NILAI-NILAI MEREK --}}
                        <div class="grid grid-cols-2 gap-8 border-t border-[#EEFED7]/50 mt-12 pt-8">

                            <div>
                                <span class="text-2xl font-bold text-[#4C362D]">01.</span>

                                <h3 class="font-bold text-white mt-3">
                                    Selalu Segar
                                </h3>

                                <p class="text-sm text-[#EEFED7] mt-2 leading-relaxed">
                                    Sajian segar untuk menemani kebahagiaan setiap hari.
                                </p>
                            </div>

                            <div>
                                <span class="text-2xl font-bold text-[#4C362D]">02.</span>

                                <h3 class="font-bold text-white mt-3">
                                    Dibuat dengan Cinta
                                </h3>

                                <p class="text-sm text-[#EEFED7] mt-2 leading-relaxed">
                                    Setiap detail dibuat dengan sepenuh hati.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>



    {{-- ==========================================
    OUTLET KAMI
=========================================== --}}
    <section id="outlet" class="bg-[#EEFED7] py-24 md:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- JUDUL --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>
                    <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                        MARI BERKUNJUNG
                    </p>

                    <h2 class="text-4xl md:text-6xl font-bold text-black mt-4">
                        Temukan Jalan <br>
                        <span class="italic font-normal text-black">Menuju Kebahagiaan.</span>
                    </h2>
                </div>

                <p class="text-gray-500 leading-relaxed max-w-sm">
                    Hal-hal baik terasa lebih istimewa saat dinikmati bersama.
                    Kunjungi toko kami dan biarkan kami menghadirkan sedikit kebahagiaan untuk harimu.
                </p>

            </div>


            {{-- KONTEN LOKASI --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                {{-- PETA --}}
                <div class="lg:col-span-7 h-[350px] md:h-[470px] overflow-hidden bg-[#EEFED7]">

                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3791.874119739011!2d100.36609679460526!3d-0.9590943744590142!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b9908f03d1d3%3A0xb3f0c7eced366702!2sYN%20Cake!5e1!3m2!1sid!2sus!4v1795538479175!5m2!1sid!2sus"
                        width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"
                        referrerpolicy="strict-origin-when-cross-origin">
                    </iframe>

                </div>


                {{-- DETAIL LOKASI --}}
                <div class="lg:col-span-5 flex flex-col justify-between py-2 lg:pl-8">

                    <div>

                        <p class="text-xs font-bold tracking-[3px] text-black uppercase">
                            Roemah Roti
                        </p>

                        <h3 class="text-3xl font-bold text-black mt-5">
                            Outlet Utama Kami.
                        </h3>

                        <p class="text-gray-500 leading-relaxed mt-5">
                            Toko roti yang hadir lebih dekat denganmu,
                            menyajikan aneka roti dan kudapan segar setiap hari.
                        </p>


                        {{-- ALAMAT --}}
                        <div class="border-t border-[#ABCB78] mt-10 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="map-pin"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Kunjungi Kami
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                                        Alamat outlet kamu di sini.
                                        Jl. Ps. Mudik No.38, Pasa Gadang, Kec. Padang Sel., Kota Padang, Sumatera Barat
                                        25213, Indonesia
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- JAM OPERASIONAL --}}
                        <div class="border-t border-[#ABCB78] mt-7 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="clock"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Jam Operasional
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2">
                                        Senin – Minggu
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        08.00 – 21.00 WIB
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- KONTAK --}}
                        <div class="border-t border-[#ABCB78] mt-7 pt-7">

                            <div class="flex gap-4">

                                <div class="text-black text-xl">
                                    <i data-lucide="phone"></i>
                                </div>

                                <div>
                                    <h4 class="font-bold text-black">
                                        Hubungi Kami
                                    </h4>

                                    <p class="text-sm text-gray-500 mt-2">
                                        +62 821-3484-0011
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>


                    <a href="https://www.google.com/maps/place/YN+Cake/@-0.9590944,100.3660968,871m/data=!3m1!1e3!4m14!1m7!3m6!1s0x2fd4b9908f03d1d3:0xb3f0c7eced366702!2sYN+Cake!8m2!3d-0.959119!4d100.3682853!16s%2Fg%2F11f61dcmqj!3m5!1s0x2fd4b9908f03d1d3:0xb3f0c7eced366702!8m2!3d-0.959119!4d100.3682853!16s%2Fg%2F11f61dcmqj?entry=ttu&g_ep=EgoyMDI2MTExOC4xIKXMDSoASAFQAw%3D%3D"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-3 w-full mt-10 py-4 bg-[#93BC56] text-black text-sm font-semibold hover:bg-[#ABCB78] transition">

                        LIHAT PETUNJUK ARAH

                    </a>

                </div>

            </div>

        </div>

    </section>



    {{-- ==========================================
    PESAN PENUTUP
=========================================== --}}
    <section class="bg-[#FFFFFF] py-24 md:py-32 text-center relative overflow-hidden">

        <div class="max-w-3xl mx-auto px-6 relative z-10">

            <p class="text-xs font-bold tracking-[4px] text-black uppercase">
                SEPESAN KECIL DARI KAMI
            </p>

            <h2 class="text-4xl md:text-6xl font-bold text-black mt-7 leading-tight">
                Roti yang Enak.
                <span class="italic font-normal text-black">Selalu Punya Cerita.</span>
            </h2>

            <p class="text-gray-600 mt-7 leading-relaxed max-w-xl mx-auto">
                Terima kasih telah menjadikan kami bagian dari momen-momen kecilmu.
                Kami tak sabar untuk menyajikan sesuatu yang istimewa untukmu.
            </p>

            <a href="{{ url('/product') }}"
                class="inline-flex items-center gap-4 mt-9 px-9 py-4 bg-[#93BC56] text-black text-sm font-bold hover:bg-[#ABCB78] transition">
                TEMUKAN FAVORITMU
                <span>→</span>
            </a>

        </div>

        {{-- ELEMEN DEKORATIF --}}
        <div class="absolute -top-24 -left-20 w-72 h-72 rounded-full border border-[#ABCB78]/20"></div>
        <div class="absolute -bottom-32 -right-20 w-96 h-96 rounded-full border border-[#ABCB78]/20"></div>

    </section>
@endsection