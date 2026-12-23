
@extends('layouts.panel', ['role' => 'kasir', 'active' => 'pesanan', 'subtitle' => 'Panel Kasir'])

@section('title', 'Pesanan Baru — Crave House')

@section('content')
@if (session('error') || $errors->any())
    <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        {{ session('error') }}
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-[1fr_390px] gap-6 items-start">
    {{-- Left: Menu Selection --}}
    <div class="space-y-5 min-w-0">
        <header class="space-y-1">
            <h1 class="font-display font-bold text-[28px] sm:text-[32.8px] leading-[1.2] tracking-[-0.29px] text-[#69110D]">
                Pesanan Baru
            </h1>
        </header>

        {{-- Search & Category --}}
        <div class="ch-card p-4 space-y-3.5">
            <div class="flex flex-col sm:flex-row gap-2.5">
                <div class="relative flex-1 min-w-0">
                    <img src="{{ asset('assets/figma/e350b4f88b8cb0f8.svg') }}" alt=""
                         class="w-[19px] h-[19px] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                    <input id="pos-menu-search" type="search"
                           placeholder="Cari menu burger, snack, atau minuman..."
                           class="ch-input w-full h-[46px] pl-11 pr-4 text-[15px]">
                </div>
                <button id="pos-filter-reset" type="button"
                        class="ch-btn-secondary h-[46px] px-4 inline-flex items-center justify-center gap-2 text-[14px] shrink-0 cursor-pointer">
                    <span>↻</span>
                    <span>Reset</span>
                </button>
            </div>

            <div id="pos-category-pills" class="flex flex-wrap items-center gap-2"></div>
        </div>

        {{-- Menu Cards --}}
        <div id="pos-menu-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
    </div>

    {{-- Right: Order Cart --}}
    <aside class="ch-card overflow-hidden xl:sticky xl:top-6">

        {{-- Header Decoration: tetap dipertahankan --}}
        <div class="h-[14px] w-full ch-checkered-strip border-b border-[#E3D8C9]"></div>

        <div class="p-5 space-y-4">

            {{-- Cart Header --}}
            <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E3D8C9]">
                <h2 class="font-display font-bold text-[20px] text-[#69110D]">
                    Keranjang Pesanan
                </h2>

                <span id="cart-item-count"
                      class="inline-flex items-center justify-center min-w-[30px] h-[24px] px-2 rounded-full bg-[#F5AF20] text-[#442C00] text-[11px] font-bold">
                    0 item
                </span>
            </div>

            {{-- Order Type & Customer --}}
            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-2 p-1 rounded-[12px] bg-[#FAF0DC] border border-[#E3D8C9]">
                    <button type="button" data-order-type="Dine In"
                            class="order-type-btn h-[38px] rounded-[9px] font-semibold text-[14px] cursor-pointer">
                        Dine In
                    </button>

                    <button type="button" data-order-type="Take Away"
                            class="order-type-btn h-[38px] rounded-[9px] font-semibold text-[14px] cursor-pointer">
                        Take Away
                    </button>
                </div>

                <div>
                    <label for="cart-customer-name"
                           class="block text-[13.5px] font-semibold text-[#665C55] mb-1">
                        Nama Pelanggan / Nomor Meja
                    </label>
                    <input id="cart-customer-name" type="text"
                           placeholder="Contoh: Meja 4 atau Budi"
                           class="ch-input w-full h-[42px] px-3.5 text-[14.5px]">
                </div>
            </div>

            {{-- Cart Items --}}
            <div id="cart-items-container"
                 class="space-y-3 max-h-[340px] overflow-y-auto pr-0.5"></div>

            {{-- Summary & Checkout --}}
            <div class="pt-3 border-t border-[#E3D8C9] space-y-3">
                <div class="flex items-center justify-between text-[14.5px] text-[#665C55]">
                    <span>Subtotal</span>
                    <span id="cart-subtotal" class="font-semibold text-[#26211F]">Rp0</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="font-semibold text-[16px] text-[#26211F]">Total Bayar</span>
                    <span id="cart-total"
                          class="font-display font-bold text-[23px] text-[#69110D]">Rp0</span>
                </div>

                <button id="proceed-payment-btn" type="button"
                        class="ch-btn-primary w-full h-[50px] inline-flex items-center justify-center gap-2 text-[15.5px]">
                    <span>Lanjut Pembayaran</span>
                    <img src="{{ asset('assets/figma/24bb93228b34b527.svg') }}"
                         alt="" class="w-[18px] h-[18px]">
                </button>

                <p id="empty-cart-hint"
                   class="hidden text-center text-[13px] text-[#B42318] font-medium">
                    Pilih minimal satu menu terlebih dahulu untuk melanjutkan pembayaran.
                </p>
            </div>
        </div>
    </aside>
</div>

{{-- Checkout Form --}}
<form id="checkout-preview-form"
      method="POST"
      action="{{ route('kasir.pembayaran.preview') }}"
      class="hidden">
    @csrf
    <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
    <input id="checkout-order-type" type="hidden" name="order_type">
    <input id="checkout-customer-name" type="hidden" name="customer_name">
    <div id="checkout-items"></div>
</form>
@endsection

@push('modals')
{{-- Item Note Modal --}}
<x-modal id="item-note-modal" maxWidth="max-w-[430px]">
    <form id="item-note-form" class="space-y-4">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="font-display font-bold text-[21px] text-[#69110D]">
                    Catatan Pesanan
                </h3>
                <p id="note-item-name" class="text-[14px] text-[#665C55]">
                    Tambahkan permintaan khusus pelanggan.
                </p>
            </div>

            <button type="button" data-modal-close="item-note-modal"
                    aria-label="Tutup"
                    class="p-1.5 rounded-[8px] hover:bg-[#FAF0DC] cursor-pointer">
                <img src="{{ asset('assets/figma/8c9884f57cb0ffb6.svg') }}"
                     alt="" class="w-5 h-5">
            </button>
        </div>

        <div>
            <label for="note-item-input"
                   class="block font-semibold text-[14.5px] text-[#26211F] mb-1.5">
                Catatan Item
            </label>
            <textarea id="note-item-input" rows="3"
                      placeholder="Contoh: Tanpa acar, ekstra saus sambal, es sedikit..."
                      class="ch-input w-full p-3.5 text-[14.5px]"></textarea>
        </div>

        <div class="flex items-center justify-end gap-3">
            <button type="button" data-modal-close="item-note-modal"
                    class="ch-btn-secondary h-[42px] px-4 text-[14px] cursor-pointer">
                Batal
            </button>
            <button type="submit"
                    class="ch-btn-primary h-[42px] px-5 text-[14px] cursor-pointer">
                Simpan Catatan
            </button>
        </div>
    </form>
</x-modal>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const store = window.CraveStore;

    let activeCategory = 'all';
    let noteTargetMenuId = null;

    const searchInput = document.getElementById('pos-menu-search');
    const resetFilterBtn = document.getElementById('pos-filter-reset');
    const pillsWrap = document.getElementById('pos-category-pills');
    const menuGrid = document.getElementById('pos-menu-grid');
    const cartWrap = document.getElementById('cart-items-container');
    const cartCountEl = document.getElementById('cart-item-count');
    const subtotalEl = document.getElementById('cart-subtotal');
    const totalEl = document.getElementById('cart-total');
    const customerInput = document.getElementById('cart-customer-name');
    const proceedBtn = document.getElementById('proceed-payment-btn');
    const emptyHint = document.getElementById('empty-cart-hint');
    const checkoutForm = document.getElementById('checkout-preview-form');

    function renderCategoryPills(state) {
        const pills = [
            { id: 'all', name: 'Semua Menu' },
            ...state.categories
        ];

        pillsWrap.innerHTML = pills.map((cat) => {
            const isAct = String(activeCategory) === String(cat.id);

            const cls = isAct
                ? 'bg-[#B50B1A] text-white border-[#B50B1A]'
                : 'bg-[#FFFCF7] text-[#26211F] border-[#E3D8C9] hover:bg-[#FAF0DC]';

            return `
                <button type="button"
                        data-cat-pill="${cat.id}"
                        class="h-[38px] px-4 rounded-full border font-semibold text-[14px] cursor-pointer transition-colors ${cls}">
                    ${store.escapeHtml(cat.name)}
                </button>
            `;
        }).join('');
    }

    function renderMenus(state) {
        const q = searchInput.value.trim().toLowerCase();

        const filtered = state.menus.filter((m) => {
            const matchCat =
                activeCategory === 'all' ||
                Number(m.categoryId) === Number(activeCategory);

            const matchQ =
                m.name.toLowerCase().includes(q) ||
                (m.description || '').toLowerCase().includes(q);

            return matchCat && matchQ;
        });

        if (filtered.length === 0) {
            menuGrid.innerHTML = `
                <div class="sm:col-span-2 lg:col-span-3 ch-card p-10 text-center text-[#665C55]">
                    Menu tidak ditemukan untuk kata kunci tersebut.
                </div>
            `;
            return;
        }

        menuGrid.innerHTML = filtered.map((m) => {
            const catName = store.categoryName(state, m.categoryId);

            const inCart = state.cart.items.find(
                (it) => Number(it.menuId) === Number(m.id)
            );

            const thumb = m.available
                ? m.image
                : (m.imageMuted || m.image);

            return `
                <article class="ch-card overflow-hidden flex flex-col justify-between ${m.available ? '' : 'opacity-85'}">
                    <div>
                        <div class="relative aspect-[4/3] bg-[#FAF0DC] overflow-hidden border-b border-[#E3D8C9]">
                            <img src="${store.escapeHtml(thumb)}"
                                 alt="${store.escapeHtml(m.name)}"
                                 class="w-full h-full object-cover ${m.available ? '' : 'grayscale'}">

                            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#FFFCF7]/95 border border-[#E3D8C9] text-[12px] font-semibold text-[#442C00]">
                                ${store.escapeHtml(catName)}
                            </span>

                            ${!m.available
                                ? '<span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-[#FFEDEA] text-[#B42318] text-[12px] font-semibold">Habis</span>'
                                : ''
                            }

                            ${inCart && m.available
                                ? `<span class="absolute bottom-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-[#B50B1A] text-white text-[12px] font-semibold shadow-sm">${inCart.qty} di keranjang</span>`
                                : ''
                            }
                        </div>

                        <div class="p-4 space-y-1">
                            <h3 class="font-display font-bold text-[17.5px] leading-snug text-[#26211F]">
                                ${store.escapeHtml(m.name)}
                            </h3>
                            <p class="font-semibold text-[16px] text-[#B50B1A]">
                                ${store.formatRp(m.price)}
                            </p>
                        </div>
                    </div>

                    <div class="px-4 pb-4">
                        ${m.available
                            ? `
                                <button type="button"
                                        data-add-menu="${m.id}"
                                        class="ch-btn-primary w-full h-[42px] inline-flex items-center justify-center gap-2 text-[14.5px] cursor-pointer">
                                    <img src="/assets/figma/c131e9bcb81afa63.svg"
                                         alt="" class="w-4 h-4">
                                    <span>Tambah</span>
                                </button>
                            `
                            : `
                                <button type="button" disabled
                                        class="w-full h-[42px] rounded-[12px] bg-[#FAF0DC] border border-[#E3D8C9] text-[#665C55] font-semibold text-[14px] cursor-not-allowed">
                                    Tidak Tersedia
                                </button>
                            `
                        }
                    </div>
                </article>
            `;
        }).join('');
    }

    function renderCart(state) {
        customerInput.value = state.cart.customerName || '';

        document.querySelectorAll('.order-type-btn').forEach((btn) => {
            const active =
                btn.getAttribute('data-order-type') === state.cart.orderType;

            btn.className = active
                ? 'order-type-btn h-[38px] rounded-[9px] font-semibold text-[14px] cursor-pointer bg-[#FFFCF7] text-[#69110D] shadow-xs border border-[#E3D8C9]'
                : 'order-type-btn h-[38px] rounded-[9px] font-semibold text-[14px] cursor-pointer text-[#665C55] hover:text-[#26211F]';
        });

        const totalQty = state.cart.items.reduce(
            (sum, it) => sum + Number(it.qty), 0
        );

        const totalAmt = state.cart.items.reduce(
            (sum, it) => sum + (Number(it.price) * Number(it.qty)), 0
        );

        // Update badge jumlah item dan total pembayaran
        cartCountEl.textContent = `${totalQty} item`;

        subtotalEl.textContent = store.formatRp(totalAmt);
        totalEl.textContent = store.formatRp(totalAmt);

        if (state.cart.items.length === 0) {
            cartWrap.innerHTML = `
                <div class="p-6 rounded-[12px] border border-dashed border-[#E3D8C9] bg-[#FAF0DC]/40 text-center text-[14px] text-[#665C55]">
                    Keranjang masih kosong. Klik tombol <strong>+ Tambah</strong> pada menu di samping.
                </div>
            `;

            proceedBtn.classList.add('opacity-50', 'pointer-events-none');
            emptyHint.classList.remove('hidden');
            return;
        }

        proceedBtn.classList.remove('opacity-50', 'pointer-events-none');
        emptyHint.classList.add('hidden');

        cartWrap.innerHTML = state.cart.items.map((it) => {
            const noteLabel = it.note
                ? `Catatan: ${store.escapeHtml(it.note)}`
                : '+ Tambah catatan';

            return `
                <div class="p-3.5 rounded-[12px] border border-[#E3D8C9] bg-[#FCF6EA] space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="font-semibold text-[15px] text-[#26211F] leading-snug">
                                ${store.escapeHtml(it.name)}
                            </p>
                            <p class="text-[13.5px] font-medium text-[#665C55]">
                                ${store.formatRp(it.price)}
                            </p>
                        </div>

                        <button type="button"
                                data-remove-cart="${it.menuId}"
                                aria-label="Hapus item"
                                class="p-1 rounded-[7px] hover:bg-[#FFEDEA] cursor-pointer">
                            <img src="/assets/figma/3ce1af8c34c5e421.svg"
                                 alt="" class="w-4 h-4">
                        </button>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <div class="inline-flex items-center gap-1.5 bg-[#FFFCF7] border border-[#E3D8C9] rounded-[10px] p-1">
                            <button type="button"
                                    data-qty-delta="-1"
                                    data-menu-id="${it.menuId}"
                                    class="w-7 h-7 rounded-[7px] hover:bg-[#FAF0DC] flex items-center justify-center cursor-pointer">
                                <img src="/assets/figma/406903840422f317.svg"
                                     alt="-" class="w-3.5 h-3.5">
                            </button>

                            <span class="w-7 text-center font-semibold text-[14.5px]">
                                ${it.qty}
                            </span>

                            <button type="button"
                                    data-qty-delta="1"
                                    data-menu-id="${it.menuId}"
                                    class="w-7 h-7 rounded-[7px] hover:bg-[#FAF0DC] flex items-center justify-center cursor-pointer">
                                <img src="/assets/figma/0dcbf9aa3f4c7707.svg"
                                     alt="+" class="w-3.5 h-3.5">
                            </button>
                        </div>

                        <span class="font-semibold text-[15px] text-[#69110D]">
                            ${store.formatRp(it.price * it.qty)}
                        </span>
                    </div>

                    <button type="button"
                            data-edit-note="${it.menuId}"
                            class="text-left text-[12.5px] font-medium ${it.note ? 'text-[#B50B1A]' : 'text-[#665C55]'} hover:underline cursor-pointer">
                        ${noteLabel}
                    </button>
                </div>
            `;
        }).join('');
    }

    function syncCartWithMenus(state) {
        if (!Array.isArray(state.cart.items) || state.cart.items.length === 0) {
            return;
        }

        const menuMap = new Map(state.menus.map((m) => [Number(m.id), m]));
        const nextItems = [];
        let changed = false;
        let removedCount = 0;

        state.cart.items.forEach((it) => {
            const latest = menuMap.get(Number(it.menuId));

            if (!latest || !latest.available) {
                removedCount += 1;
                changed = true;
                return;
            }

            if (it.name !== latest.name || Number(it.price) !== Number(latest.price)) {
                it.name = latest.name;
                it.price = latest.price;
                changed = true;
            }

            nextItems.push(it);
        });

        if (changed) {
            state.cart.items = nextItems;
            store.save(state);

            if (removedCount > 0 && window.chSwal) {
                window.chSwal.fire({
                    icon: 'info',
                    iconColor: '#854D0E',
                    title: 'Keranjang Diperbarui',
                    text: `${removedCount} item di keranjang dihapus karena menu sudah tidak tersedia atau dihapus admin.`,
                    confirmButtonText: 'OK',
                });
            }
        }
    }

    function renderAll() {
        const state = store.load();
        syncCartWithMenus(state);

        renderCategoryPills(state);
        renderMenus(state);
        renderCart(state);
    }

    // Category Filter
    pillsWrap.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-cat-pill]');
        if (!btn) return;

        activeCategory = btn.getAttribute('data-cat-pill');
        renderAll();
    });

    // Menu Search
    searchInput.addEventListener('input', () => {
        renderMenus(store.load());
    });

    resetFilterBtn.addEventListener('click', () => {
        searchInput.value = '';
        activeCategory = 'all';
        renderAll();
    });

    // Add Menu to Cart
    menuGrid.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-add-menu]');
        if (!btn) return;

        const menuId = Number(btn.getAttribute('data-add-menu'));
        const state = store.load();

        const menu = state.menus.find(
            (m) => Number(m.id) === menuId && m.available
        );

        if (!menu) return;

        const existing = state.cart.items.find(
            (it) => Number(it.menuId) === menuId
        );

        if (existing) {
            existing.qty += 1;
            existing.price = menu.price;
            existing.name = menu.name;
        } else {
            state.cart.items.push({
                menuId: menu.id,
                name: menu.name,
                price: menu.price,
                qty: 1,
                note: ''
            });
        }

        store.save(state);
        renderAll();
    });

    // Order Type
    document.querySelectorAll('.order-type-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const state = store.load();

            state.cart.orderType = btn.getAttribute('data-order-type');

            store.save(state);
            renderCart(state);
        });
    });

    // Customer Name
    customerInput.addEventListener('input', () => {
        const state = store.load();

        state.cart.customerName = customerInput.value;

        store.save(state);
    });

    // Cart Actions
    cartWrap.addEventListener('click', (e) => {
        const qtyBtn = e.target.closest('button[data-qty-delta]');
        const removeBtn = e.target.closest('button[data-remove-cart]');
        const noteBtn = e.target.closest('button[data-edit-note]');

        const state = store.load();

        if (qtyBtn) {
            const id = Number(qtyBtn.getAttribute('data-menu-id'));
            const delta = Number(qtyBtn.getAttribute('data-qty-delta'));

            const item = state.cart.items.find(
                (it) => Number(it.menuId) === id
            );

            if (!item) return;

            item.qty += delta;

            if (item.qty <= 0) {
                state.cart.items = state.cart.items.filter(
                    (it) => Number(it.menuId) !== id
                );
            }

            store.save(state);
            renderAll();

        } else if (removeBtn) {
            const id = Number(removeBtn.getAttribute('data-remove-cart'));

            state.cart.items = state.cart.items.filter(
                (it) => Number(it.menuId) !== id
            );

            store.save(state);
            renderAll();

        } else if (noteBtn) {
            noteTargetMenuId = Number(
                noteBtn.getAttribute('data-edit-note')
            );

            const item = state.cart.items.find(
                (it) => Number(it.menuId) === noteTargetMenuId
            );

            if (!item) return;

            document.getElementById('note-item-name').textContent =
                `Catatan untuk: ${item.name}`;

            document.getElementById('note-item-input').value =
                item.note || '';

            store.openModal('item-note-modal');
        }
    });

    // Save Item Note
    document.getElementById('item-note-form').addEventListener('submit', (e) => {
        e.preventDefault();

        const state = store.load();

        const item = state.cart.items.find(
            (it) => Number(it.menuId) === noteTargetMenuId
        );

        if (item) {
            item.note = document.getElementById('note-item-input').value.trim();
            store.save(state);
        }

        store.closeModal('item-note-modal');
        renderCart(state);
    });

    // Proceed to Payment
    proceedBtn.addEventListener('click', () => {
        const state = store.load();

        if (state.cart.items.length === 0) {
            emptyHint.classList.remove('hidden');
            return;
        }

        document.getElementById('checkout-order-type').value =
            state.cart.orderType === 'Take Away'
                ? 'take_away'
                : 'dine_in';

        document.getElementById('checkout-customer-name').value =
            state.cart.customerName || '';

        const itemsContainer = document.getElementById('checkout-items');
        itemsContainer.replaceChildren();

        state.cart.items.forEach((item, index) => {
            const fields = {
                menu_id: item.menuId,
                quantity: item.qty,
                expected_price: item.price,
                note: item.note || '',
            };

            Object.entries(fields).forEach(([name, value]) => {
                const input = document.createElement('input');

                input.type = 'hidden';
                input.name = `items[${index}][${name}]`;
                input.value = String(value);

                itemsContainer.appendChild(input);
            });
        });

        checkoutForm.submit();
    });

    // Initial Render
    renderAll();
});
</script>
@endpush
