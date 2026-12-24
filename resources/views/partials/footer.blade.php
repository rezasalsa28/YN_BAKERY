<footer class="bg-[#EEFED7] text-[#536344]">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- MAIN FOOTER --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-12 py-14">

            {{-- BRAND --}}
            <div class="lg:col-span-5">

                {{-- LOGO --}}
                <a href="{{ url('/') }}" class="inline-flex items-center group">
                    <img src="{{ asset('images/logoyn.png') }}" alt="Roemah Roti" class="h-10 object-contain transition-transform duration-300 group-hover:scale-105">
                </a>

                {{-- TAGLINE --}}
                <h2 class="mt-5 text-2xl sm:text-3xl font-bold leading-snug text-[#93BC56] max-w-sm">
                    Roti yang Enak.
                    <span class="text-[#9ABC6B]">Selalu Punya Cerita.</span>
                </h2>

                <p class="mt-4 text-sm text-black leading-7 max-w-sm">
                    Setiap roti dibuat dengan sepenuh hati untuk menemani
                    momen sederhana dan menghadirkan kebahagiaan di setiap gigitan.
                </p>

                {{-- SOCIAL MEDIA --}}
                <div class="flex items-center gap-3 mt-6">

                    {{-- INSTAGRAM --}}
                    <a href="https://www.instagram.com/roemahrotiofficial/" aria-label="Instagram"
                        class="w-10 h-10 rounded-full bg-[#ABCB78]/30 flex items-center justify-center
               text-[#93BC56] hover:bg-[#93BC56] hover:text-white transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none" />
                        </svg>
                    </a>

                    {{-- TIKTOK --}}
                    <a href="#" aria-label="TikTok"
                        class="w-10 h-10 rounded-full bg-[#ABCB78]/30 flex items-center justify-center
               text-[#93BC56] hover:bg-[#93BC56] hover:text-white transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path
                                d="M19.6 7.1a5.7 5.7 0 0 1-3.5-1.2v7.4a5.8 5.8 0 1 1-5.8-5.8c.4 0 .8 0 1.1.1v3.2a2.6 2.6 0 1 0 1.5 2.4V2h3.2c.2 2 1.6 3.6 3.5 3.9v1.2Z" />
                        </svg>
                    </a>

                    {{-- WHATSAPP --}}
                    <a href="https://wa.me/6282134840011" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                        class="w-10 h-10 rounded-full bg-[#ABCB78]/30 flex items-center justify-center
               text-[#93BC56] hover:bg-[#93BC56] hover:text-white transition-all duration-300">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                    </a>

                </div>

            </div>


            {{-- EXPLORE --}}
            <div class="lg:col-span-2">

                <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                    Jelajahi
                </h3>

                <ul class="space-y-4 text-sm text-black">

                    <li>
                        <a href="{{ url('/') }}" class="hover:text-[#93BC56] transition">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/product') }}" class="hover:text-[#93BC56] transition">
                            Menu Roti
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#about') }}" class="hover:text-[#93BC56] transition">
                            Cerita Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#outlet') }}" class="hover:text-[#93BC56] transition">
                            Lokasi Kami
                        </a>
                    </li>

                </ul>

            </div>


            {{-- ACCOUNT --}}
            <div class="lg:col-span-2">

                @auth

                    @if (auth()->user()->role === 'customer')
                        <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                            Akun Saya
                        </h3>

                        <ul class="space-y-4 text-sm text-black">

                            <li>
                                <a href="{{ route('customer.profile.index') }}" class="hover:text-[#93BC56] transition">
                                    Profil Saya
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('customer.orders.index') }}" class="hover:text-[#93BC56] transition">
                                    Pesanan Saya
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('customer.cart.index') }}" class="hover:text-[#93BC56] transition">
                                    Keranjang
                                </a>
                            </li>

                        </ul>
                    @elseif (auth()->user()->role === 'cashier')
                        <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                            Kasir
                        </h3>

                        <ul class="space-y-4 text-sm text-black">
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-[#93BC56] transition">
                                    Dashboard
                                </a>
                            </li>
                        </ul>
                    @elseif (auth()->user()->role === 'owner')
                        <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                            Manajemen
                        </h3>

                        <ul class="space-y-4 text-sm text-black">

                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-[#93BC56] transition">
                                    Dashboard
                                </a>
                            </li>

                            <li>
                            <li>
                                <a href="{{ route('admin.products.index') }}" class="hover:text-[#93BC56] transition">
                                    Manajemen Produk
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('admin.reports') ? route('admin.reports') : url('/admin/reports') }}" class="hover:text-[#93BC56] transition">
                                    Laporan Penjualan
                                </a>
                            </li>
                                </a>
                            </li>

                        </ul>
                    @endif
                @else
                    <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                        Akun
                    </h3>

                    <ul class="space-y-4 text-sm text-black">

                        <li>
                            <a href="{{ route('login') }}" class="hover:text-[#93BC56] transition">
                                Masuk
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('register') }}" class="hover:text-[#93BC56] transition">
                                Daftar
                            </a>
                        </li>

                    </ul>

                @endauth

            </div>


            {{-- CONTACT --}}
            <div class="lg:col-span-3">

                <h3 class="text-sm font-bold uppercase tracking-widest text-[#93BC56] mb-6">
                    Hubungi Kami
                </h3>

                <div class="space-y-5 text-sm text-black">

                    <div class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="w-5 h-5 text-[#9ABC6B] shrink-0 mt-0.5"></i>
                        <p class="leading-6">
                            Alamat outlet kamu di sini. Jl. Ps. Mudik No.38, Pasa Gadang, Kec. Padang Sel., Kota Padang,
                            Sumatera Barat 25213, Indonesia.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <i data-lucide="clock" class="w-5 h-5 text-[#9ABC6B] shrink-0"></i>
                        <p>Senin – Minggu</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <i data-lucide="message-circle" class="w-5 h-5 text-[#9ABC6B] shrink-0"></i>
                        <p>+62 821-3484-0011</p>
                    </div>

                </div>

            </div>

        </div>


        {{-- COPYRIGHT --}}
        <div class="border-t border-[#ABCB78]/50 py-6">

            <div class="flex flex-col md:flex-row items-center justify-between gap-3">

                <p class="text-xs text-[#9ABC6B] text-center md:text-left">
                    © {{ date('Y') }} Roemah Roti. Seluruh hak cipta dilindungi.
                </p>

                <p class="text-xs text-[#9ABC6B] flex items-center gap-2">
                    Dibuat dengan
                    <i data-lucide="heart" class="w-3.5 h-3.5 text-[#93BC56] fill-current"></i>
                    untuk setiap cerita manis.
                </p>

            </div>

        </div>

    </div>

</footer>
