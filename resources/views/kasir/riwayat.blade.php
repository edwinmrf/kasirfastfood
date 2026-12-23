@extends('layouts.panel', ['role' => 'kasir', 'active' => 'riwayat', 'subtitle' => 'Panel Kasir'])

@section('title', 'Riwayat Transaksi Kasir — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="space-y-1">
        <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Riwayat Transaksi
        </h1>
    </div>

    <a href="{{ route('kasir.pesanan') }}" class="ch-btn-primary h-[46px] px-5 inline-flex items-center justify-center gap-2 text-[15px] shrink-0">
        <img src="{{ asset('assets/figma/a79cc19d44c9b5e3.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Pesanan Baru</span>
    </a>
</header>

<section class="ch-card p-4 sm:p-5">
    <form method="GET" action="{{ route('kasir.riwayat') }}" class="grid grid-cols-1 md:grid-cols-[1fr_190px_190px_auto] gap-3 items-center">
        <div class="relative">
            <img src="{{ asset('assets/figma/e350b4f88b8cb0f8.svg') }}" alt="" class="w-[19px] h-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari kode transaksi atau pelanggan..."
                   class="ch-input w-full h-[46px] pl-11 pr-4 text-[15px]">
        </div>

        <input type="date" name="date" value="{{ $date }}" aria-label="Filter tanggal" onchange="this.form.submit()" class="ch-input w-full h-[46px] px-4 text-[15px]">

        <div class="relative">
            <select name="payment_method" onchange="this.form.submit()" class="ch-input w-full h-[46px] pl-4 pr-10 text-[15px] appearance-none cursor-pointer">
                <option value="">Semua Metode</option>
                <option value="cash" @selected($paymentMethod === 'cash')>Tunai</option>
                <option value="non_cash" @selected($paymentMethod === 'non_cash')>Non-tunai</option>
            </select>
            <img src="{{ asset('assets/figma/90718fb791e45ed9.svg') }}" alt="" class="w-4 h-4 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
        </div>

        <a href="{{ route('kasir.riwayat') }}" class="ch-btn-secondary h-[46px] px-4 inline-flex items-center justify-center gap-2 text-[14.5px]">
            <img src="{{ asset('assets/figma/eab72d087ffd70d8.svg') }}" alt="" class="w-4 h-4">
            <span>Reset</span>
        </a>
    </form>
</section>

<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <div class="px-5 py-3.5 sm:px-6 bg-[#FAF0DC]/50 border-b border-[#E3D8C9] flex flex-wrap items-center justify-between gap-2 text-[14px]">
        <span class="font-semibold text-[#665C55]">{{ $orders->total() }} transaksi ditemukan</span>
        <span class="font-semibold text-[#69110D]">Total Shift: <span>Rp{{ number_format($totalAmount, 0, ',', '.') }}</span></span>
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
            <tbody class="divide-y divide-[#E3D8C9] text-[15px] text-[#26211F]">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#FAF0DC]/45 transition-colors">
                        <td class="px-6 py-4 font-mono font-semibold text-[#69110D]">{{ $order->order_code }}</td>
                        <td class="px-4 py-4 text-[#665C55] whitespace-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-4">
                            {{ $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away' }}{{ $order->customer_name ? ' • '.$order->customer_name : '' }}
                        </td>
                        <td class="px-4 py-4">
                            @if ($order->payment_method === 'cash')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#DCFCE7] text-[#166534]">Tunai</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEEDB] text-[#442C00]">Non-tunai</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 font-semibold whitespace-nowrap">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('transaksi.detail', ['order' => $order->order_code]) }}"
                                   class="h-[36px] px-3 rounded-[9px] border border-[#897B70] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">
                                    <img src="{{ asset('assets/figma/1eac05bbac0e85d7.svg') }}" alt="" class="w-4 h-4">
                                    <span>Detail</span>
                                </a>
                                <a href="{{ route('struk.show', ['order' => $order->order_code]) }}"
                                   class="h-[36px] px-3 rounded-[9px] border border-[#E3D8C9] bg-[#FAF0DC]/65 hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">
                                    <span>Struk</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-[#665C55]">Belum ada transaksi yang sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#E3D8C9] px-5 py-3">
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
