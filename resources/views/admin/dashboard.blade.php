
@extends('layouts.panel')

@section('title', 'Dashboard Admin - Crave House')

@php
    $role = 'admin';
    $active = 'dashboard';
    $subtitle = 'Panel Admin';
@endphp

@section('content')

    {{-- HEADER DASHBOARD --}}
    <div class="flex items-center justify-between gap-4 mb-5">
        <h1 class="text-2xl font-bold text-[#69110D]">
            Dashboard Admin
        </h1>

        <a href="{{ route('admin.menu') }}"
           class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-[#B50B1A] text-white font-semibold hover:bg-[#950A16] transition-colors">
            Kelola Menu
        </a>
    </div>


    {{-- EMPAT KARTU STATISTIK --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">

        {{-- TOTAL MENU --}}
        <div class="ch-card flex flex-col justify-center"
             style="min-height: 100px; padding: 14px;">

            <div class="flex items-center justify-between gap-2">
                <p class="text-[#665C55]"
                   style="font-size: 13px;">
                    Total Menu
                </p>

                <span class="flex items-center justify-center rounded-md bg-[#FFF0DC] text-[#854D0E]"
                      style="width: 25px; height: 25px; font-size: 13px;">
                    ▣
                </span>
            </div>

            <h2 class="font-bold text-[#69110D] mt-2"
                style="font-size: 21px; line-height: 1.2;">
                {{ $menuCount }}
            </h2>

            <p class="text-[#665C55] mt-1"
               style="font-size: 11px;">
                {{ $availableMenuCount }} tersedia, {{ $menuCount - $availableMenuCount }} habis
            </p>
        </div>


        {{-- KASIR AKTIF --}}
        <div class="ch-card flex flex-col justify-center"
             style="min-height: 100px; padding: 14px;">

            <div class="flex items-center justify-between gap-2">
                <p class="text-[#665C55]"
                   style="font-size: 13px;">
                    Kasir Aktif
                </p>

                <span class="flex items-center justify-center rounded-md bg-[#E3F9EA] text-green-700"
                      style="width: 25px; height: 25px; font-size: 13px;">
                    ♧
                </span>
            </div>

            <h2 class="font-bold text-green-700 mt-2"
                style="font-size: 21px; line-height: 1.2;">
                {{ $activeCashierCount }}
            </h2>

            <p class="text-[#665C55] mt-1"
               style="font-size: 11px;">
                {{ $pendingCashierCount }} menunggu persetujuan
            </p>
        </div>


        {{-- PESANAN HARI INI --}}
        <div class="ch-card flex flex-col justify-center"
             style="min-height: 100px; padding: 14px;">

            <div class="flex items-center justify-between gap-2">
                <p class="text-[#665C55]"
                   style="font-size: 13px;">
                    Pesanan Hari Ini
                </p>

                <span class="flex items-center justify-center rounded-md bg-[#FFE9E9] text-[#B50B1A]"
                      style="width: 25px; height: 25px; font-size: 13px;">
                    ▤
                </span>
            </div>

            <h2 class="font-bold text-[#69110D] mt-2"
                style="font-size: 21px; line-height: 1.2;">
                {{ $todayOrderCount }}
            </h2>

            <p class="text-[#665C55] mt-1"
               style="font-size: 11px;">
                {{ now()->format('d/m/Y') }}
            </p>
        </div>


        {{-- PENJUALAN HARI INI --}}
        <div class="ch-card flex flex-col justify-center"
             style="min-height: 100px; padding: 14px;">

            <div class="flex items-center justify-between gap-2">
                <p class="text-[#665C55]"
                   style="font-size: 13px;">
                    Penjualan Hari Ini
                </p>

                <span class="flex items-center justify-center rounded-md bg-[#FFF0DC] text-[#854D0E]"
                      style="width: 25px; height: 25px; font-size: 13px;">
                    ▧
                </span>
            </div>

            <h2 class="font-bold text-[#69110D] mt-2"
                style="font-size: 21px; line-height: 1.2;">
                Rp{{ number_format($todaySales, 0, ',', '.') }}
            </h2>

            <p class="text-[#665C55] mt-1"
               style="font-size: 11px;">
                Total transaksi selesai
            </p>
        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}
    <section>

        <div class="flex items-center justify-between gap-4 mb-4">

            <h2 class="text-xl font-bold text-[#69110D]">
                Transaksi Terbaru
            </h2>

            <a href="{{ route('admin.riwayat') }}"
               class="text-[#B50B1A] font-semibold text-sm hover:underline whitespace-nowrap">
                Lihat semua riwayat →
            </a>

        </div>


        {{-- TABEL TRANSAKSI --}}
        <div class="ch-card overflow-hidden">

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead class="bg-[#FAF0DC]">
                        <tr class="text-sm font-semibold text-[#665C55]">

                            <th class="px-5 py-4">KODE</th>
                            <th class="px-5 py-4">WAKTU</th>
                            <th class="px-5 py-4">KASIR</th>
                            <th class="px-5 py-4">TIPE</th>
                            <th class="px-5 py-4">PEMBAYARAN</th>
                            <th class="px-5 py-4 text-right">TOTAL</th>

                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E3D8C9] text-sm">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-[#FCF6EA]">
                                <td class="px-5 py-4 font-semibold text-[#69110D]">
                                    <a href="{{ route('transaksi.detail', ['order' => $order->order_code]) }}" class="hover:underline">
                                        {{ $order->order_code }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 text-[#665C55] whitespace-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-5 py-4">{{ $order->cashier->name }}</td>
                                <td class="px-5 py-4">{{ $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away' }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-block rounded-full {{ $order->payment_method === 'cash' ? 'bg-[#DCFCE7] text-green-800' : 'bg-[#FEF3C7] text-[#854D0E]' }} px-3 py-1 text-xs font-semibold">
                                        {{ $order->payment_method === 'cash' ? 'Tunai' : 'Non-tunai' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right font-semibold whitespace-nowrap">
                                    Rp{{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-[#665C55]">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>

    </section>

@endsection
