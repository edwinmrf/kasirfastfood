@extends('layouts.panel', ['role' => 'admin', 'active' => 'menu', 'subtitle' => 'Panel Admin'])

@section('title', 'Form Menu — Crave House')

@section('content')
<div class="space-y-2">
    <a href="{{ route('admin.menu') }}" class="inline-flex items-center gap-2 font-semibold text-[15px] text-[#665C55] hover:text-[#B50B1A]">
        <img src="{{ asset('assets/figma/ee88880ee955d592.svg') }}" alt="" class="w-[18px] h-[18px]">
        <span>Kembali ke Daftar Menu</span>
    </a>

    <div class="flex flex-wrap items-center gap-3 pt-1">
        <h1 id="menu-form-heading" class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
            Tambah Menu Baru
        </h1>
        <span id="menu-form-mode-badge" class="px-3 py-1 rounded-full bg-[#FFEEDB] text-[#442C00] text-[13.5px] font-semibold">
            Mode Tambah
        </span>
    </div>
    <p class="text-[15.5px] sm:text-[16.4px] text-[#665C55]">
        Lengkapi informasi foto, kategori, harga, dan ketersediaan menu untuk kasir.
    </p>
</div>

<section class="ch-card overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

    <form id="menu-form" class="p-6 sm:p-8 space-y-6" novalidate>
        <div id="menu-form-error" class="hidden rounded-[12px] bg-[#FFEDEA] border border-[#B42318]/20 px-4 py-3 text-[14.5px] text-[#B42318]"></div>

        <div class="grid grid-cols-1 lg:grid-cols-[320px_1fr] gap-8 items-start">
            {{-- Photo Preview & Picker --}}
            <div class="space-y-3">
                <label class="block font-semibold text-[15.5px] text-[#26211F]">Foto Menu</label>
                <div class="aspect-[4/3] w-full rounded-[12px] overflow-hidden border border-[#E3D8C9] bg-[#FAF0DC]">
                    <img id="menu-photo-preview" src="{{ asset('assets/figma/cd8b1aab245e75a9.png') }}" alt="Pratinjau foto menu"
                         class="w-full h-full object-cover">
                </div>

                <label for="menu-photo-upload"
                       class="ch-btn-secondary w-full h-[46px] px-4 inline-flex items-center justify-center gap-2 text-[14.5px] cursor-pointer">
                    <img src="{{ asset('assets/figma/8de084d259602f2e.svg') }}" alt="" class="w-[18px] h-[18px]">
                    <span>Unggah Foto (JPG / PNG)</span>
                </label>
                <input id="menu-photo-upload" type="file" accept="image/*" class="hidden">

                <div class="space-y-1.5 pt-1">
                    <p class="text-[12.5px] font-semibold text-[#665C55]">Atau pilih foto preset Crave House:</p>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach ([
                            ['url' => '/assets/figma/cd8b1aab245e75a9.png', 'label' => 'Burger'],
                            ['url' => '/assets/figma/134809930ba89a05.png', 'label' => 'Chicken'],
                            ['url' => '/assets/figma/856f1ba621980e80.png', 'label' => 'Fries'],
                            ['url' => '/assets/figma/4b1f5aa26aa4c036.png', 'label' => 'Drink'],
                        ] as $preset)
                            <button type="button" data-preset-img="{{ $preset['url'] }}"
                                    class="rounded-[8px] overflow-hidden border-2 border-[#E3D8C9] hover:border-[#B50B1A] aspect-square cursor-pointer">
                                <img src="{{ $preset['url'] }}" alt="{{ $preset['label'] }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Form Fields --}}
            <div class="space-y-5">
                <div>
                    <label for="menu-name-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">
                        Nama Menu
                    </label>
                    <input id="menu-name-input" type="text" placeholder="Contoh: Classic Beef Burger"
                           class="ch-input w-full h-[48px] px-4 text-[15.5px]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="menu-category-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">
                            Kategori
                        </label>
                        <div class="relative">
                            <select id="menu-category-input" class="ch-input w-full h-[48px] pl-4 pr-10 text-[15.5px] appearance-none cursor-pointer"></select>
                            <img src="{{ asset('assets/figma/90718fb791e45ed9.svg') }}" alt="" class="w-4 h-4 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                        </div>
                    </div>

                    <div>
                        <label for="menu-price-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">
                            Harga Jual (Rupiah)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-[15px] text-[#665C55]">Rp</span>
                            <input id="menu-price-input" type="number" min="500" step="500" placeholder="25000"
                                   class="ch-input w-full h-[48px] pl-12 pr-4 text-[15.5px]">
                        </div>
                    </div>
                </div>

                <div>
                    <span class="block font-semibold text-[15.5px] text-[#26211F] mb-2">Status Ketersediaan</span>
                    <div class="grid grid-cols-2 gap-3 max-w-[360px]">
                        <label class="flex items-center justify-center gap-2 h-[46px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] px-4 font-semibold text-[15px] cursor-pointer has-[:checked]:bg-[#DCFCE7] has-[:checked]:border-[#166534] has-[:checked]:text-[#166534]">
                            <input type="radio" name="menu-available" value="1" checked class="sr-only">
                            <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-4 h-4">
                            <span>Tersedia</span>
                        </label>
                        <label class="flex items-center justify-center gap-2 h-[46px] rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] px-4 font-semibold text-[15px] cursor-pointer has-[:checked]:bg-[#FFEDEA] has-[:checked]:border-[#B42318] has-[:checked]:text-[#B42318]">
                            <input type="radio" name="menu-available" value="0" class="sr-only">
                            <img src="{{ asset('assets/figma/c0df3d122e368dcf.svg') }}" alt="" class="w-4 h-4">
                            <span>Habis</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label for="menu-desc-input" class="block font-semibold text-[15.5px] text-[#26211F] mb-1.5">
                        Deskripsi Singkat
                    </label>
                    <textarea id="menu-desc-input" rows="3" placeholder="Tuliskan deskripsi singkat komposisi menu..."
                              class="ch-input w-full p-4 text-[15px] resize-y"></textarea>
                </div>
            </div>
        </div>

        <div class="pt-5 border-t border-[#E3D8C9] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
            <a href="{{ route('admin.menu') }}" class="ch-btn-secondary h-[48px] px-6 inline-flex items-center justify-center text-[15.5px]">
                Batal
            </a>
            <button type="submit" class="ch-btn-primary h-[48px] px-6 inline-flex items-center justify-center gap-2 text-[15.5px] cursor-pointer">
                <img src="{{ asset('assets/figma/b6c2cb77c0bbf813.svg') }}" alt="" class="w-[18px] h-[18px]">
                <span id="menu-submit-label">Simpan Menu</span>
            </button>
        </div>
    </form>
</section>
@endsection

@push('modals')
<x-modal id="menu-saved-modal" maxWidth="max-w-[430px]">
    <div class="text-center space-y-4">
        <div class="w-14 h-14 mx-auto rounded-full bg-[#DCFCE7] flex items-center justify-center">
            <img src="{{ asset('assets/figma/9bd31859868e59c5.svg') }}" alt="" class="w-7 h-7">
        </div>
        <div class="space-y-1">
            <h3 class="font-display font-bold text-[22px] text-[#69110D]">Menu Berhasil Disimpan</h3>
            <p id="menu-saved-desc" class="text-[14.5px] text-[#665C55]">Perubahan menu telah disimpan dan langsung tersedia untuk kasir.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
            <button id="menu-saved-add-more" type="button" class="ch-btn-secondary h-[46px] text-[14.5px] cursor-pointer">
                Tambah Lagi
            </button>
            <a href="{{ route('admin.menu') }}" class="ch-btn-primary h-[46px] inline-flex items-center justify-center text-[14.5px]">
                Ke Daftar Menu
            </a>
        </div>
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
    const editingMenu = editId ? state.menus.find((m) => Number(m.id) === editId) : null;

    const categorySelect = document.getElementById('menu-category-input');
    categorySelect.innerHTML = state.categories.map((c) => `<option value="${c.id}">${store.escapeHtml(c.name)}</option>`).join('');

    const photoPreview = document.getElementById('menu-photo-preview');
    const photoUpload = document.getElementById('menu-photo-upload');
    const nameInput = document.getElementById('menu-name-input');
    const priceInput = document.getElementById('menu-price-input');
    const descInput = document.getElementById('menu-desc-input');
    const errorBox = document.getElementById('menu-form-error');
    let selectedPhoto = '/assets/figma/cd8b1aab245e75a9.png';

    if (editingMenu) {
        document.getElementById('menu-form-heading').textContent = 'Ubah Data Menu';
        document.getElementById('menu-form-mode-badge').textContent = 'Mode Ubah';
        document.getElementById('menu-submit-label').textContent = 'Simpan Perubahan';
        selectedPhoto = editingMenu.image;
        photoPreview.src = selectedPhoto;
        nameInput.value = editingMenu.name;
        categorySelect.value = String(editingMenu.categoryId);
        priceInput.value = editingMenu.price;
        descInput.value = editingMenu.description || '';
        const radio = document.querySelector(`input[name="menu-available"][value="${editingMenu.available ? '1' : '0'}"]`);
        if (radio) radio.checked = true;
    }

    document.querySelectorAll('[data-preset-img]').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedPhoto = btn.getAttribute('data-preset-img');
            photoPreview.src = selectedPhoto;
        });
    });

    photoUpload.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            selectedPhoto = String(reader.result);
            photoPreview.src = selectedPhoto;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('menu-form').addEventListener('submit', (e) => {
        e.preventDefault();
        errorBox.classList.add('hidden');

        const name = nameInput.value.trim();
        const categoryId = Number(categorySelect.value);
        const price = Math.round(Number(priceInput.value));
        const available = document.querySelector('input[name="menu-available"]:checked')?.value === '1';
        const description = descInput.value.trim();

        if (!name || !price || price < 500) {
            errorBox.textContent = 'Pastikan nama menu terisi dan harga minimal Rp500.';
            errorBox.classList.remove('hidden');
            return;
        }

        const latest = store.load();
        if (editingMenu) {
            const target = latest.menus.find((m) => Number(m.id) === editId);
            if (target) {
                target.name = name;
                target.categoryId = categoryId;
                target.price = price;
                target.available = available;
                target.image = selectedPhoto;
                target.description = description;
            }
            document.getElementById('menu-saved-desc').textContent = `Menu "${name}" berhasil diperbarui.`;
        } else {
            latest.menus.push({
                id: store.nextId(latest.menus),
                name,
                categoryId,
                price,
                available,
                image: selectedPhoto,
                description,
            });
            document.getElementById('menu-saved-desc').textContent = `Menu "${name}" berhasil ditambahkan ke katalog.`;
        }

        store.save(latest);
        store.openModal('menu-saved-modal');
    });

    document.getElementById('menu-saved-add-more').addEventListener('click', () => {
        window.location.href = '{{ route('admin.menu.form') }}';
    });
});
</script>
@endpush
