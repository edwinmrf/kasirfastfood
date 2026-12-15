@props(['variant' => 'neutral'])

@php
    $styles = [
        'success' => 'bg-[#DCFCE7] text-[#166534]',
        'warning' => 'bg-[#FEF3C7] text-[#854D0E]',
        'error' => 'bg-[#FFEDEA] text-[#B42318]',
        'secondary' => 'bg-[#FFEEDB] text-[#442C00]',
        'primary' => 'bg-[#FFEDEB] text-[#680008]',
        'accent' => 'bg-[#F5AC23] text-[#26211F]',
        'neutral' => 'bg-[#FAF0DC] text-[#665C55]',
    ];
    $cls = $styles[$variant] ?? $styles['neutral'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13.5px] font-semibold leading-[18px] tracking-[0.25px] whitespace-nowrap $cls"]) }}>
    {{ $slot }}
</span>
