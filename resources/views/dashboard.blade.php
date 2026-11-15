<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#93BC56] leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#EEFED7]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-[#ABCB78]/30">
                <div class="p-8 text-gray-800">
                    <h3 class="text-xl font-bold text-[#93BC56] mb-2">Welcome to YN Bakery!</h3>
                    <p class="text-[#9ABC6B]">{{ __("You're logged in!") }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
