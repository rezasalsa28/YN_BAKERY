<footer class="bg-[#684936] text-[#F8F3EA]">

    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            {{-- BRAND --}}
            <div>
                <a href="{{ url('/') }}" class="text-2xl font-bold tracking-tight">
                    the little oven.
                </a>

                <p class="text-sm text-[#E8DCCE] mt-3 leading-relaxed max-w-xs">
                    A little sweetness in every bite.
                    Made with care, served with love.
                </p>

                <div class="flex items-center gap-4 mt-5">

                    <a href="#" class="hover:text-[#D9B98C] transition">
                        <i data-lucide="instagram" class="w-5 h-5"></i>
                    </a>

                    <a href="#" class="hover:text-[#D9B98C] transition">
                        <i data-lucide="facebook" class="w-5 h-5"></i>
                    </a>

                    <a href="#" class="hover:text-[#D9B98C] transition">
                        <i data-lucide="message-circle" class="w-5 h-5"></i>
                    </a>

                </div>
            </div>

            {{-- EXPLORE --}}
            <div>
                <h3 class="font-semibold text-base mb-4">
                    Explore
                </h3>

                <ul class="space-y-3 text-sm text-[#E8DCCE]">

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
                        <h3 class="font-semibold text-base mb-4">
                            My Account
                        </h3>

                        <ul class="space-y-3 text-sm text-[#E8DCCE]">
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
                        <h3 class="font-semibold text-base mb-4">
                            Cashier
                        </h3>

                        <ul class="space-y-3 text-sm text-[#E8DCCE]">
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-white transition">
                                    Dashboard
                                </a>
                            </li>
                        </ul>
                    @elseif (auth()->user()->role === 'owner')
                        <h3 class="font-semibold text-base mb-4">
                            Management
                        </h3>

                        <ul class="space-y-3 text-sm text-[#E8DCCE]">
                            <li>
                                <a href="{{ url('/dashboard') }}" class="hover:text-white transition">
                                    Dashboard
                                </a>
                            </li>
                        </ul>
                    @endif
                @else
                    <h3 class="font-semibold text-base mb-4">
                        Account
                    </h3>

                    <ul class="space-y-3 text-sm text-[#E8DCCE]">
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
            class="border-t border-[#987A60] mt-10 pt-6
                    flex flex-col md:flex-row justify-between
                    items-center gap-3">

            <p class="text-xs text-[#E8DCCE]">
                © {{ date('Y') }} The Little Oven. All rights reserved.
            </p>

            <p class="text-xs text-[#E8DCCE]">
                Baked with ♡ and a little bit of magic.
            </p>

        </div>

    </div>

</footer>
