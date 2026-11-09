<nav x-data="{ open: false, profileOpen: false }" class="bg-[#F8F3EA] border-b border-[#E8DCCE] relative z-50">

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

            {{-- NAVIGATION --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Home
                </a>

                <a href="#shop" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Shop
                </a>

                <a href="#orders" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    My Orders
                </a>
            </div>

            {{-- RIGHT ACTIONS --}}
            <div class="hidden md:flex items-center gap-5">

                {{-- CART --}}
                <a href="#cart" class="text-[#684936] hover:text-[#B17A50]" title="Shopping Cart">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </a>

                {{-- PROFILE DROPDOWN --}}
                <div class="relative">

                    <button @click="profileOpen = !profileOpen" @click.away="profileOpen = false"
                        class="flex items-center gap-2 text-[#684936]
                                   hover:text-[#B17A50]">

                        <span
                            class="w-9 h-9 rounded-full bg-[#E8DCCE]
                                     flex items-center justify-center">
                            <i data-lucide="user-round" class="w-4 h-4"></i>
                        </span>

                        <span class="text-sm font-medium">
                            {{ Auth::user()->name }}
                        </span>

                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </button>

                    {{-- DROPDOWN MENU --}}
                    <div x-show="profileOpen" x-transition x-cloak
                        class="absolute right-0 mt-3 w-56 bg-white
                                rounded-xl shadow-lg border border-[#E8DCCE]
                                py-2">

                        <div class="px-4 py-3">
                            <p class="text-sm font-semibold text-[#684936]">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">
                                {{ Auth::user()->email }}
                            </p>
                        </div>

                        <div class="border-t border-[#E8DCCE] my-1"></div>

                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-3 px-4 py-2.5
                                  text-sm text-gray-700 hover:bg-[#F8F3EA]">
                            <i data-lucide="user-round" class="w-4 h-4"></i>
                            My Profile
                        </a>

                        <a href="#orders"
                            class="flex items-center gap-3 px-4 py-2.5
                                  text-sm text-gray-700 hover:bg-[#F8F3EA]">
                            <i data-lucide="package" class="w-4 h-4"></i>
                            My Orders
                        </a>

                        <div class="border-t border-[#E8DCCE] my-1"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="w-full flex items-center gap-3
                                           px-4 py-2.5 text-sm text-red-600
                                           hover:bg-red-50">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                                Log Out
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            {{-- MOBILE BUTTON --}}
            <button @click="open = !open" class="md:hidden text-[#684936]">
                <i data-lucide="menu" x-show="!open"></i>
                <i data-lucide="x" x-show="open"></i>
            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition x-cloak class="md:hidden bg-[#F8F3EA] border-t border-[#E8DCCE] px-6 py-4">

        <div class="flex flex-col gap-4 text-sm text-[#684936]">
            <a href="{{ url('/') }}">Home</a>
            <a href="#shop">Shop</a>
            <a href="#orders">My Orders</a>
            <a href="#cart">Shopping Cart</a>
            <a href="{{ route('profile.edit') }}">My Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-600">
                    Log Out
                </button>
            </form>
        </div>
    </div>

</nav>
