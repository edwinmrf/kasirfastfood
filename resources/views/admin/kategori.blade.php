@extends('layouts.panel', ['role' => 'admin', 'active' => 'kategori', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Kategori — Crave House')

@section('content')
<header>
    <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">Kelola Kategori</h1>
    <p class="mt-1 text-[15px] text-[#665C55]">Atur pengelompokan menu makanan dan minuman.</p>
</header>

@if (session('success'))
    <div role="status" class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
@endif
@if (session('error') || $errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        {{ session('error') }}
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-[360px_1fr] gap-6 items-start">
    <section class="ch-card overflow-hidden">
        <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
        <div class="p-6 space-y-5">
            <div>
                <h2 class="font-display font-bold text-[20px] text-[#69110D]">Tambah Kategori</h2>
                <p class="mt-1 text-sm text-[#665C55]">Tambahkan kategori baru ke katalog menu.</p>
            </div>
            <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-4">
                @csrf
                <label for="category-name" class="block text-sm font-semibold text-[#26211F]">
                    Nama Kategori
                    <input id="category-name" name="name" type="text" maxlength="100" required value="{{ old('name') }}" class="ch-input mt-1.5 h-12 w-full px-4">
                </label>
                <button type="submit" class="ch-btn-primary h-12 w-full">Simpan Kategori</button>
            </form>
        </div>
    </section>

    <section class="ch-card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-[#E3D8C9] px-5 py-4 sm:px-6">
            <h2 class="font-display text-[20px] font-bold text-[#69110D]">Daftar Kategori</h2>
            <span class="rounded-full bg-[#FAF0DC] px-3 py-1 text-[13px] font-semibold text-[#665C55]">{{ $categories->count() }} kategori</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left">
                <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                    <tr>
                        <th class="px-5 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Jumlah Menu</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E3D8C9] text-sm">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-[#FCF6EA]">
                            <td class="px-5 py-4">
                                <form id="category-{{ $category->id }}" method="POST" action="{{ route('admin.kategori.update', $category) }}" class="flex min-w-[240px] gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input name="name" type="text" required maxlength="100" value="{{ $category->name }}" aria-label="Nama {{ $category->name }}" class="ch-input h-10 min-w-0 flex-1 px-3">
                                    <button type="submit" class="rounded-lg border border-[#D8CABC] px-3 font-semibold text-[#69110D] hover:bg-[#FAF0DC]">Simpan</button>
                                </form>
                            </td>
                            <td class="px-4 py-4">{{ $category->menus_count }} menu</td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" data-confirm="Hapus kategori {{ $category->name }}?" onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" @disabled($category->menus_count > 0) class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700 enabled:hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-12 text-center text-[#665C55]">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
