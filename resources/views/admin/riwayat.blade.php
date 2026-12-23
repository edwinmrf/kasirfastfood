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
<section class="ch-card p-3.5">
    <form method="GET" action="{{ route('admin.riwayat') }}" class="grid grid-cols-1 md:grid-cols-[minmax(0,2.2fr)_minmax(150px,0.9fr)_minmax(165px,1fr)_auto] gap-3 items-center">
        <input
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari kode pesanan (mis. CH-000001)..."
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-4 text-sm text-[#3A2D25] placeholder:text-[#94877B] focus:border-[#A51D24] focus:outline-none"
        >

        <input
            type="date"
            name="date"
            value="{{ $date }}"
            aria-label="Filter tanggal"
            onchange="this.form.submit()"
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-3 text-sm text-[#3A2D25] focus:border-[#A51D24] focus:outline-none"
        >

        <select
            name="payment_method"
            onchange="this.form.submit()"
            class="h-[42px] w-full min-w-0 rounded-lg border border-[#D8CABC] bg-white px-3 text-sm text-[#3A2D25] focus:border-[#A51D24] focus:outline-none cursor-pointer"
        >
            <option value="">Semua Pembayaran</option>
            <option value="cash" @selected($paymentMethod === 'cash')>Tunai</option>
            <option value="non_cash" @selected($paymentMethod === 'non_cash')>Non-tunai</option>
        </select>

        <a
            href="{{ route('admin.riwayat') }}"
            class="h-[42px] rounded-lg border border-[#D8CABC] bg-white px-4 inline-flex items-center justify-center gap-2 text-sm font-semibold text-[#69110D] hover:bg-[#FAF0DC] whitespace-nowrap"
        >
            <span>↻</span>
            <span>Reset</span>
        </a>
    </form>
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

            <tbody class="divide-y divide-[#E3D8C9] text-sm">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#FCF6EA]">
                        <td class="px-3 py-3.5 font-semibold text-[#69110D]">
                            {{ $order->order_code }}
                        </td>

                        <td class="px-3 py-3.5 whitespace-nowrap text-[#665C55]">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td class="px-3 py-3.5">
                            {{ $order->cashier->name ?? '-' }}
                        </td>

                        <td class="px-3 py-3.5">
                            {{ $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away' }}
                        </td>

                        <td class="px-3 py-3.5">
                            @if ($order->payment_method === 'cash')
                                <span class="inline-flex items-center rounded-full bg-[#DCFCE7] px-3 py-1 text-xs font-semibold text-[#166534]">Tunai</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-[#FFEEDB] px-3 py-1 text-xs font-semibold text-[#442C00]">Non-tunai</span>
                            @endif
                        </td>

                        <td class="px-3 py-3.5 text-right font-semibold whitespace-nowrap">
                            Rp{{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td class="px-3 py-3.5">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('transaksi.detail', ['order' => $order->order_code]) }}"
                                    class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]"
                                >
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-[#665C55]">
                            Tidak ada transaksi yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#E3D8C9] px-4 py-3">
        <p class="text-xs text-[#665C55]">
            Menampilkan {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} transaksi
        </p>

        @if ($orders->hasPages())
            <div class="flex items-center gap-2">
                @if ($orders->onFirstPage())
                    <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">Sebelumnya</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}"
                       class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">Sebelumnya</a>
                @endif

                @for ($page = 1; $page <= $orders->lastPage(); $page++)
                    @if ($page == $orders->currentPage())
                        <span class="rounded-lg bg-[#B5121B] px-3 py-2 text-xs font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $orders->url($page) }}"
                           class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">{{ $page }}</a>
                    @endif
                @endfor

                @if ($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}"
                       class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">Berikutnya</a>
                @else
                    <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">Berikutnya</span>
                @endif
            </div>
        @endif
    </div>
</section>

@endsection
