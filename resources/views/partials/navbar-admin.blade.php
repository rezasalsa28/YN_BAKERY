<nav class="bg-[#EEFED7] border-b border-[#ABCB78]/40 relative z-50">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            <a href="{{ route('dashboard') }}" class="flex flex-col group">
                <span class="text-2xl font-bold tracking-tight text-[#93BC56] group-hover:text-[#ABCB78] transition">
                    the little oven.
                </span>
                <span class="text-[10px] tracking-[2px] text-[#9ABC6B] font-semibold">
                    ADMIN PANEL
                </span>
            </a>

            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'text-[#93BC56] font-bold border-b-2 border-[#93BC56] pb-1' : 'text-[#93BC56]/90 hover:text-[#ABCB78]' }}">
                    Dashboard
                </a>
                <a href="#" class="text-sm font-medium text-[#93BC56]/90 hover:text-[#ABCB78] transition">
                    Products
                </a>
                <a href="#" class="text-sm font-medium text-[#93BC56]/90 hover:text-[#ABCB78] transition">
                    Orders
                </a>
                <a href="{{ Route::has('admin.reports') ? route('admin.reports') : url('/admin/reports') }}"
                    class="text-sm font-medium transition {{ request()->routeIs('admin.reports*') ? 'text-[#93BC56] font-bold border-b-2 border-[#93BC56] pb-1' : 'text-[#93BC56]/90 hover:text-[#ABCB78]' }}">
                    Reports
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm font-semibold text-[#93BC56] bg-white/70 px-3.5 py-1.5 rounded-full border border-[#ABCB78]/40">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 rounded-full bg-[#ABCB78] text-sm font-semibold text-white hover:bg-[#93BC56] transition shadow-sm">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>
