@extends('layouts.panel', ['role' => 'admin', 'active' => 'riwayat', 'subtitle' => 'Panel Admin'])

@section('title', 'Riwayat Transaksi — Crave House')

@section('content')
<header>
    <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">Riwayat Transaksi</h1>
    <p class="mt-1 text-[15px] text-[#665C55]">Tinjau seluruh transaksi yang tercatat.</p>
</header>

@if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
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

<section class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <article class="ch-card p-5">
        <p class="text-sm font-semibold text-[#665C55]">Jumlah Transaksi</p>
        <p class="mt-2 font-display text-[28px] font-bold text-[#69110D]">{{ number_format($transactionCount, 0, ',', '.') }}</p>
    </article>
    <article class="ch-card p-5">
        <p class="text-sm font-semibold text-[#665C55]">Total Nilai Transaksi</p>
        <p class="mt-2 font-display text-[28px] font-bold text-[#69110D]">Rp{{ number_format($transactionTotal, 0, ',', '.') }}</p>
    </article>
</section>

<section class="ch-card overflow-hidden">
    <form method="GET" action="{{ route('admin.riwayat') }}" class="flex flex-col sm:flex-row sm:items-end gap-3 border-b border-[#E3D8C9] bg-[#FFFCF7] p-4">
        <div class="grid flex-1 grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="block text-sm font-semibold text-[#665C55]">
                Tanggal
                <input type="date" name="date" value="{{ $filters['date'] }}" class="mt-1 block w-full rounded-lg border border-[#D8CABC] bg-white px-3 py-2 text-sm text-[#3A2D25]">
            </label>
            <label class="block text-sm font-semibold text-[#665C55]">
                Metode Pembayaran
                <select name="payment_method" class="mt-1 block w-full rounded-lg border border-[#D8CABC] bg-white px-3 py-2 text-sm text-[#3A2D25]">
                    <option value="">Semua metode</option>
                    <option value="cash" @selected($filters['payment_method'] === 'cash')>Tunai</option>
                    <option value="non_cash" @selected($filters['payment_method'] === 'non_cash')>Non-tunai</option>
                </select>
            </label>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="ch-btn-primary h-[42px] px-5">Terapkan</button>
            <a href="{{ route('admin.riwayat') }}" class="inline-flex h-[42px] items-center rounded-lg border border-[#D8CABC] bg-white px-4 text-sm font-semibold text-[#665C55] hover:bg-[#FAF0DC]">Reset</a>
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Waktu</th>
                    <th class="px-5 py-3">Kasir</th>
                    <th class="px-5 py-3">Tipe</th>
                    <th class="px-5 py-3">Pembayaran</th>
                    <th class="px-5 py-3 text-right">Total</th>
                    <th class="px-5 py-3 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E3D8C9] text-sm">
                @forelse ($orders as $order)
                    <tr class="hover:bg-[#FCF6EA]">
                        <td class="px-5 py-4 font-semibold text-[#69110D]">{{ $order->order_code }}</td>
                        <td class="px-5 py-4 whitespace-nowrap text-[#665C55]">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">{{ $order->cashier->name }}</td>
                        <td class="px-5 py-4">{{ $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away' }}</td>
                        <td class="px-5 py-4">{{ $order->payment_method === 'cash' ? 'Tunai' : 'Non-tunai' }}</td>
                        <td class="px-5 py-4 text-right font-semibold whitespace-nowrap">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('transaksi.detail', ['order' => $order->order_code]) }}" class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]">Detail</a>
                                <a href="{{ route('struk.show', ['order' => $order->order_code]) }}" class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]">Struk</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-12 text-center text-[#665C55]">Tidak ada transaksi yang sesuai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($orders->hasPages())
        <div class="border-t border-[#E3D8C9] px-5 py-4">{{ $orders->links() }}</div>
    @endif
</section>
@endsection
