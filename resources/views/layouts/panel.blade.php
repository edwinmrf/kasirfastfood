@extends('layouts.base')

@php
    $role = $role ?? 'admin';
    $active = $active ?? 'dashboard';
    $panelSubtitle = $subtitle ?? ($role === 'admin' ? 'Panel Admin' : 'Panel Kasir');
@endphp

@section('body')
<div class="min-h-screen bg-[#FEF4E0] flex flex-col lg:flex-row">
    {{-- Mobile Top Bar --}}
    <header class="no-print lg:hidden sticky top-0 z-30 bg-[#FFFCF7] border-b border-[#E3D8C9]">
        <div class="h-[8px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
        <div class="flex items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}" alt="Crave House" class="w-10 h-10 rounded-[10px] object-cover shrink-0">
                <div>
                    <p class="font-display font-semibold text-[17px] leading-tight text-[#69110D]">Crave House</p>
                    <p class="text-[12px] font-semibold text-[#665C55]">{{ $panelSubtitle }}</p>
                </div>
            </div>
            <button id="mobile-sidebar-toggle" type="button" aria-label="Buka navigasi" class="inline-flex items-center justify-center w-10 h-10 rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] text-[#26211F] hover:bg-[#FAF0DC]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </header>

    {{-- Mobile Backdrop --}}
    <div id="mobile-sidebar-backdrop" class="no-print hidden fixed inset-0 z-40 bg-black/40 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="app-sidebar" class="no-print fixed lg:sticky top-0 left-0 z-50 h-screen w-[280px] shrink-0 bg-[#FFFCF7] border-r border-[#E3D8C9] flex flex-col justify-between transition-transform duration-200 ease-out -translate-x-full lg:translate-x-0">
        <div>
            <div class="h-[18px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>
            <div class="px-[18px] pt-7 pb-6 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('assets/figma/9bbdd829c9f0c583.png') }}" alt="Crave House" class="w-[51px] h-[51px] rounded-[12px] object-cover shrink-0">
                    <div>
                        <p class="font-display font-semibold text-[18.75px] leading-[25.78px] text-[#69110D]">Crave House</p>
                        <p class="text-[14px] font-semibold leading-[18.75px] tracking-[0.29px] text-[#665C55]">{{ $panelSubtitle }}</p>
                    </div>
                </div>
                <button id="mobile-sidebar-close" type="button" aria-label="Tutup navigasi" class="lg:hidden p-1.5 rounded-[8px] text-[#665C55] hover:bg-[#FAF0DC]">
                    <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}" alt="" class="w-5 h-5">
                </button>
            </div>

            <nav class="px-[14px] space-y-1.5" aria-label="Menu Utama">
                @if ($role === 'admin')
                    @php
                        $navItems = [
                            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('admin.dashboard'), 'iconActive' => 'c7fbdb6e2e4db0e7.svg', 'icon' => '310475a09fb70018.svg'],
                            ['key' => 'kategori', 'label' => 'Kategori', 'href' => route('admin.kategori'), 'iconActive' => '0ab7bcecf31d0343.svg', 'icon' => 'a646b6d9219a8c3c.svg'],
                            ['key' => 'menu', 'label' => 'Menu', 'href' => route('admin.menu'), 'iconActive' => '37f68fec1acaa84e.svg', 'icon' => '334e3c34f89c9ac5.svg'],
                            ['key' => 'akun', 'label' => 'Akun Kasir', 'href' => route('admin.akun'), 'iconActive' => 'c7640acb767dd7a1.svg', 'icon' => '3bd34fc5a46605b4.svg'],
                            ['key' => 'riwayat', 'label' => 'Riwayat Transaksi', 'href' => route('admin.riwayat'), 'iconActive' => 'dfa8ce276843b7bb.svg', 'icon' => '3f884de1a1fe3fa5.svg'],
                        ];
                    @endphp
                @else
                    @php
                        $navItems = [
                            ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => route('kasir.dashboard'), 'iconActive' => 'c7fbdb6e2e4db0e7.svg', 'icon' => '310475a09fb70018.svg'],
                            ['key' => 'pesanan', 'label' => 'Pesanan Baru', 'href' => route('kasir.pesanan'), 'iconActive' => 'e44b99d5c00538c0.svg', 'icon' => '7273b1a05df94b90.svg'],
                            ['key' => 'riwayat', 'label' => 'Riwayat Transaksi', 'href' => route('kasir.riwayat'), 'iconActive' => '4e60056eaa0faca8.svg', 'icon' => '4cddc8cd4bd715a4.svg'],
                        ];
                    @endphp
                @endif

                @foreach ($navItems as $item)
                    @php $isActive = $active === $item['key']; @endphp
                    <a href="{{ $item['href'] }}"
                       class="flex items-center gap-3.5 h-[51.5px] px-[14px] rounded-[12px] font-semibold text-[16.4px] leading-[23.4px] transition-colors {{ $isActive ? 'bg-[#B50B1A] text-white' : 'text-[#26211F] hover:bg-[#FAF0DC]' }}">
                        <img src="{{ asset('assets/figma/' . ($isActive ? $item['iconActive'] : $item['icon'])) }}" alt="" class="w-[21px] h-[21px] shrink-0">
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="border-t border-[#E3D8C9]">
            <div class="p-[18px] space-y-3">
                <div>
                    <p id="sidebar-user-name" class="font-semibold text-[16.4px] leading-[23.4px] text-[#26211F]">
                        {{ request()->user()->name }}
                    </p>
                    <p id="sidebar-user-role" class="font-semibold text-[14px] leading-[18.75px] tracking-[0.29px] text-[#665C55]">
                        {{ $role === 'admin' ? 'Admin Restoran' : 'Kasir Aktif' }}
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex h-[51.5px] w-full items-center gap-3 rounded-[10px] px-[14px] text-left font-semibold text-[16.4px] text-[#B42318] transition-colors hover:bg-[#FFEDEA]">
                        <img src="{{ asset('assets/figma/56da6788c33853bc.svg') }}" alt="" class="w-[21px] h-[21px] shrink-0">
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
            <div class="h-[14px] w-full ch-checkered-strip border-t border-[#E3D8C9]"></div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <main class="flex-1 min-w-0 px-4 py-6 sm:px-6 lg:px-12 lg:py-[38px]">
        <div class="max-w-[1543px] mx-auto space-y-7">
            @yield('content')
        </div>
    </main>
</div>
@endsection
