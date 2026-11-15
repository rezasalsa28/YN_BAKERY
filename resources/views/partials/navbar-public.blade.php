<nav x-data="{ open: false }" class="bg-[#EEFED7] border-b border-[#ABCB78]/40 relative z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex flex-col group">
                <span class="text-2xl font-bold tracking-tight text-[#93BC56] group-hover:text-[#ABCB78] transition">
                    the little oven.
                </span>
                <span class="text-[10px] tracking-[2px] text-[#9ABC6B] font-semibold">
                    FRESHLY BAKED, LOVINGLY MADE
                </span>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ url('/') }}" class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    Home
                </a>

                <a href="{{ url('/#shop') }}" class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    Our Menu
                </a>

                <a href="{{ url('/#about') }}" class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    About Us
                </a>

                <a href="{{ url('/#contact') }}" class="text-sm font-medium text-[#93BC56] hover:text-[#ABCB78] transition">
                    Contact
                </a>

            </div>

            {{-- AUTH BUTTONS --}}
            <div class="hidden md:flex items-center gap-3">

                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 rounded-full border border-[#ABCB78]
                          text-sm font-medium text-[#93BC56] bg-white/70
                          hover:bg-white transition shadow-sm">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="px-5 py-2.5 rounded-full bg-[#ABCB78]
                          text-sm font-semibold text-white
                          hover:bg-[#93BC56] transition shadow-sm">
                    Register
                </a>

            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button @click="open = !open" type="button" class="md:hidden text-[#93BC56]">

                <i data-lucide="menu" x-show="!open" class="w-6 h-6"></i>
                <i data-lucide="x" x-show="open" x-cloak class="w-6 h-6"></i>

            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition x-cloak class="md:hidden bg-[#EEFED7] border-t border-[#ABCB78]/40 px-6 py-5">

        <div class="flex flex-col gap-5 text-sm text-[#93BC56]">

            <a href="{{ url('/') }}" class="hover:text-[#ABCB78]">Home</a>
            <a href="{{ url('/#shop') }}" class="hover:text-[#ABCB78]">Our Menu</a>
            <a href="{{ url('/#about') }}" class="hover:text-[#ABCB78]">About Us</a>
            <a href="{{ url('/#contact') }}" class="hover:text-[#ABCB78]">Contact</a>

            <div class="border-t border-[#ABCB78]/40 pt-4 flex flex-col gap-3">

                <a href="{{ route('login') }}" class="text-center py-2.5 rounded-full border border-[#ABCB78] bg-white text-[#93BC56]">
                    Login
                </a>

                <a href="{{ route('register') }}" class="text-center py-2.5 rounded-full bg-[#ABCB78] text-white hover:bg-[#93BC56]">
                    Register
                </a>

            </div>

        </div>
    </div>

</nav>
