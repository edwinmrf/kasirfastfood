@extends('layouts.centered')

@section('title', 'Status Akun — Crave House')

@section('content')
<div class="w-full max-w-[760px] flex flex-col items-center gap-6">
    <main class="w-full bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] overflow-hidden shadow-[0_5px_10px_rgba(0,0,0,0.22)]">
        <div class="h-[18.75px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="px-5 py-8 sm:px-12 sm:py-10 flex flex-col items-center gap-6 text-center">
            <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}"
                 alt="Crave House — Good Food. Great Mood."
                 class="w-[93.75px] h-[93.75px] rounded-[12px] object-cover shadow-[0_1.17px_2.34px_rgba(0,0,0,0.05)]">

            <div class="bg-[#FAF0DC] border border-[#E3D8C9] rounded-[12px] p-1.5 inline-flex items-center gap-2">
                <button id="tab-pending" type="button"
                        class="px-5 h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer">
                    Menunggu Persetujuan
                </button>
                <button id="tab-inactive" type="button"
                        class="px-5 h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer">
                    Nonaktif
                </button>
            </div>

            <section id="panel-pending" class="space-y-3.5 max-w-[460px]">
                <x-badge variant="warning">
                    <img src="{{ asset('assets/figma/1e2e414c5f0b61f6.svg') }}" alt="" class="w-4 h-4">
                    <span>Menunggu Persetujuan</span>
                </x-badge>
                <h1 class="font-display font-bold text-[26px] sm:text-[28px] leading-[1.25] tracking-[-0.18px] text-[#69110D]">
                    Akun Anda Belum Disetujui
                </h1>
                <p class="text-[16.4px] leading-[23.4px] text-[#665C55]">
                    Pendaftaran akun kasir untuk <strong id="status-email-pending" class="text-[#26211F]">raka@cravehouse.id</strong> telah kami terima. Silakan hubungi Admin restoran untuk mengaktifkan akses kasir Anda sebelum masuk.
                </p>
            </section>

            <section id="panel-inactive" class="hidden space-y-3.5 max-w-[460px]">
                <x-badge variant="error">
                    <img src="{{ asset('assets/figma/c0df3d122e368dcf.svg') }}" alt="" class="w-4 h-4">
                    <span>Akun Nonaktif</span>
                </x-badge>
                <h1 class="font-display font-bold text-[26px] sm:text-[28px] leading-[1.25] tracking-[-0.18px] text-[#69110D]">
                    Akun Anda Sedang Dinonaktifkan
                </h1>
                <p class="text-[16.4px] leading-[23.4px] text-[#665C55]">
                    Akses kasir untuk <strong id="status-email-inactive" class="text-[#26211F]">dina@cravehouse.id</strong> sedang dinonaktifkan oleh Admin restoran. Hubungi Admin bila Anda membutuhkan akses kembali.
                </p>
            </section>

            <a href="{{ route('login') }}" class="ch-btn-primary w-full h-[51.5px] flex items-center justify-center gap-2.5 text-[16.4px]">
                <img src="{{ asset('assets/figma/55cecced07fac108.svg') }}" alt="" class="w-[21px] h-[21px]">
                <span>Kembali ke Login</span>
            </a>
        </div>
    </main>

    <p class="font-semibold text-[14px] tracking-[0.29px] text-[#665C55] text-center">
        Crave House — Good Food. Great Mood.
    </p>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = window.CraveStore.load();
    const params = new URLSearchParams(window.location.search);
    const initialTab = params.get('tab') === 'inactive' ? 'inactive' : 'pending';

    const email = state.lastStatusEmail || 'raka@cravehouse.id';
    document.getElementById('status-email-pending').textContent = email;
    document.getElementById('status-email-inactive').textContent = email;

    const tabPending = document.getElementById('tab-pending');
    const tabInactive = document.getElementById('tab-inactive');
    const panelPending = document.getElementById('panel-pending');
    const panelInactive = document.getElementById('panel-inactive');

    function setTab(tab) {
        const isPending = tab === 'pending';
        panelPending.classList.toggle('hidden', !isPending);
        panelInactive.classList.toggle('hidden', isPending);

        tabPending.className = 'px-5 h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer ' +
            (isPending ? 'bg-[#FFFCF7] text-[#69110D] shadow-[0_1.17px_1.17px_rgba(0,0,0,0.05)]' : 'text-[#665C55] hover:text-[#26211F]');
        tabInactive.className = 'px-5 h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer ' +
            (!isPending ? 'bg-[#FFFCF7] text-[#69110D] shadow-[0_1.17px_1.17px_rgba(0,0,0,0.05)]' : 'text-[#665C55] hover:text-[#26211F]');
    }

    tabPending.addEventListener('click', () => setTab('pending'));
    tabInactive.addEventListener('click', () => setTab('inactive'));
    setTab(initialTab);
});
</script>
@endpush
