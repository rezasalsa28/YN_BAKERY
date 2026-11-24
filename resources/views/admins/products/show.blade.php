@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ deleteModalOpen: false }">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BREADCRUMB & HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#486622] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <a href="{{ route('admin.products.index') }}" class="hover:text-[#486622] transition">
                        Manajemen Produk
                    </a>
                    <span>/</span>
                    <span class="text-[#486622] font-bold">Rincian Produk</span>
                </nav>

                <h1 class="text-3xl font-extrabold text-[#486622] tracking-tight">
                    Rincian Produk Roemah Roti
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.index') }}"
                    class="px-5 py-2.5 rounded-full border border-[#ABCB78] bg-white text-[#486622] text-xs font-bold hover:bg-[#EEFED7] transition inline-flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Katalog
                </a>

                <a href="{{ route('admin.products.edit', $product->id) }}"
                    class="px-5 py-2.5 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white text-xs font-bold transition shadow-xs inline-flex items-center gap-2">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                    Edit Produk
                </a>
            </div>
        </div>

        {{-- MAIN PRODUCT CARD --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 shadow-sm overflow-hidden mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-6 sm:p-10">

                {{-- Product Image Showcase --}}
                <div class="flex flex-col items-center">
                    <div class="w-full aspect-square rounded-2xl bg-[#EEFED7] border border-[#ABCB78]/30 overflow-hidden flex items-center justify-center relative shadow-xs">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                alt="{{ $product->name }}"
                                class="w-full h-full object-cover"
                                onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-28 h-28 object-contain opacity-70';">
                        @else
                            <div class="flex flex-col items-center text-[#93BC56]">
                                <i data-lucide="cake" class="w-16 h-16 mb-2"></i>
                                <span class="text-xs font-bold text-[#9ABC6B] uppercase tracking-wider">Foto Belum Tersedia</span>
                            </div>
                        @endif

                        {{-- Floating Availability Pill --}}
                        <div class="absolute top-4 left-4">
                            @if ($product->is_available && $product->stock > 0)
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500 text-white shadow-xs inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                    Siap Dijual
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500 text-white shadow-xs">
                                    Habis / Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="w-full mt-4 p-4 rounded-2xl bg-[#EEFED7]/40 border border-[#ABCB78]/25 flex items-center justify-between text-xs text-[#486622]">
                        <span class="font-bold">Total Terjual (Kasir):</span>
                        <span class="font-extrabold text-base">{{ $totalSold ?? 0 }} pcs</span>
                    </div>
                </div>

                {{-- Product Meta & Details --}}
                <div class="flex flex-col justify-between space-y-6">
                    <div>
                        {{-- Category & SKU --}}
                        <div class="flex items-center gap-2 mb-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]/40">
                                {{ $product->category->name ?? 'Kategori' }}
                            </span>
                            <span class="text-xs font-mono font-semibold text-gray-400">
                                SKU: RR-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        {{-- Name --}}
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight">
                            {{ $product->name }}
                        </h2>

                        {{-- Price --}}
                        <div class="mt-4 p-4 rounded-2xl bg-[#EEFED7]/50 border border-[#ABCB78]/30">
                            <span class="text-xs font-bold text-[#9ABC6B] uppercase tracking-wider block">Harga Jual Satuan</span>
                            <span class="text-3xl font-black text-[#486622] tracking-tight">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Stock Info --}}
                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/70">
                                <span class="text-[11px] text-gray-500 font-medium block">Sisa Stok Fisik</span>
                                <span class="text-xl font-extrabold {{ $product->stock <= 5 ? 'text-rose-600' : ($product->stock <= 10 ? 'text-amber-600' : 'text-gray-900') }}">
                                    {{ $product->stock }} <span class="text-xs font-normal text-gray-500">unit</span>
                                </span>
                            </div>

                            <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/70">
                                <span class="text-[11px] text-gray-500 font-medium block">Status Stok</span>
                                @if ($product->stock <= 0)
                                    <span class="text-xs font-bold text-rose-600">Habis</span>
                                @elseif ($product->stock <= 5)
                                    <span class="text-xs font-bold text-rose-600">Kritis (&le; 5)</span>
                                @elseif ($product->stock <= 10)
                                    <span class="text-xs font-bold text-amber-600">Menipis (&le; 10)</span>
                                @else
                                    <span class="text-xs font-bold text-emerald-600">Aman Terpenuhi</span>
                                @endif
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mt-5">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                                Deskripsi Produk
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed bg-gray-50/50 p-4 rounded-2xl border border-gray-100">
                                {{ $product->description ?: 'Tidak ada deskripsi rincian untuk produk ini.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Timestamps & Delete Option --}}
                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                        <span>Ditambahkan: {{ $product->created_at->format('d M Y') }}</span>
                        
                        <button type="button" @click="deleteModalOpen = true"
                            class="text-rose-500 hover:text-rose-700 font-bold transition flex items-center gap-1 cursor-pointer">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            Hapus Produk
                        </button>
                    </div>

                </div>

            </div>
        </div>

    </div>

    {{-- MODAL HAPUS --}}
    <div x-show="deleteModalOpen"
         x-cloak
         x-transition
         class="fixed inset-0 z-50 overflow-y-auto bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">

        <div @click.away="deleteModalOpen = false"
             class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-rose-200 p-6 text-center">
            
            <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-7 h-7"></i>
            </div>

            <h3 class="text-lg font-black text-gray-900">
                Hapus Produk Ini?
            </h3>

            <p class="text-xs text-gray-500 mt-2">
                Produk <strong>{{ $product->name }}</strong> akan dihapus permanen dari sistem.
            </p>

            <div class="mt-6 flex items-center justify-center gap-3">
                <button type="button" @click="deleteModalOpen = false"
                    class="px-5 py-2.5 rounded-full border border-gray-300 text-gray-700 text-xs font-bold hover:bg-gray-100 transition">
                    Batalkan
                </button>

                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition">
                        Ya, Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
