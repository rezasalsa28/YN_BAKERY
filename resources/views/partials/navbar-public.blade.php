<nav x-data="{ open: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/50 relative z-50 sticky top-0">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center group">
                <img src="{{ asset('images/logoyn.png') }}" alt="The Little Oven"
                    class="h-8 md:h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>


            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ url('/') }}"
                    class="text-base font-semibold text-black hover:text-[#93BC56] transition">
                    Home
                </a>

                <a href="{{ url('/#shop') }}"
                    class="text-base font-semibold text-black hover:text-[#93BC56] transition">
                    Our Menu
                </a>

                <a href="{{ url('/#about') }}"
                    class="text-base font-semibold text-black hover:text-[#93BC56] transition">
                    About Us
                </a>

                <a href="{{ url('/#outlet') }}"
                    class="text-base font-semibold text-black hover:text-[#93BC56] transition">
                    Our Outlet
                </a>

            </div>


            {{-- AUTH BUTTONS --}}
            <div class="hidden md:flex items-center gap-3">

                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 rounded-full border border-[#93BC56]
                    text-sm font-semibold text-black bg-white
                    hover:bg-[#EEFED7] transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="px-5 py-2.5 rounded-full bg-[#93BC56]
                    text-sm font-bold text-black
                    hover:bg-[#ABCB78] transition shadow-sm">
                    Get Started
                </a>

            </div>


            {{-- MOBILE MENU BUTTON --}}
            <button @click="open = !open" type="button" class="md:hidden text-black p-2"
                aria-label="Toggle navigation menu">

                <i data-lucide="menu" x-show="!open" class="w-6 h-6"></i>
                <i data-lucide="x" x-show="open" x-cloak class="w-6 h-6"></i>

            </button>

        </div>

    </div>


    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition x-cloak class="md:hidden bg-[#EEFED7] border-t border-[#ABCB78]/50 px-6 py-6">

        <div class="flex flex-col gap-5 text-base font-semibold text-black">

            <a href="{{ url('/') }}" @click="open = false" class="hover:text-[#93BC56] transition">
                Home
            </a>

            <a href="{{ url('/products') }}" @click="open = false" class="hover:text-[#93BC56] transition">
                Our Menu
            </a>

            <a href="{{ url('/#about') }}" @click="open = false" class="hover:text-[#93BC56] transition">
                About Us
            </a>

            <a href="{{ url('/#outlet') }}" @click="open = false" class="hover:text-[#93BC56] transition">
                Our Outlet
            </a>


            {{-- MOBILE AUTH --}}
            <div class="border-t border-[#ABCB78]/50 pt-5 flex flex-col gap-3">

                <a href="{{ route('login') }}"
                    class="text-center py-3 rounded-full border border-[#93BC56]
                    bg-white text-black font-semibold hover:bg-[#EEFED7] transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="text-center py-3 rounded-full bg-[#93BC56]
                    text-black font-bold hover:bg-[#ABCB78] transition">
                    Get Started
                </a>

            </div>

        </div>

    </div>

</nav>
