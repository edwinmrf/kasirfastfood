
@extends('layouts.panel', ['role' => 'admin', 'active' => 'akun', 'subtitle' => 'Panel Admin'])

@section('title', 'Akun Kasir — Crave House')

@section('content')

<div class="space-y-4">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="font-display font-bold text-[28px] text-[#69110D]">
            Kelola Akun Kasir
        </h1>

        <a href="{{ route('admin.akun.form') }}"
           class="ch-btn-primary h-[42px] px-5 inline-flex items-center justify-center gap-2 text-[13px] shrink-0">
            <img src="{{ asset('assets/figma/b6c2cb77c0bbf813.svg') }}" alt="" class="w-4 h-4">
            <span>Tambah Akun Kasir</span>
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div role="status" class="rounded-[10px] border border-[#166534]/20 bg-[#DCFCE7] px-4 py-3 text-[13px] text-[#166534]">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="rounded-[10px] border border-[#B42318]/20 bg-[#FFEDEA] px-4 py-3 text-[13px] text-[#B42318]">
            {{ session('error') }}
        </div>
    @endif

    {{-- SEARCH DAN FILTER --}}
    <section class="ch-card" style="width: 100%; padding: 10px; background: #fff; border-radius: 12px;">
        <form method="GET" action="{{ route('admin.akun') }}"
              style="display: flex; flex-direction: row; align-items: center; gap: 10px; width: 100%;">
            <input
                type="text"
                name="search"
                value="{{ $search ?? request('search') }}"
                placeholder="Cari nama atau email kasir..."
                style="height: 40px; flex: 1 1 0%; min-width: 0; width: 0; box-sizing: border-box; border: 1px solid #CFC8BD; border-radius: 8px; padding: 0 14px; font-size: 12px; outline: none;"
            >

            <select
                name="status"
                onchange="this.form.submit()"
                style="height: 40px; width: 240px; min-width: 240px; flex: 0 0 240px; box-sizing: border-box; border: 1px solid #CFC8BD; border-radius: 8px; background: white; padding: 0 12px; font-size: 12px; color: #665C55;"
            >
                <option value="">Semua Status</option>
                <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            @if (($search ?? '') !== '' || ($status ?? '') !== '')
                <a href="{{ route('admin.akun') }}"
                   class="inline-flex h-[40px] shrink-0 items-center justify-center rounded-lg border border-[#D8CABC] bg-white px-4 text-xs font-semibold text-[#69110D] hover:bg-[#FAF0DC]">
                    Reset
                </a>
            @endif
        </form>
    </section>

    {{-- TABEL AKUN KASIR --}}
    <section class="ch-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left border-collapse">
                <thead>
                    <tr class="bg-[#FAF0DC] border-b border-[#E3D8C9] text-[13px] font-semibold tracking-[0.3px] text-[#665C55] uppercase">
                        <th class="px-3 py-3 w-[22%]">Nama Kasir</th>
                        <th class="px-3 py-3 w-[28%]">Email</th>
                        <th class="px-3 py-3 w-[25%]">Status</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody id="admin-akun-tbody" class="divide-y divide-[#E3D8C9] text-[14px] text-[#26211F]">

                    @forelse ($cashiers as $cashier)
                        <tr class="hover:bg-[#FCF6EA] transition-colors" data-order-count="{{ $cashier->orders_count }}">

                            {{-- NAMA KASIR --}}
                            <td class="px-3 py-3.5 font-medium">
                                {{ $cashier->name }}
                            </td>

                            {{-- EMAIL --}}
                            <td class="px-3 py-3.5 text-[#665C55]">
                                {{ $cashier->email }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-3 py-3.5">
                                @if ($cashier->status === 'active')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#DCFCE7] px-2.5 py-1 text-xs font-semibold text-[#166534]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#16A34A]"></span>
                                        Aktif
                                    </span>
                                @elseif ($cashier->status === 'pending')
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#FEF3C7] px-2.5 py-1 text-xs font-semibold text-[#854D0E]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#D99A16]"></span>
                                        Menunggu Persetujuan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#FFEDEA] px-2.5 py-1 text-xs font-semibold text-[#B42318]">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#DC2626]"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-3 py-3.5">
                                <div class="flex items-center justify-end gap-2">

                                    @if ($cashier->status === 'pending')

                                        {{-- SETUJUI --}}
                                        <button
                                            type="button"
                                            data-action="approve"
                                            data-name="{{ $cashier->name }}"
                                            data-email="{{ $cashier->email }}"
                                            data-url="{{ route('admin.akun.approve', $cashier) }}"
                                            class="inline-flex shrink-0 items-center justify-center rounded-[8px] bg-[#166534] px-3 py-1.5 text-[14px] font-semibold text-white hover:bg-[#14532D] cursor-pointer"
                                        >
                                            ♙ Setujui
                                        </button>

                                        {{-- HAPUS --}}
                                        <button
                                            type="button"
                                            data-action="delete"
                                            data-name="{{ $cashier->name }}"
                                            data-url="{{ route('admin.akun.destroy', $cashier) }}"
                                            class="inline-flex items-center gap-1 rounded-[8px] border border-[#E3D8C9] bg-white px-3 py-1.5 text-[14px] font-semibold text-[#B42318] hover:bg-[#FFEDEA]"
                                        >
                                            <span>▤</span>
                                            Hapus
                                        </button>

                                    @else

                                        {{-- UBAH --}}
                                        <a
                                            href="{{ route('admin.akun.form', ['id' => $cashier->id]) }}"
                                            class="inline-flex items-center gap-1 rounded-[8px] border border-[#E3D8C9] bg-white px-3 py-1.5 text-[14px] font-semibold text-[#665C55] hover:bg-[#FAF0DC]"
                                        >
                                            <span>✎</span>
                                            Ubah
                                        </a>

                                        {{-- AKTIFKAN / NONAKTIFKAN --}}
                                        <button
                                            type="button"
                                            data-action="toggle"
                                            data-name="{{ $cashier->name }}"
                                            data-status="{{ $cashier->status }}"
                                            data-url="{{ route('admin.akun.toggle', $cashier) }}"
                                            class="inline-flex items-center gap-1 rounded-[8px] border border-[#E3D8C9] px-3 py-1.5 text-[14px] font-semibold hover:opacity-80 {{ $cashier->status === 'active' ? 'bg-[#FFF8DF] text-[#80621B]' : 'bg-[#DCFCE7] text-[#166534]' }}"
                                        >
                                            @if ($cashier->status === 'active')
                                                <span>♙</span>
                                                Nonaktifkan
                                            @else
                                                <span>✓</span>
                                                Aktifkan
                                            @endif
                                        </button>

                                    @endif
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center">
                                <p class="font-semibold text-[#69110D]">Belum ada akun kasir terdaftar</p>
                                <p class="mt-1 text-[12px] text-[#665C55]">
                                    Coba ubah kata kunci pencarian atau filter status.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#E3D8C9] px-4 py-3">
            <p class="text-xs text-[#665C55]">
                Menampilkan {{ $cashiers->firstItem() ?? 0 }}–{{ $cashiers->lastItem() ?? 0 }} dari {{ $cashiers->total() }} akun kasir
            </p>

            @if ($cashiers->hasPages())
                <div class="flex items-center gap-2">
                    @if ($cashiers->onFirstPage())
                        <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">Sebelumnya</span>
                    @else
                        <a href="{{ $cashiers->previousPageUrl() }}"
                           class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">Sebelumnya</a>
                    @endif

                    @for ($page = 1; $page <= $cashiers->lastPage(); $page++)
                        @if ($page == $cashiers->currentPage())
                            <span class="rounded-lg bg-[#B5121B] px-3 py-2 text-xs font-semibold text-white">{{ $page }}</span>
                        @else
                            <a href="{{ $cashiers->url($page) }}"
                               class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">{{ $page }}</a>
                        @endif
                    @endfor

                    @if ($cashiers->hasMorePages())
                        <a href="{{ $cashiers->nextPageUrl() }}"
                           class="rounded-lg border border-[#D8CABC] px-3 py-2 text-xs text-[#665C55] hover:bg-[#FAF0DC]">Berikutnya</a>
                    @else
                        <span class="rounded-lg border border-[#E3D8C9] px-3 py-2 text-xs text-gray-400">Berikutnya</span>
                    @endif
                </div>
            @endif
        </div>
    </section>

</div>
@endsection

{{-- MODAL KONFIRMASI --}}
@push('modals')

<x-modal id="approve-akun-modal" maxWidth="max-w-[440px]">
    <div class="space-y-5">
        <div>
            <h3 class="font-display text-[21px] font-bold text-[#69110D]">Setujui Akun Kasir?</h3>
            <p id="approve-akun-text" class="mt-2 text-[14px] text-[#665C55]"></p>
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
            <p id="toggle-akun-text" class="mt-2 text-[14px] text-[#665C55]"></p>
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
            <p id="delete-akun-text" class="mt-2 text-[14px] text-[#665C55]"></p>
        </div>
        <div class="flex justify-end gap-3">
            <button type="button" data-modal-close="delete-akun-modal" class="ch-btn-secondary h-[44px] px-5 text-[14px]">Batal</button>
            <button id="confirm-delete-akun-btn" type="button" class="h-[44px] rounded-[12px] bg-[#B42318] px-5 text-[14px] font-semibold text-white hover:bg-[#950A16]">Ya, Hapus</button>
        </div>
    </div>
</x-modal>

@endpush

{{-- JAVASCRIPT --}}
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

    document.querySelectorAll('#admin-akun-tbody [data-action]').forEach(button => {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            const action = button.dataset.action;
            const name = button.dataset.name || '';
            const email = button.dataset.email || '';
            const status = button.dataset.status || '';

            targetUrl = button.dataset.url || null;

            if (action === 'approve') {
                document.getElementById('approve-akun-text').textContent =
                    `Setujui akun kasir "${name}" (${email}) agar dapat langsung masuk ke panel kasir?`;

                openModal('approve-akun-modal');
            }

            else if (action === 'toggle') {
                const willDeactivate = status === 'active';

                document.getElementById('toggle-akun-title').textContent =
                    willDeactivate ? 'Nonaktifkan Akun Kasir?' : 'Aktifkan Akun Kasir?';

                document.getElementById('toggle-akun-text').textContent =
                    willDeactivate
                        ? `Akun "${name}" tidak akan bisa masuk sampai diaktifkan kembali.`
                        : `Aktifkan kembali akun kasir "${name}" agar dapat bertugas di kasir.`;

                openModal('toggle-akun-modal');
            }

            else if (action === 'delete') {
                document.getElementById('delete-akun-text').textContent =
                    `Apakah Anda yakin ingin menghapus akun kasir "${name}"?`;

                openModal('delete-akun-modal');
            }
        });
    });

    document.getElementById('confirm-approve-akun-btn')
        .addEventListener('click', () => submitAction(targetUrl, 'PATCH'));

    document.getElementById('confirm-toggle-akun-btn')
        .addEventListener('click', () => submitAction(targetUrl, 'PATCH'));

    document.getElementById('confirm-delete-akun-btn')
        .addEventListener('click', () => submitAction(targetUrl, 'DELETE'));
});
</script>
@endpush
