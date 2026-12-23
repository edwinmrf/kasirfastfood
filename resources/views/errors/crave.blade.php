@extends('layouts.centered')

@section('title', 'Error — Crave House')

@section('content')
@php
    $code = $initialCode ?? '403';
    $serverCopy = [
        '403' => [
            'badge' => 'Error 403 · Akses Ditolak',
            'badgeCls' => 'bg-[#FEF3C7] text-[#854D0E]',
            'title' => 'Anda Tidak Memiliki Akses ke Halaman Ini',
            'desc' => 'Halaman ini hanya tersedia untuk peran tertentu. Silakan kembali ke ruang kerja yang sesuai dengan akun Anda.',
        ],
        '404' => [
            'badge' => 'Error 404 · Halaman Tidak Ditemukan',
            'badgeCls' => 'bg-[#FFEEDB] text-[#442C00]',
            'title' => 'Halaman yang Anda Cari Tidak Ditemukan',
            'desc' => 'Tautan mungkin sudah berubah atau halaman tidak tersedia. Silakan kembali ke workspace Crave House.',
        ],
        '500' => [
            'badge' => 'Error 500 · Gangguan Sistem',
            'badgeCls' => 'bg-[#FFEDEA] text-[#B42318]',
            'title' => 'Terjadi Gangguan Saat Memproses Permintaan',
            'desc' => 'Sistem mengalami kendala sementara. Silakan muat ulang atau kembali ke halaman utama.',
        ],
    ][$code] ?? [
        'badge' => 'Error 403 · Akses Ditolak',
        'badgeCls' => 'bg-[#FEF3C7] text-[#854D0E]',
        'title' => 'Anda Tidak Memiliki Akses ke Halaman Ini',
        'desc' => 'Halaman ini hanya tersedia untuk peran tertentu. Silakan kembali ke ruang kerja yang sesuai dengan akun Anda.',
    ];
@endphp

<div class="w-full max-w-[760px] flex flex-col items-center">
    <main class="w-full bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] overflow-hidden shadow-[0_5px_10px_rgba(0,0,0,0.22)]">
        <div class="h-[18.75px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="px-5 py-8 sm:px-12 sm:py-10 flex flex-col items-center gap-6 text-center">
            <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}"
                 alt="Crave House — Good Food. Great Mood."
                 class="w-[93.75px] h-[93.75px] rounded-[12px] object-cover shadow-[0_1.17px_2.34px_rgba(0,0,0,0.05)]">

            <div class="bg-[#FAF0DC] border border-[#E3D8C9] rounded-[12px] p-1.5 inline-flex items-center gap-2">
                @foreach (['403', '404', '500'] as $tab)
                    <button type="button" data-err-tab="{{ $tab }}"
                            class="w-[66px] h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer {{ $code === $tab ? 'bg-[#FFFCF7] text-[#69110D] shadow-[0_1.17px_1.17px_rgba(0,0,0,0.05)]' : 'text-[#665C55] hover:text-[#26211F]' }}">
                        {{ $tab }}
                    </button>
                @endforeach
            </div>

            <section class="space-y-3 max-w-[520px]">
                <span id="err-badge" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full font-semibold text-[14px] tracking-[0.29px] {{ $serverCopy['badgeCls'] }}">
                    <img src="{{ asset('assets/figma/046a60fa65ca64e2.svg') }}" alt="" class="w-4 h-4">
                    <span id="err-badge-text">{{ $serverCopy['badge'] }}</span>
                </span>

                <h1 id="err-title" class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                    {{ $serverCopy['title'] }}
                </h1>

                <p id="err-desc" class="text-[16.4px] leading-[23.4px] text-[#665C55]">
                    {{ $serverCopy['desc'] }}
                </p>
            </section>

            @php
                $workspaceHref = match (auth()->user()?->role) {
                    'kasir' => route('kasir.dashboard'),
                    'admin' => route('admin.dashboard'),
                    default => route('login'),
                };
            @endphp
            <a id="err-workspace-link" href="{{ $workspaceHref }}" class="ch-btn-primary w-full h-[51.5px] flex items-center justify-center gap-2.5 text-[16.4px]">
                <img src="{{ asset('assets/figma/2322caab2d118f6b.svg') }}" alt="" class="w-[21px] h-[21px]">
                <span>Kembali ke Workspace</span>
            </a>

            <div class="w-full h-[14px] ch-checkered-strip border-t border-[#E3D8C9] mt-1"></div>
        </div>
    </main>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const COPY = {
        '403': {
            badge: 'Error 403 · Akses Ditolak',
            badgeCls: 'bg-[#FEF3C7] text-[#854D0E]',
            title: 'Anda Tidak Memiliki Akses ke Halaman Ini',
            desc: 'Halaman ini hanya tersedia untuk peran tertentu. Silakan kembali ke ruang kerja yang sesuai dengan akun Anda.',
        },
        '404': {
            badge: 'Error 404 · Halaman Tidak Ditemukan',
            badgeCls: 'bg-[#FFEEDB] text-[#442C00]',
            title: 'Halaman yang Anda Cari Tidak Ditemukan',
            desc: 'Tautan mungkin sudah berubah atau halaman tidak tersedia. Silakan kembali ke workspace Crave House.',
        },
        '500': {
            badge: 'Error 500 · Gangguan Sistem',
            badgeCls: 'bg-[#FFEDEA] text-[#B42318]',
            title: 'Terjadi Gangguan Saat Memproses Permintaan',
            desc: 'Sistem mengalami kendala sementara. Silakan muat ulang atau kembali ke halaman utama.',
        },
    };

    const badgeEl = document.getElementById('err-badge');
    const badgeText = document.getElementById('err-badge-text');
    const titleEl = document.getElementById('err-title');
    const descEl = document.getElementById('err-desc');
    const tabs = document.querySelectorAll('[data-err-tab]');

    function selectCode(code) {
        const cfg = COPY[code] || COPY['403'];
        badgeEl.className = 'inline-flex items-center gap-2 px-4 py-1.5 rounded-full font-semibold text-[14px] tracking-[0.29px] ' + cfg.badgeCls;
        badgeText.textContent = cfg.badge;
        titleEl.textContent = cfg.title;
        descEl.textContent = cfg.desc;

        tabs.forEach((btn) => {
            const active = btn.getAttribute('data-err-tab') === code;
            btn.className = 'w-[66px] h-[42px] rounded-[10px] font-semibold text-[14px] tracking-[0.29px] transition-all cursor-pointer ' +
                (active ? 'bg-[#FFFCF7] text-[#69110D] shadow-[0_1.17px_1.17px_rgba(0,0,0,0.05)]' : 'text-[#665C55] hover:text-[#26211F]');
        });
    }

    tabs.forEach((btn) => btn.addEventListener('click', () => selectCode(btn.getAttribute('data-err-tab'))));
    selectCode(@json($code));
});
</script>
@endpush
