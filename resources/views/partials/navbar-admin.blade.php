<nav class="bg-[#F8F3EA] border-b border-[#E8DCCE] relative z-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <a href="{{ route('dashboard') }}" class="flex flex-col">
                <span class="text-2xl font-bold tracking-tight text-[#684936]">
                    the little oven.
                </span>
                <span class="text-[10px] tracking-[2px] text-[#987A60]">
                    ADMIN PANEL
                </span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Dashboard
                </a>
                <a href="#" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Products
                </a>
                <a href="#" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Orders
                </a>
                <a href="#" class="text-sm font-medium text-[#684936] hover:text-[#B17A50]">
                    Reports
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-[#684936]">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 rounded-full bg-[#684936] text-sm text-white hover:bg-[#846044] transition">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>
