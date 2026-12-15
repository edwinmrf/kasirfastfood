@extends('layouts.panel', ['role' => 'admin', 'active' => 'akun', 'subtitle' => 'Panel Admin'])

@section('title', 'Form Akun Kasir — Crave House')

@section('content')
<div class="space-y-2">
    <a href="{{ route('admin.akun') }}" class="inline-flex items-center gap-2 font-semibold text-[15px] text-[#665C55] hover:text-[#B50B1A]">
        <img src="{{ asset('assets/figma/ee88880ee955d592.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Kembali ke Daftar Akun Kasir</span>
    </a>

    <div class="flex flex-wrap items-center gap-3 pt-1">
        <h1 id="akun-form-heading" class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Tambah Akun Kasir
        </h1>
        <span id="akun-form-badge" class="px-3 py-1 rounded-full bg-[#FFEEDB] text-[#442C00] text-[13.5px] font-semibold">
            Mode Tambah
        </span>
    </div>
    <p class="text-[15.5px] sm:text-[16.4px] text-[#665C55]">
        Kelola identitas kasir, alamat email login, serta status akses akun.
    </p>
</div>

<section class="ch-card overflow-hidden max-w-[760px]">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <form id="akun-form" class="p-6 sm:p-8 space-y-5" novalidate>
        <div id="akun-form-error" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 px-4 py-3 text-[14.5px] text-[#B42318]"></div>

        <div>
            <label for="akun-name-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">Nama Lengkap</label>
            <input id="akun-name-input" type="text" placeholder="Contoh: Raka Pratama"
                   class="ch-input w-full h-[48px] px-4 text-[15.5px]">
        </div>

        <div>
            <label for="akun-email-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">Email</label>
            <input id="akun-email-input" type="email" placeholder="nama@cravehouse.id"
                   class="ch-input w-full h-[48px] px-4 text-[15.5px]">
        </div>

        <div>
            <label for="akun-password-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">
                Kata Sandi <span id="akun-pw-hint" class="font-normal text-[13.5px] text-[#665C55]">(Minimal 6 karakter)</span>
            </label>
            <input id="akun-password-input" type="password" placeholder="Masukkan kata sandi"
                   class="ch-input w-full h-[48px] px-4 text-[15.5px]">
        </div>

        <div>
            <span class="block font-semibold text-[15.5px] text-[#26211F] mb-2">Status Akun</span>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <label class="flex items-center justify-center gap-2 h-[46px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] px-4 font-semibold text-[14.5px] cursor-pointer has-[:checked]:bg-[#DCFCE7] has-[:checked]:border-[#166534] has-[:checked]:text-[#166534]">
                    <input type="radio" name="akun-status" value="active" checked class="sr-only">
                    <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-4 h-4">
                    <span>Aktif</span>
                </label>
                <label class="flex items-center justify-center gap-2 h-[46px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] px-4 font-semibold text-[14.5px] cursor-pointer has-[:checked]:bg-[#FEF3C7] has-[:checked]:border-[#854D0E] has-[:checked]:text-[#854D0E]">
                    <input type="radio" name="akun-status" value="pending" class="sr-only">
                    <img src="{{ asset('assets/figma/b995d206670dd706.svg') }}" alt="" class="w-4 h-4">
                    <span>Menunggu</span>
                </label>
                <label class="flex items-center justify-center gap-2 h-[46px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] px-4 font-semibold text-[14.5px] cursor-pointer has-[:checked]:bg-[#FFEDEA] has-[:checked]:border-[#B42318] has-[:checked]:text-[#B42318]">
                    <input type="radio" name="akun-status" value="inactive" class="sr-only">
                    <img src="{{ asset('assets/figma/0da7ac56661dcc0c.svg') }}" alt="" class="w-4 h-4">
                    <span>Nonaktif</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-[#E3D8C9] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
            <a href="{{ route('admin.akun') }}" class="ch-btn-secondary h-[48px] px-6 inline-flex items-center justify-center text-[15.5px]">Batal</a>
            <button type="submit" class="ch-btn-primary h-[48px] px-6 inline-flex items-center justify-center gap-2 text-[15.5px] cursor-pointer">
                <img src="{{ asset('assets/figma/b6c2cb77c0bbf813.svg') }}" alt="" class="w-[18px] h-[18px]">
                <span id="akun-submit-label">Simpan Akun</span>
            </button>
        </div>
    </form>
</section>
@endsection

@push('modals')
<x-modal id="akun-saved-modal" maxWidth="max-w-[420px]">
    <div class="text-center space-y-4">
        <div class="w-14 h-14 mx-auto rounded-full bg-[#DCFCE7] flex items-center justify-center">
            <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-7 h-7">
        </div>
        <div class="space-y-1">
            <h3 class="font-display font-bold text-[22px] text-[#69110D]">Data Akun Tersimpan</h3>
            <p id="akun-saved-desc" class="text-[14.5px] text-[#665C55]">Informasi akun kasir berhasil disimpan ke daftar kasir.</p>
        </div>
        <a href="{{ route('admin.akun') }}" class="ch-btn-primary w-full h-[46px] inline-flex items-center justify-center text-[15px]">
            Kembali ke Daftar Kasir
        </a>
    </div>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const state = store.load();
    const params = new URLSearchParams(window.location.search);
    const editId = params.get('id') ? Number(params.get('id')) : null;
    const editingCashier = editId ? state.cashiers.find((c) => Number(c.id) === editId) : null;

    const nameInput = document.getElementById('akun-name-input');
    const emailInput = document.getElementById('akun-email-input');
    const pwInput = document.getElementById('akun-password-input');
    const errorBox = document.getElementById('akun-form-error');

    if (editingCashier) {
        document.getElementById('akun-form-heading').textContent = 'Ubah Akun Kasir';
        document.getElementById('akun-form-badge').textContent = 'Mode Ubah';
        document.getElementById('akun-submit-label').textContent = 'Simpan Perubahan';
        document.getElementById('akun-pw-hint').textContent = '(Kosongkan jika tidak ingin mengubah kata sandi)';
        nameInput.value = editingCashier.name;
        emailInput.value = editingCashier.email;
        const radio = document.querySelector(`input[name="akun-status"][value="${editingCashier.status}"]`);
        if (radio) radio.checked = true;
    }

    document.getElementById('akun-form').addEventListener('submit', (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');

        const name = nameInput.value.trim();
        const email = emailInput.value.trim();
        const pw = pwInput.value.trim();
        const status = document.querySelector('input[name="akun-status"]:checked')?.value || 'active';

        if (!name || !email.includes('@')) {
            errorBox.textContent = 'Nama lengkap dan email yang valid wajib diisi.';
            errorBox.classList.remove('hidden');
            return;
        }

        if (!editingCashier && pw.length < 6) {
            errorBox.textContent = 'Kata sandi minimal 6 karakter untuk akun baru.';
            errorBox.classList.remove('hidden');
            return;
        }

        const latest = store.load();
        if (editingCashier) {
            const target = latest.cashiers.find((c) => Number(c.id) === editId);
            if (target) {
                target.name = name;
                target.email = email;
                target.status = status;
            }
            document.getElementById('akun-saved-desc').textContent = `Perubahan akun "${name}" berhasil disimpan.`;
        } else {
            latest.cashiers.push({
                id: store.nextId(latest.cashiers),
                name,
                email,
                status,
            });
            document.getElementById('akun-saved-desc').textContent = `Akun kasir "${name}" berhasil ditambahkan.`;
        }

        store.save(latest);
        store.openModal('akun-saved-modal');
    });
});
</script>
@endpush
