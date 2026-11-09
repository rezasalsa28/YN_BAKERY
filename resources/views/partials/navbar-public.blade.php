<nav x-data="{ open: false }" class="bg-[#F8F3EA] border-b border-[#E8DCCE] relative z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex flex-col">
                <span class="text-2xl font-bold tracking-tight text-[#684936]">
                    the little oven.
                </span>
                <span class="text-[10px] tracking-[2px] text-[#987A60]">
                    FRESHLY BAKED, LOVINGLY MADE
                </span>
            </a>

            {{-- DESKTOP NAVIGATION --}}
            <div class="hidden md:flex items-center gap-8">

                <a href="{{ url('/') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Home
                </a>

                <a href="{{ url('/#shop') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Our Menu
                </a>

                <a href="{{ url('/#about') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    About Us
                </a>

                <a href="{{ url('/#contact') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Contact
                </a>

            </div>

            {{-- AUTH BUTTONS --}}
            <div class="hidden md:flex items-center gap-3">

                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 rounded-full border border-[#BDA58D]
                          text-sm font-medium text-[#684936]
                          hover:bg-[#EDE2D2] transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="px-5 py-2.5 rounded-full bg-[#684936]
                          text-sm font-medium text-white
                          hover:bg-[#846044] transition">
                    Register
                </a>

            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button @click="open = !open" type="button" class="md:hidden text-[#684936]">

                <i data-lucide="menu" x-show="!open" class="w-6 h-6"></i>
                <i data-lucide="x" x-show="open" x-cloak class="w-6 h-6"></i>

            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition x-cloak class="md:hidden bg-[#F8F3EA] border-t border-[#E8DCCE] px-6 py-5">

        <div class="flex flex-col gap-5 text-sm text-[#684936]">

            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/#shop') }}">Our Menu</a>
            <a href="{{ url('/#about') }}">About Us</a>
            <a href="{{ url('/#contact') }}">Contact</a>

            <div class="border-t border-[#E8DCCE] pt-4 flex flex-col gap-3">

                <a href="{{ route('login') }}" class="text-center py-2.5 rounded-full border border-[#BDA58D]">
                    Login
                </a>

                <a href="{{ route('register') }}" class="text-center py-2.5 rounded-full bg-[#684936] text-white">
                    Register
                </a>

            </div>

        </div>
    </div>

</nav>
