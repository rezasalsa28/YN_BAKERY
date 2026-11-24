<footer class="bg-[#93BC56] text-white">

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            {{-- BRAND --}}
            <div>
                <a href="{{ url('/') }}" class="text-2xl font-serif font-black tracking-tight text-white hover:text-[#EEFED7] transition">
                    Roemah Roti.
                </a>

                <p class="text-sm text-[#EEFED7] mt-3 leading-relaxed max-w-xs">
                    Freshly baked goods, made with love and traditional warmth for your happy moments.
                </p>

                <div class="flex items-center gap-4 mt-5">

                    <a href="#" class="w-9 h-9 rounded-full bg-[#ABCB78]/50 flex items-center justify-center text-white hover:bg-white hover:text-[#93BC56] transition">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>

                    <a href="#" class="w-9 h-9 rounded-full bg-[#ABCB78]/50 flex items-center justify-center text-white hover:bg-white hover:text-[#93BC56] transition">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>

                    <a href="#" class="w-9 h-9 rounded-full bg-[#ABCB78]/50 flex items-center justify-center text-white hover:bg-white hover:text-[#93BC56] transition">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                    </a>

                </div>
            </div>

            {{-- EXPLORE --}}
            <div>
                <h3 class="font-semibold text-base mb-4 text-white">
                    Explore
                </h3>

                <ul class="space-y-3 text-sm text-[#EEFED7]">

                    <li>
                        <a href="{{ url('/') }}" class="hover:text-white transition">
                            Home
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#shop') }}" class="hover:text-white transition">
                            Our Menu
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#about') }}" class="hover:text-white transition">
                            About Us
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#contact') }}" class="hover:text-white transition">
                            Contact
                        </a>
                    </li>

                </ul>
            </div>

            {{-- CONDITIONAL NAVIGATION --}}
            <div>
                @auth

                    @if (auth()->user()->role === 'customer')
                        <h3 class="font-semibold text-base mb-4 text-white">
                            My Account
                        </h3>

                        <ul class="space-y-3 text-sm text-[#EEFED7]">
                            <li>
                                <a href="{{ route('profile.edit') }}" class="hover:text-white transition">
                                    My Profile
                                </a>
                            </li>

                            <li>
                                <a href="#orders" class="hover:text-white transition">
                                    My Orders
                                </a>
                            </li>

                            <li>
                                <a href="#cart" class="hover:text-white transition">
                                    Shopping Cart
                                </a>
                            </li>
                        </ul>
                    @elseif (auth()->user()->role === 'cashier')
                        <h3 class="font-semibold text-base mb-4 text-white">
                            Cashier
                        </h3>

                        <ul class="space-y-3 text-sm text-[#EEFED7]">
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-white transition">
                                    Dashboard
                                </a>
                            </li>
                        </ul>
                    @elseif (auth()->user()->role === 'owner')
                        <h3 class="font-semibold text-base mb-4 text-white">
                            Management
                        </h3>

                        <ul class="space-y-3 text-sm text-[#EEFED7]">
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-white transition">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.products.index') }}" class="hover:text-white transition">
                                    Manajemen Produk
                                </a>
                            </li>
                            <li>
                                <a href="{{ Route::has('admin.reports') ? route('admin.reports') : url('/admin/reports') }}" class="hover:text-white transition">
                                    Laporan Penjualan
                                </a>
                            </li>
                        </ul>
                    @endif
                @else
                    <h3 class="font-semibold text-base mb-4 text-white">
                        Account
                    </h3>

                    <ul class="space-y-3 text-sm text-[#EEFED7]">
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-white transition">
                                Login
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('register') }}" class="hover:text-white transition">
                                Register
                            </a>
                        </li>
                    </ul>

                @endauth
            </div>

        </div>

        {{-- COPYRIGHT --}}
        <div
            class="border-t border-[#ABCB78] mt-10 pt-6
                    flex flex-col md:flex-row justify-between
                    items-center gap-3">

            <p class="text-xs text-[#EEFED7]">
                © {{ date('Y') }} Roemah Roti. All rights reserved.
            </p>

            <p class="text-xs text-[#EEFED7]">
                Baked with ♡ and a little bit of magic.
            </p>

        </div>

    </div>

</footer>
