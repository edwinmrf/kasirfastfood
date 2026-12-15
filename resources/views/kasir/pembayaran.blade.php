@extends('layouts.panel', ['role' => 'kasir', 'active' => 'pesanan', 'subtitle' => 'Panel Kasir'])

@section('title', 'Pembayaran Pesanan — Crave House')

@section('content')
<div class="space-y-2">
    <a href="{{ route('kasir.pesanan') }}" class="inline-flex items-center gap-2 font-semibold text-[15px] text-[#665C55] hover:text-[#B50B1A]">
        <img src="{{ asset('assets/figma/470439afec1f7bc5.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Kembali ke Pesanan Baru</span>
    </a>

    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 pt-1">
        <div>
            <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                Pembayaran Pesanan
            </h1>
            <p class="text-[15.5px] sm:text-[16.4px] text-[#665C55]">
                Periksa rincian pesanan dan pilih metode pembayaran pelanggan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button id="toggle-price-alert" type="button" class="ch-btn-secondary h-[38px] px-3 text-[13px] cursor-pointer">
                Pratinjau Perubahan Harga
            </button>
            <button id="toggle-save-error" type="button" class="ch-btn-secondary h-[38px] px-3 text-[13px] cursor-pointer">
                Pratinjau Gagal Simpan
            </button>
        </div>
    </div>
</div>

<div id="price-changed-alert" class="hidden rounded-[12px] bg-[#FEF3C7] border border-[#854D0E]/20 px-4 py-3.5 text-[#854D0E] flex items-start gap-3">
    <img src="{{ asset('assets/figma/b995d206670dd706.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
    <div>
        <p class="font-semibold text-[15px]">Harga menu diperbarui</p>
        <p class="text-[14px] mt-0.5">Sebagian harga item telah disesuaikan dengan daftar menu terbaru sebelum transaksi disimpan.</p>
    </div>
</div>

<div id="save-failed-alert" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 px-4 py-3.5 text-[#B42318] flex items-start gap-3">
    <img src="{{ asset('assets/figma/6d8ec282041e3fc8.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
    <div>
        <p class="font-semibold text-[15px]">Gagal memproses pembayaran</p>
        <p id="save-failed-text" class="text-[14px] mt-0.5">Nominal pembayaran belum mencukupi atau keranjang masih kosong.</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-[1fr_430px] gap-6 items-start">
    {{-- Order Summary --}}
    <section class="ch-card overflow-hidden">
        <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
        <div class="p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#E3D8C9]">
                <div>
                    <h2 class="font-display font-bold text-[21px] text-[#69110D]">Ringkasan Pesanan</h2>
                    <p id="pay-customer-meta" class="text-[14px] text-[#665C55] mt-0.5">Dine In • Pelanggan Umum</p>
                </div>
                <span id="pay-order-type-badge" class="px-3 py-1 rounded-full bg-[#FFEDEB] text-[#680008] text-[13.5px] font-semibold">
                    Dine In
                </span>
            </div>

            <div id="pay-items-list" class="divide-y divide-[#E3D8C9]"></div>

            <div class="pt-4 border-t border-[#E3D8C9] flex items-center justify-between">
                <span class="font-semibold text-[17px] text-[#26211F]">Total Tagihan</span>
                <span id="pay-total-amount" class="font-display font-bold text-[28px] text-[#69110D]">Rp70.000</span>
            </div>
        </div>
    </section>

    {{-- Payment Panel --}}
    <section class="ch-card p-6 space-y-5">
        <h2 class="font-display font-bold text-[21px] text-[#69110D]">Metode Pembayaran</h2>

        <div class="grid grid-cols-2 gap-3">
            <button type="button" data-pay-method="Tunai"
                    class="pay-method-btn h-[50px] rounded-[12px] border-2 px-4 inline-flex items-center justify-center gap-2 font-semibold text-[15px] cursor-pointer">
                <img src="{{ asset('assets/figma/01adaf3cab1f5af9.svg') }}" alt="" class="w-5 h-5">
                <span>Tunai</span>
            </button>
            <button type="button" data-pay-method="Non-tunai"
                    class="pay-method-btn h-[50px] rounded-[12px] border-2 px-4 inline-flex items-center justify-center gap-2 font-semibold text-[15px] cursor-pointer">
                <img src="{{ asset('assets/figma/85fc2acc55988a89.svg') }}" alt="" class="w-5 h-5">
                <span>Non-tunai</span>
            </button>
        </div>

        <div id="cash-payment-panel" class="space-y-4">
            <div>
                <label for="cash-received-input" class="block font-semibold text-[15px] text-[#26211F] mb-1.5">
                    Nominal Uang Diterima
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-[#665C55]">Rp</span>
                    <input id="cash-received-input" type="number" min="0" step="500" value="100000"
                           class="ch-input w-full h-[50px] pl-12 pr-4 font-semibold text-[18px]">
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <button id="chip-exact-cash" type="button" class="h-[38px] rounded-[9px] border border-[#E3D8C9] bg-[#FAF0DC] hover:bg-[#FFEEDB] font-semibold text-[13px] text-[#442C00] cursor-pointer">
                    Uang Pas
                </button>
                <button type="button" data-cash-chip="50000" class="h-[38px] rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] hover:bg-[#FAF0DC] font-semibold text-[13px] cursor-pointer">Rp50.000</button>
                <button type="button" data-cash-chip="100000" class="h-[38px] rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] hover:bg-[#FAF0DC] font-semibold text-[13px] cursor-pointer">Rp100.000</button>
                <button type="button" data-cash-chip="150000" class="h-[38px] rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] hover:bg-[#FAF0DC] font-semibold text-[13px] cursor-pointer">Rp150.000</button>
            </div>

            <div id="change-box" class="p-4 rounded-[12px] bg-[#DCFCE7] border border-[#166534]/20 flex items-center justify-between">
                <span class="font-semibold text-[15px] text-[#166534]">Kembalian</span>
                <span id="cash-change-amount" class="font-display font-bold text-[22px] text-[#166534]">Rp30.000</span>
            </div>
        </div>

        <div id="noncash-payment-panel" class="hidden p-4 rounded-[12px] bg-[#FFEEDB] border border-[#E3D8C9] space-y-1.5">
            <p class="font-semibold text-[15px] text-[#442C00]">Pembayaran QRIS / Kartu Debit</p>
            <p class="text-[14px] text-[#665C55]">Pastikan transaksi non-tunai telah terkonfirmasi sebesar <strong id="noncash-total-text" class="text-[#26211F]">Rp70.000</strong> sebelum menyimpan.</p>
        </div>

        <button id="confirm-save-tx-btn" type="button"
                class="ch-btn-primary w-full h-[52px] inline-flex items-center justify-center gap-2 text-[16px] cursor-pointer">
            <img src="{{ asset('assets/figma/c0fcb5417f91b476.svg') }}" alt="" class="w-5 h-5">
            <span>Simpan Transaksi</span>
        </button>
    </section>
</div>
@endsection

@push('modals')
<x-modal id="payment-success-modal" maxWidth="max-w-[440px]">
    <div class="text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-full bg-[#DCFCE7] flex items-center justify-center">
            <img src="{{ asset('assets/figma/74f2960d28baaf95.svg') }}" alt="" class="w-8 h-8">
        </div>
        <div class="space-y-1">
            <h3 class="font-display font-bold text-[24px] text-[#69110D]">Pembayaran Selesai</h3>
            <p class="text-[14.5px] text-[#665C55]">
                Transaksi <span id="modal-tx-code" class="font-mono font-bold text-[#26211F]">CH-000004</span> berhasil dicatat.
            </p>
        </div>

        <div class="p-4 rounded-[12px] bg-[#DCFCE7] border border-[#166534]/20 flex items-center justify-between">
            <span class="font-semibold text-[15px] text-[#166534]">Kembalian</span>
            <span id="modal-tx-change" class="font-display font-bold text-[22px] text-[#166534]">Rp30.000</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="{{ route('kasir.pesanan') }}" class="ch-btn-secondary h-[46px] inline-flex items-center justify-center text-[14.5px]">
                Pesanan Baru
            </a>
            <a id="modal-view-struk-link" href="{{ route('struk.show') }}" class="ch-btn-primary h-[46px] inline-flex items-center justify-center gap-2 text-[14.5px]">
                <img src="{{ asset('assets/figma/32aa3cc8251d3ddc.svg') }}" alt="" class="w-4 h-4">
                <span>Lihat Struk</span>
            </a>
        </div>
    </div>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const state = store.load();
    let paymentMethod = 'Tunai';

    const items = state.cart.items || [];
    const total = items.reduce((sum, it) => sum + (Number(it.price) * Number(it.qty)), 0);

    const cashInput = document.getElementById('cash-received-input');
    const changeBox = document.getElementById('change-box');
    const changeAmountEl = document.getElementById('cash-change-amount');
    const cashPanel = document.getElementById('cash-payment-panel');
    const noncashPanel = document.getElementById('noncash-payment-panel');
    const saveErrorAlert = document.getElementById('save-failed-alert');
    const saveErrorText = document.getElementById('save-failed-text');

    document.getElementById('pay-order-type-badge').textContent = state.cart.orderType || 'Dine In';
    document.getElementById('pay-customer-meta').textContent = `${state.cart.orderType || 'Dine In'} • ${state.cart.customerName || 'Pelanggan Umum'}`;
    document.getElementById('pay-total-amount').textContent = store.formatRp(total);
    document.getElementById('noncash-total-text').textContent = store.formatRp(total);

    const listEl = document.getElementById('pay-items-list');
    if (items.length === 0) {
        listEl.innerHTML = '<p class="py-8 text-center text-[#665C55]">Keranjang kosong. Silakan kembali ke Pesanan Baru untuk memilih menu.</p>';
    } else {
        listEl.innerHTML = items.map((it) => `
            <div class="py-3.5 flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold text-[15.5px] text-[#26211F]">${store.escapeHtml(it.name)} <span class="text-[#665C55]">× ${it.qty}</span></p>
                    <p class="text-[13.5px] text-[#665C55]">${store.formatRp(it.price)} / porsi${it.note ? ' • ' + store.escapeHtml(it.note) : ''}</p>
                </div>
                <span class="font-semibold text-[15.5px] text-[#26211F] shrink-0">${store.formatRp(it.price * it.qty)}</span>
            </div>
        `).join('');
    }

    if (total > 0 && Number(cashInput.value) < total) {
        cashInput.value = String(Math.ceil(total / 10000) * 10000);
    }

    function updateChange() {
        const received = Number(cashInput.value) || 0;
        const diff = received - total;

        if (diff >= 0) {
            changeBox.className = 'p-4 rounded-[12px] bg-[#DCFCE7] border border-[#166534]/20 flex items-center justify-between';
            changeAmountEl.className = 'font-display font-bold text-[22px] text-[#166534]';
            changeAmountEl.textContent = store.formatRp(diff);
        } else {
            changeBox.className = 'p-4 rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 flex items-center justify-between';
            changeAmountEl.className = 'font-display font-bold text-[20px] text-[#B42318]';
            changeAmountEl.textContent = `Kurang ${store.formatRp(Math.abs(diff))}`;
        }
    }

    function syncMethodTabs() {
        document.querySelectorAll('.pay-method-btn').forEach((btn) => {
            const active = btn.getAttribute('data-pay-method') === paymentMethod;
            btn.className = active
                ? 'pay-method-btn h-[50px] rounded-[12px] border-2 border-[#B50B1A] bg-[#FFEDEB] text-[#680008] px-4 inline-flex items-center justify-center gap-2 font-semibold text-[15px] cursor-pointer'
                : 'pay-method-btn h-[50px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] text-[#26211F] hover:bg-[#FAF0DC] px-4 inline-flex items-center justify-center gap-2 font-semibold text-[15px] cursor-pointer';
        });

        cashPanel.classList.toggle('hidden', paymentMethod !== 'Tunai');
        noncashPanel.classList.toggle('hidden', paymentMethod !== 'Non-tunai');
    }

    document.querySelectorAll('.pay-method-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            paymentMethod = btn.getAttribute('data-pay-method');
            saveErrorAlert.classList.add('hidden');
            syncMethodTabs();
        });
    });

    document.querySelectorAll('[data-cash-chip]').forEach((chip) => {
        chip.addEventListener('click', () => {
            cashInput.value = chip.getAttribute('data-cash-chip');
            updateChange();
        });
    });

    document.getElementById('chip-exact-cash').addEventListener('click', () => {
        cashInput.value = String(total);
        updateChange();
    });

    cashInput.addEventListener('input', () => {
        saveErrorAlert.classList.add('hidden');
        updateChange();
    });

    document.getElementById('toggle-price-alert').addEventListener('click', () => {
        document.getElementById('price-changed-alert').classList.toggle('hidden');
    });

    document.getElementById('toggle-save-error').addEventListener('click', () => {
        saveErrorAlert.classList.toggle('hidden');
    });

    document.getElementById('confirm-save-tx-btn').addEventListener('click', () => {
        saveErrorAlert.classList.add('hidden');
        const latest = store.load();
        const currentItems = latest.cart.items || [];
        const currentTotal = currentItems.reduce((sum, it) => sum + (Number(it.price) * Number(it.qty)), 0);

        if (currentItems.length === 0) {
            saveErrorText.textContent = 'Keranjang pesanan kosong. Tambahkan minimal 1 menu terlebih dahulu.';
            saveErrorAlert.classList.remove('hidden');
            return;
        }

        const paid = paymentMethod === 'Tunai' ? (Number(cashInput.value) || 0) : currentTotal;
        if (paymentMethod === 'Tunai' && paid < currentTotal) {
            saveErrorText.textContent = `Nominal uang diterima kurang ${store.formatRp(currentTotal - paid)} dari total tagihan.`;
            saveErrorAlert.classList.remove('hidden');
            return;
        }

        const change = Math.max(0, paid - currentTotal);
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        const dateStr = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
        const timeLabel = `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} ${pad(now.getHours())}:${pad(now.getMinutes())}`;
        const code = store.nextTransactionCode(latest);
        const cashierName = latest.currentUser?.role === 'kasir' ? latest.currentUser.name : 'Raka';

        latest.transactions.push({
            code,
            date: dateStr,
            timeLabel,
            cashier: cashierName,
            orderType: latest.cart.orderType || 'Dine In',
            customerName: latest.cart.customerName || 'Pelanggan Umum',
            paymentMethod,
            total: currentTotal,
            paid,
            change,
            status: 'Selesai',
            items: JSON.parse(JSON.stringify(currentItems)),
        });

        latest.cart.items = [];
        latest.cart.customerName = '';
        store.save(latest);

        document.getElementById('modal-tx-code').textContent = code;
        document.getElementById('modal-tx-change').textContent = store.formatRp(change);
        document.getElementById('modal-view-struk-link').href = `/struk/${encodeURIComponent(code)}?from=kasir`;
        store.openModal('payment-success-modal');
    });

    syncMethodTabs();
    updateChange();
});
</script>
@endpush
