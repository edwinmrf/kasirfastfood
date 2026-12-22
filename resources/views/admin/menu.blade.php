@extends('layouts.panel', ['role' => 'admin', 'active' => 'menu', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Menu — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
        <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">Kelola Menu</h1>
    </div>
    <a href="{{ route('admin.menu.form') }}" class="ch-btn-primary inline-flex h-12 items-center justify-center px-5">Tambah Menu</a>
</header>

@if (session('success') || session('error'))
    <div role="{{ session('error') ? 'alert' : 'status' }}" class="rounded-xl border px-4 py-3 text-sm {{ session('error') ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
        {{ session('success') ?? session('error') }}
    </div>
@endif
@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<section class="ch-card overflow-hidden">
    <form method="GET" action="{{ route('admin.menu') }}" class="flex flex-col gap-3 border-b border-[#E3D8C9] bg-[#FFFCF7] p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="  Cari nama, kategori, atau deskripsi menu..."
                   class="ch-input h-[46px] w-full pl-[44px] pr-4 text-[15px] [&::-webkit-search-cancel-button]:hidden">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="ch-btn-primary h-[46px] px-5 text-[14.5px]">Cari</button>
            @if (request()->filled('search'))
                <a href="{{ route('admin.menu') }}" class="inline-flex h-[46px] items-center rounded-lg border border-[#D8CABC] bg-white px-4 text-[14.5px] font-semibold text-[#665C55] hover:bg-[#FAF0DC]">Reset</a>
            @endif
        </div>
    </form>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                <tr>
                    <th class="px-5 py-3">Menu</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E3D8C9] text-sm">
                @forelse ($menus as $menu)
                    <tr class="hover:bg-[#FCF6EA]">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="h-14 w-14 rounded-lg border border-[#E3D8C9] object-cover">
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#26211F]">{{ $menu->name }}</p>
                                    <p class="max-w-[280px] truncate text-xs text-[#665C55]">{{ $menu->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">{{ $menu->category->name }}</td>
                        <td class="px-4 py-4 whitespace-nowrap font-semibold text-[#69110D]">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $menu->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.menu.form', ['id' => $menu->id]) }}" class="rounded-lg border border-[#D8CABC] px-3 py-2 font-semibold text-[#69110D] hover:bg-[#FAF0DC]">Ubah</a>
                                <form method="POST" action="{{ route('admin.menu.destroy', $menu) }}" data-confirm="Hapus menu {{ $menu->name }}?" onsubmit="return confirm(this.dataset.confirm)">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-[#665C55]">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($menus->hasPages())
        <div class="border-t border-[#E3D8C9] px-5 py-4">{{ $menus->links() }}</div>
    @endif
</section>
@endsection
