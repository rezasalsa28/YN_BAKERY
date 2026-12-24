@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#fdfefb]">
        {{-- PROMO SECTION (Paling Atas) --}}
        <div class="bg-[#26351D] text-white py-4 px-6 border-b border-[#ABCB78]/40">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full bg-[#ABCB78] text-[#26351D] text-xs font-bold uppercase tracking-wider">
                        Promo Spesial
                    </span>
                    <p class="text-sm font-medium text-white/90">
                        Bundling Lebih Hemat! Dapatkan diskon spesial untuk aneka paket roti hari ini.
                    </p>
                </div>
                <a href="{{ route('product', ['promo' => 1]) }}"
                   class="px-5 py-1.5 rounded-full bg-[#EEFED7] text-[#26351D] text-xs font-bold hover:bg-[#ABCB78] transition whitespace-nowrap">
                    Lihat Promo &rarr;
                </a>
            </div>
        </div>


        {{-- HERO / WELCOME --}}
        <section class="py-14 lg:py-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 items-center">

                    <div>
                        <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-widest text-[#667C68]">
                            <span class="w-8 h-[1px] bg-[#667C68]"></span>
                            Freshly baked, made with love
                        </div>

                        <h1 class="mt-6 text-4xl md:text-5xl lg:text-6xl font-serif font-bold leading-tight text-[#49372C]">
                            A little sweetness
                            <span class="italic text-[#667C68]">for your day.</span>
                        </h1>

                        <p class="mt-5 max-w-lg leading-relaxed text-[#49372C]">
                            Welcome back, {{ auth()->user()->name }}!
                            Discover delightful treats, freshly baked with care
                            and made to bring a little happiness to your day.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">

                            <a href="{{ route('product') }}"
                                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#667C68] text-[#fdfefb] font-semibold hover:opacity-90 transition">
                                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                                Explore Our Menu
                            </a>

                            <a href="{{ route('customer.profile.index') }}"
                                class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-[#667C68] text-[#667C68] font-semibold hover:bg-[#667C68] hover:text-[#fdfefb] transition">
                                <i data-lucide="user-round" class="w-4 h-4"></i>
                                My Profile
                            </a>
                        </div>

                        <div class="mt-9 flex flex-wrap items-center gap-6 text-sm text-[#49372C]">
                            <div class="flex items-center gap-2">
                                <i data-lucide="heart" class="w-4 h-4 text-[#C47B62]"></i>
                                Made with love
                            </div>

                            <div class="flex items-center gap-2">
                                <i data-lucide="wheat" class="w-4 h-4 text-[#D8B982]"></i>
                                Freshly baked
                            </div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="rounded-[2rem] overflow-hidden shadow-lg">
                            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?w=1000"
                                alt="Freshly baked artisan bread" class="w-full h-[350px] lg:h-[440px] object-cover">
                        </div>

                        <div
                            class="relative lg:absolute lg:-bottom-6 lg:-left-8 mt-4 lg:mt-0 max-w-sm p-5 rounded-2xl bg-[#fdfefb] border border-[#D8B982] shadow-md">
                            <p class="text-xs uppercase tracking-widest font-semibold text-[#667C68]">
                                A daily little pleasure
                            </p>
                            <p class="mt-2 text-xl font-serif font-bold text-[#49372C]">
                                Happiness starts with a bite.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        {{-- QUICK ACCESS --}}
        <section class="py-14">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="mb-8">
                    <p class="text-sm uppercase tracking-widest font-semibold text-[#667C68]">
                        Your little corner
                    </p>
                    <h2 class="mt-2 text-3xl font-serif font-bold text-[#49372C]">
                        What would you like to do?
                    </h2>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    {{-- Browse Menu --}}
                    <a href="{{ route('product') }}"
                        class="group p-6 rounded-2xl border border-[#D8B982] hover:border-[#667C68] hover:shadow-md transition">

                        <div class="w-12 h-12 rounded-xl bg-[#667C68] text-[#fdfefb] flex items-center justify-center">
                            <i data-lucide="croissant" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 text-xl font-bold font-serif text-[#49372C]">
                            Browse Our Menu
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-[#49372C]">
                            Find your next favorite bread, pastry, and sweet treat.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-[#667C68]">
                            Explore menu
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>


                    {{-- My Orders --}}
                    <a href="{{ route('customer.orders.index') }}"
                        class="group p-6 rounded-2xl border border-[#D8B982] hover:border-[#C47B62] hover:shadow-md transition">

                        <div class="w-12 h-12 rounded-xl bg-[#C47B62] text-[#fdfefb] flex items-center justify-center">
                            <i data-lucide="package-check" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 text-xl font-bold font-serif text-[#49372C]">
                            My Orders
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-[#49372C]">
                            Keep track of your purchases and order updates.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-[#C47B62]">
                            View orders
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>


                    {{-- My Account --}}
                    <a href="{{ route('customer.profile.index') }}"
                        class="group p-6 rounded-2xl border border-[#D8B982] hover:border-[#667C68] hover:shadow-md transition">

                        <div class="w-12 h-12 rounded-xl bg-[#D8B982] text-[#49372C] flex items-center justify-center">
                            <i data-lucide="user-round" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 text-xl font-bold font-serif text-[#49372C]">
                            My Account
                        </h3>

                        <p class="mt-2 text-sm leading-relaxed text-[#49372C]">
                            Manage your personal information and account settings.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-semibold text-[#667C68]">
                            Edit profile
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition"></i>
                        </div>
                    </a>

                </div>
            </div>
        </section>


        {{-- MY ORDERS CAROUSEL --}}
        @php
            $customerOrders = ($recentOrders ?? collect())->map(function ($order) {
                return [
                    'id'            => $order->id,
                    'order_number'  => $order->order_number,
                    'status'        => $order->status,
                    'total'         => (float) $order->total,
                    'created_at'    => $order->created_at->translatedFormat('d M Y, H:i'),
                    'items_count'   => $order->items->count(),
                    'items_preview' => $order->items->take(2)->pluck('product_name')->values()->all(),
                    'needs_payment' => $order->status === 'pending' && empty($order->payment_proof),
                    'detail_url'    => route('customer.orders.show', $order->id),
                    'payment_url'   => route('customer.checkout.payment', $order->id),
                ];
            })->values();
        @endphp

        <section id="my-orders-carousel" class="py-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-8"
                 x-data="{
                    orders: @js($customerOrders),
                    currentIndex: 0,
                    perPage: 3,
                    isReady: false,
                    statusColors: {
                        pending: 'bg-yellow-100 text-yellow-800 border-yellow-300',
                        paid: 'bg-blue-100 text-blue-800 border-blue-300',
                        processing: 'bg-purple-100 text-purple-800 border-purple-300',
                        ready: 'bg-teal-100 text-teal-800 border-teal-300',
                        completed: 'bg-green-100 text-green-800 border-green-300',
                        cancelled: 'bg-red-100 text-red-800 border-red-300',
                    },
                    statusLabels: {
                        pending: 'Menunggu Pembayaran',
                        paid: 'Sudah Dibayar',
                        processing: 'Sedang Diproses',
                        ready: 'Siap Diambil',
                        completed: 'Selesai',
                        cancelled: 'Dibatalkan',
                    },
                    updatePerPage() {
                        if (window.innerWidth < 640) {
                            this.perPage = 1;
                        } else if (window.innerWidth < 1024) {
                            this.perPage = 2;
                        } else {
                            this.perPage = 3;
                        }
                        if (this.currentIndex > this.maxIndex) {
                            this.currentIndex = Math.max(0, this.maxIndex);
                        }
                    },
                    get maxIndex() {
                        return Math.max(0, this.orders.length - this.perPage);
                    },
                    get visibleOrders() {
                        return this.orders.slice(this.currentIndex, this.currentIndex + this.perPage);
                    },
                    get totalPages() {
                        return Math.max(1, Math.ceil(this.orders.length / this.perPage));
                    },
                    get currentPage() {
                        return Math.floor(this.currentIndex / this.perPage);
                    },
                    prev() {
                        this.currentIndex = this.currentIndex > 0 ? this.currentIndex - 1 : this.maxIndex;
                    },
                    next() {
                        this.currentIndex = this.currentIndex < this.maxIndex ? this.currentIndex + 1 : 0;
                    },
                    goToPage(page) {
                        this.currentIndex = Math.min(page * this.perPage, this.maxIndex);
                    }
                 }"
                 x-init="updatePerPage(); isReady = true; window.addEventListener('resize', () => updatePerPage())">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                    <div>
                        <p class="text-sm uppercase tracking-widest font-semibold text-[#667C68]">
                            My Orders
                        </p>
                        <h2 class="mt-2 text-3xl font-serif font-bold text-[#49372C]">
                            Recent Orders
                        </h2>
                    </div>

                    <div class="flex items-center gap-3">
                        <template x-if="orders.length > perPage">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="prev()" aria-label="Previous orders"
                                        class="w-10 h-10 rounded-full border border-[#D8B982] bg-white text-[#49372C]
                                               hover:border-[#667C68] hover:bg-[#667C68] hover:text-white transition flex items-center justify-center">
                                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                </button>
                                <button type="button" @click="next()" aria-label="Next orders"
                                        class="w-10 h-10 rounded-full border border-[#D8B982] bg-white text-[#49372C]
                                               hover:border-[#667C68] hover:bg-[#667C68] hover:text-white transition flex items-center justify-center">
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </template>

                        <a href="{{ route('customer.orders.index') }}"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#667C68] hover:underline">
                            Lihat Semua
                            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                {{-- Loading Skeleton --}}
                <div x-show="!isReady" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="p-6 rounded-2xl border border-[#D8B982]/60 bg-white animate-pulse h-48"></div>
                    <div class="p-6 rounded-2xl border border-[#D8B982]/60 bg-white animate-pulse h-48 hidden sm:block"></div>
                    <div class="p-6 rounded-2xl border border-[#D8B982]/60 bg-white animate-pulse h-48 hidden lg:block"></div>
                </div>

                {{-- Empty State --}}
                <div x-show="isReady && orders.length === 0" x-cloak
                     class="rounded-2xl border border-[#D8B982] bg-white p-10 text-center">
                    <div class="w-12 h-12 rounded-xl bg-[#D8B982]/30 text-[#49372C] flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-serif font-bold text-[#49372C]">Belum Ada Pesanan</h3>
                    <p class="text-sm text-[#49372C]/80 mt-1 max-w-md mx-auto">
                        Anda belum memiliki riwayat pesanan. Mulai pilih roti dan kue favorit Anda sekarang.
                    </p>
                    <a href="{{ route('product') }}"
                       class="mt-5 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#667C68] text-[#fdfefb] text-xs font-semibold hover:opacity-90 transition">
                        Explore Our Menu
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>

                {{-- Orders Carousel Track --}}
                <div x-show="isReady && orders.length > 0" x-cloak>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <template x-for="order in visibleOrders" :key="order.id">
                            <div class="p-6 rounded-2xl border border-[#D8B982] bg-white hover:border-[#667C68] hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2 mb-3">
                                        <div>
                                            <p class="text-xs font-bold uppercase tracking-wider text-[#667C68]" x-text="order.order_number"></p>
                                            <p class="text-xs text-[#49372C]/70 mt-0.5" x-text="order.created_at"></p>
                                        </div>
                                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-full border whitespace-nowrap"
                                              :class="statusColors[order.status] || 'bg-gray-100 text-gray-700 border-gray-300'"
                                              x-text="statusLabels[order.status] || order.status">
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap gap-1.5 my-3">
                                        <template x-for="(itemName, idx) in order.items_preview" :key="idx">
                                            <span class="text-xs bg-[#fdfefb] border border-[#D8B982]/60 text-[#49372C] px-2.5 py-1 rounded-md font-medium"
                                                  x-text="itemName">
                                            </span>
                                        </template>
                                        <template x-if="order.items_count > 2">
                                            <span class="text-xs text-[#49372C]/60 self-center"
                                                  x-text="'+' + (order.items_count - 2) + ' lainnya'">
                                            </span>
                                        </template>
                                    </div>
                                </div>

                                <div class="pt-4 mt-2 border-t border-[#D8B982]/40 flex items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[11px] text-[#49372C]/70" x-text="order.items_count + ' item'"></p>
                                        <p class="text-base font-serif font-bold text-[#49372C]">
                                            Rp <span x-text="Number(order.total).toLocaleString('id-ID')"></span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <a :href="order.detail_url"
                                           class="px-3.5 py-1.5 rounded-full border border-[#667C68] text-[#667C68] text-xs font-semibold hover:bg-[#667C68] hover:text-white transition">
                                            Detail
                                        </a>
                                        <template x-if="order.needs_payment">
                                            <a :href="order.payment_url"
                                               class="px-3.5 py-1.5 rounded-full bg-[#C47B62] text-white text-xs font-semibold hover:opacity-90 transition">
                                                Bayar
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Dots Pagination --}}
                    <template x-if="totalPages > 1">
                        <div class="flex justify-center items-center gap-2 mt-6">
                            <template x-for="page in totalPages" :key="page">
                                <button type="button"
                                        @click="goToPage(page - 1)"
                                        :aria-label="'Slide ' + page"
                                        :class="currentPage === (page - 1) ? 'w-7 bg-[#667C68]' : 'w-2 bg-[#D8B982]'"
                                        class="h-2 rounded-full transition-all duration-300">
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </section>


        {{-- FEATURED COLLECTION --}}
        <section class="py-14">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-9">
                    <div>
                        <p class="text-sm uppercase tracking-widest font-semibold text-[#667C68]">
                            Fresh from our oven
                        </p>

                        <h2 class="mt-2 text-3xl font-serif font-bold text-[#49372C]">
                            Little bites, big happiness.
                        </h2>

                        <p class="mt-2 text-[#49372C]">
                            Something delicious is waiting for you.
                        </p>
                    </div>

                    <a href="{{ route('product') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-[#667C68] hover:underline">
                        See all products
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>
                </div>


                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    {{-- Product 1 --}}
                    <div class="group rounded-2xl overflow-hidden border border-[#D8B982] hover:shadow-lg transition">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=800"
                                alt="Fresh croissants"
                                class="w-full h-60 object-cover group-hover:scale-105 transition duration-500">

                            <span
                                class="absolute top-4 left-4 px-3 py-1.5 rounded-full bg-[#D8B982] text-[#49372C] text-xs font-bold">
                                Customer favorite
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-xl font-serif font-bold text-[#49372C]">
                                Buttery Croissant
                            </h3>
                            <p class="mt-2 text-sm text-[#49372C]">
                                Flaky, golden, and baked to perfection.
                            </p>
                        </div>
                    </div>


                    {{-- Product 2 --}}
                    <div class="group rounded-2xl overflow-hidden border border-[#D8B982] hover:shadow-lg transition">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1608198093002-ad4e0054841b?w=800"
                                alt="Artisan bread"
                                class="w-full h-60 object-cover group-hover:scale-105 transition duration-500">

                            <span
                                class="absolute top-4 left-4 px-3 py-1.5 rounded-full bg-[#667C68] text-[#fdfefb] text-xs font-bold">
                                Freshly baked
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-xl font-serif font-bold text-[#49372C]">
                                Artisan Loaf
                            </h3>
                            <p class="mt-2 text-sm text-[#49372C]">
                                A warm, comforting classic for every day.
                            </p>
                        </div>
                    </div>


                    {{-- Product 3 --}}
                    <div class="group rounded-2xl overflow-hidden border border-[#D8B982] hover:shadow-lg transition">
                        <div class="relative overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1486427944299-d1955d23e34d?w=800"
                                alt="Sweet cupcakes"
                                class="w-full h-60 object-cover group-hover:scale-105 transition duration-500">

                            <span
                                class="absolute top-4 left-4 px-3 py-1.5 rounded-full bg-[#C47B62] text-[#fdfefb] text-xs font-bold">
                                Sweet treat
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-xl font-serif font-bold text-[#49372C]">
                                Sweet Cupcakes
                            </h3>
                            <p class="mt-2 text-sm text-[#49372C]">
                                A little sweetness to brighten your day.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        {{-- PROMO BANNER --}}
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="relative overflow-hidden rounded-[2rem] bg-[#667C68] px-8 py-12 lg:px-14 lg:py-16">

                    <div class="absolute -right-12 -top-16 w-64 h-64 rounded-full border-[35px] border-[#fdfefb]/10"></div>
                    <div class="absolute right-40 -bottom-24 w-52 h-52 rounded-full bg-[#D8B982]/20 blur-2xl"></div>

                    <div class="relative max-w-2xl">
                        <span class="text-sm font-semibold tracking-widest uppercase text-[#D8B982]">
                            A little something for you
                        </span>

                        <h2 class="mt-4 text-3xl md:text-4xl font-serif font-bold text-[#fdfefb] leading-tight">
                            Make room for something delicious.
                        </h2>

                        <p class="mt-4 text-[#fdfefb] leading-relaxed">
                            Take a little break, treat yourself, and discover
                            something wonderful from our bakery.
                        </p>

                        <a href="{{ route('product', ['promo' => 1]) }}"
                            class="mt-7 inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-[#D8B982] text-[#49372C] font-bold hover:opacity-90 transition">
                            Find your treat
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>

                </div>
            </div>
        </section>


        {{-- BRAND VALUES --}}
        <section class="py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">

                <div class="text-center max-w-2xl mx-auto mb-12">
                    <p class="text-sm uppercase tracking-widest font-semibold text-[#667C68]">
                        The little things matter
                    </p>

                    <h2 class="mt-3 text-3xl font-serif font-bold text-[#49372C]">
                        Baked with care, shared with love.
                    </h2>

                    <p class="mt-4 text-[#49372C] leading-relaxed">
                        Every bite tells a story. We believe that good food,
                        thoughtful ingredients, and a little love make
                        ordinary moments feel special.
                    </p>
                </div>


                <div class="grid md:grid-cols-3 gap-10 text-center">

                    <div>
                        <div
                            class="mx-auto w-14 h-14 rounded-full bg-[#667C68] text-[#fdfefb] flex items-center justify-center">
                            <i data-lucide="wheat" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 font-serif font-bold text-xl text-[#49372C]">
                            Thoughtful Ingredients
                        </h3>

                        <p class="mt-2 text-sm text-[#49372C] leading-relaxed">
                            We believe every delicious creation starts with carefully chosen ingredients.
                        </p>
                    </div>


                    <div>
                        <div
                            class="mx-auto w-14 h-14 rounded-full bg-[#D8B982] text-[#49372C] flex items-center justify-center">
                            <i data-lucide="flame" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 font-serif font-bold text-xl text-[#49372C]">
                            Freshly Made
                        </h3>

                        <p class="mt-2 text-sm text-[#49372C] leading-relaxed">
                            Bringing warmth and freshness into every little treat.
                        </p>
                    </div>


                    <div>
                        <div
                            class="mx-auto w-14 h-14 rounded-full bg-[#C47B62] text-[#fdfefb] flex items-center justify-center">
                            <i data-lucide="heart-handshake" class="w-6 h-6"></i>
                        </div>

                        <h3 class="mt-5 font-serif font-bold text-xl text-[#49372C]">
                            Made with Love
                        </h3>

                        <p class="mt-2 text-sm text-[#49372C] leading-relaxed">
                            Because every little moment deserves something special.
                        </p>
                    </div>

                </div>
            </div>
        </section>


        {{-- FINAL CTA --}}
        <section class="py-16">
            <div class="max-w-4xl mx-auto px-6 text-center">

                <span class="text-[#C47B62] text-sm font-semibold uppercase tracking-widest">
                    Your next favorite treat awaits
                </span>

                <h2 class="mt-3 text-3xl md:text-4xl font-serif font-bold text-[#49372C]">
                    Something sweet is just a click away.
                </h2>

                <p class="mt-4 text-[#49372C]">
                    Explore our menu and find a little happiness in every bite.
                </p>

                <a href="{{ route('product') }}"
                    class="mt-7 inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-[#667C68] text-[#fdfefb] font-semibold hover:opacity-90 transition">
                    Shop Now
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>

            </div>
        </section>

    </div>
@endsection
