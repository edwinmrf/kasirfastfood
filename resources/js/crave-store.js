const STORAGE_KEY = 'crave_house_pos_state_v1';

const DEFAULT_STATE = {
    currentUser: {
        name: 'Sari Wijaya',
        role: 'admin',
        roleLabel: 'Admin Restoran',
        email: 'admin@cravehouse.id',
    },
    categories: [
        { id: 1, name: 'Burger' },
        { id: 2, name: 'Snack' },
        { id: 3, name: 'Minuman' },
        { id: 4, name: 'Dessert' },
    ],
    menus: [
        {
            id: 1,
            name: 'Classic Beef Burger',
            categoryId: 1,
            price: 25000,
            available: true,
            image: '/assets/figma/cd8b1aab245e75a9.png',
            description: 'Roti brioche hangat dengan daging sapi panggang, selada segar, tomat, acar, dan saus khas Crave House.',
        },
        {
            id: 2,
            name: 'French Fries',
            categoryId: 2,
            price: 12000,
            available: true,
            image: '/assets/figma/856f1ba621980e80.png',
            description: 'Kentang goreng renyah berbalut garam laut hangat.',
        },
        {
            id: 3,
            name: 'Cola',
            categoryId: 3,
            price: 8000,
            available: true,
            image: '/assets/figma/4b1f5aa26aa4c036.png',
            description: 'Minuman soda cola dingin dengan es batu segar.',
        },
        {
            id: 4,
            name: 'Crispy Chicken Burger',
            categoryId: 1,
            price: 23000,
            available: false,
            image: '/assets/figma/134809930ba89a05.png',
            imageMuted: '/assets/figma/351e34e54718b72d.png',
            description: 'Fillet ayam renyah berbumbu dengan coleslaw dan saus mayo.',
        },
        {
            id: 5,
            name: 'Double Cheese Burger',
            categoryId: 1,
            price: 36000,
            available: true,
            image: '/assets/figma/cd8b1aab245e75a9.png',
            description: 'Dua lapis daging sapi panggang dan keju cheddar leleh.',
        },
        {
            id: 6,
            name: 'Smoky BBQ Burger',
            categoryId: 1,
            price: 30000,
            available: true,
            image: '/assets/figma/134809930ba89a05.png',
            description: 'Burger sapi dengan saus BBQ smoky dan onion ring renyah.',
        },
        {
            id: 7,
            name: 'Chicken Nuggets (6 pcs)',
            categoryId: 2,
            price: 16000,
            available: true,
            image: '/assets/figma/856f1ba621980e80.png',
            description: 'Enam potong nugget ayam renyah dengan saus sambal.',
        },
        {
            id: 8,
            name: 'Onion Rings',
            categoryId: 2,
            price: 14000,
            available: true,
            image: '/assets/figma/856f1ba621980e80.png',
            description: 'Cincin bawang goreng tepung keemasan.',
        },
        {
            id: 9,
            name: 'Cheese Fries',
            categoryId: 2,
            price: 18000,
            available: false,
            image: '/assets/figma/856f1ba621980e80.png',
            description: 'Kentang goreng dengan siraman saus keju hangat.',
        },
        {
            id: 10,
            name: 'Iced Lemon Tea',
            categoryId: 3,
            price: 10000,
            available: true,
            image: '/assets/figma/4b1f5aa26aa4c036.png',
            description: 'Teh segar dingin dengan perasan lemon asli.',
        },
        {
            id: 11,
            name: 'Vanilla Milkshake',
            categoryId: 3,
            price: 18000,
            available: true,
            image: '/assets/figma/4b1f5aa26aa4c036.png',
            description: 'Susu kocok krim vanila klasik ala diner Amerika.',
        },
        {
            id: 12,
            name: 'Mineral Water',
            categoryId: 3,
            price: 6000,
            available: true,
            image: '/assets/figma/4b1f5aa26aa4c036.png',
            description: 'Air mineral botol dingin 600ml.',
        },
    ],
    cashiers: [
        { id: 1, name: 'Raka', email: 'raka@cravehouse.id', status: 'active' },
        { id: 2, name: 'Bima Putra', email: 'bima@cravehouse.id', status: 'pending' },
        { id: 3, name: 'Nadia', email: 'nadia@cravehouse.id', status: 'active' },
        { id: 4, name: 'Dina Lestari', email: 'dina@cravehouse.id', status: 'inactive' },
    ],
    transactions: [
        {
            code: 'CH-000001',
            date: '2026-12-11',
            timeLabel: '11/12/2026 12:30',
            cashier: 'Raka',
            orderType: 'Dine In',
            customerName: 'Meja 4',
            paymentMethod: 'Tunai',
            total: 70000,
            paid: 100000,
            change: 30000,
            status: 'Selesai',
            items: [
                { menuId: 1, name: 'Classic Beef Burger', price: 25000, qty: 2, note: '' },
                { menuId: 2, name: 'French Fries', price: 12000, qty: 1, note: '' },
                { menuId: 3, name: 'Cola', price: 8000, qty: 1, note: '' },
            ],
        },
        {
            code: 'CH-000002',
            date: '2026-12-11',
            timeLabel: '11/12/2026 12:48',
            cashier: 'Nadia',
            orderType: 'Take Away',
            customerName: 'Sinta',
            paymentMethod: 'Non-tunai',
            total: 45000,
            paid: 45000,
            change: 0,
            status: 'Selesai',
            items: [
                { menuId: 1, name: 'Classic Beef Burger', price: 25000, qty: 1, note: 'Tanpa acar' },
                { menuId: 2, name: 'French Fries', price: 12000, qty: 1, note: '' },
                { menuId: 3, name: 'Cola', price: 8000, qty: 1, note: '' },
            ],
        },
        {
            code: 'CH-000003',
            date: '2026-12-11',
            timeLabel: '11/12/2026 13:15',
            cashier: 'Raka',
            orderType: 'Dine In',
            customerName: 'Andi',
            paymentMethod: 'Tunai',
            total: 58000,
            paid: 60000,
            change: 2000,
            status: 'Selesai',
            items: [
                { menuId: 5, name: 'Double Cheese Burger', price: 36000, qty: 1, note: '' },
                { menuId: 2, name: 'French Fries', price: 12000, qty: 1, note: '' },
                { menuId: 10, name: 'Iced Lemon Tea', price: 10000, qty: 1, note: '' },
            ],
        },
    ],
    cart: {
        orderType: 'Dine In',
        customerName: '',
        items: [
            { menuId: 1, name: 'Classic Beef Burger', price: 25000, qty: 2, note: '' },
            { menuId: 2, name: 'French Fries', price: 12000, qty: 1, note: '' },
            { menuId: 3, name: 'Cola', price: 8000, qty: 1, note: '' },
        ],
    },
    lastStatusEmail: 'raka@cravehouse.id',
};

function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
}

export const CraveStore = {
    load() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (!raw) {
                const initial = clone(DEFAULT_STATE);
                localStorage.setItem(STORAGE_KEY, JSON.stringify(initial));
                return initial;
            }
            const parsed = JSON.parse(raw);
            return { ...clone(DEFAULT_STATE), ...parsed };
        } catch {
            return clone(DEFAULT_STATE);
        }
    },

    save(state) {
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
