@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BREADCRUMB & HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#486622] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <span class="text-[#486622] font-bold">Manajemen Promo</span>
                </nav>

                <h1 class="text-3xl font-extrabold text-[#486622] tracking-tight">
                    Manajemen Promo
                </h1>
                <p class="text-gray-600 mt-1 text-sm">
                    Kelola daftar promo yang ditampilkan di dashboard umum dan dashboard pelanggan.
                </p>
            </div>

            <a href="{{ route('admin.promos.create') }}"
                class="px-6 py-3 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white text-xs font-bold shadow-md shadow-[#93BC56]/20 transition transform hover:-translate-y-0.5 inline-flex items-center justify-center gap-2 self-start sm:self-auto">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Promo</span>
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-2xl bg-white border border-[#93BC56] px-5 py-3.5 text-sm font-semibold text-[#486622] shadow-xs flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-[#93BC56]"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- TABLE CARD --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-extrabold text-[#486622] mb-6">
                Daftar Promo ({{ $promos->count() }})
            </h2>

            @if ($promos->isEmpty())
                <div class="rounded-2xl bg-[#EEFED7]/30 border border-dashed border-[#ABCB78] p-10 text-center">
                    <p class="text-sm font-semibold text-[#486622]">Belum ada promo yang dibuat.</p>
                    <p class="text-xs text-gray-500 mt-1">Klik tombol "Tambah Promo" untuk menambahkan promo baru.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#ABCB78]/30 text-xs font-extrabold uppercase tracking-wider text-[#486622]">
                                <th class="py-3 pr-4">Gambar</th>
                                <th class="py-3 px-4">Judul & Deskripsi</th>
                                <th class="py-3 px-4">Harga</th>
                                <th class="py-3 px-4">Diskon</th>
                                <th class="py-3 px-4">Periode</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 pl-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ABCB78]/20 text-sm">
                            @foreach ($promos as $promo)
                                @php
                                    $discPercent = (float) ($promo->discount_percent ?? 0);
                                    $beforePrice = (float) ($promo->original_price ?? 0);
                                    $afterPrice  = (float) ($promo->final_price ?? 0);

                                    if ($afterPrice <= 0 && $beforePrice > 0) {
                                        $afterPrice = round($beforePrice - ($beforePrice * $discPercent / 100));
                                    }
                                @endphp
                                <tr class="hover:bg-[#EEFED7]/20 transition">
                                    <td class="py-4 pr-4">
                                        @if ($promo->image)
                                            <img src="{{ asset($promo->image) }}"
                                                 alt="{{ $promo->title }}"
                                                 class="w-16 h-12 object-cover rounded-xl border border-[#ABCB78]/40">
                                        @else
                                            <div class="w-16 h-12 rounded-xl bg-[#EEFED7]/50 border border-[#ABCB78]/30 flex items-center justify-center text-[10px] font-bold text-[#9ABC6B]">
                                                No Img
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-gray-800">{{ $promo->title }}</div>
                                        @if ($promo->description)
                                            <div class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ $promo->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if ($beforePrice > 0 && $afterPrice > 0 && $afterPrice < $beforePrice)
                                            <div class="text-xs text-gray-400 line-through">
                                                Rp {{ number_format($beforePrice, 0, ',', '.') }}
                                            </div>
                                            <div class="font-bold text-[#486622]">
                                                Rp {{ number_format($afterPrice, 0, ',', '.') }}
                                            </div>
                                        @elseif ($afterPrice > 0 || $beforePrice > 0)
                                            <div class="font-bold text-[#486622]">
                                                Rp {{ number_format($afterPrice > 0 ? $afterPrice : $beforePrice, 0, ',', '.') }}
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 font-extrabold text-[#486622] whitespace-nowrap">
                                        {{ rtrim(rtrim(number_format($discPercent, 2), '0'), '.') }}%
                                    </td>
                                    <td class="py-4 px-4 text-xs text-gray-600 whitespace-nowrap">
                                        {{ $promo->start_date ? $promo->start_date->format('d M Y') : 'Bebas' }}
                                        –
                                        {{ $promo->end_date ? $promo->end_date->format('d M Y') : 'Selamanya' }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if ($promo->is_active)
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-[#EEFED7] text-[#486622] border border-[#93BC56]/40">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-600 border border-gray-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 pl-4 text-right whitespace-nowrap">
                                        <form action="{{ route('admin.promos.destroy', $promo->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus promo ini?')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </td>

                                    <td class="py-4 pl-4 text-right whitespace-nowrap">
    <div class="inline-flex items-center gap-2">
        <a href="{{ route('admin.promos.edit', $promo->id) }}"
           class="px-4 py-2 rounded-full bg-[#EEFED7] hover:bg-[#93BC56] text-[#486622] hover:text-white border border-[#ABCB78]/60 text-xs font-bold transition inline-flex items-center gap-1.5">
            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
            <span>Edit</span>
        </a>

        <form action="{{ route('admin.promos.destroy', $promo->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus promo ini?')"
              class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="px-4 py-2 rounded-full bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                <span>Hapus</span>
            </button>
        </form>
    </div>
</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection