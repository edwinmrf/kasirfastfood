@extends('layouts.panel', ['role' => 'kasir', 'active' => 'pesanan', 'subtitle' => 'Panel Kasir'])

@section('title', 'Pembayaran Pesanan — Crave House')

@section('content')
<div>
    <a href="{{ route('kasir.pesanan') }}" class="font-semibold text-[#665C55] hover:text-[#B50B1A]">← Kembali ke Pesanan Baru</a>
    <h1 class="mt-3 font-display text-[28px] font-bold text-[#69110D]">Pembayaran Pesanan</h1>
    <p class="mt-1 text-[15px] text-[#665C55]">Periksa rincian dan konfirmasi pembayaran pelanggan.</p>
</div>

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if ($checkout['price_changed'])
    <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
        Harga satu atau beberapa menu berubah. Tinjau harga terbaru dan setujui sebelum menyimpan transaksi.
    </div>
@endif

<div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[1fr_430px]">
    <section class="ch-card overflow-hidden">
        <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
        <div class="space-y-5 p-6">
            <div class="border-b border-[#E3D8C9] pb-4">
                <h2 class="font-display text-[21px] font-bold text-[#69110D]">Ringkasan Pesanan</h2>
                <p class="mt-1 text-sm text-[#665C55]">
                    {{ $checkout['order_type'] === 'dine_in' ? 'Dine In' : 'Take Away' }}
                    · {{ $checkout['customer_name'] ?: 'Pelanggan Umum' }}
                </p>
            </div>
            <div class="divide-y divide-[#E3D8C9]">
                @foreach ($checkout['items'] as $item)
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <div>
                            <p class="font-semibold text-[#26211F]">{{ $item['menu_name'] }} <span class="text-[#665C55]">× {{ $item['quantity'] }}</span></p>
                            <p class="text-sm text-[#665C55]">Rp{{ number_format($item['unit_price'], 0, ',', '.') }} / porsi
                                @if ($item['note'])
                                    · {{ $item['note'] }}
                                @endif
                            </p>
                        </div>
                        <span class="whitespace-nowrap font-semibold text-[#69110D]">Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="flex items-center justify-between border-t border-[#E3D8C9] pt-4">
                <span class="font-semibold">Total Tagihan</span>
                <span class="font-display text-[26px] font-bold text-[#69110D]">Rp{{ number_format($checkout['total_price'], 0, ',', '.') }}</span>
            </div>
        </div>
    </section>

    <form id="payment-form" method="POST" action="{{ route('kasir.pembayaran.store') }}" class="ch-card space-y-5 p-6">
        @csrf
        <input type="hidden" name="checkout_token" value="{{ $checkout['token'] }}">
        <input id="payment-method" type="hidden" name="payment_method" value="{{ old('payment_method', 'cash') }}">
        <h2 class="font-display text-[21px] font-bold text-[#69110D]">Metode Pembayaran</h2>

        <div class="grid grid-cols-2 gap-3">
            <button type="button" data-method="cash" class="payment-method h-12 rounded-xl border-2 px-4 font-semibold">Tunai</button>
            <button type="button" data-method="non_cash" class="payment-method h-12 rounded-xl border-2 px-4 font-semibold">Non-tunai</button>
        </div>

        <div id="cash-fields" class="space-y-4">
            <label class="block text-sm font-semibold text-[#26211F]">
                Nominal Uang Diterima
                <input id="paid-amount" type="number" name="paid_amount" min="{{ $checkout['total_price'] }}" step="1" value="{{ old('paid_amount', $checkout['total_price']) }}" class="ch-input mt-1.5 h-12 w-full px-4 text-lg">
            </label>
            <p class="text-sm text-[#665C55]">Kembalian: <strong id="change-amount" class="text-[#166534]">Rp0</strong></p>
        </div>

        <div id="non-cash-fields" class="hidden space-y-3 rounded-xl border border-[#E3D8C9] bg-[#FFEEDB] p-4">
            <p class="font-semibold text-[#442C00]">Pembayaran non-tunai manual</p>
            <p class="text-sm text-[#665C55]">Pastikan pembayaran sebesar Rp{{ number_format($checkout['total_price'], 0, ',', '.') }} telah diterima.</p>
            <label class="flex items-start gap-2 text-sm text-[#26211F]">
                <input type="checkbox" name="non_cash_confirmed" value="1" @checked(old('non_cash_confirmed')) class="mt-1">
                Saya sudah menerima dan mengonfirmasi pembayaran non-tunai.
            </label>
        </div>

        @if ($checkout['price_changed'])
            <label class="flex items-start gap-2 text-sm text-[#26211F]">
                <input type="checkbox" name="accept_price_changes" value="1" @checked(old('accept_price_changes')) class="mt-1">
                Saya menyetujui harga terbaru pada rincian pesanan ini.
            </label>
        @endif

        <button type="submit" class="ch-btn-primary h-[52px] w-full">Simpan Transaksi</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const total = {{ (int) $checkout['total_price'] }};
    const methodInput = document.getElementById('payment-method');
    const cashFields = document.getElementById('cash-fields');
    const nonCashFields = document.getElementById('non-cash-fields');
    const paidAmount = document.getElementById('paid-amount');
    const changeAmount = document.getElementById('change-amount');

    function updatePaymentMethod(method) {
        methodInput.value = method;
        cashFields.classList.toggle('hidden', method !== 'cash');
        nonCashFields.classList.toggle('hidden', method !== 'non_cash');
        paidAmount.disabled = method !== 'cash';
        document.querySelectorAll('.payment-method').forEach((button) => {
            const active = button.dataset.method === method;
            button.classList.toggle('border-[#B50B1A]', active);
            button.classList.toggle('bg-[#FFEDEB]', active);
            button.classList.toggle('text-[#680008]', active);
            button.classList.toggle('border-[#E3D8C9]', !active);
        });
        updateChange();
    }

    function updateChange() {
        const difference = Number(paidAmount.value || 0) - total;
        changeAmount.textContent = difference >= 0
            ? `Rp${Math.round(difference).toLocaleString('id-ID')}`
            : `Kurang Rp${Math.round(Math.abs(difference)).toLocaleString('id-ID')}`;
    }

    document.querySelectorAll('.payment-method').forEach((button) => {
        button.addEventListener('click', () => updatePaymentMethod(button.dataset.method));
    });
    paidAmount.addEventListener('input', updateChange);
    updatePaymentMethod(methodInput.value);
});
</script>
@endpush
