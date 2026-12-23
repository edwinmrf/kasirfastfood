
@extends('layouts.panel', ['role' => 'admin', 'active' => 'menu', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Menu — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
        <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">
            Kelola Menu
        </h1>
    </div>

    <a href="{{ route('admin.menu.form') }}"
       class="ch-btn-primary inline-flex h-12 items-center justify-center px-5">
        + Tambah Menu
    </a>
</header>

@if (session('success') || session('error'))
    <div role="{{ session('error') ? 'alert' : 'status' }}"
         class="rounded-xl border px-4 py-3 text-sm {{ session('error') ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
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



{{-- SEARCH DAN FILTER --}}
<section
    class="ch-card"
    style="width: 100%; padding: 10px; background: #fff; border-radius: 12px;"
>
    <form
        method="GET"
        action="{{ url()->current() }}"
        style="display: flex; flex-direction: row; align-items: center; gap: 10px; width: 100%;"
    >
        <input
            type="text"
            name="search"
            value="{{ $search ?? request('search') }}"
            placeholder="Cari nama menu..."
            style="height: 40px; flex: 1 1 0%; min-width: 0; width: 0; box-sizing: border-box; border: 1px solid #CFC8BD; border-radius: 8px; padding: 0 14px; font-size: 12px; outline: none;"
        >

        <select
            name="category"
            onchange="this.form.submit()"
            style="height: 40px; width: 240px; min-width: 240px; flex: 0 0 240px; box-sizing: border-box; border: 1px solid #CFC8BD; border-radius: 8px; background: white; padding: 0 12px; font-size: 12px; color: #665C55;"
        >
            <option value="">Semua Kategori</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ (string) ($categoryId ?? request('category')) === (string) $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @if (($search ?? '') !== '' || ! empty($categoryId))
            <a href="{{ route('admin.menu') }}"
               class="inline-flex h-[40px] shrink-0 items-center justify-center rounded-lg border border-[#D8CABC] bg-white px-4 text-xs font-semibold text-[#69110D] hover:bg-[#FAF0DC]">
                Reset
            </a>
        @endif
    </form>
</section>

{{-- TABEL MENU --}}
<section class="ch-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-[#FAF0DC] text-[13px] font-semibold uppercase text-[#665C55]">
                <tr>
                    <th class="px-4 py-3">Menu</th>
                    <th class="w-[130px] px-3 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Ketersediaan</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#E3D8C9] text-[14px]">
                @forelse ($menus as $menu)
                    <tr class="hover:bg-[#FCF6EA]">

                        {{-- MENU --}}
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    src="{{ $menu->image_url }}"
                                    alt="{{ $menu->name }}"
                                    class="h-11 w-11 rounded-lg border border-[#E3D8C9] object-cover"
                                >

                                <span class="font-semibold text-[#26211F]">
                                    {{ $menu->name }}
                                </span>
                            </div>
                        </td>

                        {{-- KATEGORI --}}
                        <td class="w-[130px] max-w-[130px] px-3 py-3">
                            <span
                                class="block max-w-[105px] truncate text-[#665C55]"
                                title="{{ $menu->category->name ?? '-' }}"
                            >
                                {{ $menu->category->name ?? '-' }}
                            </span>
                        </td>

                        {{-- HARGA --}}
                        <td class="px-4 py-3 whitespace-nowrap font-semibold text-[#26211F]">
                            Rp{{ number_format($menu->price, 0, ',', '.') }}
                        </td>

                        {{-- KETERSEDIAAN --}}
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 text-xs font-semibold {{ $menu->is_available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                <span>●</span>
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('admin.menu.form', ['id' => $menu->id]) }}"
                                    class="inline-flex items-center gap-1 rounded-lg border border-[#D8CABC] px-3 py-2 text-[14px] font-semibold text-[#665C55] hover:bg-[#FAF0DC]"
                                >
                                    ✎ Ubah
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('admin.menu.destroy', $menu) }}"
                                    data-delete-menu-form
                                    data-menu-name="{{ $menu->name }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1 rounded-lg border border-red-200 px-3 py-2 text-[14px] font-semibold text-red-700 hover:bg-red-50 cursor-pointer"
                                    >
                                        ▤ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-12 text-center text-sm text-[#665C55]">
                            @if (request('search') || request('category'))
                                Menu tidak ditemukan.
                            @else
                                Belum ada menu.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#E3D8C9] px-4 py-3">

        <p class="text-xs text-[#665C55]">
            Menampilkan
            {{ $menus->firstItem() ?? 0 }}–{{ $menus->lastItem() ?? 0 }}
            dari {{ $menus->total() }} menu
        </p>

        @if ($menus->hasPages())
            <div class="flex items-center gap-2">

                {{-- SEBELUMNYA --}}
                @if ($menus->onFirstPage())
                    <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $menus->previousPageUrl() }}"
                       class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">
                        Sebelumnya
                    </a>
                @endif

                {{-- NOMOR HALAMAN --}}
                @for ($page = 1; $page <= $menus->lastPage(); $page++)
                    @if ($page == $menus->currentPage())
                        <span class="rounded-lg bg-[#B5121B] px-3 py-2 text-xs font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $menus->url($page) }}"
                           class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">
                            {{ $page }}
                        </a>
                    @endif
                @endfor

                {{-- BERIKUTNYA --}}
                @if ($menus->hasMorePages())
                    <a href="{{ $menus->nextPageUrl() }}"
                       class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">
                        Berikutnya
                    </a>
                @else
                    <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">
                        Berikutnya
                    </span>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-delete-menu-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const menuName = form.dataset.menuName || '';

            if (!window.chSwal) {
                if (confirm(`Hapus menu "${menuName}"?`)) {
                    form.submit();
                }
                return;
            }

            window.chSwal.fire({
                icon: 'warning',
                iconColor: '#B50B1A',
                title: 'Hapus Menu?',
                text: `Apakah Anda yakin ingin menghapus menu "${menuName}"?`,
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush
