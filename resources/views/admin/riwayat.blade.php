
@extends('layouts.panel', ['role' => 'admin', 'active' => 'riwayat', 'subtitle' => 'Panel Admin'])

@section('title', 'Riwayat Transaksi — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="space-y-1">
        <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Riwayat Transaksi
        </h1>
        <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55]">
            Telusuri seluruh catatan pesanan dan pembayaran pelanggan Crave House.
        </p>
    </div>

    <button id="toggle-empty-preview" type="button" class="ch-btn-secondary h-[44px] px-4 text-[14px] shrink-0 cursor-pointer">
        Pratinjau Hasil Kosong
    </button>
</header>

{{-- TABEL RIWAYAT TRANSAKSI --}}
<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    {{-- JUMLAH DAN TOTAL TRANSAKSI --}}
    <div class="px-5 py-3.5 sm:px-6 bg-[#FAF0DC]/50 border-b border-[#E3D8C9] flex flex-wrap items-center justify-between gap-2 text-[14px]">
        <span id="riwayat-count-label" class="font-semibold text-[#665C55]">
            3 transaksi ditemukan
        </span>

        <span class="font-semibold text-[#69110D]">
            Total: <span id="riwayat-sum-label">Rp173.000</span>
        </span>
    </div>

    {{-- TABEL --}}
    <div id="riwayat-table-wrap" class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[780px]">
            <thead>
                <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.29px] text-[#665C55] uppercase">
                    <th class="px-6 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5">Kasir</th>
                    <th class="px-4 py-3.5">Tipe &amp; Pelanggan</th>
                    <th class="px-4 py-3.5">Metode</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody id="riwayat-tbody" class="divide-y divide-[#E3D8C9] text-[15px] text-[#26211F]"></tbody>
        </table>
    </div>

    {{-- EMPTY STATE --}}
    <div id="riwayat-empty-state" class="hidden py-14 px-6 text-center space-y-3">
        <div class="w-14 h-14 mx-auto rounded-full bg-[#FAF0DC] border border-[#E3D8C9] flex items-center justify-center">
            <img src="{{ asset('assets/figma/eab72d087ffd70d8.svg') }}" alt="" class="w-6 h-6">
        </div>

        <div class="space-y-1">
            <h2 class="font-display font-bold text-[20px] text-[#69110D]">
                Tidak Ada Transaksi Ditemukan
            </h2>

            <p class="text-[14.5px] text-[#665C55] max-w-[380px] mx-auto">
                Belum ada catatan transaksi yang dapat ditampilkan.
            </p>
        </div>

        <button id="riwayat-empty-reset" type="button" class="ch-btn-secondary h-[42px] px-5 text-[14px] cursor-pointer">
            Tampilkan Semua Transaksi
        </button>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;

    const tbody = document.getElementById('riwayat-tbody');
    const tableWrap = document.getElementById('riwayat-table-wrap');
    const emptyState = document.getElementById('riwayat-empty-state');

    const countLabel = document.getElementById('riwayat-count-label');
    const sumLabel = document.getElementById('riwayat-sum-label');

    const previewEmptyBtn = document.getElementById('toggle-empty-preview');
    const emptyResetBtn = document.getElementById('riwayat-empty-reset');

    let forceEmpty = false;

    // MENAMPILKAN SEMUA RIWAYAT TRANSAKSI
    function render() {
        const state = store.load();

        // Tidak menggunakan Search atau Filter
        const filtered = forceEmpty
            ? []
            : [...state.transactions].reverse();

        const totalSum = filtered.reduce(
            (acc, tx) => acc + (Number(tx.total) || 0),
            0
        );

        countLabel.textContent = `${filtered.length} transaksi ditemukan`;
        sumLabel.textContent = store.formatRp(totalSum);

        // EMPTY STATE
        if (filtered.length === 0) {
            tableWrap.classList.add('hidden');
            emptyState.classList.remove('hidden');
            return;
        }

        tableWrap.classList.remove('hidden');
        emptyState.classList.add('hidden');

        // MENAMPILKAN DATA TABEL
        tbody.innerHTML = filtered.map((tx) => {
            const payBadge = tx.paymentMethod === 'Tunai'
                ? `<span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#DCFCE7] text-[#166534]">
                       Tunai
                   </span>`
                : `<span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEEDB] text-[#442C00]">
                       Non-tunai
                   </span>`;

            const customer = tx.customerName
                ? ` • ${store.escapeHtml(tx.customerName)}`
                : '';

            return `
                <tr class="hover:bg-[#FAF0DC]/45 transition-colors">

                    <td class="px-6 py-4 font-mono font-semibold text-[#69110D]">
                        ${store.escapeHtml(tx.code)}
                    </td>

                    <td class="px-4 py-4 text-[#665C55]">
                        ${store.escapeHtml(tx.timeLabel)}
                    </td>

                    <td class="px-4 py-4 font-medium">
                        ${store.escapeHtml(tx.cashier)}
                    </td>

                    <td class="px-4 py-4">
                        ${store.escapeHtml(tx.orderType)}${customer}
                    </td>

                    <td class="px-4 py-4">
                        ${payBadge}
                    </td>

                    <td class="px-4 py-4 font-semibold">
                        ${store.formatRp(tx.total)}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">

                            <a href="/transaksi/${encodeURIComponent(tx.code)}?from=admin"
                               class="h-[36px] px-3 rounded-[9px] border border-[#897B70] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">

                                <img src="/assets/figma/1eac05bbac0e85d7.svg" alt="" class="w-4 h-4">

                                <span>Detail</span>
                            </a>

                            <a href="/struk/${encodeURIComponent(tx.code)}?from=admin"
                               class="h-[36px] px-3 rounded-[9px] border border-[#E3D8C9] bg-[#FAF0DC]/65 hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">

                                <span>Struk</span>
                            </a>

                        </div>
                    </td>

                </tr>
            `;
        }).join('');
    }

    // RESET PREVIEW EMPTY STATE
    function resetAll() {
        forceEmpty = false;

        previewEmptyBtn.textContent = 'Pratinjau Hasil Kosong';

        render();
    }

    // TOMBOL PRATINJAU HASIL KOSONG
    previewEmptyBtn.addEventListener('click', () => {
        forceEmpty = !forceEmpty;

        previewEmptyBtn.textContent = forceEmpty
            ? 'Tampilkan Data'
            : 'Pratinjau Hasil Kosong';

        render();
    });

    // TOMBOL TAMPILKAN SEMUA TRANSAKSI
    emptyResetBtn.addEventListener('click', resetAll);

    // TAMPILKAN DATA SAAT HALAMAN DIBUKA
    render();
});
</script>
@endpush
