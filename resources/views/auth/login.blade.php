@extends('layouts.centered')

@section('title', 'Masuk — Crave House')

@section('content')
<div class="w-full max-w-[760px] flex flex-col items-center gap-6">
    <main class="w-full bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] overflow-hidden shadow-[0_5px_10px_rgba(0,0,0,0.22)]">
        <div class="h-[18.75px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="px-5 py-8 sm:px-12 sm:py-[43px] flex flex-col gap-7 sm:gap-8">
            <header class="flex flex-col items-center text-center gap-3.5">
                <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}"
                     alt="Crave House — Good Food. Great Mood."
                     class="w-[96px] h-[96px] sm:w-[112.5px] sm:h-[112.5px] rounded-[12px] object-cover shadow-[0_1.17px_2.34px_rgba(0,0,0,0.05)]">
                <div class="space-y-1.5">
                    <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                        Masuk ke Crave House
                    </h1>
                    <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55] max-w-[390px] mx-auto">
                        Sistem manajemen pesanan internal untuk Admin dan Kasir.
                    </p>
                </div>
            </header>

            <div id="login-error-banner" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 px-4 py-3.5 text-[14.5px] text-[#B42318] flex items-start gap-3">
                <img src="{{ asset('assets/figma/6d8ec282041e3fc8.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
                <div>
                    <p class="font-semibold">Email atau kata sandi tidak valid</p>
                    <p id="login-error-text" class="text-[13.5px] mt-0.5">Periksa kembali email dan kata sandi Anda, atau hubungi Admin jika akun belum aktif.</p>
                </div>
            </div>

            <form id="login-form" class="space-y-5" novalidate>
                <div>
                    <label for="login-email" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <img src="{{ asset('assets/figma/e0f6e161ceee177c.svg') }}" alt="" class="w-[21px] h-[21px] absolute left-[18px] top-1/2 -translate-y-1/2 pointer-events-none">
                        <input id="login-email" type="email" value="raka@cravehouse.id" required
                               placeholder="nama@cravehouse.id"
                               class="ch-input w-full h-[51.5px] pl-[54px] pr-4 text-[16.4px]">
                    </div>
                </div>

                <div>
                    <label for="login-password" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <img src="{{ asset('assets/figma/22b3b4598f1ef457.svg') }}" alt="" class="w-[21px] h-[21px] absolute left-[18px] top-1/2 -translate-y-1/2 pointer-events-none">
                        <input id="login-password" type="password" value="cravehouse123" required
                               placeholder="Masukkan kata sandi"
                               class="ch-input w-full h-[51.5px] pl-[54px] pr-14 text-[16.4px]">
                        <button id="toggle-login-password" type="button" aria-label="Tampilkan kata sandi"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-[42px] h-[42px] rounded-[9px] flex items-center justify-center hover:bg-[#FAF0DC]">
                            <img src="{{ asset('assets/figma/b854ad3c2471d1e7.svg') }}" alt="" class="w-[21px] h-[21px]">
                        </button>
                    </div>
                </div>

                <button type="submit" class="ch-btn-primary w-full h-[51.5px] flex items-center justify-center gap-2.5 text-[16.4px] cursor-pointer">
                    <img src="{{ asset('assets/figma/2cd8baeadc244dff.svg') }}" alt="" class="w-[21px] h-[21px]">
                    <span>Masuk</span>
                </button>

                <div class="flex flex-wrap items-center justify-center gap-2 pt-1 text-[13px] text-[#665C55]">
                    <span>Akses cepat:</span>
                    <button type="button" data-quick-email="admin@cravehouse.id" class="px-2.5 py-1 rounded-[8px] border border-[#E3D8C9] bg-[#FAF0DC]/60 hover:bg-[#FAF0DC] text-[#26211F] font-semibold cursor-pointer">Admin (Sari Wijaya)</button>
                    <button type="button" data-quick-email="raka@cravehouse.id" class="px-2.5 py-1 rounded-[8px] border border-[#E3D8C9] bg-[#FAF0DC]/60 hover:bg-[#FAF0DC] text-[#26211F] font-semibold cursor-pointer">Kasir (Raka)</button>
                    <button type="button" data-quick-email="bima@cravehouse.id" class="px-2.5 py-1 rounded-[8px] border border-[#E3D8C9] bg-[#FAF0DC]/60 hover:bg-[#FAF0DC] text-[#26211F] font-semibold cursor-pointer">Pending (Bima)</button>
                </div>
            </form>

            <footer class="border-t border-[#E3D8C9] pt-5 flex flex-col items-center gap-3 text-center">
                <p class="text-[16.4px] text-[#665C55]">
                    Belum memiliki akun kasir?
                    <a href="{{ route('register') }}" class="font-semibold text-[#B50B1A] underline underline-offset-4 hover:text-[#950A16]">Daftar di sini</a>
                </p>
                <button id="demo-error-toggle" type="button" class="text-[14px] font-semibold tracking-[0.29px] text-[#665C55] hover:text-[#B50B1A] py-1.5 px-3 rounded-[8px] hover:bg-[#FAF0DC] cursor-pointer">
                    Pratinjau pesan error login
                </button>
            </footer>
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
    const form = document.getElementById('login-form');
    const emailInput = document.getElementById('login-email');
    const pwInput = document.getElementById('login-password');
    const toggleBtn = document.getElementById('toggle-login-password');
    const errorBanner = document.getElementById('login-error-banner');
    const errorText = document.getElementById('login-error-text');
    const demoErrBtn = document.getElementById('demo-error-toggle');

    toggleBtn?.addEventListener('click', () => {
        pwInput.type = pwInput.type === 'password' ? 'text' : 'password';
    });

    demoErrBtn?.addEventListener('click', () => {
        errorBanner.classList.toggle('hidden');
    });

    document.querySelectorAll('[data-quick-email]').forEach((btn) => {
        btn.addEventListener('click', () => {
            emailInput.value = btn.getAttribute('data-quick-email');
            errorBanner.classList.add('hidden');
        });
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = emailInput.value.trim().toLowerCase();
        const pw = pwInput.value;

        if (!email || !pw) {
            errorText.textContent = 'Email dan kata sandi wajib diisi.';
            errorBanner.classList.remove('hidden');
            return;
        }

        const state = window.CraveStore.load();
        if (email === 'admin@cravehouse.id' || email === 'sari@cravehouse.id') {
            state.currentUser = { name: 'Sari Wijaya', role: 'admin', roleLabel: 'Admin Restoran', email };
            window.CraveStore.save(state);
            window.location.href = @json(route('admin.dashboard'));
            return;
        }

        const cashier = state.cashiers.find((c) => c.email.toLowerCase() === email);
        if (!cashier) {
            errorText.textContent = 'Akun tidak ditemukan. Gunakan raka@cravehouse.id, admin@cravehouse.id, atau daftar akun baru.';
            errorBanner.classList.remove('hidden');
            return;
        }

        if (cashier.status !== 'active') {
            state.lastStatusEmail = cashier.email;
            window.CraveStore.save(state);
            window.location.href = @json(route('status-akun')) + '?tab=' + encodeURIComponent(cashier.status);
            return;
        }

        state.currentUser = { name: cashier.name, role: 'kasir', roleLabel: 'Kasir Aktif', email: cashier.email };
        window.CraveStore.save(state);
        window.location.href = @json(route('kasir.dashboard'));
    });
});
</script>
@endpush
