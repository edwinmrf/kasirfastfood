@php
    $fromRole = request('from') === 'admin' ? 'admin' : 'kasir';
    $txCode = $transactionCode ?? 'CH-000001';
@endphp
@extends('layouts.centered')

@section('title', "Struk {$txCode} — Crave House")

@section('content')
<div class="w-full max-w-[440px] flex flex-col items-center gap-5">
    <div class="no-print w-full flex items-center justify-between gap-3">
        <a href="{{ route('transaksi.detail', ['code' => $txCode]) }}?from={{ $fromRole }}"
           class="ch-btn-secondary h-[44px] px-4 inline-flex items-center gap-2 text-[14.5px]">
            <img src="{{ asset('assets/figma/877ab87a0299ab86.svg') }}" alt="" class="w-4 h-4">
            <span>Kembali</span>
        </a>

        <button id="print-receipt-btn" type="button"
                class="ch-btn-primary h-[44px] px-5 inline-flex items-center gap-2 text-[14.5px] cursor-pointer">
            <img src="{{ asset('assets/figma/32aa3cc8251d3ddc.svg') }}" alt="" class="w-4 h-4">
            <span>Cetak Struk</span>
        </button>
    </div>

    <article class="receipt-card w-full bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] overflow-hidden shadow-[0_6px_16px_rgba(0,0,0,0.18)]">
        <div class="h-[16px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="p-6 sm:p-7 space-y-5 font-mono text-[13.5px] text-[#26211F]">
            <header class="text-center space-y-1.5">
                <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}" alt="Crave House" class="w-16 h-16 mx-auto rounded-[10px] object-cover">
                <h1 class="font-display font-bold text-[24px] leading-tight text-[#69110D]">Crave House</h1>
                <p class="font-sans text-[12.5px] text-[#665C55]">Good Food. Great Mood.</p>
                <p class="font-sans text-[12px] text-[#665C55]">Jl. Kemang Raya No. 48, Jakarta Selatan</p>
            </header>

            <div class="border-t border-dashed border-[#897B70]/60 pt-4 space-y-1.5">
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Kode</span>
                    <span id="struk-code" class="font-bold">{{ $txCode }}</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Waktu</span>
                    <span id="struk-time">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Kasir</span>
                    <span id="struk-cashier">-</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Tipe / Pelanggan</span>
                    <span id="struk-customer">-</span>
                </div>
            </div>

            <div class="border-t border-dashed border-[#897B70]/60 pt-4 space-y-2.5" id="struk-items-list"></div>

            <div class="border-t border-dashed border-[#897B70]/60 pt-4 space-y-1.5">
                <div class="flex justify-between gap-2 text-[15px] font-bold text-[#69110D]">
                    <span>TOTAL</span>
                    <span id="struk-total">Rp70.000</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Metode</span>
                    <span id="struk-method">Tunai</span>
                </div>
                <div class="flex justify-between gap-2">
                    <span class="text-[#665C55]">Dibayar</span>
                    <span id="struk-paid">Rp100.000</span>
                </div>
                <div class="flex justify-between gap-2 font-bold text-[#166534]">
                    <span>Kembalian</span>
                    <span id="struk-change">Rp30.000</span>
                </div>
            </div>

            <footer class="border-t border-dashed border-[#897B70]/60 pt-4 text-center font-sans text-[12.5px] text-[#665C55] space-y-1">
                <p class="font-semibold text-[#26211F]">Terima kasih atas kunjungan Anda!</p>
                <p>Simpan struk ini sebagai bukti pembayaran sah.</p>
            </footer>
        </div>

        <div class="h-[14px] w-full ch-checkered-strip border-t border-[#E3D8C9]"></div>
    </article>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const state = store.load();
    const targetCode = @json($txCode);
    const tx = state.transactions.find((t) => t.code === targetCode) || state.transactions[0];

    if (tx) {
        document.getElementById('struk-code').textContent = tx.code;
        document.getElementById('struk-time').textContent = tx.timeLabel;
        document.getElementById('struk-cashier').textContent = tx.cashier;
        document.getElementById('struk-customer').textContent = `${tx.orderType}${tx.customerName ? ' / ' + tx.customerName : ''}`;
        document.getElementById('struk-total').textContent = store.formatRp(tx.total);
        document.getElementById('struk-method').textContent = tx.paymentMethod;
        document.getElementById('struk-paid').textContent = store.formatRp(tx.paid);
        document.getElementById('struk-change').textContent = store.formatRp(tx.change);

        document.getElementById('struk-items-list').innerHTML = tx.items.map((it) => `
            <div class="space-y-0.5">
                <div class="flex justify-between gap-2 font-semibold">
                    <span>${store.escapeHtml(it.name)}</span>
                    <span>${store.formatRp(it.price * it.qty)}</span>
                </div>
                <div class="text-[12px] text-[#665C55]">
                    ${it.qty} × ${store.formatRp(it.price)}${it.note ? ' (' + store.escapeHtml(it.note) + ')' : ''}
                </div>
            </div>
        `).join('');
    }

    document.getElementById('print-receipt-btn').addEventListener('click', () => {
        window.print();
    });
});
</script>
@endpush
