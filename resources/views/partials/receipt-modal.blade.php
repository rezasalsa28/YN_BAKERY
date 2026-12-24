{{-- SHARED RECEIPT PREVIEW & PRINT MODAL (ROEMAH ROTI) --}}
<div id="roemah-receipt-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4 overflow-y-auto print:hidden"
     role="dialog"
     aria-modal="true"
     aria-labelledby="receipt-modal-title">

    <div class="bg-[#F8FAF4] w-full max-w-md rounded-3xl shadow-2xl border border-[#ABCB78]/50 overflow-hidden my-auto"
         onclick="event.stopPropagation()">

        {{-- Modal Top Bar --}}
        <div class="bg-[#EEFED7] px-5 py-4 border-b border-[#ABCB78]/30 flex items-center justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#9ABC6B] block">
                    PREVIEW STRUK TRANSAKSI
                </span>
                <h3 id="receipt-modal-title" class="text-base font-black text-[#486622] font-mono">
                    -
                </h3>
            </div>

            <button type="button" onclick="window.closeReceiptModal()"
                    class="w-8 h-8 rounded-full bg-white/90 hover:bg-white text-gray-500 hover:text-gray-800 flex items-center justify-center border border-[#ABCB78]/40 transition cursor-pointer"
                    aria-label="Tutup preview struk">
                ✕
            </button>
        </div>

        {{-- Receipt Paper Preview Area --}}
        <div class="p-5 max-h-[72vh] overflow-y-auto">
            <div id="receipt-paper-preview"
                 class="bg-white mx-auto w-full max-w-[340px] rounded-2xl border border-gray-200 shadow-sm p-5 font-mono text-gray-800 text-xs leading-relaxed">

                {{-- Brand Header (Logo Roemah Roti + Alamat Resmi) --}}
                <div class="text-center pb-3.5 border-b border-dashed border-gray-300">
                    <img src="{{ asset('images/logoyn.png') }}"
                         alt="Roemah Roti"
                         class="h-10 w-auto mx-auto object-contain mb-2">
                    <p class="text-[11px] font-bold text-[#486622] tracking-wide uppercase">
                        Roemah Roti
                    </p>
                    <p class="text-[10px] text-gray-600 mt-1 leading-snug">
                        Jl. Ps. Mudik No.38, Pasa Gadang, Kec. Padang Sel., Kota Padang, Sumatera Barat 25213
                    </p>
                    <p class="text-[10px] text-gray-500 mt-0.5">
                        Telp / WA: +62 821-3484-0011
                    </p>
                </div>

                {{-- Transaction Metadata --}}
                <div class="py-3 border-b border-dashed border-gray-300 space-y-1 text-[11px]">
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">No. Invoice</span>
                        <span class="font-bold text-gray-900 text-right" id="rcpt-invoice">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Tanggal</span>
                        <span class="text-gray-800 text-right" id="rcpt-datetime">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Kasir</span>
                        <span class="text-gray-800 text-right" id="rcpt-cashier">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Pelanggan</span>
                        <span class="font-semibold text-gray-900 text-right" id="rcpt-customer">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Metode Bayar</span>
                        <span class="font-bold text-[#486622] uppercase text-right" id="rcpt-payment">-</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-gray-500">Status</span>
                        <span class="font-semibold text-gray-800 text-right" id="rcpt-status">Selesai</span>
                    </div>
                </div>

                {{-- Items List --}}
                <div class="py-3 border-b border-dashed border-gray-300">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Rincian Pembelian
                    </div>
                    <div id="rcpt-items" class="space-y-2 text-[11px]">
                        {{-- Populated by JS --}}
                    </div>
                </div>

                {{-- Payment Totals --}}
                <div class="py-3 space-y-1 text-[11px]">
                    <div class="flex justify-between text-xs font-black text-gray-900 pb-1">
                        <span>TOTAL TAGIHAN</span>
                        <span id="rcpt-total">Rp 0</span>
                    </div>
                    <div id="rcpt-cash-details" class="space-y-1">
                        <div class="flex justify-between text-gray-600">
                            <span>Dibayar</span>
                            <span id="rcpt-paid">Rp 0</span>
                        </div>
                        <div class="flex justify-between font-bold text-[#486622]">
                            <span>Kembalian</span>
                            <span id="rcpt-change">Rp 0</span>
                        </div>
                    </div>
                    <div id="rcpt-noncash-note" class="hidden flex justify-between font-bold text-[#486622]">
                        <span>Status Pembayaran</span>
                        <span>Lunas (Non-Tunai)</span>
                    </div>
                </div>

                {{-- Optional Notes --}}
                <div id="rcpt-notes-wrap" class="hidden py-2.5 border-t border-dashed border-gray-300 text-[10px] text-gray-600">
                    <span class="font-bold text-gray-700">Catatan: </span>
                    <span id="rcpt-notes"></span>
                </div>

                {{-- Footer --}}
                <div class="pt-3 border-t border-dashed border-gray-300 text-center space-y-0.5">
                    <p class="text-[11px] font-semibold text-gray-700">
                        Terima kasih telah berbelanja di Roemah Roti!
                    </p>
                    <p class="text-[10px] text-gray-400">
                        Roti hangat dibuat setiap hari dengan sepenuh hati.
                    </p>
                </div>

            </div>
        </div>

        {{-- Modal Action Footer --}}
        <div class="bg-white px-5 py-4 border-t border-[#ABCB78]/30 flex items-center justify-between gap-3">
            <button type="button" onclick="window.closeReceiptModal()"
                    class="px-5 py-2.5 rounded-full border border-gray-300 text-gray-700 text-xs font-bold hover:bg-gray-100 transition cursor-pointer">
                Tutup
            </button>

            <button type="button" onclick="window.printCurrentReceipt()"
                    class="px-6 py-2.5 rounded-full bg-[#486622] hover:bg-[#365314] text-white text-xs font-bold shadow-sm transition inline-flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Struk</span>
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script>
    (function () {
        if (window.__roemahReceiptInitialized) return;
        window.__roemahReceiptInitialized = true;

        const LOGO_URL = @json(asset('images/logoyn.png'));
        let currentReceiptData = null;

        function formatRupiah(value) {
            const num = Number(value) || 0;
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatDateTime(raw) {
            if (!raw) return '-';
            if (typeof raw === 'string' && /^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/.test(raw)) {
                return raw + ' WIB';
            }
            const parsed = new Date(raw);
            if (!isNaN(parsed.getTime())) {
                return parsed.toLocaleString('id-ID', {
                    year: 'numeric',
                    month: 'short',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit'
                }) + ' WIB';
            }
            return String(raw);
        }

        function normalizeOrder(order) {
            const itemsRaw = Array.isArray(order.items) ? order.items : [];
            const items = itemsRaw.map(item => {
                const qty = Number(item.qty ?? item.quantity ?? 1);
                const price = Number(item.price ?? item.product_price ?? 0);
                const subtotal = Number(item.subtotal ?? (qty * price));
                return {
                    name: item.name ?? item.product_name ?? 'Produk Roemah Roti',
                    qty: qty,
                    price: price,
                    subtotal: subtotal,
                };
            });

            const totalAmount = Number(order.total_amount ?? 0);
            const amountPaid = order.amount_paid !== undefined && order.amount_paid !== null
                ? Number(order.amount_paid)
                : totalAmount;
            const changeAmount = order.change_amount !== undefined && order.change_amount !== null
                ? Number(order.change_amount)
                : Math.max(0, amountPaid - totalAmount);

            return {
                invoice_code: order.invoice_code ?? order.invoice_number ?? '-',
                datetime: formatDateTime(order.datetime ?? order.created_at),
                cashier_name: order.cashier_name ?? (order.cashier ? order.cashier.name : null) ?? 'Kasir Roemah Roti',
                customer_name: order.customer_name || 'Walk-in Customer',
                payment_method: String(order.payment_method || 'CASH').toUpperCase(),
                status: order.status || 'Selesai',
                notes: order.notes || '',
                items: items,
                total_amount: totalAmount,
                amount_paid: amountPaid,
                change_amount: changeAmount,
            };
        }

        window.openReceiptModal = function (rawOrder) {
            const modal = document.getElementById('roemah-receipt-modal');
            if (!modal || !rawOrder) return;

            const data = normalizeOrder(rawOrder);
            currentReceiptData = data;

            document.getElementById('receipt-modal-title').textContent = data.invoice_code;
            document.getElementById('rcpt-invoice').textContent = data.invoice_code;
            document.getElementById('rcpt-datetime').textContent = data.datetime;
            document.getElementById('rcpt-cashier').textContent = data.cashier_name;
            document.getElementById('rcpt-customer').textContent = data.customer_name;
            document.getElementById('rcpt-payment').textContent = data.payment_method;
            document.getElementById('rcpt-status').textContent = data.status;

            const itemsContainer = document.getElementById('rcpt-items');
            itemsContainer.innerHTML = '';

            if (data.items.length === 0) {
                itemsContainer.innerHTML = '<p class="text-center text-gray-400 py-2">Tidak ada rincian item.</p>';
            } else {
                data.items.forEach(item => {
                    const row = document.createElement('div');
                    row.className = 'flex justify-between items-start gap-2';
                    row.innerHTML = `
                        <div class="min-w-0 flex-1">
                            <div class="font-semibold text-gray-900 break-words">${escapeHtml(item.name)}</div>
                            <div class="text-[10px] text-gray-500">${item.qty} x ${formatRupiah(item.price)}</div>
                        </div>
                        <div class="font-bold text-gray-900 shrink-0">${formatRupiah(item.subtotal)}</div>
                    `;
                    itemsContainer.appendChild(row);
                });
            }

            document.getElementById('rcpt-total').textContent = formatRupiah(data.total_amount);
            document.getElementById('rcpt-paid').textContent = formatRupiah(data.amount_paid);
            document.getElementById('rcpt-change').textContent = formatRupiah(data.change_amount);

            const cashDetails = document.getElementById('rcpt-cash-details');
            const nonCashNote = document.getElementById('rcpt-noncash-note');
            if (data.payment_method === 'CASH') {
                cashDetails.classList.remove('hidden');
                nonCashNote.classList.add('hidden');
            } else {
                cashDetails.classList.add('hidden');
                nonCashNote.classList.remove('hidden');
            }

            const notesWrap = document.getElementById('rcpt-notes-wrap');
            const notesText = document.getElementById('rcpt-notes');
            if (data.notes && String(data.notes).trim() !== '' && data.notes !== 'Transaksi Kasir POS') {
                notesText.textContent = data.notes;
                notesWrap.classList.remove('hidden');
            } else {
                notesWrap.classList.add('hidden');
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeReceiptModal = function () {
            const modal = document.getElementById('roemah-receipt-modal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        window.printCurrentReceipt = function () {
            if (!currentReceiptData) return;

            const d = currentReceiptData;
            const itemsHtml = d.items.map(item => `
                <div class="item-row">
                    <div class="item-left">
                        <div class="item-name">${escapeHtml(item.name)}</div>
                        <div class="item-meta">${item.qty} x ${formatRupiah(item.price)}</div>
                    </div>
                    <div class="item-sub">${formatRupiah(item.subtotal)}</div>
                </div>
            `).join('');

            const notesHtml = (d.notes && String(d.notes).trim() !== '' && d.notes !== 'Transaksi Kasir POS')
                ? `<div class="divider"></div><div class="notes"><strong>Catatan:</strong> ${escapeHtml(d.notes)}</div>`
                : '';

            const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Struk ${escapeHtml(d.invoice_code)} - Roemah Roti</title>
<style>
    @page { size: 80mm auto; margin: 4mm; }
    * { box-sizing: border-box; }
    body {
        font-family: 'Courier New', Courier, monospace;
        width: 72mm;
        max-width: 100%;
        margin: 0 auto;
        padding: 6px 4px;
        color: #111827;
        font-size: 11px;
        line-height: 1.45;
        background: #ffffff;
    }
    .header { text-align: center; padding-bottom: 8px; }
    .header img { height: 38px; width: auto; object-fit: contain; display: block; margin: 0 auto 6px; }
    .brand { font-size: 13px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase; color: #365314; }
    .address { font-size: 9.5px; color: #374151; margin-top: 3px; line-height: 1.35; }
    .phone { font-size: 9.5px; color: #4b5563; margin-top: 2px; }
    .divider { border-top: 1px dashed #6b7280; margin: 8px 0; }
    .meta-row, .total-row, .item-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
    .meta-row { font-size: 10.5px; margin-bottom: 2px; }
    .meta-label { color: #4b5563; }
    .meta-val { font-weight: 600; text-align: right; }
    .section-title { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px; color: #374151; }
    .item-row { margin-bottom: 6px; }
    .item-left { flex: 1; }
    .item-name { font-weight: 700; }
    .item-meta { font-size: 9.5px; color: #4b5563; }
    .item-sub { font-weight: 700; white-space: nowrap; }
    .total-row { margin-bottom: 3px; font-size: 11px; }
    .grand-total { font-size: 12.5px; font-weight: 800; padding-bottom: 3px; }
    .notes { font-size: 9.5px; color: #374151; }
    .footer { text-align: center; font-size: 10px; padding-top: 4px; }
    .footer strong { display: block; margin-bottom: 2px; }
    .footer span { font-size: 9px; color: #6b7280; }
</style>
</head>
<body>
    <div class="header">
        <img id="print-logo" src="${LOGO_URL}" alt="Roemah Roti">
        <div class="brand">Roemah Roti</div>
        <div class="address">Jl. Ps. Mudik No.38, Pasa Gadang, Kec. Padang Sel., Kota Padang, Sumatera Barat 25213</div>
        <div class="phone">Telp / WA: +62 821-3484-0011</div>
    </div>

    <div class="divider"></div>

    <div class="meta-row"><span class="meta-label">No. Invoice</span><span class="meta-val">${escapeHtml(d.invoice_code)}</span></div>
    <div class="meta-row"><span class="meta-label">Tanggal</span><span class="meta-val">${escapeHtml(d.datetime)}</span></div>
    <div class="meta-row"><span class="meta-label">Kasir</span><span class="meta-val">${escapeHtml(d.cashier_name)}</span></div>
    <div class="meta-row"><span class="meta-label">Pelanggan</span><span class="meta-val">${escapeHtml(d.customer_name)}</span></div>
    <div class="meta-row"><span class="meta-label">Metode</span><span class="meta-val">${escapeHtml(d.payment_method)}</span></div>
    <div class="meta-row"><span class="meta-label">Status</span><span class="meta-val">${escapeHtml(d.status)}</span></div>

    <div class="divider"></div>

    <div class="section-title">Rincian Pembelian</div>
    ${itemsHtml || '<div style="text-align:center;color:#6b7280;">Tidak ada item</div>'}

    <div class="divider"></div>

    <div class="total-row grand-total"><span>TOTAL TAGIHAN</span><span>${formatRupiah(d.total_amount)}</span></div>
    ${d.payment_method === 'CASH'
        ? `<div class="total-row"><span>Dibayar</span><span>${formatRupiah(d.amount_paid)}</span></div>
           <div class="total-row"><span>Kembalian</span><span>${formatRupiah(d.change_amount)}</span></div>`
        : `<div class="total-row"><span>Status Bayar</span><span>Lunas (${escapeHtml(d.payment_method)})</span></div>`
    }

    ${notesHtml}

    <div class="divider"></div>

    <div class="footer">
        <strong>Terima kasih telah berbelanja di Roemah Roti!</strong>
        <span>Roti hangat dibuat setiap hari dengan sepenuh hati.</span>
    </div>
</body>
</html>`;

            const oldFrame = document.getElementById('roemah-print-frame');
            if (oldFrame) oldFrame.remove();

            const iframe = document.createElement('iframe');
            iframe.id = 'roemah-print-frame';
            iframe.style.position = 'fixed';
            iframe.style.right = '0';
            iframe.style.bottom = '0';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = '0';
            document.body.appendChild(iframe);

            const doc = iframe.contentWindow.document;
            doc.open();
            doc.write(html);
            doc.close();

            let printed = false;
            const triggerPrint = () => {
                if (printed) return;
                printed = true;
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
                setTimeout(() => iframe.remove(), 1500);
            };

            const logoImg = doc.getElementById('print-logo');
            if (logoImg && !logoImg.complete) {
                logoImg.onload = () => setTimeout(triggerPrint, 100);
                logoImg.onerror = () => setTimeout(triggerPrint, 100);
                setTimeout(triggerPrint, 1000);
            } else {
                setTimeout(triggerPrint, 150);
            }
        };

        document.addEventListener('click', function (e) {
            const modal = document.getElementById('roemah-receipt-modal');
            if (modal && e.target === modal) {
                window.closeReceiptModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.closeReceiptModal();
            }
        });
    })();
</script>
@endpush
