<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Akun — Crave House</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <script>window.CRAVE_SERVER_STATE = {{ Illuminate\Support\Js::from($craveServerState ?? []) }};</script>
</head>
<body class="auth-page">
<div class="auth-wrapper">
    <main class="auth-card auth-card--status">
        <div class="auth-top-pattern" aria-hidden="true"></div>

        <div class="auth-content auth-content--status">
            <img
                src="{{ asset('images/cravehouse_logo.png') }}"
                alt="Logo Crave House"
                class="auth-logo auth-logo--compact"
            >

            <div class="auth-status-tabs" role="tablist" aria-label="Status akun">
                <button
                    id="tab-pending"
                    type="button"
                    role="tab"
                    aria-controls="panel-pending"
                    aria-selected="true"
                >Menunggu Persetujuan</button>
                <button
                    id="tab-inactive"
                    type="button"
                    role="tab"
                    aria-controls="panel-inactive"
                    aria-selected="false"
                    tabindex="-1"
                >Nonaktif</button>
            </div>

            <section id="panel-pending" class="auth-status-panel" role="tabpanel" aria-labelledby="tab-pending">
                <div class="auth-status-badge auth-status-badge--pending">
                    <img src="{{ asset('assets/figma/1e2e414c5f0b61f6.svg') }}" alt="">
                    <span>Menunggu Persetujuan</span>
                </div>
                <h1 class="auth-title">Akun Anda Belum Disetujui</h1>
                <p class="auth-status-description">
                    Pendaftaran akun kasir <strong id="status-email-pending">Anda</strong> telah kami terima.
                    Silakan hubungi Admin restoran untuk mengaktifkan akses kasir Anda sebelum masuk.
                </p>
            </section>

            <section id="panel-inactive" class="auth-status-panel" role="tabpanel" aria-labelledby="tab-inactive" hidden>
                <div class="auth-status-badge auth-status-badge--inactive">
                    <img src="{{ asset('assets/figma/c0df3d122e368dcf.svg') }}" alt="">
                    <span>Akun Nonaktif</span>
                </div>
                <h1 class="auth-title">Akun Anda Sedang Dinonaktifkan</h1>
                <p class="auth-status-description">
                    Akses kasir untuk <strong id="status-email-inactive">Anda</strong> sedang dinonaktifkan oleh
                    Admin restoran. Hubungi Admin bila Anda membutuhkan akses kembali.
                </p>
            </section>

            <a href="{{ route('login') }}" class="btn-auth auth-status-action">
                <svg aria-hidden="true" viewBox="0 0 16 16">
                    <path d="M10.5 3.5 6 8l4.5 4.5M6.5 8h7" />
                </svg>
                <span>Kembali ke Login</span>
            </a>
        </div>
    </main>

    <footer class="auth-footer">Crave House — Good Food. Great Mood.</footer>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = window.CraveStore.load();
    const email = typeof state.lastStatusEmail === 'string' ? state.lastStatusEmail : '';
    const emailPending = document.getElementById('status-email-pending');
    const emailInactive = document.getElementById('status-email-inactive');

    if (email) {
        emailPending.textContent = email;
        emailInactive.textContent = email;
    }

    const tabPending = document.getElementById('tab-pending');
    const tabInactive = document.getElementById('tab-inactive');
    const panelPending = document.getElementById('panel-pending');
    const panelInactive = document.getElementById('panel-inactive');
    const params = new URLSearchParams(window.location.search);

    function setTab(tab) {
        const isPending = tab === 'pending';
        panelPending.hidden = !isPending;
        panelInactive.hidden = isPending;
        tabPending.setAttribute('aria-selected', String(isPending));
        tabInactive.setAttribute('aria-selected', String(!isPending));
        tabPending.tabIndex = isPending ? 0 : -1;
        tabInactive.tabIndex = isPending ? -1 : 0;
        tabPending.classList.toggle('is-active', isPending);
        tabInactive.classList.toggle('is-active', !isPending);
    }

    tabPending.addEventListener('click', () => setTab('pending'));
    tabInactive.addEventListener('click', () => setTab('inactive'));
    [tabPending, tabInactive].forEach((tab) => {
        tab.addEventListener('keydown', (event) => {
            if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
                return;
            }

            event.preventDefault();
            const nextTab = tab === tabPending ? tabInactive : tabPending;
            setTab(nextTab === tabPending ? 'pending' : 'inactive');
            nextTab.focus();
        });
    });
    setTab(params.get('tab') === 'inactive' ? 'inactive' : 'pending');
});
</script>
</body>
</html>
