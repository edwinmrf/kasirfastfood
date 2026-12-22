@extends('layouts.panel', ['role' => 'admin', 'active' => 'kategori', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Kategori — Crave House')

@section('content')
<header>
    <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">Kelola Kategori</h1>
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
            <table class="w-full min-w-[620px] border-collapse text-left">
                <thead>
                    <tr>
                        <th class="w-[72px] border-b border-[#E3D8C9] bg-[#FAF0DC] px-5 py-3 text-[13px] font-semibold uppercase tracking-[0.29px] text-[#665C55]">No</th>
                        <th class="border-b border-[#E3D8C9] bg-[#FAF0DC] px-4 py-3 text-[13px] font-semibold uppercase tracking-[0.29px] text-[#665C55]">Nama Kategori</th>
                        <th class="border-b border-[#E3D8C9] bg-[#FAF0DC] px-4 py-3 text-[13px] font-semibold uppercase tracking-[0.29px] text-[#665C55]">Jumlah Menu</th>
                        <th class="border-b border-[#E3D8C9] bg-[#FAF0DC] px-5 py-3 text-right text-[13px] font-semibold uppercase tracking-[0.29px] text-[#665C55]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-kategori-tbody" class="divide-y divide-[#E3D8C9] text-[14.5px] text-[#26211F]">
                    @forelse ($categories as $index => $category)
                        <tr class="transition-colors hover:bg-[#FCF6EA]">
                            <td class="px-5 py-4 text-[#665C55]">{{ $index + 1 }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold">{{ $category->name }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full bg-[#FAF0DC] px-3 py-1 text-[13px] font-semibold text-[#665C55]">{{ $category->menus_count }} menu</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                            data-action="edit"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-url="{{ route('admin.kategori.update', $category) }}"
                                            class="rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] px-3 py-2 text-[13px] font-semibold text-[#69110D] hover:bg-[#FAF0DC]">
                                        Ubah
                                    </button>
                                    <button type="button"
                                            data-action="delete"
                                            data-name="{{ $category->name }}"
                                            data-url="{{ route('admin.kategori.destroy', $category) }}"
                                            data-menu-count="{{ $category->menus_count }}"
                                            class="rounded-[9px] border border-[#B42318]/25 bg-[#FFEDEA] px-3 py-2 text-[13px] font-semibold text-[#B42318] hover:bg-[#FAD4CF]">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-12 text-center text-[#665C55]">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@push('modals')
<x-modal id="edit-kategori-modal" maxWidth="max-w-[440px]">
    <form id="edit-kategori-form" method="POST" class="space-y-5">
        @csrf
        @method('PATCH')
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Ubah Kategori</h3>
            <p class="mt-1 text-[14px] text-[#665C55]">Perbarui nama kategori pada katalog menu.</p>
        </div>
        <label for="edit-kategori-name" class="block text-sm font-semibold text-[#26211F]">
            Nama Kategori
            <input id="edit-kategori-name" name="name" type="text" maxlength="100" required class="ch-input mt-1.5 h-12 w-full px-4">
        </label>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="edit-kategori-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button type="submit" class="ch-btn-primary h-[44px] px-5 text-[14px]">Simpan Perubahan</button>
        </div>
    </form>
</x-modal>

<x-modal id="delete-kategori-modal" maxWidth="max-w-[430px]">
    <div class="space-y-5">
        <div>
            <h3 id="delete-kategori-title" class="font-display text-[21px] font-bold text-[#69110D]">Hapus Kategori?</h3>
            <p id="delete-kategori-text" class="mt-2 text-[14.5px] text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="delete-kategori-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button id="confirm-delete-kategori-btn" type="button" class="h-[44px] rounded-[12px] bg-[#B42318] px-5 text-[14px] font-semibold text-white hover:bg-[#950A16]">Ya, Hapus</button>
        </div>
    </div>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    let targetUrl = null;

    function openModal(id) {
        if (store && typeof store.openModal === 'function') {
            store.openModal(id);
        }
    }

    function submitAction(url, method) {
        if (!url) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';

        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = method;

        form.appendChild(csrf);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }

    document.querySelectorAll('#admin-kategori-tbody [data-action]').forEach((button) => {
        button.addEventListener('click', () => {
            const action = button.dataset.action;
            const name = button.dataset.name || '';
            targetUrl = button.dataset.url || null;

            if (action === 'edit') {
                const form = document.getElementById('edit-kategori-form');
                form.action = targetUrl;
                document.getElementById('edit-kategori-name').value = name;
                openModal('edit-kategori-modal');
            }

            if (action === 'delete') {
                const menuCount = Number(button.dataset.menuCount || 0);
                const title = document.getElementById('delete-kategori-title');
                const text = document.getElementById('delete-kategori-text');
                const confirmButton = document.getElementById('confirm-delete-kategori-btn');

                if (menuCount > 0) {
                    title.textContent = 'Kategori Tidak Dapat Dihapus';
                    text.textContent = `Kategori "${name}" masih digunakan oleh ${menuCount} menu. Hapus atau pindahkan menu tersebut terlebih dahulu.`;
                    confirmButton.classList.add('hidden');
                } else {
                    title.textContent = 'Hapus Kategori?';
                    text.textContent = `Apakah Anda yakin ingin menghapus kategori "${name}"?`;
                    confirmButton.classList.remove('hidden');
                }
                openModal('delete-kategori-modal');
            }
        });
    });

    document.getElementById('confirm-delete-kategori-btn').addEventListener('click', () => {
        submitAction(targetUrl, 'DELETE');
    });
});
</script>
@endpush
