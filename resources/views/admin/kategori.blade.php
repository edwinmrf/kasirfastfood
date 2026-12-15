
@extends('layouts.panel', ['role' => 'admin', 'active' => 'kategori', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Kategori — Crave House')

@section('content')
<header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div class="space-y-1">
        <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Kelola Kategori
        </h1>
        <p class="text-[15.5px] sm:text-[16.4px] leading-[23.4px] text-[#665C55]">
            Atur pengelompokan menu agar daftar makanan dan minuman tertata rapi.
        </p>
    </div>
</header>

{{-- ALERT KATEGORI TIDAK DAPAT DIHAPUS --}}
<div id="blocked-delete-alert" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/25 px-4 py-3.5 text-[#B42318] flex items-start justify-between gap-3">
    <div class="flex items-start gap-3">
        <img src="{{ asset('assets/figma/6d8ec282041e3fc8.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div>
            <p class="font-semibold text-[15px]">Kategori tidak dapat dihapus</p>
            <p id="blocked-delete-text" class="text-[14px] mt-0.5">Kategori ini masih memiliki menu terdaftar. Hapus atau pindahkan menu terkait terlebih dahulu.</p>
        </div>
    </div>
    <button id="dismiss-blocked-alert" type="button" aria-label="Tutup peringatan" class="p-1.5 rounded-[8px] hover:bg-[#B42318]/10 shrink-0 cursor-pointer">
        <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}" alt="" class="w-4 h-4">
    </button>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[360px_1fr] gap-6 items-start">

    {{-- FORM TAMBAH KATEGORI --}}
    <section class="ch-card overflow-hidden">
        <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="p-6 space-y-5">
            <div>
                <h2 class="font-display font-bold text-[20px] text-[#69110D]">Tambah Kategori</h2>
                <p class="text-[14px] text-[#665C55] mt-1">Tambahkan kategori baru ke daftar menu Crave House.</p>
            </div>

            <form id="add-category-form" class="space-y-4" novalidate>
                <div>
                    <label for="new-category-name" class="block font-semibold text-[15px] text-[#26211F] mb-1.5">
                        Nama Kategori
                    </label>

                    <input id="new-category-name" type="text" placeholder="Contoh: Paket Hemat"
                           class="ch-input w-full h-[48px] px-4 text-[15.5px]">

                    <p id="add-category-error" class="hidden text-[13.5px] text-[#B42318] mt-1.5"></p>
                </div>

                <button type="submit" class="ch-btn-primary w-full h-[48px] inline-flex items-center justify-center gap-2 text-[15.5px] cursor-pointer">
                    <img src="{{ asset('assets/figma/b6c2cb77c0bbf813.svg') }}" alt="" class="w-[18px] h-[18px]">
                    <span>Simpan Kategori</span>
                </button>
            </form>
        </div>
    </section>

    {{-- DAFTAR KATEGORI --}}
    <section class="ch-card overflow-hidden">
        <div class="px-5 py-4 sm:px-6 border-b border-[#E3D8C9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-display font-bold text-[20px] text-[#69110D]">Daftar Kategori</h2>

                <span id="category-count-pill" class="px-3 py-0.5 rounded-full bg-[#FAF0DC] text-[#665C55] text-[13px] font-semibold">
                    4 Kategori
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[540px]">
                <thead>
                    <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.29px] text-[#665C55] uppercase">
                        <th class="px-6 py-3.5 w-[72px]">No</th>
                        <th class="px-4 py-3.5">Nama Kategori</th>
                        <th class="px-4 py-3.5">Jumlah Menu</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody id="category-table-body" class="divide-y divide-[#E3D8C9] text-[15px] text-[#26211F]"></tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('modals')

{{-- MODAL BERHASIL DISIMPAN --}}
<x-modal id="save-category-success-modal" maxWidth="max-w-[420px]">
    <div class="text-center space-y-4">
        <div class="w-14 h-14 mx-auto rounded-full bg-[#DCFCE7] flex items-center justify-center">
            <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-7 h-7">
        </div>

        <div class="space-y-1">
            <h3 class="font-display font-bold text-[22px] text-[#69110D]">Data Berhasil Disimpan</h3>
            <p id="save-category-success-desc" class="text-[14.5px] text-[#665C55]">Kategori baru telah ditambahkan ke daftar kategori menu.</p>
        </div>

        <button type="button" data-modal-close="save-category-success-modal" class="ch-btn-primary w-full h-[46px] text-[15px] cursor-pointer">
            Tutup
        </button>
    </div>
</x-modal>

{{-- MODAL DETAIL KATEGORI --}}
<x-modal id="detail-category-modal" maxWidth="max-w-[500px]">
    <div class="space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 id="detail-cat-title" class="font-display font-bold text-[22px] text-[#69110D]">Detail Kategori</h3>
                <p id="detail-cat-subtitle" class="text-[14px] text-[#665C55]">Daftar menu yang termasuk dalam kategori ini.</p>
            </div>

            <button type="button" data-modal-close="detail-category-modal" aria-label="Tutup" class="p-1.5 rounded-[8px] hover:bg-[#FAF0DC] cursor-pointer">
                <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}" alt="" class="w-5 h-5">
            </button>
        </div>

        <div id="detail-cat-list" class="max-h-[280px] overflow-y-auto divide-y divide-[#E3D8C9] border border-[#E3D8C9] rounded-[12px] bg-[#FFFCF7]"></div>

        <div class="flex justify-end">
            <button type="button" data-modal-close="detail-category-modal" class="ch-btn-secondary h-[44px] px-5 text-[14.5px] cursor-pointer">Tutup</button>
        </div>
    </div>
</x-modal>

{{-- MODAL UBAH KATEGORI --}}
<x-modal id="edit-category-modal" maxWidth="max-w-[440px]">
    <form id="edit-category-form" class="space-y-4" novalidate>
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-display font-bold text-[22px] text-[#69110D]">Ubah Kategori</h3>
                <p class="text-[14px] text-[#665C55]">Perbarui nama kategori yang dipilih.</p>
            </div>

            <button type="button" data-modal-close="edit-category-modal" aria-label="Tutup" class="p-1.5 rounded-[8px] hover:bg-[#FAF0DC] cursor-pointer">
                <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}" alt="" class="w-5 h-5">
            </button>
        </div>

        <div>
            <label for="edit-category-input" class="block font-semibold text-[15px] text-[#26211F] mb-1.5">Nama Kategori</label>

            <input id="edit-category-input" type="text" class="ch-input w-full h-[48px] px-4 text-[15.5px]">

            <p id="edit-category-error" class="hidden text-[13.5px] text-[#B42318] mt-1.5"></p>
        </div>

        <div class="flex items-center justify-end gap-3 pt-1">
            <button type="button" data-modal-close="edit-category-modal" class="ch-btn-secondary h-[44px] px-5 text-[14.5px] cursor-pointer">Batal</button>
            <button type="submit" class="ch-btn-primary h-[44px] px-5 text-[14.5px] cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>
</x-modal>

{{-- MODAL HAPUS KATEGORI --}}
<x-modal id="delete-category-modal" maxWidth="max-w-[430px]">
    <div class="space-y-4">
        <div class="flex items-start gap-3">
            <div class="w-11 h-11 rounded-[12px] bg-[#FFEDEA] flex items-center justify-center shrink-0">
                <img src="{{ asset('assets/figma/3ce1af8c34c5e421.svg') }}" alt="" class="w-5 h-5">
            </div>

            <div>
                <h3 class="font-display font-bold text-[21px] text-[#69110D]">Hapus Kategori?</h3>
                <p id="delete-cat-confirm-text" class="text-[14.5px] text-[#665C55] mt-1">Tindakan ini akan menghapus kategori secara permanen dari daftar.</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-1">
            <button type="button" data-modal-close="delete-category-modal" class="ch-btn-secondary h-[44px] px-5 text-[14.5px] cursor-pointer">Batal</button>

            <button id="confirm-delete-cat-btn" type="button" class="h-[44px] px-5 rounded-[12px] bg-[#B42318] hover:bg-[#950A16] text-white font-semibold text-[14.5px] cursor-pointer">Ya, Hapus</button>
        </div>
    </div>
</x-modal>

@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    const tbody = document.getElementById('category-table-body');

    const addForm = document.getElementById('add-category-form');
    const addInput = document.getElementById('new-category-name');
    const addError = document.getElementById('add-category-error');

    const countPill = document.getElementById('category-count-pill');
    const blockedAlert = document.getElementById('blocked-delete-alert');
    const blockedText = document.getElementById('blocked-delete-text');

    let editingCategoryId = null;
    let deletingCategoryId = null;

    // MENUTUP ALERT KATEGORI
    document.getElementById('dismiss-blocked-alert').addEventListener('click', () => {
        blockedAlert.classList.add('hidden');
    });

    // MENGHITUNG JUMLAH MENU DALAM KATEGORI
    function menuCount(state, catId) {
        return state.menus.filter((m) => Number(m.categoryId) === Number(catId)).length;
    }

    // MENAMPILKAN SEMUA KATEGORI TANPA SEARCH
    function render() {
        const state = store.load();
        const filtered = state.categories;

        countPill.textContent = `${state.categories.length} Kategori`;

        if (filtered.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="px-6 py-8 text-center text-[#665C55]">Belum ada kategori.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map((cat, index) => {
            const count = menuCount(state, cat.id);

            return `
                <tr class="hover:bg-[#FAF0DC]/45 transition-colors">
                    <td class="px-6 py-4 text-[#665C55] font-semibold">${index + 1}</td>

                    <td class="px-4 py-4 font-semibold text-[#26211F]">
                        ${store.escapeHtml(cat.name)}
                    </td>

                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FAF0DC] text-[#665C55]">
                            ${count} Menu
                        </span>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">

                            <button type="button" data-action="detail" data-id="${cat.id}"
                                    class="h-[36px] px-3 rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold cursor-pointer">
                                <img src="/assets/figma/1eac05bbac0e85d7.svg" alt="" class="w-4 h-4">
                                <span>Detail</span>
                            </button>

                            <button type="button" data-action="edit" data-id="${cat.id}"
                                    class="h-[36px] px-3 rounded-[9px] border border-[#897B70] bg-[#FFFCF7] hover:bg-[#FAF0DC] inline-flex items-center gap-1.5 text-[13.5px] font-semibold cursor-pointer">
                                <img src="/assets/figma/083c7b93af210d55.svg" alt="" class="w-4 h-4">
                                <span>Ubah</span>
                            </button>

                            <button type="button" data-action="delete" data-id="${cat.id}"
                                    class="h-[36px] px-3 rounded-[9px] border border-[#B42318]/25 bg-[#FFEDEA] hover:bg-[#FAD4CF] text-[#B42318] inline-flex items-center gap-1.5 text-[13.5px] font-semibold cursor-pointer">
                                <img src="/assets/figma/3ce1af8c34c5e421.svg" alt="" class="w-4 h-4">
                                <span>Hapus</span>
                            </button>

                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // TAMBAH KATEGORI
    addForm.addEventListener('submit', (e) => {
        e.preventDefault();

        addError.classList.add('hidden');

        const name = addInput.value.trim();

        if (!name) {
            addError.textContent = 'Nama kategori wajib diisi.';
            addError.classList.remove('hidden');
            addInput.focus();
            return;
        }

        const state = store.load();

        if (state.categories.some((c) => c.name.toLowerCase() === name.toLowerCase())) {
            addError.textContent = 'Nama kategori tersebut sudah terdaftar.';
            addError.classList.remove('hidden');
            return;
        }

        state.categories.push({
            id: store.nextId(state.categories),
            name
        });

        store.save(state);

        addInput.value = '';

        render();

        document.getElementById('save-category-success-desc').textContent =
            `Kategori "${name}" berhasil disimpan.`;

        store.openModal('save-category-success-modal');
    });

    // EVENT TOMBOL DETAIL, UBAH, DAN HAPUS
    tbody.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-action]');

        if (!btn) return;

        const action = btn.getAttribute('data-action');
        const id = Number(btn.getAttribute('data-id'));

        const state = store.load();

        const cat = state.categories.find((c) => Number(c.id) === id);

        if (!cat) return;

        // DETAIL KATEGORI
        if (action === 'detail') {
            const linked = state.menus.filter((m) => Number(m.categoryId) === id);

            document.getElementById('detail-cat-title').textContent =
                `Kategori: ${cat.name}`;

            document.getElementById('detail-cat-subtitle').textContent =
                `${linked.length} menu terdaftar pada kategori ini.`;

            const listEl = document.getElementById('detail-cat-list');

            if (linked.length === 0) {
                listEl.innerHTML = '<p class="p-4 text-center text-[14px] text-[#665C55]">Belum ada menu di kategori ini.</p>';
            } else {
                listEl.innerHTML = linked.map((m) => `
                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                        <span class="font-medium text-[14.5px] text-[#26211F]">
                            ${store.escapeHtml(m.name)}
                        </span>
                        <span class="font-semibold text-[14px] text-[#69110D]">
                            ${store.formatRp(m.price)}
                        </span>
                    </div>
                `).join('');
            }

            store.openModal('detail-category-modal');

        } else if (action === 'edit') {

            // UBAH KATEGORI
            editingCategoryId = id;

            document.getElementById('edit-category-input').value = cat.name;

            document.getElementById('edit-category-error').classList.add('hidden');

            store.openModal('edit-category-modal');

        } else if (action === 'delete') {

            // HAPUS KATEGORI
            const count = menuCount(state, id);

            if (count > 0) {
                blockedText.textContent =
                    `Kategori "${cat.name}" tidak dapat dihapus karena masih memiliki ${count} menu aktif.`;

                blockedAlert.classList.remove('hidden');

                blockedAlert.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });

                return;
            }

            deletingCategoryId = id;

            document.getElementById('delete-cat-confirm-text').textContent =
                `Apakah Anda yakin ingin menghapus kategori "${cat.name}"?`;

            store.openModal('delete-category-modal');
        }
    });

    // SIMPAN PERUBAHAN KATEGORI
    document.getElementById('edit-category-form').addEventListener('submit', (e) => {
        e.preventDefault();

        const errEl = document.getElementById('edit-category-error');

        const nextName = document.getElementById('edit-category-input').value.trim();

        errEl.classList.add('hidden');

        if (!nextName) {
            errEl.textContent = 'Nama kategori tidak boleh kosong.';
            errEl.classList.remove('hidden');
            return;
        }

        const state = store.load();

        if (state.categories.some((c) =>
            Number(c.id) !== editingCategoryId &&
            c.name.toLowerCase() === nextName.toLowerCase()
        )) {
            errEl.textContent = 'Nama kategori sudah digunakan.';
            errEl.classList.remove('hidden');
            return;
        }

        const target = state.categories.find((c) =>
            Number(c.id) === editingCategoryId
        );

        if (target) target.name = nextName;

        store.save(state);

        store.closeModal('edit-category-modal');

        render();

        document.getElementById('save-category-success-desc').textContent =
            `Kategori berhasil diperbarui menjadi "${nextName}".`;

        store.openModal('save-category-success-modal');
    });

    // KONFIRMASI HAPUS KATEGORI
    document.getElementById('confirm-delete-cat-btn').addEventListener('click', () => {
        const state = store.load();

        state.categories = state.categories.filter((c) =>
            Number(c.id) !== deletingCategoryId
        );

        store.save(state);

        store.closeModal('delete-category-modal');

        blockedAlert.classList.add('hidden');

        render();
    });

    // TAMPILKAN DATA SAAT HALAMAN DIBUKA
    render();
});
</script>
@endpush
