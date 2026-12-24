@extends('layouts.app')

@section('content')
<section class="py-10 bg-[#fdfefb] min-h-screen">
    <div class="max-w-3xl mx-auto px-6 lg:px-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold font-serif text-black">Profile Saya</h1>
            <p class="text-sm text-gray-600 mt-1">Kelola data akun, alamat pengiriman, dan keamanan password Anda.</p>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                <p class="font-bold mb-1">Gagal menyimpan perubahan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Profile Information --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-6 mb-6 shadow-sm">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-16 h-16 rounded-full bg-[#EEFED7] flex items-center justify-center text-[#526B32]">
                    <i data-lucide="user-round" class="w-8 h-8"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-black">{{ $user->name }}</h2>
                    <p class="text-xs text-gray-500">{{ $user->email }}</p>
                </div>
            </div>

            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                        @error('name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                        @error('email')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                        @error('phone')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="3"
                                  placeholder="Masukkan alamat lengkap rumah/kantor untuk pengiriman..."
                                  class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                         focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#93BC56] text-black text-xs
                                   font-bold hover:bg-[#ABCB78] transition shadow-sm">
                        Simpan Perubahan Profil
                    </button>
                </div>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/40 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-black mb-1">Ubah Password</h2>
            <p class="text-xs text-gray-500 mb-5">
                Pastikan akun Anda menggunakan kata sandi yang aman.
            </p>

            <form action="{{ route('customer.profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Password Baru</label>
                        <input type="password" name="password" required
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-black mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full border border-[#ABCB78] rounded-xl px-4 py-2.5 text-sm text-black
                                      focus:ring-2 focus:ring-[#93BC56] focus:border-[#93BC56] outline-none">
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-[#93BC56] text-black text-xs
                                   font-bold hover:bg-[#ABCB78] transition shadow-sm">
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>

    </div>
</section>
@endsection
