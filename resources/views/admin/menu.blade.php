
@extends('layouts.panel', ['role' => 'admin', 'active' => 'menu', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Menu — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="space-y-1">
        <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Kelola Menu
        </h1>
        <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55]">
            Atur daftar makanan, minuman, harga, serta status ketersediaan menu.
        </p>
    </div>

    <a href="{{ route('admin.menu.form') }}" class="ch-btn-primary h-[48px] px-5 inline-flex items-center justify-center gap-2 text-[15.5px] shrink-0">
        <img src="{{ asset('assets/figma/d995eb453a3930ca.svg') }}" alt="" class="w-[19px] h-[19px]">
        <span>Tambah Menu</span>
    </a>
</header>

{{-- TABEL MENU --}}
<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[760px]">
            <thead>
                <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.29px] text-[#665C55] uppercase">
                    <th class="px-6 py-3.5">Menu</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Harga</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody id="admin-menu-tbody" class="divide-y divide-[#E3D8C9] text-[15px] text-[#26211F]"></tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="px-5 py-4 sm:px-6 border-t border-[#E3D8C9] bg-[#FAF0DC]/45 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p id="menu-pagination-info" class="text-[14px] font-medium text-[#665C55]">
            Menampilkan 1-5 dari 12 menu
        </p>
        <div id="menu-pagination-controls" class="flex items-center gap-2"></div>
    </div>
</section>
@endsection

{{-- MODAL DETAIL DAN HAPUS --}}
@push('modals')

<x-modal id="detail-menu-modal" maxWidth="max-w-[520px]">
    <div class="space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-display font-bold text-[22px] text-[#69110D]">Detail Menu</h3>
                <p class="text-[14px] text-[#665C55]">Informasi lengkap item menu yang dipilih.</p>
            </div>

            <button type="button" data-modal-close="detail-menu-modal" aria-label="Tutup" class="p-1.5 rounded-[8px] hover:bg-[#FAF0DC] cursor-pointer">
                <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}" alt="" class="w-5 h-5">
            </button>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 items-start">
            <img id="detail-menu-img" src="{{ asset('assets/figma/cd8b1aab245e75a9.png') }}" alt=""
                 class="w-full sm:w-[150px] h-[140px] sm:h-[120px] rounded-[12px] object-cover border border-[#E3D8C9] shrink-0">

            <div class="space-y-2 flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <span id="detail-menu-cat" class="px-2.5 py-0.5 rounded-full bg-[#FFEEDB] text-[#442C00] text-[12.5px] font-semibold">Burger</span>
                    <span id="detail-menu-status" class="px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534] text-[12.5px] font-semibold">Tersedia</span>
                </div>

                <h4 id="detail-menu-name" class="font-display font-bold text-[20px] text-[#26211F]">Classic Beef Burger</h4>
                <p id="detail-menu-price" class="font-semibold text-[18px] text-[#B50B1A]">Rp25.000</p>
            </div>
        </div>

        <div class="p-4 rounded-[12px] bg-[#FAF0DC]/65 border border-[#E3D8C9]">
            <p class="text-[12.5px] font-semibold uppercase tracking-[0.25px] text-[#665C55] mb-1">Deskripsi</p>
            <p id="detail-menu-desc" class="text-[14.5px] text-[#26211F] leading-relaxed">-</p>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="button" data-modal-close="detail-menu-modal" class="ch-btn-secondary h-[44px] px-5 text-[14.5px] cursor-pointer">Tutup</button>

            <a id="detail-menu-edit-link" href="{{ route('admin.menu.form') }}" class="ch-btn-primary h-[44px] px-5 inline-flex items-center gap-2 text-[14.5px]">
                <span>Ubah Menu</span>
            </a>
        </div>
    </div>
</x-modal>

<x-modal id="delete-menu-modal" maxWidth="max-w-[430px]">
    <div class="space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-11 h-11 rounded-[12px] bg-[#FFEDEA] flex items-center justify-center shrink-0">
                <img src="{{ asset('assets/figma/dd401966d20d9540.svg') }}" alt="" class="w-5 h-5">
            </div>

            <div>
                <h3 class="font-display font-bold text-[21px] text-[#69110D]">Hapus Menu?</h3>
                <p id="delete-menu-confirm-text" class="text-[14.5px] text-[#665C55] mt-1">
                    Menu yang dihapus akan hilang dari daftar pesanan kasir.
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-1">
            <button type="button" data-modal-close="delete-menu-modal" class="ch-btn-secondary h-[44px] px-5 text-[14.5px] cursor-pointer">Batal</button>

            <button id="confirm-delete-menu-btn" type="button" class="h-[44px] px-5 rounded-[12px] bg-[#B42318] hover:bg-[#950A16] text-white font-semibold text-[14.5px] cursor-pointer">
                Ya, Hapus
            </button>
        </div>
    </div>
</x-modal>

@endpush

{{-- JAVASCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const perPage = 5;

    let currentPage = 1;
    let deletingMenuId = null;

    const tbody = document.getElementById('admin-menu-tbody');
    const infoEl = document.getElementById('menu-pagination-info');
    const paginationEl = document.getElementById('menu-pagination-controls');

    // MENAMPILKAN SEMUA MENU TANPA SEARCH DAN FILTER
    function render() {
        const state = store.load();
        const filtered = state.menus;

        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));

        if (currentPage > totalPages) currentPage = totalPages;

        const startIdx = (currentPage - 1) * perPage;
        const pageItems = filtered.slice(startIdx, startIdx + perPage);

        if (filtered.length === 0) {
            infoEl.textContent = 'Menampilkan 0 menu';

            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-[#665C55]">
                        Belum ada menu.
                    </td>
                </tr>
            `;

            paginationEl.innerHTML = '';
            return;
        }

        const fromNum = startIdx + 1;
        const toNum = startIdx + pageItems.length;

        infoEl.textContent = `Menampilkan ${fromNum}-${toNum} dari ${filtered.length} menu`;

        tbody.innerHTML = pageItems.map((m) => {
            const catName = store.categoryName(state, m.categoryId);

            const statusBadge = m.available
                ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-semibold bg-[#DCFCE7] text-[#166534]">
                       <img src="/assets/figma/9bd31859868e59c5.svg" alt="" class="w-3.5 h-3.5">
                       <span>Tersedia</span>
                   </span>`
                : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEDEA] text-[#B42318]">
                       <img src="/assets/figma/c0df3d122e368dcf.svg" alt="" class="w-3.5 h-3.5">
                       <span>Habis</span>
                   </span>`;

            const thumb = m.available ? m.image : (m.imageMuted || m.image);

            return `
                <tr class="hover:bg-[#FAF0DC]/45 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3.5">
                            <img src="${store.escapeHtml(thumb)}" alt="${store.escapeHtml(m.name)}"
                                 class="w-[54px] h-[54px] rounded-[10px] object-cover border border-[#E3D8C9] shrink-0 ${m.available ? '' : 'grayscale opacity-75'}">

                            <div class="min-w-0">
                                <p class="font-semibold text-[15.5px] text-[#26211F] truncate">
                                    ${store.escapeHtml(m.name)}
                                </p>
                                <p class="text-[13px] text-[#665C55] truncate max-w-[260px]">
                                    ${store.escapeHtml(m.description || 'Menu favorit Crave House')}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEEDB] text-[#442C00]">
                            ${store.escapeHtml(catName)}
                        </span>
                    </td>

                    <td class="px-4 py-4 font-semibold text-[#69110D]">
                        ${store.formatRp(m.price)}
                    </td>

                    <td class="px-4 py-4">
                        ${statusBadge}
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" data-action="detail" data-id="${m.id}"
                                    class="h-[36px] px-3 rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold cursor-pointer">
                                <img src="/assets/figma/1eac05bbac0e85d7.svg" alt="" class="w-4 h-4">
                                <span>Detail</span>
                            </button>

                            <a href="{{ route('admin.menu.form') }}?id=${m.id}"
                               class="h-[36px] px-3 rounded-[9px] border border-[#897B70] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold">
                                <img src="/assets/figma/083c7b93af210d55.svg" alt="" class="w-4 h-4">
                                <span>Ubah</span>
                            </a>

                            <button type="button" data-action="delete" data-id="${m.id}"
                                    class="h-[36px] px-3 rounded-[9px] border border-[#B42318]/25 bg-[#FFEDEA] hover:bg-[#FAD4CF] text-[#B42318] inline-flex items-center gap-1.5 text-[13.5px] font-semibold cursor-pointer">
                                <img src="/assets/figma/dd401966d20d9540.svg" alt="" class="w-4 h-4">
                                <span>Hapus</span>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        // PAGINATION
        let pageHtml = '';

        for (let p = 1; p <= totalPages; p++) {
            const activeCls = p === currentPage
                ? 'bg-[#B50B1A] text-white border-[#B50B1A]'
                : 'bg-[#FFFCF7] text-[#26211F] border-[#E3D8C9] hover:bg-[#FAF0DC]';

            pageHtml += `
                <button type="button" data-page="${p}"
                        class="w-9 h-9 rounded-[9px] border font-semibold text-[14px] cursor-pointer ${activeCls}">
                    ${p}
                </button>
            `;
        }

        paginationEl.innerHTML = pageHtml;
    }

    // EVENT PAGINATION
    paginationEl.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-page]');

        if (!btn) return;

        currentPage = Number(btn.getAttribute('data-page'));
        render();
    });

    // EVENT DETAIL DAN HAPUS
    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');

        if (!btn) return;

        const action = btn.getAttribute('data-action');
        const id = Number(btn.getAttribute('data-id'));

        const state = store.load();
        const menu = state.menus.find((m) => Number(m.id) === id);

        if (!menu) return;

        // DETAIL MENU
        if (action === 'detail') {
            document.getElementById('detail-menu-img').src = menu.image;

            document.getElementById('detail-menu-cat').textContent =
                store.categoryName(state, menu.categoryId);

            const stEl = document.getElementById('detail-menu-status');

            stEl.textContent = menu.available ? 'Tersedia' : 'Habis';

            stEl.className = menu.available
                ? 'px-2.5 py-0.5 rounded-full bg-[#DCFCE7] text-[#166534] text-[12.5px] font-semibold'
                : 'px-2.5 py-0.5 rounded-full bg-[#FFEDEA] text-[#B42318] text-[12.5px] font-semibold';

            document.getElementById('detail-menu-name').textContent = menu.name;

            document.getElementById('detail-menu-price').textContent =
                store.formatRp(menu.price);

            document.getElementById('detail-menu-desc').textContent =
                menu.description || 'Menu khas Crave House siap saji.';

            document.getElementById('detail-menu-edit-link').href =
                `{{ route('admin.menu.form') }}?id=${menu.id}`;

            store.openModal('detail-menu-modal');
        }

        // HAPUS MENU
        else if (action === 'delete') {
            deletingMenuId = id;

            document.getElementById('delete-menu-confirm-text').textContent =
                `Apakah Anda yakin ingin menghapus menu "${menu.name}"?`;

            store.openModal('delete-menu-modal');
        }
    });

    // KONFIRMASI HAPUS
    document.getElementById('confirm-delete-menu-btn').addEventListener('click', () => {
        const state = store.load();

        state.menus = state.menus.filter((m) => Number(m.id) !== deletingMenuId);

        state.cart.items = state.cart.items.filter((it) => Number(it.menuId) !== deletingMenuId);

        store.save(state);

        store.closeModal('delete-menu-modal');

        render();
    });

    // TAMPILKAN DATA SAAT HALAMAN DIBUKA
    render();
});
</script>
@endpush
