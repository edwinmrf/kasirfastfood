@extends('layouts.panel', ['role' => 'admin', 'active' => 'akun', 'subtitle' => 'Panel Admin'])

@section('title', $cashier ? 'Ubah Akun Kasir — Crave House' : 'Tambah Akun Kasir — Crave House')

@section('content')
<div>
    <a href="{{ route('admin.akun') }}" class="font-semibold text-[#665C55] hover:text-[#B50B1A]">← Kembali ke Daftar Akun Kasir</a>
    <h1 class="mt-3 font-display text-[28px] font-bold text-[#69110D]">{{ $cashier ? 'Ubah Akun Kasir' : 'Tambah Akun Kasir' }}</h1>
    <p class="mt-1 text-[15px] text-[#665C55]">Kelola identitas, email login, dan status akses kasir.</p>
</div>

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<section class="ch-card max-w-3xl overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
    <form method="POST" action="{{ $formAction }}" class="space-y-5 p-6 sm:p-8">
        @csrf
        @if ($cashier)
            @method('PATCH')
        @endif
        <label class="block text-sm font-semibold text-[#26211F]">
            Nama Lengkap
            <input name="name" type="text" maxlength="255" required value="{{ old('name', $cashier?->name) }}" class="ch-input mt-1.5 h-12 w-full px-4">
        </label>
        <label class="block text-sm font-semibold text-[#26211F]">
            Email
            <input name="email" type="email" maxlength="255" required value="{{ old('email', $cashier?->email) }}" class="ch-input mt-1.5 h-12 w-full px-4">
        </label>
        <label class="block text-sm font-semibold text-[#26211F]">
            Kata Sandi
            <input name="password" type="password" {{ $cashier ? '' : 'required' }} minlength="8" autocomplete="new-password" class="ch-input mt-1.5 h-12 w-full px-4">
            <span class="mt-1 block text-xs font-normal text-[#665C55]">{{ $cashier ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : 'Minimal 8 karakter.' }}</span>
        </label>
        <label class="block text-sm font-semibold text-[#26211F]">
            Konfirmasi Kata Sandi
            <input name="password_confirmation" type="password" {{ $cashier ? '' : 'required' }} minlength="8" autocomplete="new-password" class="ch-input mt-1.5 h-12 w-full px-4">
        </label>
        <fieldset>
            <legend class="mb-2 text-sm font-semibold text-[#26211F]">Status Akun</legend>
            <div class="flex flex-wrap gap-5">
                @foreach (['active' => 'Aktif', 'pending' => 'Menunggu', 'inactive' => 'Nonaktif'] as $status => $label)
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="status" value="{{ $status }}" @checked(old('status', $cashier?->status ?? 'active') === $status)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#E3D8C9] pt-5 sm:flex-row">
            <a href="{{ route('admin.akun') }}" class="ch-btn-secondary inline-flex h-12 items-center justify-center px-6">Batal</a>
            <button type="submit" class="ch-btn-primary h-12 px-6">{{ $cashier ? 'Simpan Perubahan' : 'Simpan Akun' }}</button>
        </div>
    </form>
</section>
@endsection
