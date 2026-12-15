@props(['id', 'maxWidth' => 'max-w-[460px]'])

<div id="{{ $id }}" data-ch-modal role="dialog" aria-modal="true"
     class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-black/45 backdrop-blur-[1px]">
    <div class="ch-modal-enter w-full {{ $maxWidth }} bg-[#FFFCF7] border border-[#E3D8C9] rounded-[12px] p-6 shadow-[0_12px_28px_rgba(0,0,0,0.22)]">
        {{ $slot }}
    </div>
</div>
