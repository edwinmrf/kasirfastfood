@extends('layouts.centered')

@section('title', 'Daftar Akun Kasir — Crave House')

@section('content')
<div class="w-full max-w-[760px] flex flex-col items-center gap-6">
    <main class="w-full bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] overflow-hidden shadow-[0_5px_10px_rgba(0,0,0,0.22)]">
        <div class="h-[18.75px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="px-5 py-8 sm:px-12 sm:py-[38px] flex flex-col gap-6">
            <header class="flex flex-col items-center text-center gap-3.5">
                <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}"
                     alt="Crave House — Good Food. Great Mood."
                     class="w-[88px] h-[88px] sm:w-[93.75px] sm:h-[93.75px] rounded-[12px] object-cover shadow-[0_1.17px_2.34px_rgba(0,0,0,0.05)]">
                <div class="space-y-1.5">
                    <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                        Daftar Akun Kasir
                    </h1>
                    <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55] max-w-[360px] mx-auto">
                        Akun baru otomatis terdaftar sebagai Kasir dan memerlukan persetujuan Admin sebelum dapat digunakan.
                    </p>
                </div>
            </header>

            <div id="reg-error-banner" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 px-4 py-3 text-[14.5px] text-[#B42318]"></div>

            <form id="register-form" class="space-y-5" novalidate>
                <div>
                    <label for="reg-name" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">Nama Lengkap</label>
                    <input id="reg-name" type="text" required placeholder="Contoh: Raka Pratama"
                           class="ch-input w-full h-[51.5px] px-4 text-[16.4px]">
                </div>

                <div>
                    <label for="reg-email" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">Email</label>
                    <div class="relative">
                        <img src="{{ asset('assets/figma/e0f6e161ceee177c.svg') }}" alt="" class="w-[21px] h-[21px] absolute left-[18px] top-1/2 -translate-y-1/2 pointer-events-none">
                        <input id="reg-email" type="email" required placeholder="nama@cravehouse.id"
                               class="ch-input w-full h-[51.5px] pl-[54px] pr-4 text-[16.4px]">
                    </div>
                </div>

                <div>
                    <label for="reg-password" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <img src="{{ asset('assets/figma/22b3b4598f1ef457.svg') }}" alt="" class="w-[21px] h-[21px] absolute left-[18px] top-1/2 -translate-y-1/2 pointer-events-none">
                        <input id="reg-password" type="password" required minlength="6" placeholder="Minimal 6 karakter"
                               class="ch-input w-full h-[51.5px] pl-[54px] pr-14 text-[16.4px]">
                        <button type="button" data-toggle-pw="reg-password" aria-label="Tampilkan kata sandi"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-[42px] h-[42px] rounded-[9px] flex items-center justify-center hover:bg-[#FAF0DC]">
                            <img src="{{ asset('assets/figma/b854ad3c2471d1e7.svg') }}" alt="" class="w-[21px] h-[21px]">
                        </button>
                    </div>
                </div>

                <div>
                    <label for="reg-password-confirm" class="block font-semibold text-[16.4px] leading-[23.4px] text-[#26211F] mb-1.5">Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <img src="{{ asset('assets/figma/a81ee17b0bc2996d.svg') }}" alt="" class="w-[21px] h-[21px] absolute left-[18px] top-1/2 -translate-y-1/2 pointer-events-none">
                        <input id="reg-password-confirm" type="password" required minlength="6" placeholder="Ulangi kata sandi"
                               class="ch-input w-full h-[51.5px] pl-[54px] pr-14 text-[16.4px]">
                        <button type="button" data-toggle-pw="reg-password-confirm" aria-label="Tampilkan konfirmasi kata sandi"
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-[42px] h-[42px] rounded-[9px] flex items-center justify-center hover:bg-[#FAF0DC]">
                            <img src="{{ asset('assets/figma/b854ad3c2471d1e7.svg') }}" alt="" class="w-[21px] h-[21px]">
                        </button>
                    </div>
                </div>

                <button type="submit" class="ch-btn-primary w-full h-[51.5px] flex items-center justify-center gap-2.5 text-[16.4px] cursor-pointer">
                    <img src="{{ asset('assets/figma/70e5b29f008cd9e0.svg') }}" alt="" class="w-[21px] h-[21px]">
                    <span>Daftar Akun</span>
                </button>
            </form>

            <footer class="border-t border-[#E3D8C9] pt-5 text-center">
                <p class="text-[16.4px] text-[#665C55]">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-semibold text-[#B50B1A] underline underline-offset-4 hover:text-[#950A16]">Kembali ke Login</a>
                </p>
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
    document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.getAttribute('data-toggle-pw'));
            if (target) target.type = target.type === 'password' ? 'text' : 'password';
        });
    });

    const form = document.getElementById('register-form');
    const err = document.getElementById('reg-error-banner');

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('reg-name').value.trim();
        const email = document.getElementById('reg-email').value.trim().toLowerCase();
        const pw = document.getElementById('reg-password').value;
        const pw2 = document.getElementById('reg-password-confirm').value;

        const showErr = (msg) => {
            err.textContent = msg;
            err.classList.remove('hidden');
        };

        if (!name || !email) return showErr('Nama lengkap dan email wajib diisi.');
        if (pw.length < 6) return showErr('Kata sandi minimal 6 karakter.');
        if (pw !== pw2) return showErr('Konfirmasi kata sandi tidak cocok.');

        const state = window.CraveStore.load();
        if (state.cashiers.some((c) => c.email.toLowerCase() === email)) {
            return showErr('Email tersebut sudah terdaftar di sistem.');
        }

        state.cashiers.push({
            id: window.CraveStore.nextId(state.cashiers),
            name,
            email,
            status: 'pending',
        });
        state.lastStatusEmail = email;
        window.CraveStore.save(state);
        window.location.href = @json(route('status-akun')) + '?tab=pending';
    });
});
</script>
@endpush
