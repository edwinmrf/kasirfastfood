const STORAGE_KEY = 'crave_house_pos_state_v1';

const DEFAULT_STATE = {
    currentUser: null,
    categories: [],
    menus: [],
    cashiers: [],
    transactions: [],
    cart: {
        orderType: 'Dine In',
        customerName: '',
        items: [],
    },
    lastStatusEmail: null,
};

function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

export const CraveStore = {
    load() {
        let persisted = {};
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            persisted = raw ? JSON.parse(raw) : {};
        } catch {
            persisted = {};
        }

        const serverState = window.CRAVE_SERVER_STATE || {};
        const sameCashier = !serverState.currentUser?.id ||
            Number(persisted.cartOwnerId) === Number(serverState.currentUser.id);

        return {
            ...clone(DEFAULT_STATE),
            ...persisted,
            ...serverState,
            cart: sameCashier
                ? { ...clone(DEFAULT_STATE.cart), ...(persisted.cart || {}) }
                : clone(DEFAULT_STATE.cart),
        };
    },

    save(state) {
        if (state.currentUser?.id) {
            state.cartOwnerId = state.currentUser.id;
        }
        localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
        return state;
    },

    reset() {
        const fresh = clone(DEFAULT_STATE);
        this.save(fresh);
        return fresh;
    },

    formatRp(amount) {
        const num = Math.round(Number(amount) || 0);
        return 'Rp' + num.toLocaleString('id-ID');
    },

    formatNumber(amount) {
        const num = Math.round(Number(amount) || 0);
        return num.toLocaleString('id-ID');
    },

    categoryName(state, categoryId) {
        const found = state.categories.find((c) => Number(c.id) === Number(categoryId));
        return found ? found.name : 'Tanpa Kategori';
    },

    nextId(list) {
        return list.reduce((max, item) => Math.max(max, Number(item.id) || 0), 0) + 1;
    },

    nextTransactionCode(state) {
        let maxNum = 0;
        for (const tx of state.transactions) {
            const m = String(tx.code).match(/CH-(\d+)/);
            if (m) maxNum = Math.max(maxNum, parseInt(m[1], 10));
        }
        return 'CH-' + String(maxNum + 1).padStart(6, '0');
    },

    escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    },

    openModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    },

    closeModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    },
};

export function initGlobalShell() {
    const toggleBtn = document.getElementById('mobile-sidebar-toggle');
    const closeBtn = document.getElementById('mobile-sidebar-close');
    const backdrop = document.getElementById('mobile-sidebar-backdrop');
    const sidebar = document.getElementById('app-sidebar');

    const setOpen = (open) => {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
    };

    toggleBtn?.addEventListener('click', () => setOpen(true));
    closeBtn?.addEventListener('click', () => setOpen(false));
    backdrop?.addEventListener('click', () => setOpen(false));

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => CraveStore.closeModal(btn.getAttribute('data-modal-close')));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('[data-ch-modal]:not(.hidden)').forEach((m) => {
                CraveStore.closeModal(m.id);
            });
        }
    });
}
