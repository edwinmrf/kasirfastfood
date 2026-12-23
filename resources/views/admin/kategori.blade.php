
@extends('layouts.panel', ['role' => 'admin', 'active' => 'kategori', 'subtitle' => 'Panel Admin'])

@section('title', 'Kategori Menu — Crave House')

@section('content')

<style>
    .kategori-page {
        width: 100%;
    }

    .kategori-layout {
        display: grid;
        grid-template-columns: minmax(280px, 0.72fr) minmax(0, 1.65fr);
        gap: 20px;
        align-items: start;
    }

    .kategori-card {
        background: #FFFCF7;
        border: 1px solid #E3D8C9;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
        overflow: hidden;
        min-width: 0;
    }

    .kategori-form {
        padding: 20px;
    }

    .kategori-input {
        display: block;
        width: 100%;
        height: 42px;
        padding: 0 12px;
        border: 1px solid #897B70;
        border-radius: 10px;
        background: #fff;
        font-size: 13px;
        color: #26211F;
        outline: none;
    }

    .kategori-input:focus {
        border-color: #B80F1C;
        box-shadow: 0 0 0 3px rgba(184,15,28,.10);
    }

    .kategori-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 42px;
        margin-top: 14px;
        border: none;
        border-radius: 10px;
        background: #B80F1C;
        color: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .kategori-submit:hover {
        background: #94101A;
    }

    .kategori-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .kategori-table thead {
        background: #FAF0DC;
        color: #665C55;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .kategori-table th {
        padding: 12px 16px;
        font-weight: 600;
        white-space: nowrap;
    }

    .kategori-table td {
        padding: 13px 16px;
        border-bottom: 1px solid #E8DFD2;
        font-size: 14px;
    }

    .kategori-table tbody tr:last-child td {
        border-bottom: none;
    }

    .kategori-table tbody tr:hover {
        background: #FCF6EA;
    }

    .kategori-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
    }

    .kategori-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 32px;
        padding: 6px 10px;
        border: 1px solid #E3D8C9;
        border-radius: 8px;
        background: white;
        color: #51483F;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
    }

    .kategori-btn-edit:hover {
        background: #FAF0DC;
    }

    .kategori-btn-delete {
        border-color: #EBCAC6;
        background: #FFF8F7;
        color: #B43A32;
    }

    .kategori-btn-delete:hover {
        background: #FCE9E6;
    }

    .kategori-alert {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 13px;
        border: 1px solid #E8BDB8;
        border-radius: 9px;
        background: #FFF0EE;
        color: #A52B25;
        box-shadow: 0 2px 5px rgba(0,0,0,.08);
        font-size: 12px;
    }

    .kategori-alert button {
        border: none;
        background: transparent;
        color: inherit;
        font-size: 17px;
        cursor: pointer;
    }

    @media (max-width: 900px) {
        .kategori-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 520px) {
        .kategori-table {
            min-width: 560px;
        }
    }
</style>

<div class="kategori-page space-y-6">

    {{-- JUDUL --}}
    <header>
        <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">
            Kelola Kategori
        </h1>
    </header>

    {{-- NOTIFIKASI ERROR --}}
    @if (session('error'))
        <div id="kategori-error" class="kategori-alert" role="alert">
            <div class="flex items-start gap-3">
                <span class="text-base">⊘</span>

                <div>
                    <p class="font-semibold text-[11px]">
                        Kategori tidak dapat dihapus
                    </p>

                    <p class="mt-1 leading-relaxed">
                        {{ session('error') }}
                    </p>
                </div>
            </div>

            <button
                type="button"
                onclick="document.getElementById('kategori-error').remove()"
                aria-label="Tutup notifikasi"
            >
                ×
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI SUCCESS --}}
    @if (session('success'))
        <div
            id="kategori-success"
            role="status"
            class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-xs text-green-800 flex justify-between items-center"
        >
            <span>{{ session('success') }}</span>

            <button
                type="button"
                onclick="document.getElementById('kategori-success').remove()"
            >
                ×
            </button>
        </div>
    @endif

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- GRID UTAMA --}}
    <div class="kategori-layout">

        {{-- CARD TAMBAH KATEGORI --}}
        <section class="kategori-card">

            <div class="kategori-form">

                <div class="mb-4">
                    <h2 class="font-display font-bold text-[16px] text-[#69110D]">
                        Tambah Kategori
                    </h2>

                    <p class="mt-1 text-[12px] text-[#665C55]">
                        Tambahkan kategori baru ke katalog menu.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.kategori.store') }}"
                >
                    @csrf

                    <label
                        for="category-name"
                        class="block mb-2 text-[12px] font-semibold text-[#26211F]"
                    >
                        Nama Kategori
                    </label>

                    <input
                        id="category-name"
                        name="name"
                        type="text"
                        maxlength="100"
                        required
                        value="{{ old('name') }}"
                        placeholder="Contoh: Paket Hemat"
                        class="kategori-input"
                    >

                    <button type="submit" class="kategori-submit">
                        <span>▣</span>
                        Simpan Kategori
                    </button>
                </form>

            </div>
        </section>

        {{-- CARD DAFTAR KATEGORI --}}
        <section class="kategori-card">

            <div class="overflow-x-auto">

                <table class="kategori-table">

                    <thead>
                        <tr>
                            <th style="width:72px;">No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Menu</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($categories as $category)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                {{-- NAMA KATEGORI --}}
                                <td>
                                    <span class="font-medium text-[#26211F]">
                                        {{ $category->name }}
                                    </span>

                                    <form
                                        id="edit-category-{{ $category->id }}"
                                        method="POST"
                                        action="{{ route('admin.kategori.update', $category) }}"
                                        style="display:none;"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="name"
                                            value="{{ $category->name }}"
                                        >
                                    </form>
                                </td>

                                {{-- JUMLAH MENU --}}
                                <td class="text-[#665C55] whitespace-nowrap" data-menu-count="{{ $category->menus_count }}">
                                    {{ $category->menus_count }} menu
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="kategori-actions">

                                        {{-- UBAH --}}
                                        <button
                                            type="button"
                                            class="kategori-btn kategori-btn-edit"
                                            data-action="edit"
                                            data-edit-category
                                            data-category-name="{{ $category->name }}"
                                            data-form-id="edit-category-{{ $category->id }}"
                                        >
                                            <span>✎</span>
                                            Ubah
                                        </button>

                                        {{-- HAPUS --}}
                                        <form
                                            id="delete-category-{{ $category->id }}"
                                            method="POST"
                                            action="{{ route('admin.kategori.destroy', $category) }}"
                                        >
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <button
                                            type="button"
                                            class="kategori-btn kategori-btn-delete"
                                            data-action="delete"
                                            data-category-name="{{ $category->name }}"
                                            data-form-id="delete-category-{{ $category->id }}"
                                        >
                                            <span>▤</span>
                                            Hapus
                                        </button>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="4"
                                    style="text-align:center; padding:35px 15px; color:#665C55;"
                                >
                                    Belum ada kategori.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>
        </section>

    </div>
</div>

@push('modals')
<x-modal id="edit-kategori-modal" maxWidth="max-w-[430px]">
    <div class="space-y-5">
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Ubah Nama Kategori</h3>
            <p class="mt-1 text-[13px] text-[#665C55]">Masukkan nama baru untuk kategori ini.</p>
        </div>
        <label for="edit-kategori-name" class="block text-[12px] font-semibold text-[#26211F]">Nama Kategori</label>
        <input
            id="edit-kategori-name"
            type="text"
            maxlength="100"
            class="kategori-input"
        >
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="edit-kategori-modal" class="ch-btn-secondary h-[44px] px-5 text-[13px]">Batal</button>
            <button id="confirm-edit-kategori-btn" type="button" class="ch-btn-primary h-[44px] px-5 text-[13px]">Simpan</button>
        </div>
    </div>
</x-modal>

<x-modal id="delete-kategori-modal" maxWidth="max-w-[430px]">
    <div class="space-y-5">
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Hapus Kategori?</h3>
            <p id="delete-kategori-text" class="mt-2 text-[13px] leading-relaxed text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="delete-kategori-modal" class="ch-btn-secondary h-[44px] px-5 text-[13px]">Batal</button>
            <button id="confirm-delete-kategori-btn" type="button" class="h-[44px] rounded-[12px] bg-[#B42318] px-5 text-[13px] font-semibold text-white hover:bg-[#950A16]">Ya, Hapus</button>
        </div>
    </div>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    let editFormId = null;
    let deleteFormId = null;

    function openModal(id) {
        if (store && typeof store.openModal === 'function') {
            store.openModal(id);
        }
    }

    document.querySelectorAll('[data-edit-category]').forEach(button => {
        button.addEventListener('click', () => {
            editFormId = button.dataset.formId;
            const input = document.getElementById('edit-kategori-name');
            input.value = button.dataset.categoryName || '';
            openModal('edit-kategori-modal');
            window.setTimeout(() => input.focus(), 50);
        });
    });

    document.getElementById('confirm-edit-kategori-btn').addEventListener('click', () => {
        const input = document.getElementById('edit-kategori-name');
        const newName = input.value.trim();

        if (!newName) {
            input.focus();
            return;
        }

        const form = document.getElementById(editFormId);
        form.querySelector('input[name="name"]').value = newName;
        form.submit();
    });

    document.querySelectorAll('[data-action="delete"]').forEach(button => {
        button.addEventListener('click', () => {
            deleteFormId = button.dataset.formId;
            document.getElementById('delete-kategori-text').textContent =
                `Apakah Anda yakin ingin menghapus kategori "${button.dataset.categoryName}"?`;
            openModal('delete-kategori-modal');
        });
    });

    document.getElementById('confirm-delete-kategori-btn').addEventListener('click', () => {
        const form = document.getElementById(deleteFormId);
        if (form) {
            form.submit();
        }
    });
});
</script>
@endpush

@endsection
