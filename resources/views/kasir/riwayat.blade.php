@extends('layouts.panel', ['role' => 'kasir', 'active' => 'riwayat', 'subtitle' => 'Panel Kasir'])

@section('title', 'Riwayat Transaksi Kasir — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="space-y-1">
        <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Riwayat Transaksi
        </h1>
        <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55]">
            Daftar pesanan dan pembayaran yang telah Anda proses pada shift ini.
        </p>
    </div>

    <a href="{{ route('kasir.pesanan') }}" class="ch-btn-primary h-[46px] px-5 inline-flex items-center justify-center gap-2 text-[15px] shrink-0">
        <img src="{{ asset('assets/figma/a79cc19d44c9b5e3.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Pesanan Baru</span>
    </a>
</header>

<section class="ch-card p-4 sm:p-5">
    <div class="grid grid-cols-1 md:grid-cols-[1fr_190px_190px_auto] gap-3 items-center">
        <div class="relative">
            <img src="{{ asset('assets/figma/e350b4f88b8cb0f8.svg') }}" alt="" class="w-[19px] h-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
            <input id="kasir-rw-search" type="search" placeholder="Cari kode transaksi atau pelanggan..."
                   class="ch-input w-full h-[46px] pl-11 pr-4 text-[15px]">
        </div>

        <input id="kasir-rw-date" type="date" aria-label="Filter tanggal" class="ch-input w-full h-[46px] px-4 text-[15px]">

        <div class="relative">
            <select id="kasir-rw-pay" class="ch-input w-full h-[46px] pl-4 pr-10 text-[15px] appearance-none cursor-pointer">
                <option value="all">Semua Metode</option>
                <option value="Tunai">Tunai</option>
                <option value="Non-tunai">Non-tunai</option>
            </select>
            <img src="{{ asset('assets/figma/90718fb791e45ed9.svg') }}" alt="" class="w-4 h-4 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
        </div>

        <button id="kasir-rw-reset" type="button" class="ch-btn-secondary h-[46px] px-4 inline-flex items-center justify-center gap-2 text-[14.5px] cursor-pointer">
            <img src="{{ asset('assets/figma/eab72d087ffd70d8.svg') }}" alt="" class="w-4 h-4">
            <span>Reset</span>
        </button>
    </div>
</section>

<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <div class="px-5 py-3.5 sm:px-6 bg-[#FAF0DC]/50 border-b border-[#E3D8C9] flex flex-wrap items-center justify-between gap-2 text-[14px]">
        <span id="kasir-rw-count" class="font-semibold text-[#665C55]">3 transaksi</span>
        <span class="font-semibold text-[#69110D]">Total Shift: <span id="kasir-rw-sum">Rp173.000</span></span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[720px]">
            <thead>
                <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.29px] text-[#665C55] uppercase">
                    <th class="px-6 py-3.5">Kode</th>
                    <th class="px-4 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5">Tipe &amp; Pelanggan</th>
                    <th class="px-4 py-3.5">Metode</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="kasir-rw-tbody" class="divide-y divide-[#E3D8C9] text-[15px] text-[#26211F]"></tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const searchEl = document.getElementById('kasir-rw-search');
    const dateEl = document.getElementById('kasir-rw-date');
    const payEl = document.getElementById('kasir-rw-pay');
    const tbody = document.getElementById('kasir-rw-tbody');
    const countEl = document.getElementById('kasir-rw-count');
    const sumEl = document.getElementById('kasir-rw-sum');

    function render() {
        const state = store.load();
        const q = searchEl.value.trim().toLowerCase();
        const d = dateEl.value;
        const p = payEl.value;

        const list = [...state.transactions].reverse().filter((tx) => {
            const matchQ = tx.code.toLowerCase().includes(q) || (tx.customerName || '').toLowerCase().includes(q);
            const matchD = !d || tx.date === d;
            const matchP = p === 'all' || tx.paymentMethod === p;
            return matchQ && matchD && matchP;
        });

        const sum = list.reduce((acc, tx) => acc + (Number(tx.total) || 0), 0);
        countEl.textContent = `${list.length} transaksi ditemukan`;
        sumEl.textContent = store.formatRp(sum);

        if (list.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-[#665C55]">Belum ada transaksi yang sesuai filter.</td></tr>';
            return;
        }

        tbody.innerHTML = list.map((tx) => {
            const payBadge = tx.paymentMethod === 'Tunai'
                ? '<span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#DCFCE7] text-[#166534]">Tunai</span>'
                : '<span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEEDB] text-[#442C00]">Non-tunai</span>';
            const customer = tx.customerName ? ` • ${store.escapeHtml(tx.customerName)}` : '';

            return `
                <tr class="hover:bg-[#FAF0DC]/45 transition-colors">
                    <td class="px-6 py-4 font-mono font-semibold text-[#69110D]">${store.escapeHtml(tx.code)}</td>
                    <td class="px-4 py-4 text-[#665C55]">${store.escapeHtml(tx.timeLabel)}</td>
                    <td class="px-4 py-4">${store.escapeHtml(tx.orderType)}${customer}</td>
                    <td class="px-4 py-4">${payBadge}</td>
                    <td class="px-4 py-4 font-semibold">${store.formatRp(tx.total)}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/transaksi/${encodeURIComponent(tx.code)}?from=kasir"
                               class="h-[36px] px-3 rounded-[9px] border border-[#897B70] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">
                                <img src="/assets/figma/1eac05bbac0e85d7.svg" alt="" class="w-4 h-4">
                                <span>Detail</span>
                            </a>
                            <a href="/struk/${encodeURIComponent(tx.code)}?from=kasir"
                               class="h-[36px] px-3 rounded-[9px] border border-[#E3D8C9] bg-[#FAF0DC]/65 hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">
                                <span>Struk</span>
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    [searchEl, dateEl, payEl].forEach((el) => el.addEventListener('input', render));
    document.getElementById('kasir-rw-reset').addEventListener('click', () => {
        searchEl.value = '';
        dateEl.value = '';
        payEl.value = 'all';
        render();
    });

    render();
});
</script>
@endpush
