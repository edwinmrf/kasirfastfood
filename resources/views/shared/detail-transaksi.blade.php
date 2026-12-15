@php
    $viewRole = request('from') === 'admin' ? 'admin' : 'kasir';
    $backHref = $viewRole === 'admin' ? route('admin.riwayat') : route('kasir.riwayat');
    $txCode = $transactionCode ?? 'CH-000001';
@endphp
@extends('layouts.panel', ['role' => $viewRole, 'active' => 'riwayat', 'subtitle' => $viewRole === 'admin' ? 'Panel Admin' : 'Panel Kasir'])

@section('title', "Detail Transaksi {$txCode} — Crave House")

@section('content')
<div class="space-y-2">
    <a href="{{ $backHref }}" class="inline-flex items-center gap-2 font-semibold text-[15px] text-[#665C55] hover:text-[#B50B1A]">
        <img src="{{ asset('assets/figma/5f190406ab6d588a.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Kembali ke Riwayat Transaksi</span>
    </a>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-1">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                    Detail Transaksi
                </h1>
                <span id="tx-detail-code-pill" class="px-3 py-1 rounded-full bg-[#FFEDEB] text-[#680008] font-mono font-bold text-[14.5px]">
                    {{ $txCode }}
                </span>
            </div>
            <p class="text-[15.5px] text-[#665C55] mt-1">Rincian menu, metode pembayaran, serta status transaksi.</p>
        </div>

        <div class="inline-flex items-center gap-1.5 p-1 rounded-[12px] bg-[#FFFCF7] border border-[#E3D8C9] self-start">
            <a href="{{ route('transaksi.detail', ['code' => $txCode]) }}?from=kasir"
               class="h-[38px] px-4 rounded-[9px] inline-flex items-center font-semibold text-[14px] {{ $viewRole === 'kasir' ? 'bg-[#B50B1A] text-white' : 'text-[#665C55] hover:bg-[#FAF0DC]' }}">
                Tampilan Kasir
            </a>
            <a href="{{ route('transaksi.detail', ['code' => $txCode]) }}?from=admin"
               class="h-[38px] px-4 rounded-[9px] inline-flex items-center font-semibold text-[14px] {{ $viewRole === 'admin' ? 'bg-[#B50B1A] text-white' : 'text-[#665C55] hover:bg-[#FAF0DC]' }}">
                Tampilan Admin
            </a>
        </div>
    </div>
</div>

<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <div class="p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-5 text-[14.5px]">
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Kode Transaksi</p>
            <p id="tx-meta-code" class="font-mono font-bold text-[#69110D] mt-1">{{ $txCode }}</p>
        </div>
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Waktu</p>
            <p id="tx-meta-time" class="font-semibold text-[#26211F] mt-1">-</p>
        </div>
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Kasir</p>
            <p id="tx-meta-cashier" class="font-semibold text-[#26211F] mt-1">-</p>
        </div>
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Tipe Pesanan</p>
            <p id="tx-meta-type" class="font-semibold text-[#26211F] mt-1">-</p>
        </div>
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Pelanggan</p>
            <p id="tx-meta-customer" class="font-semibold text-[#26211F] mt-1">-</p>
        </div>
        <div>
            <p class="text-[#665C55] text-[13px] font-semibold">Status</p>
            <span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534] text-[13px] font-semibold">
                <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-3.5 h-3.5">
                <span id="tx-meta-status">Selesai</span>
            </span>
        </div>
    </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6 items-start">
    <section class="ch-card p-6 space-y-4">
        <h2 class="font-display font-bold text-[20px] text-[#69110D]">Daftar Menu Dipesan</h2>
        <div id="tx-detail-items" class="divide-y divide-[#E3D8C9]"></div>
    </section>

    <section class="ch-card p-6 space-y-5">
        <h2 class="font-display font-bold text-[20px] text-[#69110D]">Ringkasan Pembayaran</h2>

        <div class="space-y-3 text-[15px]">
            <div class="flex items-center justify-between">
                <span class="text-[#665C55]">Metode Pembayaran</span>
                <span id="tx-pay-method" class="font-semibold text-[#26211F]">Tunai</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#665C55]">Total Tagihan</span>
                <span id="tx-pay-total" class="font-semibold text-[#26211F]">Rp70.000</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-[#665C55]">Uang Diterima</span>
                <span id="tx-pay-paid" class="font-semibold text-[#26211F]">Rp100.000</span>
            </div>
            <div class="pt-3 border-t border-[#E3D8C9] flex items-center justify-between">
                <span class="font-semibold text-[#166534]">Kembalian</span>
                <span id="tx-pay-change" class="font-display font-bold text-[22px] text-[#166534]">Rp30.000</span>
            </div>
        </div>

        <div class="space-y-2.5 pt-2">
            <a id="tx-print-link" href="{{ route('struk.show', ['code' => $txCode]) }}?from={{ $viewRole }}"
               class="ch-btn-primary w-full h-[48px] inline-flex items-center justify-center gap-2 text-[15px]">
                <img src="{{ asset('assets/figma/32aa3cc8251d3ddc.svg') }}" alt="" class="w-[18px] h-[18px]">
                <span>Cetak Struk</span>
            </a>
            @if ($viewRole === 'kasir')
                <a href="{{ route('kasir.pesanan') }}" class="ch-btn-secondary w-full h-[46px] inline-flex items-center justify-center text-[14.5px]">
                    Buat Pesanan Baru
                </a>
            @endif
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const state = store.load();
    const targetCode = @json($txCode);
    const tx = state.transactions.find((t) => t.code === targetCode) || state.transactions[0];

    if (!tx) return;

    document.getElementById('tx-detail-code-pill').textContent = tx.code;
    document.getElementById('tx-meta-code').textContent = tx.code;
    document.getElementById('tx-meta-time').textContent = tx.timeLabel;
    document.getElementById('tx-meta-cashier').textContent = tx.cashier;
    document.getElementById('tx-meta-type').textContent = tx.orderType;
    document.getElementById('tx-meta-customer').textContent = tx.customerName || 'Pelanggan Umum';
    document.getElementById('tx-meta-status').textContent = tx.status || 'Selesai';

    document.getElementById('tx-pay-method').textContent = tx.paymentMethod;
    document.getElementById('tx-pay-total').textContent = store.formatRp(tx.total);
    document.getElementById('tx-pay-paid').textContent = store.formatRp(tx.paid);
    document.getElementById('tx-pay-change').textContent = store.formatRp(tx.change);

    const itemsEl = document.getElementById('tx-detail-items');
    itemsEl.innerHTML = tx.items.map((it) => `
        <div class="py-3.5 flex items-start justify-between gap-4">
            <div>
                <p class="font-semibold text-[15.5px] text-[#26211F]">${store.escapeHtml(it.name)} <span class="text-[#665C55]">× ${it.qty}</span></p>
                <p class="text-[13.5px] text-[#665C55]">${store.formatRp(it.price)} / porsi${it.note ? ' • Catatan: ' + store.escapeHtml(it.note) : ''}</p>
            </div>
            <span class="font-semibold text-[15.5px] text-[#69110D]">${store.formatRp(it.price * it.qty)}</span>
        </div>
    `).join('');
});
</script>
@endpush
