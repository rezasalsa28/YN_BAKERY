@extends('layouts.app')

@section('content')
    <div class="bg-[#EEFED7] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-8 border border-[#ABCB78]/30 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-[#EEFED7] flex items-center justify-center text-[#93BC56]">
                        <i data-lucide="cake" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-[#93BC56]">
                            Welcome back, {{ auth()->user()->name }}!
                        </h1>
                        <p class="mt-1 text-[#9ABC6B] font-medium">
                            Ready for freshly baked delights? Explore our handcrafted menu.
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex gap-4">
                    <a href="{{ url('/#shop') }}"
                        class="px-6 py-3 rounded-full bg-[#ABCB78] text-white font-semibold hover:bg-[#93BC56] transition shadow-sm inline-flex items-center gap-2">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                        Start Shopping
                    </a>
                    <a href="{{ route('profile.edit') }}"
                        class="px-6 py-3 rounded-full border border-[#ABCB78] text-[#93BC56] hover:bg-[#EEFED7] transition inline-flex items-center gap-2 font-medium">
                        <i data-lucide="user-round" class="w-4 h-4"></i>
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
