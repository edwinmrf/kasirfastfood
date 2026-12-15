@extends('layouts.panel', ['role' => 'kasir', 'active' => 'dashboard', 'subtitle' => 'Panel Kasir'])

@section('title', 'Dashboard Kasir — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
        <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">Dashboard Kasir</h1>
        <p class="mt-1 text-[15px] text-[#665C55]">Ringkasan transaksi dan penjualan Anda hari ini.</p>
    </div>
    <a href="{{ route('kasir.pesanan') }}" class="ch-btn-primary h-[46px] px-5 inline-flex items-center justify-center">
        Pesanan Baru
    </a>
</header>

<section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <article class="ch-card p-5">
        <p class="text-[14px] font-semibold text-[#665C55]">Pesanan Hari Ini</p>
        <p class="mt-2 font-display text-[30px] font-bold text-[#69110D]">{{ $todayOrderCount }}</p>
    </article>
    <article class="ch-card p-5">
        <p class="text-[14px] font-semibold text-[#665C55]">Penjualan Hari Ini</p>
        <p class="mt-2 font-display text-[30px] font-bold text-[#69110D]">Rp{{ number_format($todaySales, 0, ',', '.') }}</p>
    </article>
</section>

<section class="ch-card overflow-hidden">
    <div class="flex items-center justify-between gap-3 border-b border-[#E3D8C9] px-5 py-4">
        <h2 class="font-display text-[20px] font-bold text-[#69110D]">Transaksi Terbaru</h2>
        <a href="{{ route('kasir.riwayat') }}" class="text-sm font-semibold text-[#B50B1A] hover:underline">Lihat riwayat</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left">
            <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">Metode</th>
                    <th class="px-5 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E3D8C9] text-sm">
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="px-5 py-4 font-semibold text-[#69110D]">
                            <a href="{{ route('transaksi.detail', ['order' => $order->order_code]) }}" class="hover:underline">{{ $order->order_code }}</a>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-[#665C55]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">{{ $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away' }}</td>
                        <td class="px-5 py-4">{{ $order->payment_method === 'cash' ? 'Tunai' : 'Non-tunai' }}</td>
                        <td class="px-5 py-4 text-right font-semibold">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-[#665C55]">Belum ada transaksi hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
