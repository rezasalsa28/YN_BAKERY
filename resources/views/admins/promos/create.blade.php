@extends('layouts.app')

@section('content')
<div class="bg-[#EEFED7] min-h-screen py-10" x-data="{
    imagePreview: null,
    fileName: '',
    fileError: '',
    originalPrice: '{{ old('original_price', '') }}',
    discountPercent: '{{ old('discount_percent', 0) }}',
    get finalPrice() {
        const orig = parseFloat(this.originalPrice);
        const disc = parseFloat(this.discountPercent) || 0;
        if (!isNaN(orig) && orig > 0) {
            return Math.max(0, Math.round(orig - (orig * disc / 100)));
        }
        return '';
    },
    formatRupiah(value) {
        if (value === '' || value === null || isNaN(value)) return 'Otomatis terhitung';
        return 'Rp ' + Number(value).toLocaleString('id-ID');
    },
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
        this.fileName = file.name;
        const reader = new FileReader();
        reader.onload = (e) => { this.imagePreview = e.target.result; };
        reader.readAsDataURL(file);
    },
    clearImage() {
        this.imagePreview = null;
        this.fileName = '';
        this.fileError = '';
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
                <a href="{{ route('admin.promos.index') }}" class="hover:text-[#486622] transition">
                    Manajemen Promo
                </a>
                <span>/</span>
                <span class="text-[#486622] font-bold">Tambah Promo</span>
            </nav>

            <h1 class="text-3xl font-extrabold text-[#486622] tracking-tight">
                Tambah Promo Baru
            </h1>
            <p class="text-gray-600 mt-1 text-sm">
                Lengkapi formulir berikut untuk menampilkan promo di dashboard umum dan dashboard pelanggan.
            </p>
        </div>

        {{-- FORM CARD --}}
        <div class="bg-white rounded-3xl border border-[#ABCB78]/40 shadow-sm p-6 sm:p-10">
            <form action="{{ route('admin.promos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- JUDUL PROMO --}}
                <div>
                    <label for="title" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Judul Promo <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        required
                        placeholder="Contoh: Promo Spesial Akhir Pekan Roti & Pastry"
                        class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] py-3 px-4 text-gray-800 placeholder:text-gray-400 @error('title') border-rose-500 @enderror">
                    @error('title')
                        <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- TIGA KOLOM: HARGA SEBELUM DISKON, DISKON (%), HARGA SETELAH DISKON --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div>
                        <label for="original_price" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Harga Sebelum Diskon (Rp)
                        </label>
                        <input type="number"
                            name="original_price"
                            id="original_price"
                            x-model="originalPrice"
                            min="0"
                            step="100"
                            placeholder="Contoh: 20000"
                            class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] py-3 px-4 text-gray-800 placeholder:text-gray-400 @error('original_price') border-rose-500 @enderror">
                        <span class="text-[11px] text-gray-400 block mt-1">Harga normal sebelum potongan.</span>
                        @error('original_price')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="discount_percent" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Diskon (%) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number"
                            name="discount_percent"
                            id="discount_percent"
                            x-model="discountPercent"
                            required
                            min="0"
                            max="100"
                            step="0.01"
                            placeholder="15"
                            class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] py-3 px-4 text-gray-800 placeholder:text-gray-400 @error('discount_percent') border-rose-500 @enderror">
                        <span class="text-[11px] text-gray-400 block mt-1">Persentase diskon antara 0 sampai 100.</span>
                        @error('discount_percent')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="final_price" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Harga Setelah Diskon (Rp)
                        </label>
                        <input type="number"
                            name="final_price"
                            id="final_price"
                            :value="finalPrice"
                            readonly
                            placeholder="Otomatis terhitung"
                            class="w-full text-sm rounded-xl border-[#ABCB78]/60 bg-[#EEFED7]/60 py-3 px-4 font-bold text-[#486622] @error('final_price') border-rose-500 @enderror">
                        <span class="text-[11px] text-[#486622] font-semibold block mt-1" x-text="formatRupiah(finalPrice)"></span>
                        @error('final_price')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- STATUS AKTIF --}}
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-2">
                        Status Ketersediaan Promo
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-2xl border border-[#ABCB78]/60 bg-[#EEFED7]/50 hover:bg-[#EEFED7] transition cursor-pointer">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                            class="w-5 h-5 rounded-md border-[#93BC56] text-[#486622] focus:ring-[#93BC56]">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-[#486622]">Promo Aktif</span>
                            <span class="text-[11px] text-gray-500">Dapat dilihat di dashboard umum & pelanggan</span>
                        </div>
                    </label>
                </div>

                {{-- DUA KOLOM: TANGGAL MULAI & TANGGAL BERAKHIR --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Tanggal Mulai
                        </label>
                        <input type="date"
                            name="start_date"
                            id="start_date"
                            value="{{ old('start_date') }}"
                            class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] py-3 px-4 text-gray-800 @error('start_date') border-rose-500 @enderror">
                        @error('start_date')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                            Tanggal Berakhir
                        </label>
                        <input type="date"
                            name="end_date"
                            id="end_date"
                            value="{{ old('end_date') }}"
                            class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] py-3 px-4 text-gray-800 @error('end_date') border-rose-500 @enderror">
                        @error('end_date')
                            <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- DESKRIPSI PROMO --}}
                <div>
                    <label for="description" class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Deskripsi & Rincian Promo
                    </label>
                    <textarea name="description"
                        id="description"
                        rows="4"
                        placeholder="Tuliskan syarat promo, detail potongan harga, atau catatan tambahan..."
                        class="w-full text-sm rounded-xl border-[#ABCB78] focus:border-[#486622] focus:ring-[#93BC56] p-4 text-gray-800 placeholder:text-gray-400 @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-xs text-rose-500 font-semibold mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- UPLOAD GAMBAR DENGAN PREVIEW --}}
                <div>
                    <label class="block text-xs font-extrabold uppercase tracking-wider text-[#486622] mb-1.5">
                        Foto / Gambar Promo
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                        <div class="sm:col-span-2">
                            <div class="border-2 border-dashed border-[#ABCB78] hover:border-[#486622] rounded-2xl p-6 text-center bg-[#EEFED7]/40 transition relative">
                                <input type="file"
                                    name="image"
                                    id="image"
                                    x-ref="imageInput"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    @change="handleFileChange($event)"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div class="flex flex-col items-center pointer-events-none">
                                    <div class="w-12 h-12 rounded-2xl bg-[#EEFED7] text-[#486622] flex items-center justify-center mb-2">
                                        <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                                    </div>
                                    <p class="text-xs font-bold text-[#486622]">Klik atau geser gambar promo ke sini</p>
                                    <p class="text-[11px] text-gray-500 mt-0.5">Mendukung format JPG, PNG, WEBP (Maksimal 2MB)</p>
                                    <p x-show="fileName" x-cloak class="text-[11px] font-semibold text-[#486622] mt-2 bg-white px-3 py-1 rounded-full border border-[#ABCB78]" x-text="'Terpilih: ' + fileName"></p>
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

                        <div class="sm:col-span-1 flex flex-col items-center text-center">
                            <span class="text-[11px] font-bold text-gray-400 mb-2">Preview Foto:</span>
                            <div class="w-28 h-28 rounded-2xl bg-[#EEFED7] border border-[#ABCB78] overflow-hidden flex items-center justify-center shadow-sm relative">
                                <img x-show="imagePreview" x-cloak :src="imagePreview" alt="Preview Gambar" class="w-full h-full object-cover">
                                <div x-show="!imagePreview" class="flex flex-col items-center text-[#486622]">
                                    <i data-lucide="image" class="w-8 h-8 mb-1 opacity-60"></i>
                                    <span class="text-[9px] uppercase tracking-wider font-semibold">Belum Ada</span>
                                </div>
                            </div>
                            <button type="button" x-show="imagePreview" x-cloak @click="clearImage()"
                                class="mt-2 text-[11px] font-bold text-rose-500 hover:text-rose-700 transition cursor-pointer">
                                Hapus Pilihan
                            </button>
                        </div>
                    </div>
                </div>

                {{-- ACTION BUTTONS --}}
                <div class="pt-6 border-t border-[#ABCB78]/30 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.promos.index') }}"
                        class="px-6 py-3 rounded-full border border-gray-300 hover:bg-gray-100 text-gray-700 text-xs font-bold transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-8 py-3 rounded-full bg-[#93BC56] hover:bg-[#7D9F48] text-white text-xs font-bold shadow-sm transition transform hover:-translate-y-0.5 cursor-pointer inline-flex items-center gap-2">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Simpan Promo</span>
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection