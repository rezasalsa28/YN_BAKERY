@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{
    initialImage: @js($product->image_url ?? ''),
    imagePreview: @js($product->image_url ?? ''),
    fileName: '',
    fileError: '',
    removeImage: false,
    handleFileChange(event) {
        const file = event.target.files[0];
        this.fileError = '';
        if (!file) return;
        const allowed = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
        if (!allowed.includes(file.type)) {
            this.fileError = 'Format file harus JPG, JPEG, PNG, atau WEBP.';
            event.target.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            this.fileError = 'Ukuran gambar maksimal 2MB.';
            event.target.value = '';
            return;
        }
        this.removeImage = false;
        this.fileName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => { this.imagePreview = e.target.result; };
        reader.readAsDataURL(file);
    },
    resetNewImage() {
        this.imagePreview = this.initialImage;
        this.fileName = '';
        this.fileError = '';
        this.removeImage = false;
        if (this.$refs.imageInput) {
            this.$refs.imageInput.value = '';
        }
    },
    markRemoveImage() {
        this.imagePreview = '';
        this.fileName = '';
        this.fileError = '';
        this.removeImage = true;
        if (this.$refs.imageInput) {
            this.$refs.imageInput.value = '';
        }
    }
}">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BREADCRUMB & HEADER --}}
        <div class="mb-8">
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
                <span class="text-[#486622] font-bold">Edit Detail Produk</span>
            </nav>

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-[#486622] tracking-tight">
                        Edit Produk: {{ $product->name }}
                    </h1>
                    <p class="text-gray-600 mt-1 text-sm">
                        Perbarui informasi harga, stok, ketersediaan, atau foto produk etalase Roemah Roti.
                    </p>
                </div>

                <a href="{{ route('admin.products.show', $product->id) }}"
                    class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-[#ABCB78] bg-white text-[#486622] text-xs font-bold hover:bg-[#EEFED7] transition">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    Lihat Tampilan
                </a>
            </div>
        </div>

        {{-- FORM CARD --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/30 shadow-sm p-6 sm:p-10">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- NAMA PRODUK --}}
                <div>
                    <label for="name" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $product->name) }}"
                        required
                        placeholder="Contoh: Sourdough Bread Artisan 500g"
                        class="w-full text-sm rounded-xl border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] py-3 px-4 text-gray-800 placeholder:text-gray-400 @error('name') border-rose-500 @enderror">
                    @error('name')
                        <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- DUA KOLOM: KATEGORI & HARGA --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    {{-- Kategori --}}
                    <div>
                        <label for="category_id" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Kategori Menu <span class="text-rose-500">*</span>
                        </label>
                        <select name="category_id"
                            id="category_id"
                            required
                            class="w-full text-sm rounded-xl border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] py-3 px-4 text-gray-800 cursor-pointer @error('category_id') border-rose-500 @enderror">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Harga Jual --}}
                    <div>
                        <label for="price" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Harga Jual (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-xs font-bold text-gray-400">Rp</span>
                            <input type="number"
                                name="price"
                                id="price"
                                value="{{ old('price', (int)$product->price) }}"
                                required
                                min="0"
                                step="500"
                                class="w-full text-sm rounded-xl border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] py-3 pl-10 pr-4 text-gray-800 @error('price') border-rose-500 @enderror">
                        </div>
                        @error('price')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- DUA KOLOM: JUMLAH STOK & STATUS KETERSEDIAAN --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                    {{-- Stok --}}
                    <div>
                        <label for="stock" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Jumlah Stok <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                            name="stock"
                            id="stock"
                            value="{{ old('stock', $product->stock) }}"
                            required
                            min="0"
                            class="w-full text-sm rounded-xl border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] py-3 px-4 text-gray-800 @error('stock') border-rose-500 @enderror">
                        <span class="text-[11px] text-gray-400 block mt-1">Stok saat ini: {{ $product->stock }} unit. Ubah untuk menambah atau mengurangi stok etalase.</span>
                        @error('stock')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Status Ketersediaan --}}
                    <div class="pt-2 sm:pt-4">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-2">
                            Status Ketersediaan Produk
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-2xl border border-[#ABCB78]/40 bg-[#EEFED7]/30 hover:bg-[#EEFED7]/60 transition cursor-pointer">
                            <input type="hidden" name="is_available" value="0">
                            <input type="checkbox"
                                name="is_available"
                                value="1"
                                {{ old('is_available', $product->is_available) ? 'checked' : '' }}
                                class="w-5 h-5 rounded-md border-[#ABCB78] text-[#93BC56] focus:ring-[#93BC56]">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-[#486622]">Produk Aktif / Siap Dijual</span>
                                <span class="text-[11px] text-gray-500">Centang agar produk dapat dipesan oleh kasir & customer</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- DESKRIPSI PRODUK --}}
                <div>
                    <label for="description" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Deskripsi & Rincian Produk
                    </label>
                    <textarea name="description"
                        id="description"
                        rows="4"
                        placeholder="Tuliskan komposisi bahan, rasa khas, atau petunjuk penyimpanan roti..."
                        class="w-full text-sm rounded-xl border-[#ABCB78]/60 focus:border-[#93BC56] focus:ring-[#93BC56] p-4 text-gray-800 @error('description') border-rose-500 @enderror">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- GANTI GAMBAR DENGAN PREVIEW --}}
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Ganti Foto Produk
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                        {{-- Dropzone / File Picker --}}
                        <div class="sm:col-span-2">
                            <input type="hidden" name="remove_image" :value="removeImage ? '1' : '0'">
                            <div class="border-2 border-dashed border-[#ABCB78] hover:border-[#93BC56] rounded-2xl p-6 text-center bg-[#EEFED7]/20 transition relative">
                                <input type="file"
                                    name="image"
                                    id="image"
                                    x-ref="imageInput"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    @change="handleFileChange($event)"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div class="flex flex-col items-center pointer-events-none">
                                    <div class="w-12 h-12 rounded-2xl bg-[#EEFED7] text-[#93BC56] flex items-center justify-center mb-2">
                                        <i data-lucide="image-up" class="w-6 h-6"></i>
                                    </div>
                                    <p class="text-xs font-bold text-[#486622]">Klik untuk mengunggah foto baru</p>
                                    <p class="text-[11px] text-gray-500 mt-0.5">Mendukung JPG, PNG, WEBP (Maks 2MB). Biarkan kosong jika tidak ingin mengubah foto.</p>
                                    <p x-show="fileName" x-cloak class="text-[11px] font-semibold text-[#486622] mt-2 bg-white px-3 py-1 rounded-full border border-[#ABCB78]/40" x-text="'Foto baru: ' + fileName"></p>
                                </div>
                            </div>
                            <p x-show="fileError" x-cloak class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1" x-text="fileError"></p>
                            @error('image')
                                <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                    <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Live Preview Box --}}
                        <div class="sm:col-span-1 flex flex-col items-center text-center">
                            <span class="text-[11px] font-bold text-gray-400 mb-2">Foto Saat Ini / Preview:</span>
                            <div class="w-28 h-28 rounded-2xl bg-[#EEFED7] border border-[#ABCB78]/40 overflow-hidden flex items-center justify-center shadow-xs">
                                <img x-show="imagePreview" x-cloak :src="imagePreview" alt="Foto Produk" class="w-full h-full object-cover"
                                     x-on:error="imagePreview = ''">
                                <div x-show="!imagePreview" class="flex flex-col items-center text-[#9ABC6B]">
                                    <i data-lucide="cake" class="w-8 h-8 mb-1 opacity-60"></i>
                                    <span class="text-[9px] uppercase tracking-wider font-semibold">Belum Ada</span>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <button type="button" x-show="fileName || removeImage" x-cloak @click="resetNewImage()"
                                    class="text-[11px] font-bold text-[#486622] hover:text-[#93BC56] transition cursor-pointer">
                                    Kembalikan Foto
                                </button>
                                <button type="button" x-show="imagePreview && !fileName" x-cloak @click="markRemoveImage()"
                                    class="text-[11px] font-bold text-rose-500 hover:text-rose-700 transition cursor-pointer">
                                    Hapus Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="pt-6 border-t border-[#ABCB78]/25 flex items-center justify-between">
                    <span class="text-xs font-mono text-gray-400">
                        ID: #{{ $product->id }} &bull; Diperbarui: {{ $product->updated_at->diffForHumans() }}
                    </span>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.products.index') }}"
                            class="px-6 py-3 rounded-full border border-gray-300 hover:bg-gray-100 text-gray-700 text-xs font-bold transition">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-8 py-3 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white text-xs font-bold shadow-md shadow-[#93BC56]/20 transition transform hover:-translate-y-0.5 cursor-pointer inline-flex items-center gap-2">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
