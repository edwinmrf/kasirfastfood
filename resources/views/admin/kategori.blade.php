
@extends('layouts.panel', ['role' => 'admin', 'active' => 'kategori', 'subtitle' => 'Panel Admin'])

@section('title', 'Kategori Menu — Crave House')

@section('content')

<h1 class="font-display font-bold text-[28px] text-[#69110D]">Kelola Kategori</h1>

<style>
    .kategori-page {
        width: 100%;
    }

    .kategori-layout {
        display: grid;
        grid-template-columns: minmax(250px, 0.95fr) minmax(0, 1.95fr);
        gap: 16px;
        align-items: start;
    }

    .kategori-card {
        background: #FFFCF7;
        border: 1px solid #E3D8C9;
        border-radius: 11px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.12);
        overflow: hidden;
        min-width: 0;
    }

    .kategori-form {
        padding: 17px 18px 16px;
    }

    .kategori-input {
        display: block;
        width: 100%;
        height: 29px;
        padding: 0 10px;
        border: 1px solid #CFC2B2;
        border-radius: 7px;
        background: #fff;
        font-size: 11px;
        color: #26211F;
        outline: none;
    }

    .kategori-input:focus {
        border-color: #B80F1C;
        box-shadow: 0 0 0 2px rgba(184,15,28,.10);
    }

    .kategori-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        height: 29px;
        margin-top: 12px;
        border: none;
        border-radius: 7px;
        background: #B80F1C;
        color: white;
        font-size: 11px;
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
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .2px;
    }

    .kategori-table th {
        padding: 10px 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .kategori-table td {
        padding: 11px 13px;
        border-bottom: 1px solid #E8DFD2;
        font-size: 11px;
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
        gap: 5px;
        min-height: 26px;
        padding: 4px 9px;
        border: 1px solid #E3D8C9;
        border-radius: 7px;
        background: white;
        color: #51483F;
        font-size: 10px;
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
        font-size: 11px;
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
            min-width: 460px;
        }
    }
</style>

<div class="kategori-page space-y-5">

    {{-- JUDUL --}}
    <header>
        <h1 class="font-display font-bold text-[28px] sm:text-[32px] text-[#69110D]">
            Kategori Menu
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

                    <p class="mt-1 text-[11px] text-[#665C55]">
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
                        class="block mb-1 text-[11px] font-semibold text-[#26211F]"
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
                                <td class="text-[#665C55]" data-menu-count="{{ $category->menus_count }}">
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
                                            method="POST"
                                            action="{{ route('admin.kategori.destroy', $category) }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="kategori-btn kategori-btn-delete"
                                                data-action="delete"
                                            >
                                                <span>▤</span>
                                                Hapus
                                            </button>
                                        </form>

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

{{-- SCRIPT UBAH KATEGORI --}}
<script>
    document.querySelectorAll('[data-edit-category]').forEach(button => {
        button.addEventListener('click', function () {
            const categoryName = this.dataset.categoryName;
            const formId = this.dataset.formId;

            const newName = prompt(
                'Masukkan nama kategori baru:',
                categoryName
            );

            if (newName === null) {
                return;
            }

            if (newName.trim() === '') {
                alert('Nama kategori tidak boleh kosong.');
                return;
            }

            const form = document.getElementById(formId);
            form.querySelector('input[name="name"]').value = newName.trim();
            form.submit();
        });
    });
</script>

@endsection
