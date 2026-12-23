@extends('layouts.panel', ['role' => 'admin', 'active' => 'menu', 'subtitle' => 'Panel Admin'])

@section('title', $menu->exists ? 'Ubah Menu — Crave House' : 'Tambah Menu — Crave House')

@section('content')
<div>
    <a href="{{ route('admin.menu') }}" class="font-semibold text-[#665C55] hover:text-[#B50B1A]">← Kembali ke Daftar Menu</a>
    <h1 class="mt-3 font-display text-[28px] font-bold text-[#69110D]">{{ $menu->exists ? 'Ubah Menu' : 'Tambah Menu Baru' }}</h1>
</div>

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<section class="ch-card w-full overflow-hidden">
    <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 p-6 sm:p-8 lg:grid-cols-[280px_1fr]">
        @csrf
        @if ($formMethod === 'PATCH')
            @method('PATCH')
        @endif
        <input id="image-preset" type="hidden" name="image_preset" value="{{ old('image_preset', $imagePreset) }}">
        <div class="space-y-3">
            <label for="menu-image" class="block text-sm font-semibold text-[#26211F]">Foto Menu</label>
            <img id="image-preview" src="{{ $previewImage }}" alt="Pratinjau foto menu" class="aspect-[4/3] w-full rounded-xl border border-[#E3D8C9] bg-[#FAF0DC] object-cover">
            <div class="grid grid-cols-4 gap-2">
                @foreach ([
                    '/assets/figma/cd8b1aab245e75a9.png',
                    '/assets/figma/134809930ba89a05.png',
                    '/assets/figma/856f1ba621980e80.png',
                    '/assets/figma/4b1f5aa26aa4c036.png',
                ] as $preset)
                    <button type="button" data-preset="{{ $preset }}" aria-label="Pilih foto preset"
                            class="overflow-hidden rounded-lg border-2 {{ old('image_preset', $imagePreset) === $preset ? 'border-[#B50B1A]' : 'border-[#D8CABC]' }} hover:border-[#B50B1A]">
                        <img src="{{ $preset }}" alt="" class="aspect-square w-full object-cover">
                    </button>
                @endforeach
            </div>
            <label for="menu-image" class="flex h-[44px] cursor-pointer items-center justify-center gap-2 rounded-xl border border-dashed border-[#B8A99A] bg-[#FFFCF7] px-3 text-[13px] font-semibold text-[#26211F] transition-colors hover:border-[#B50B1A] hover:bg-[#FAF0DC]">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L8 8m4-4 4 4M5 20h14"/>
                </svg>
                <span>Pilih Foto</span>
            </label>
            <input id="menu-image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" hidden>
        </div>

        <div class="space-y-5">
            <label class="block text-sm font-semibold text-[#26211F]">
                Nama Menu
                <input name="name" type="text" maxlength="120" required value="{{ old('name', $menu->name) }}" class="ch-input mt-1.5 h-12 w-full px-4">
            </label>
            <label class="block text-sm font-semibold text-[#26211F]">
                Kategori
                <select name="category_id" required class="ch-input mt-1.5 h-12 w-full px-4">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $menu->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-semibold text-[#26211F]">
                Harga Jual (Rupiah)
                <input name="price" type="number" min="500" max="1000000000" step="1" required value="{{ old('price', $menu->price) }}" class="ch-input mt-1.5 h-12 w-full px-4">
            </label>
            <fieldset>
                <legend class="mb-2 text-sm font-semibold text-[#26211F]">Status Ketersediaan</legend>
                <div class="flex gap-5">
                    <label class="inline-flex items-center gap-2"><input type="radio" name="is_available" value="1" @checked((string) old('is_available', $menu->exists ? (int) $menu->is_available : 1) === '1')> Tersedia</label>
                    <label class="inline-flex items-center gap-2"><input type="radio" name="is_available" value="0" @checked((string) old('is_available', $menu->exists ? (int) $menu->is_available : 1) === '0')> Habis</label>
                </div>
            </fieldset>
            <label class="block text-sm font-semibold text-[#26211F]">
                Deskripsi
                <textarea name="description" rows="3" maxlength="1000" class="ch-input mt-1.5 w-full p-4">{{ old('description', $menu->description) }}</textarea>
            </label>
            <div class="flex flex-col-reverse justify-end gap-3 border-t border-[#E3D8C9] pt-5 sm:flex-row">
                <a href="{{ route('admin.menu') }}" class="ch-btn-secondary inline-flex h-12 items-center justify-center px-6">Batal</a>
                <button type="submit" class="ch-btn-primary h-12 px-6">{{ $menu->exists ? 'Simpan Perubahan' : 'Simpan Menu' }}</button>
            </div>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const presetInput = document.getElementById('image-preset');
    const imageInput = document.getElementById('menu-image');
    const preview = document.getElementById('image-preview');

    document.querySelectorAll('[data-preset]').forEach((button) => {
        button.addEventListener('click', () => {
            presetInput.value = button.dataset.preset;
            imageInput.value = '';
            preview.src = button.dataset.preset;
            document.querySelectorAll('[data-preset]').forEach((presetButton) => {
                presetButton.classList.toggle('border-[#B50B1A]', presetButton === button);
                presetButton.classList.toggle('border-[#D8CABC]', presetButton !== button);
            });
        });
    });

    imageInput.addEventListener('change', () => {
        const [file] = imageInput.files;
        if (file) {
            presetInput.value = '';
            preview.src = URL.createObjectURL(file);
            document.querySelectorAll('[data-preset]').forEach((presetButton) => {
                presetButton.classList.remove('border-[#B50B1A]');
                presetButton.classList.add('border-[#D8CABC]');
            });
        }
    });
});
</script>
@endpush
