<x-app-layout>
    <div class="bg-[#EEFED7] min-h-screen py-10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-6">
            <div class="mb-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#9ABC6B]">Account Settings</p>
                <h1 class="text-3xl font-bold text-[#93BC56] mt-1">{{ __('My Profile') }}</h1>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-[#ABCB78]/30 rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-[#ABCB78]/30 rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-[#ABCB78]/30 rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
