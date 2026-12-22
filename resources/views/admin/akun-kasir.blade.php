
@extends('layouts.panel', ['role' => 'admin', 'active' => 'akun', 'subtitle' => 'Panel Admin'])

@section('title', 'Kelola Akun Kasir — Crave House')

@php
    $activeCount = $cashiers->where('status', 'active')->count();
    $inactiveCount = $cashiers->where('status', 'inactive')->count();
@endphp

@section('content')
<div class="space-y-2">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                Kelola Akun Kasir
            </h1>
        </div>

        <a href="{{ route('admin.akun.form') }}"
           class="ch-btn-primary h-[46px] px-5 inline-flex items-center justify-center gap-2 text-[15px] shrink-0">
            <img src="{{ asset('assets/figma/b6c2cb77c0bbf813.svg') }}" alt="" class="w-[18px] h-[18px]">
            <span>Tambah Akun Kasir</span>
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-[12px] border border-[#166534]/20 bg-[#DCFCE7] px-4 py-3 text-[14.5px] text-[#166534]">
            {{ session('success') }}
        </div>
    @endif
</div>

<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="ch-card p-5">
        <p class="text-[14px] font-semibold text-[#665C55]">Total Akun Kasir</p>
        <p class="mt-2 font-display text-[28px] font-bold text-[#69110D]">{{ $cashiers->count() }}</p>
    </div>
    <div class="ch-card p-5">
        <p class="text-[14px] font-semibold text-[#665C55]">Menunggu Persetujuan</p>
        <p class="mt-2 font-display text-[28px] font-bold text-[#854D0E]">{{ $pendingCount }}</p>
    </div>
    <div class="ch-card p-5">
        <p class="text-[14px] font-semibold text-[#665C55]">Akun Aktif</p>
        <p class="mt-2 font-display text-[28px] font-bold text-[#166534]">{{ $activeCount }}</p>
        <p class="mt-1 text-[13px] text-[#665C55]">{{ $inactiveCount }} akun nonaktif</p>
    </div>
</section>

<section class="ch-card overflow-hidden">
    <div class="px-5 py-4 sm:px-6 border-b border-[#E3D8C9] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="font-display font-bold text-[20px] text-[#69110D]">Daftar Akun Kasir</h2>
            <p class="text-[14px] text-[#665C55] mt-1">Akun baru perlu disetujui sebelum dapat digunakan untuk masuk.</p>
        </div>
        <span class="w-fit rounded-full bg-[#FAF0DC] px-3 py-1 text-[13px] font-semibold text-[#665C55]">
            {{ $cashiers->count() }} akun
        </span>
    </div>
    <form method="GET" action="{{ route('admin.akun') }}" class="flex flex-col gap-3 border-b border-[#E3D8C9] bg-[#FFFCF7] p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="  Cari nama, email, atau status kasir..."
                   class="ch-input h-[46px] w-full pl-[44px] pr-4 text-[15px]">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="ch-btn-primary h-[46px] px-5 text-[14.5px]">Cari</button>
            @if (request()->filled('search'))
                <a href="{{ route('admin.akun') }}" class="inline-flex h-[46px] items-center rounded-lg border border-[#D8CABC] bg-white px-4 text-[14.5px] font-semibold text-[#665C55] hover:bg-[#FAF0DC]">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left border-collapse">
            <thead>
                <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.29px] text-[#665C55] uppercase">
                    <th class="px-5 py-3.5 w-[72px]">No</th>
                    <th class="px-4 py-3.5">Nama</th>
                    <th class="px-4 py-3.5">Email</th>
                    <th class="px-4 py-3.5">Tanggal Daftar</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="admin-akun-tbody" class="divide-y divide-[#E3D8C9] text-[14.5px] text-[#26211F]">
                @forelse ($cashiers as $index => $cashier)
                    <tr class="hover:bg-[#FCF6EA] transition-colors">
                        <td class="px-5 py-4 text-[#665C55]">{{ $index + 1 }}</td>
                        <td class="px-4 py-4 font-semibold">{{ $cashier->name }}</td>
                        <td class="px-4 py-4 text-[#665C55]">{{ $cashier->email }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-[#665C55]">
                            {{ $cashier->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                        <td class="px-4 py-4">
                            @if ($cashier->status === 'active')
                                <span class="inline-flex rounded-full bg-[#DCFCE7] px-3 py-1 text-[13px] font-semibold text-[#166534]">Aktif</span>
                            @elseif ($cashier->status === 'pending')
                                <span class="inline-flex rounded-full bg-[#FEF3C7] px-3 py-1 text-[13px] font-semibold text-[#854D0E]">Menunggu</span>
                            @else
                                <span class="inline-flex rounded-full bg-[#FFEDEA] px-3 py-1 text-[13px] font-semibold text-[#B42318]">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" data-action="detail"
                                        data-id="{{ $cashier->id }}"
                                        data-name="{{ $cashier->name }}"
                                        data-email="{{ $cashier->email }}"
                                        data-status="{{ $cashier->status }}"
                                        data-order-count="{{ $cashier->orders_count }}"
                                        class="rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] px-3 py-2 text-[13px] font-semibold hover:bg-[#FAF0DC]">
                                    Detail
                                </button>

                                @if ($cashier->status === 'pending')
                                    <button type="button" data-action="approve"
                                            data-name="{{ $cashier->name }}"
                                            data-email="{{ $cashier->email }}"
                                            data-url="{{ route('admin.akun.approve', $cashier) }}"
                                            class="rounded-[9px] bg-[#DCFCE7] px-3 py-2 text-[13px] font-semibold text-[#166534] hover:bg-[#bbf7d0]">
                                        Setujui
                                    </button>
                                @else
                                    <button type="button" data-action="toggle"
                                            data-name="{{ $cashier->name }}"
                                            data-status="{{ $cashier->status }}"
                                            data-url="{{ route('admin.akun.toggle', $cashier) }}"
                                            class="rounded-[9px] border border-[#E3D8C9] bg-[#FFFCF7] px-3 py-2 text-[13px] font-semibold hover:bg-[#FAF0DC]">
                                        {{ $cashier->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                @endif

                                <button type="button" data-action="delete"
                                        data-name="{{ $cashier->name }}"
                                        data-url="{{ route('admin.akun.destroy', $cashier) }}"
                                        class="rounded-[9px] border border-[#B42318]/25 bg-[#FFEDEA] px-3 py-2 text-[13px] font-semibold text-[#B42318] hover:bg-[#FAD4CF]">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <p class="font-semibold text-[#69110D]">Belum ada akun kasir terdaftar</p>
                            <p class="mt-1 text-[14px] text-[#665C55]">Pendaftaran akun kasir akan muncul di halaman ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('modals')
<x-modal id="detail-akun-modal" maxWidth="max-w-[460px]">
    <div class="space-y-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-display text-[22px] font-bold text-[#69110D]">Detail Akun Kasir</h3>
                <p class="text-[14px] text-[#665C55]">Informasi akun yang dipilih.</p>
            </div>
            <button type="button" data-modal-close="detail-akun-modal" aria-label="Tutup" class="rounded-[8px] p-1.5 hover:bg-[#FAF0DC]">✕</button>
        </div>
        <dl class="space-y-3 rounded-[12px] border border-[#E3D8C9] bg-[#FFFCF7] p-4 text-[14.5px]">
            <div><dt class="text-[#665C55]">Nama</dt><dd id="detail-akun-name" class="font-semibold"></dd></div>
            <div><dt class="text-[#665C55]">Email</dt><dd id="detail-akun-email" class="font-semibold"></dd></div>
            <div><dt class="text-[#665C55]">Status</dt><dd id="detail-akun-status" class="mt-1"></dd></div>
            <div><dt class="text-[#665C55]">Transaksi</dt><dd id="detail-akun-tx" class="font-semibold">0 Transaksi</dd></div>
        </dl>
        <div class="flex justify-end gap-3">
            <a id="detail-akun-edit-link" href="{{ route('admin.akun.form') }}" class="ch-btn-secondary inline-flex h-[44px] items-center px-5 text-[14px]">Ubah</a>
            <button type="button" data-modal-close="detail-akun-modal" class="ch-btn-primary h-[44px] px-5 text-[14px]">Tutup</button>
        </div>
    </div>
</x-modal>

<x-modal id="approve-akun-modal" maxWidth="max-w-[440px]">
    <div class="space-y-5">
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Setujui Akun Kasir?</h3>
            <p id="approve-akun-text" class="mt-2 text-[14.5px] text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="approve-akun-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button id="confirm-approve-akun-btn" type="button" class="ch-btn-primary h-[44px] px-5 text-[14px]">Setujui</button>
        </div>
    </div>
</x-modal>

<x-modal id="toggle-akun-modal" maxWidth="max-w-[440px]">
    <div class="space-y-5">
        <div>
            <h3 id="toggle-akun-title" class="font-display text-[21px] font-bold text-[#69110D]">Ubah Status Akun?</h3>
            <p id="toggle-akun-text" class="mt-2 text-[14.5px] text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="toggle-akun-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button id="confirm-toggle-akun-btn" type="button" class="ch-btn-primary h-[44px] px-5 text-[14px]">Lanjutkan</button>
        </div>
    </div>
</x-modal>

<x-modal id="delete-akun-modal" maxWidth="max-w-[430px]">
    <div class="space-y-5">
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Hapus Akun Kasir?</h3>
            <p id="delete-akun-text" class="mt-2 text-[14.5px] text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="delete-akun-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button id="confirm-delete-akun-btn" type="button" class="h-[44px] rounded-[12px] bg-[#B42318] px-5 text-[14px] font-semibold text-white hover:bg-[#950A16]">Ya, Hapus</button>
        </div>
    </div>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;
    let targetUrl = null;

    // MEMBUKA MODAL
    function openModal(id) {
        if (store && typeof store.openModal === 'function') {
            store.openModal(id);
        }
    }

    // MENGIRIM AKSI KE DATABASE
    function submitAction(url, method) {
        if (!url) {
            alert('URL aksi tidak ditemukan.');
            return;
        }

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

    // BADGE STATUS
    function statusBadgeHtml(status) {
        const badges = {
            active: `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-semibold bg-[#DCFCE7] text-[#166534]">
                    Aktif
                </span>
            `,
            pending: `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FEF3C7] text-[#854D0E]">
                    Menunggu
                </span>
            `,
            inactive: `
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[13px] font-semibold bg-[#FFEDEA] text-[#B42318]">
                    Nonaktif
                </span>
            `
        };

        return badges[status] || badges.inactive;
    }

    // EVENT TOMBOL AKSI
    document.querySelectorAll('#admin-akun-tbody [data-action]').forEach(button => {
        button.addEventListener('click', () => {
            const action = button.dataset.action;
            const id = button.dataset.id;
            const name = button.dataset.name || '';
            const email = button.dataset.email || '';
            const status = button.dataset.status || '';

            targetUrl = button.dataset.url || null;

            // DETAIL
            if (action === 'detail') {
                document.getElementById('detail-akun-name').textContent = name;
                document.getElementById('detail-akun-email').textContent = email;
                document.getElementById('detail-akun-status').innerHTML =
                    statusBadgeHtml(status);

                document.getElementById('detail-akun-tx').textContent =
                    `${button.dataset.orderCount || 0} Transaksi`;

                document.getElementById('detail-akun-edit-link').href =
                    `{{ route('admin.akun.form') }}?id=${encodeURIComponent(id)}`;

                openModal('detail-akun-modal');
            }

            // SETUJUI
            else if (action === 'approve') {
                document.getElementById('approve-akun-text').textContent =
                    `Setujui akun kasir "${name}" (${email}) agar dapat langsung masuk ke panel kasir?`;

                openModal('approve-akun-modal');
            }

            // AKTIFKAN / NONAKTIFKAN
            else if (action === 'toggle') {
                const willDeactivate = status === 'active';

                document.getElementById('toggle-akun-title').textContent =
                    willDeactivate
                        ? 'Nonaktifkan Akun Kasir?'
                        : 'Aktifkan Akun Kasir?';

                document.getElementById('toggle-akun-text').textContent =
                    willDeactivate
                        ? `Akun "${name}" tidak akan bisa masuk sampai diaktifkan kembali.`
                        : `Aktifkan kembali akun kasir "${name}" agar dapat bertugas di kasir.`;

                openModal('toggle-akun-modal');
            }

            // HAPUS
            else if (action === 'delete') {
                document.getElementById('delete-akun-text').textContent =
                    `Apakah Anda yakin ingin menghapus akun kasir "${name}"?`;

                openModal('delete-akun-modal');
            }
        });
    });

    // KONFIRMASI SETUJUI
    document.getElementById('confirm-approve-akun-btn')
        .addEventListener('click', () => {
            submitAction(targetUrl, 'PATCH');
        });

    // KONFIRMASI AKTIFKAN / NONAKTIFKAN
    document.getElementById('confirm-toggle-akun-btn')
        .addEventListener('click', () => {
            submitAction(targetUrl, 'PATCH');
        });

    // KONFIRMASI HAPUS
    document.getElementById('confirm-delete-akun-btn')
        .addEventListener('click', () => {
            submitAction(targetUrl, 'DELETE');
        });
});
</script>
@endpush
