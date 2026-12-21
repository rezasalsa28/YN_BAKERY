@extends('layouts.app')

@section('content')
    <div class="bg-[#EEFED7] min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- FLASH MESSAGES --}}
            @if (session('success'))
                <div class="mb-6 bg-[#ABCB78]/20 border border-[#93BC56] rounded-xl px-5 py-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-[#93BC56] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-sm text-[#3d5a1e] font-medium">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-300 rounded-xl px-5 py-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm text-red-700 font-medium">{{ session('error') }}</span>
                </div>
            @endif

            {{-- HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm text-[#9ABC6B] font-medium tracking-wide">CASHIER CART</p>
                    <h1 class="text-3xl font-bold text-[#93BC56] mt-1">Keranjang Kasir</h1>
                    <p class="text-gray-500 mt-1 text-sm">Kelola daftar pesanan manual dan lakukan proses pembayaran kasir.</p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('cashier.menu') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FFFFFF] text-[#93BC56] font-semibold rounded-xl
                               border border-[#ABCB78] hover:bg-[#EEFED7] transition shadow-sm text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Tambah Menu Lain
                    </a>

                    @if (!empty($cart))
                        <form method="POST" action="{{ route('cashier.cart.clear') }}"
                            onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh keranjang?');">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 font-semibold rounded-xl
                                       border border-red-200 hover:bg-red-100 transition shadow-sm text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Kosongkan
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            @if (empty($cart))
                {{-- EMPTY CART STATE --}}
                <div class="bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-16 text-center shadow-sm">
                    <div class="w-20 h-20 mx-auto bg-[#EEFED7] rounded-full flex items-center justify-center text-[#93BC56] mb-5">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-[#93BC56]">Keranjang Masih Kosong</h2>
                    <p class="text-gray-500 text-sm mt-2 max-w-md mx-auto">
                        Belum ada produk yang dimasukkan ke dalam keranjang belanja kasir. Silakan kembali ke menu untuk memilih produk.
                    </p>
                    <a href="{{ route('cashier.menu') }}"
                        class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-[#93BC56] text-white font-semibold rounded-xl
                               hover:bg-[#7da64a] transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Buka Cashier Menu
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {{-- CART ITEMS LIST (LEFT) --}}
                    <div class="lg:col-span-7 bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-6 shadow-sm">
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                            <h2 class="text-lg font-bold text-[#93BC56]">Daftar Item Belanja</h2>
                            <span class="text-xs font-semibold bg-[#EEFED7] text-[#93BC56] px-3 py-1 rounded-full border border-[#ABCB78]/50">
                                {{ count($cart) }} Macam Produk
                            </span>
                        </div>

                        <div class="divide-y divide-gray-100">
                            @foreach ($cart as $key => $item)
                                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    {{-- Item Info --}}
                                    <div class="flex items-center gap-3.5 flex-1 min-w-0">
                                        <div class="w-14 h-14 bg-[#EEFED7] rounded-xl flex items-center justify-center shrink-0 border border-[#ABCB78]/30 overflow-hidden">
                                            @php
                                                $cartImg = \App\Models\Product::resolveImageUrl($item['image'] ?? null);
                                            @endphp
                                            @if ($cartImg)
                                                <img src="{{ $cartImg }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='{{ asset('images/logoyn.png') }}'; this.className='w-8 h-8 object-contain opacity-70';">
                                            @else
                                                <svg class="w-6 h-6 text-[#9ABC6B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h3 class="font-semibold text-gray-800 text-sm truncate">{{ $item['name'] }}</h3>
                                            <p class="text-xs text-gray-400 mt-0.5">
                                                Rp {{ number_format($item['price'], 0, ',', '.') }} / porsi
                                            </p>
                                            <p class="text-xs font-semibold text-[#93BC56] mt-1 sm:hidden">
                                                Subtotal: Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Qty Controller & Subtotal --}}
                                    <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
                                        <form method="POST" action="{{ route('cashier.cart.update') }}" class="flex items-center">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                            <div class="flex items-center border border-[#ABCB78]/60 rounded-lg overflow-hidden bg-[#EEFED7]/50">
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}"
                                                    class="px-2.5 py-1.5 text-[#93BC56] hover:bg-[#ABCB78]/30 transition font-bold text-sm">
                                                    −
                                                </button>
                                                <input type="number" name="quantity_display" value="{{ $item['quantity'] }}" readonly
                                                    class="w-10 text-center border-0 bg-transparent text-sm font-semibold text-gray-700 p-0 focus:ring-0">
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}"
                                                    class="px-2.5 py-1.5 text-[#93BC56] hover:bg-[#ABCB78]/30 transition font-bold text-sm">
                                                    +
                                                </button>
                                            </div>
                                        </form>

                                        <div class="hidden sm:block text-right w-24">
                                            <span class="text-sm font-bold text-[#93BC56]">
                                                Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <form method="POST" action="{{ route('cashier.cart.remove') }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                                            <button type="submit" title="Hapus Item"
                                                class="p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Total Summary Row --}}
                        <div class="mt-6 pt-4 border-t border-dashed border-[#ABCB78] flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-600">Total Belanja ({{ array_sum(array_column($cart, 'quantity')) }} item)</span>
                            <span class="text-xl font-extrabold text-[#93BC56]">
                                Rp {{ number_format($totalAmount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- CHECKOUT & PAYMENT FORM (RIGHT) --}}
                    <div class="lg:col-span-5 bg-[#FFFFFF] rounded-2xl border border-[#ABCB78]/40 p-6 shadow-sm sticky top-6">
                        <div class="pb-4 border-b border-gray-100 mb-5">
                            <h2 class="text-lg font-bold text-[#93BC56]">Pembayaran Transaksi</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Selesaikan transaksi kasir untuk pesanan ini.</p>
                        </div>

                        <form method="POST" action="{{ route('cashier.cart.checkout') }}" id="checkout-form">
                            @csrf

                            {{-- Customer Name --}}
                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1.5">
                                    Nama Pelanggan (Opsional)
                                </label>
                                <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                    placeholder="Contoh: Walk-in Customer / Bpk. Budi"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 focus:border-[#93BC56] focus:ring-1 focus:ring-[#93BC56] text-sm transition">
                            </div>

                            {{-- Payment Method --}}
                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1.5">
                                    Metode Pembayaran
                                </label>
                                <div class="grid grid-cols-2 gap-3">
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 cursor-pointer has-[:checked]:border-[#93BC56] has-[:checked]:bg-[#EEFED7]/40 transition">
                                        <input type="radio" name="payment_method" value="cash" {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}
                                            class="text-[#93BC56] focus:ring-[#93BC56]">
                                        <span class="text-sm font-medium text-gray-700">Tunai (Cash)</span>
                                    </label>
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 cursor-pointer has-[:checked]:border-[#93BC56] has-[:checked]:bg-[#EEFED7]/40 transition">
                                        <input type="radio" name="payment_method" value="qris" {{ old('payment_method') === 'qris' ? 'checked' : '' }}
                                            class="text-[#93BC56] focus:ring-[#93BC56]">
                                        <span class="text-sm font-medium text-gray-700">QRIS</span>
                                    </label>
                                </div>
                                @error('payment_method')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Total Bill Info --}}
                            <div class="p-4 rounded-xl bg-[#EEFED7]/70 border border-[#ABCB78]/50 mb-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Tagihan</span>
                                    <span class="text-2xl font-black text-[#93BC56]" id="label-total-amount">
                                        Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- QRIS Info Box (Shown when QRIS is selected) --}}
                            <div id="qris-info-box" class="hidden p-4 rounded-xl border border-[#ABCB78] bg-[#EEFED7]/50 mb-4">
                                <p class="text-xs font-bold text-[#486622] uppercase tracking-wider">
                                    Pembayaran Non-Tunai (QRIS)
                                </p>
                                <p class="text-xs text-gray-600 mt-1 leading-relaxed">
                                    Arahkan pelanggan untuk scan QRIS fisik di meja kasir sebesar
                                    <strong class="text-[#486622]">Rp {{ number_format($totalAmount, 0, ',', '.') }}</strong>.
                                    Pastikan mutasi dana sudah masuk sebelum memproses transaksi.
                                </p>
                            </div>

                            {{-- Amount Paid Input (Cash Only: Free Input + Auto Change + Validation) --}}
                            <div id="cash-payment-fields" class="mb-4">
                                <label for="amount_paid_display" class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1.5">
                                    Nominal Bayar Bebas (Rp) *
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-500 font-bold text-sm">Rp</span>
                                    <input type="text"
                                        id="amount_paid_display"
                                        inputmode="numeric"
                                        autocomplete="off"
                                        placeholder="Masukkan nominal bayar (mis. 10.000 atau 250.000)"
                                        value="{{ old('amount_paid') ? number_format((float) old('amount_paid'), 0, ',', '.') : '' }}"
                                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-[#93BC56] focus:ring-2 focus:ring-[#93BC56]/25 text-base font-bold text-gray-800 transition">
                                    <input type="hidden" id="amount_paid" name="amount_paid" value="{{ old('amount_paid', '') }}">
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1.5">
                                    Ketik nominal bebas (mendukung nominal kecil seperti Rp 10.000 maupun besar di atas Rp 200.000).
                                </p>
                                <p id="payment-validation-msg" class="hidden text-xs font-semibold text-rose-600 mt-1.5"></p>
                                @error('amount_paid')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Change / Kembalian Live Calculation (Cash Only) --}}
                            <div id="change-box" class="p-3.5 rounded-xl border border-dashed border-[#ABCB78] bg-[#FFFFFF] mb-4 transition">
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-600 font-medium" id="label-change-title">Uang Kembalian</span>
                                    <span class="text-lg font-bold text-[#93BC56]" id="label-change">
                                        Rp 0
                                    </span>
                                </div>
                            </div>

                            {{-- Notes --}}
                            <div class="mb-5">
                                <label class="block text-xs font-semibold text-[#9ABC6B] uppercase tracking-wider mb-1.5">
                                    Catatan Tambahan (Opsional)
                                </label>
                                <textarea name="notes" rows="2" placeholder="Catatan kasir bila diperlukan..."
                                    class="w-full px-3.5 py-2 rounded-xl border border-gray-200 focus:border-[#93BC56] focus:ring-1 focus:ring-[#93BC56] text-sm transition"></textarea>
                            </div>

                            {{-- Checkout Button --}}
                            <button type="submit" id="btn-submit"
                                class="w-full py-3.5 bg-[#93BC56] text-white font-bold rounded-xl hover:bg-[#7da64a]
                                       transition shadow-md flex items-center justify-center gap-2 text-base">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Proses & Cetak Transaksi
                            </button>
                        </form>
                    </div>

                </div>
            @endif

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const totalAmount = {{ (float) ($totalAmount ?? 0) }};
        const checkoutForm = document.getElementById('checkout-form');
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
        const cashPaymentFields = document.getElementById('cash-payment-fields');
        const qrisInfoBox = document.getElementById('qris-info-box');
        const amountPaidDisplay = document.getElementById('amount_paid_display');
        const amountPaidHidden = document.getElementById('amount_paid');
        const labelChangeTitle = document.getElementById('label-change-title');
        const labelChange = document.getElementById('label-change');
        const changeBox = document.getElementById('change-box');
        const validationMsg = document.getElementById('payment-validation-msg');
        const btnSubmit = document.getElementById('btn-submit');

        function formatRupiah(number) {
            return 'Rp ' + Math.round(number).toLocaleString('id-ID');
        }

        function parseDigits(value) {
            const cleaned = String(value || '').replace(/\D/g, '');
            return cleaned === '' ? null : parseInt(cleaned, 10);
        }

        function getSelectedPaymentMethod() {
            const checked = document.querySelector('input[name="payment_method"]:checked');
            return checked ? checked.value : 'cash';
        }

        function updatePaymentState() {
            const method = getSelectedPaymentMethod();

            if (method === 'qris') {
                if (cashPaymentFields) cashPaymentFields.classList.add('hidden');
                if (changeBox) changeBox.classList.add('hidden');
                if (qrisInfoBox) qrisInfoBox.classList.remove('hidden');
                if (amountPaidHidden) amountPaidHidden.value = '';
                if (validationMsg) {
                    validationMsg.classList.add('hidden');
                    validationMsg.innerText = '';
                }
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                return true;
            }

            if (cashPaymentFields) cashPaymentFields.classList.remove('hidden');
            if (changeBox) changeBox.classList.remove('hidden');
            if (qrisInfoBox) qrisInfoBox.classList.add('hidden');

            if (!amountPaidDisplay || !amountPaidHidden) return false;

            const paid = parseDigits(amountPaidDisplay.value);

            if (paid === null) {
                amountPaidHidden.value = '';
                amountPaidDisplay.value = '';
                labelChangeTitle.innerText = 'Uang Kembalian';
                labelChange.innerText = 'Rp 0';
                labelChange.className = 'text-lg font-bold text-gray-400';
                changeBox.className = 'p-3.5 rounded-xl border border-dashed border-gray-300 bg-[#FFFFFF] mb-4 transition';
                amountPaidDisplay.classList.remove('border-rose-500', 'focus:border-rose-500');
                validationMsg.innerText = 'Masukkan nominal bayar terlebih dahulu.';
                validationMsg.classList.remove('hidden');
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                }
                return false;
            }

            amountPaidHidden.value = paid;
            amountPaidDisplay.value = paid.toLocaleString('id-ID');

            const change = paid - totalAmount;

            if (change < 0) {
                labelChangeTitle.innerText = 'Status Pembayaran';
                labelChange.innerText = 'Kurang ' + formatRupiah(Math.abs(change));
                labelChange.className = 'text-lg font-bold text-rose-600';
                changeBox.className = 'p-3.5 rounded-xl border border-dashed border-rose-300 bg-rose-50/60 mb-4 transition';
                amountPaidDisplay.classList.add('border-rose-500', 'focus:border-rose-500');
                validationMsg.innerText = 'Nominal bayar kurang dari total tagihan (' + formatRupiah(totalAmount) + '). Kekurangan: ' + formatRupiah(Math.abs(change));
                validationMsg.classList.remove('hidden');
                if (btnSubmit) {
                    btnSubmit.disabled = true;
                    btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
                }
                return false;
            }

            labelChangeTitle.innerText = 'Uang Kembalian';
            labelChange.innerText = formatRupiah(change);
            labelChange.className = 'text-lg font-bold text-[#486622]';
            changeBox.className = 'p-3.5 rounded-xl border border-dashed border-[#ABCB78] bg-[#EEFED7]/30 mb-4 transition';
            amountPaidDisplay.classList.remove('border-rose-500', 'focus:border-rose-500');
            validationMsg.classList.add('hidden');
            validationMsg.innerText = '';
            if (btnSubmit) {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
            }
            return true;
        }

        paymentRadios.forEach(radio => {
            radio.addEventListener('change', updatePaymentState);
        });

        if (amountPaidDisplay) {
            amountPaidDisplay.addEventListener('input', updatePaymentState);
        }

        updatePaymentState();

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function (e) {
                if (!updatePaymentState()) {
                    e.preventDefault();
                    if (getSelectedPaymentMethod() === 'cash') {
                        amountPaidDisplay?.focus();
                    }
                }
            });
        }
    </script>
@endpush
