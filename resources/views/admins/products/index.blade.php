@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{ deleteModalOpen: false, productToDelete: null, deleteActionUrl: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BREADCRUMB & HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-[#9ABC6B] mb-2">
                    <a href="{{ route('dashboard') }}" class="hover:text-[#486622] transition flex items-center gap-1">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard
                    </a>
                    <span>/</span>
                    <span class="text-[#486622] font-bold">Manajemen Produk</span>
                </nav>

                <h1 class="text-3xl md:text-4xl font-extrabold text-[#486622] tracking-tight">
                    Katalog & Stok Produk Roemah Roti
                </h1>

                <p class="text-gray-600 mt-1 text-sm">
                    Kelola seluruh varian roti, kue, pastry, cookies, dan stok etalase toko.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.products.create') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white font-bold text-sm shadow-md shadow-[#93BC56]/20 transition transform hover:-translate-y-0.5">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    <span>Tambah Produk Baru</span>
                </a>
            </div>
        </div>

        {{-- FLASH ALERT MESSAGES --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-white border-l-4 border-[#93BC56] shadow-xs flex items-center justify-between text-sm text-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-[#EEFED7] text-[#93BC56] flex items-center justify-center shrink-0">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-white border-l-4 border-rose-500 shadow-xs flex items-center justify-between text-sm text-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    </div>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        {{-- STATS STRIP (4 CARDS) --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            {{-- Total Produk --}}
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-[#ABCB78]/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Total Produk</span>
                    <div class="w-9 h-9 rounded-xl bg-[#EEFED7] text-[#486622] flex items-center justify-center">
                        <i data-lucide="package" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-[#486622] mt-2">{{ $stats['total'] }}</p>
                <span class="text-[11px] text-gray-500">Semua item terdaftar</span>
            </div>

            {{-- Produk Aktif --}}
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-[#ABCB78]/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Siap Dijual</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-emerald-700 mt-2">{{ $stats['active'] }}</p>
                <span class="text-[11px] text-gray-500">Aktif & stok tersedia</span>
            </div>

            {{-- Stok Menipis --}}
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-[#ABCB78]/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Stok Menipis</span>
                    <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-amber-600 mt-2">{{ $stats['low_stock'] }}</p>
                <span class="text-[11px] text-gray-500">Stok &le; 10 butuh restock</span>
            </div>

            {{-- Stok Habis / Nonaktif --}}
            <div class="bg-white p-5 rounded-2xl shadow-xs border border-[#ABCB78]/30">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#9ABC6B]">Habis / Nonaktif</span>
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                        <i data-lucide="x-circle" class="w-4 h-4"></i>
                    </div>
                </div>
                <p class="text-2xl font-black text-rose-600 mt-2">{{ $stats['out_of_stock'] }}</p>
                <span class="text-[11px] text-gray-500">Stok 0 atau disembunyikan</span>
            </div>
        </div>

        {{-- FILTER & SEARCH TOOLBAR --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 p-5 mb-8 shadow-xs">
            <form method="GET" action="{{ route('admin.products.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Search Input --}}
                    <div>
                        <label for="search" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Cari Produk
                        </label>
                        <div class="relative">
                            <input type="text"
                                id="search"
                                name="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Nama roti, kue, atau deskripsi..."
                                class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 pl-9 pr-3 text-gray-800 placeholder:text-gray-400">
                            <i data-lucide="search" class="w-4 h-4 text-[#9ABC6B] absolute left-3 top-3"></i>
                        </div>
                    </div>

                    {{-- Category Filter --}}
                    <div>
                        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Kategori Menu
                        </label>
                        <select id="category_id" name="category_id"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-800 cursor-pointer">
                            <option value="all">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? '') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status Filter --}}
                    <div>
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Status Ketersediaan
                        </label>
                        <select id="status" name="status"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-800 cursor-pointer">
                            <option value="all" {{ ($filters['status'] ?? '') === 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="available" {{ ($filters['status'] ?? '') === 'available' ? 'selected' : '' }}>Aktif & Tersedia</option>
                            <option value="low_stock" {{ ($filters['status'] ?? '') === 'low_stock' ? 'selected' : '' }}>Stok Menipis (&le; 10)</option>
                            <option value="critical_stock" {{ ($filters['status'] ?? '') === 'critical_stock' ? 'selected' : '' }}>Stok Kritis (&le; 5)</option>
                            <option value="out_of_stock" {{ ($filters['status'] ?? '') === 'out_of_stock' ? 'selected' : '' }}>Habis / Nonaktif</option>
                        </select>
                    </div>

                    {{-- Sort Filter --}}
                    <div>
                        <label for="sort_by" class="block text-xs font-bold uppercase tracking-wider text-[#486622] mb-1">
                            Urutkan Berdasarkan
                        </label>
                        <select id="sort_by" name="sort_by"
                            class="w-full text-xs rounded-xl border-[#ABCB78]/50 focus:border-[#93BC56] focus:ring-[#93BC56] py-2.5 px-3 text-gray-800 cursor-pointer">
                            <option value="latest" {{ ($filters['sort_by'] ?? '') === 'latest' ? 'selected' : '' }}>Terbaru Diperbarui</option>
                            <option value="name_asc" {{ ($filters['sort_by'] ?? '') === 'name_asc' ? 'selected' : '' }}>Nama Produk (A - Z)</option>
                            <option value="price_asc" {{ ($filters['sort_by'] ?? '') === 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                            <option value="price_desc" {{ ($filters['sort_by'] ?? '') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                            <option value="stock_asc" {{ ($filters['sort_by'] ?? '') === 'stock_asc' ? 'selected' : '' }}>Stok Paling Sedikit</option>
                            <option value="stock_desc" {{ ($filters['sort_by'] ?? '') === 'stock_desc' ? 'selected' : '' }}>Stok Paling Banyak</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-[#ABCB78]/20">
                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-[#486622] hover:bg-[#365314] text-white text-xs font-bold transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            Terapkan Filter
                        </button>

                        <a href="{{ route('admin.products.index') }}"
                            class="px-4 py-2.5 rounded-full border border-[#ABCB78] text-[#486622] hover:bg-[#EEFED7] transition text-xs font-semibold inline-flex items-center gap-1">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            Reset
                        </a>
                    </div>

                    <span class="text-xs text-gray-500">
                        Menemukan <strong class="text-[#486622]">{{ $products->total() }}</strong> produk
                    </span>
                </div>
            </form>
        </div>

        {{-- PRODUCTS TABLE --}}
        <div class="bg-white rounded-2xl border border-[#ABCB78]/30 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs uppercase tracking-wider text-[#486622] bg-[#EEFED7]/80 border-b border-[#ABCB78]/30 font-extrabold">
                        <tr>
                            <th class="py-4 px-5">Produk</th>
                            <th class="py-4 px-4">Kategori</th>
                            <th class="py-4 px-4">Harga Jual</th>
                            <th class="py-4 px-4 text-center">Stok</th>
                            <th class="py-4 px-4 text-center">Status</th>
                            <th class="py-4 px-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($products as $product)
                            <tr class="hover:bg-[#EEFED7]/20 transition">
                                {{-- 1. Info Produk --}}
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        {{-- Image Thumbnail with Fallback --}}
                                        <div class="w-14 h-14 rounded-xl bg-[#EEFED7] border border-[#ABCB78]/30 overflow-hidden shrink-0 flex items-center justify-center">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}"
                                                     alt="{{ $product->name }}"
                                                     class="w-full h-full object-cover"
                                                     onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-8 h-8 object-contain opacity-70';">
                                            @else
                                                <i data-lucide="cake" class="w-6 h-6 text-[#93BC56]"></i>
                                            @endif
                                        </div>

                                        <div class="flex flex-col">
                                            <a href="{{ route('admin.products.show', $product->id) }}"
                                                class="font-bold text-gray-900 hover:text-[#486622] transition text-sm">
                                                {{ $product->name }}
                                            </a>
                                            <span class="text-[11px] font-mono text-[#9ABC6B] font-semibold mt-0.5">
                                                SKU: RR-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                                            </span>
                                            @if ($product->description)
                                                <span class="text-xs text-gray-500 line-clamp-1 max-w-xs mt-0.5">
                                                    {{ $product->description }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- 2. Kategori --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-[#EEFED7] text-[#486622] border border-[#ABCB78]/40">
                                        <i data-lucide="tag" class="w-3 h-3 text-[#93BC56]"></i>
                                        {{ $product->category->name ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                {{-- 3. Harga Jual --}}
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="font-extrabold text-gray-900 text-sm">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                    <span class="text-[10px] text-gray-400">Harga per porsi / item</span>
                                </td>

                                {{-- 4. Stok & Badge Peringatan --}}
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <div class="inline-flex flex-col items-center">
                                        <span class="text-base font-extrabold {{ $product->stock <= 5 ? 'text-rose-600' : ($product->stock <= 10 ? 'text-amber-600' : 'text-gray-900') }}">
                                            {{ $product->stock }} <span class="text-xs font-normal text-gray-500">pcs</span>
                                        </span>

                                        @if ($product->stock <= 0)
                                            <span class="mt-1 px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-100 text-rose-700">
                                                Habis Total
                                            </span>
                                        @elseif ($product->stock <= 5)
                                            <span class="mt-1 px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-50 text-rose-600 border border-rose-200">
                                                Kritis (&le; 5)
                                            </span>
                                        @elseif ($product->stock <= 10)
                                            <span class="mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                Menipis (&le; 10)
                                            </span>
                                        @else
                                            <span class="mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700">
                                                Stok Aman
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 5. Toggle Status Ketersediaan --}}
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.products.toggle-status', $product->id) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            title="Klik untuk mengubah status aktif produk ini"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition shadow-xs cursor-pointer {{ $product->is_available ? 'bg-[#EEFED7] text-[#486622] border border-[#ABCB78] hover:bg-[#93BC56] hover:text-white' : 'bg-gray-100 text-gray-500 border border-gray-300 hover:bg-gray-200' }}">
                                            <span class="w-2 h-2 rounded-full {{ $product->is_available ? 'bg-[#93BC56]' : 'bg-gray-400' }}"></span>
                                            {{ $product->is_available ? 'Tersedia' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>

                                {{-- 6. Aksi CRUD (Detail, Edit, Hapus) --}}
                                <td class="py-4 px-5 text-center whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        {{-- Detail --}}
                                        <a href="{{ route('admin.products.show', $product->id) }}"
                                            title="Lihat Detail Produk"
                                            class="w-8 h-8 rounded-xl bg-gray-50 text-gray-600 hover:bg-[#EEFED7] hover:text-[#486622] border border-gray-200 flex items-center justify-center transition">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            title="Edit Detail Produk"
                                            class="w-8 h-8 rounded-xl bg-[#EEFED7] text-[#486622] hover:bg-[#93BC56] hover:text-white border border-[#ABCB78]/40 flex items-center justify-center transition">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>

                                        {{-- Hapus (With Modal Confirmation) --}}
                                        <button type="button"
                                            title="Hapus Produk"
                                            @click="deleteModalOpen = true; productToDelete = {{ json_encode($product) }}; deleteActionUrl = '{{ route('admin.products.destroy', $product->id) }}'"
                                            class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white border border-rose-200 flex items-center justify-center transition cursor-pointer">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-16 text-gray-500">
                                    <div class="max-w-sm mx-auto text-center">
                                        <div class="w-16 h-16 rounded-2xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center mx-auto mb-3">
                                            <i data-lucide="package-search" class="w-8 h-8"></i>
                                        </div>
                                        <h3 class="text-base font-bold text-gray-800">Tidak ada produk yang cocok</h3>
                                        <p class="text-xs text-gray-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah filter kategori/status.</p>
                                        <div class="mt-4 flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-full border border-[#ABCB78] text-[#486622] text-xs font-bold hover:bg-[#EEFED7]">
                                                Hapus Filter
                                            </a>
                                            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-full bg-[#93BC56] text-white text-xs font-bold hover:bg-[#7D9F48]">
                                                Tambah Produk Baru
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($products->hasPages())
                <div class="p-4 bg-gray-50/70 border-t border-[#ABCB78]/20">
                    {{ $products->links() }}
                </div>
            @endif
        </div>

    </div>

    {{-- MODAL KONFIRMASI HAPUS PRODUK --}}
    <div x-show="deleteModalOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-black/40 backdrop-blur-xs flex items-center justify-center p-4">

        <div @click.away="deleteModalOpen = false"
             x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-rose-200 overflow-hidden">
            
            <div class="p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="alert-triangle" class="w-7 h-7"></i>
                </div>

                <h3 class="text-lg font-black text-gray-900">
                    Hapus Produk Ini?
                </h3>

                <p class="text-xs text-gray-500 mt-2">
                    Apakah Anda yakin ingin menghapus produk <strong class="text-gray-800" x-text="productToDelete?.name"></strong> dari katalog? Tindakan ini bersifat permanen dan tidak dapat dibatalkan.
                </p>

                <div class="mt-6 flex items-center justify-center gap-3">
                    <button type="button" @click="deleteModalOpen = false"
                        class="px-5 py-2.5 rounded-full border border-gray-300 text-gray-700 text-xs font-bold hover:bg-gray-100 transition cursor-pointer">
                        Batalkan
                    </button>

                    <form :action="deleteActionUrl" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                            Ya, Hapus Produk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
