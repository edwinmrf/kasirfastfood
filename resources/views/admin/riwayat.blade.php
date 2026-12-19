
@extends('layouts.panel', ['role' => 'admin', 'active' => 'riwayat', 'subtitle' => 'Panel Admin'])

@section('title', 'Riwayat Transaksi — Crave House')

@section('content')

<header>
    <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">
        Riwayat Transaksi
    </h1>
</header>

@if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- CARD SEARCH DAN FILTER --}}
<section
    class="mb-3"
    style="
        display: block;
        width: 100%;
        background: #FFFCF7 !important;
        border: 1px solid #E3D8C9 !important;
        border-radius: 12px;
        padding: 14px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    "
>
    <div
        style="display: grid; grid-template-columns: minmax(0, 2.2fr) minmax(150px, 0.9fr) minmax(165px, 1fr) auto; gap: 12px; align-items: center;"
    >
        {{-- Search kode pesanan --}}
        <input
            id="admin-rw-search"
            type="search"
            placeholder="Cari kode pesanan (mis. CH-000001)..."
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-4 text-sm text-[#3A2D25] placeholder:text-[#94877B] focus:border-[#A51D24] focus:outline-none"
        >

        {{-- Filter tanggal --}}
        <input
            id="admin-rw-date"
            type="date"
            aria-label="Filter tanggal"
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-3 text-sm text-[#3A2D25] focus:border-[#A51D24] focus:outline-none"
        >

        {{-- Filter pembayaran --}}
        <select
            id="admin-rw-pay"
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-3 text-sm text-[#3A2D25] focus:border-[#A51D24] focus:outline-none cursor-pointer"
        >
            <option value="all">Semua Pembayaran</option>
            <option value="Tunai">Tunai</option>
            <option value="Non-tunai">Non-tunai</option>
        </select>

        {{-- Reset --}}
        <button
            id="admin-rw-reset"
            type="button"
            class="h-[42px] rounded-lg border border-[#D8CABC] bg-white px-4 inline-flex items-center justify-center gap-2 text-sm font-semibold text-[#69110D] hover:bg-[#FAF0DC] whitespace-nowrap cursor-pointer"
        >
            <span>↻</span>
            <span>Reset</span>
        </button>
    </div>
</section>

{{-- TABEL TRANSAKSI --}}
<section class="ch-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                <tr>
                    <th class="px-3 py-3">Kode</th>
                    <th class="px-3 py-3">Waktu</th>
                    <th class="px-3 py-3">Kasir</th>
                    <th class="px-3 py-3">Tipe</th>
                    <th class="px-3 py-3">Pembayaran</th>
                    <th class="px-3 py-3 text-right">Total</th>
                    <th class="px-3 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody
                id="admin-rw-tbody"
                class="divide-y divide-[#E3D8C9] text-sm"
            ></tbody>
        </table>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = @json($craveServerState);

    const searchEl = document.getElementById('admin-rw-search');
    const dateEl = document.getElementById('admin-rw-date');
    const payEl = document.getElementById('admin-rw-pay');
    const tbody = document.getElementById('admin-rw-tbody');
    const resetEl = document.getElementById('admin-rw-reset');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (char) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function formatRp(value) {
        return 'Rp' + new Intl.NumberFormat('id-ID').format(
            Number(value) || 0
        );
    }

    function render() {
        const q = searchEl.value.trim().toLowerCase();
        const d = dateEl.value;
        const p = payEl.value;

        const list = [...(state.transactions || [])]
            .reverse()
            .filter((tx) => {
                const matchQ = (tx.code || '').toLowerCase().includes(q);
                const matchD = !d || tx.date === d;
                const matchP = p === 'all' || tx.paymentMethod === p;

                return matchQ && matchD && matchP;
            });

        if (list.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-[#665C55]">
                        Tidak ada transaksi yang sesuai.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = list.map((tx) => {
            const payBadge = tx.paymentMethod === 'Tunai'
                ? `<span class="inline-flex items-center rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-semibold text-[#166534]">Tunai</span>`
                : `<span class="inline-flex items-center rounded-full bg-[#FFEEDB] px-3 py-1 text-xs font-semibold text-[#442C00]">Non-tunai</span>`;

            return `
                <tr class="hover:bg-[#FCF6EA]">
                    <td class="px-3 py-3.5 font-semibold text-[#69110D]">
                        ${escapeHtml(tx.code)}
                    </td>

                    <td class="px-3 py-3.5 whitespace-nowrap text-[#665C55]">
                        ${escapeHtml(tx.timeLabel)}
                    </td>

                    <td class="px-3 py-3.5">
                        ${escapeHtml(tx.cashier)}
                    </td>

                    <td class="px-3 py-3.5">
                        ${escapeHtml(tx.orderType)}
                    </td>

                    <td class="px-3 py-3.5">
                        ${payBadge}
                    </td>

                    <td class="px-3 py-3.5 text-right font-semibold whitespace-nowrap">
                        ${formatRp(tx.total)}
                    </td>

                    <td class="px-3 py-3.5">
                        <div class="flex justify-end gap-2">
                            <a
                                href="/transaksi/${encodeURIComponent(tx.code)}"
                                class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]"
                            >
                                Detail
                            </a>

                            <a
                                href="/struk/${encodeURIComponent(tx.code)}"
                                class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]"
                            >
                                Struk
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    [searchEl, dateEl, payEl].forEach((el) => {
        el.addEventListener('input', render);
        el.addEventListener('change', render);
    });

    resetEl.addEventListener('click', () => {
        searchEl.value = '';
        dateEl.value = '';
        payEl.value = 'all';
        render();
    });

    render();
});
</script>
@endpush
