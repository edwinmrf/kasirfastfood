
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Crave House</title>

    @fonts
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="auth-page">

<div class="auth-wrapper">

    <main class="auth-card auth-card--login">

        <div class="auth-top-pattern"></div>

        <div class="auth-content auth-content--login">

            <img
                src="{{ asset('images/cravehouse_logo.png') }}"
                alt="Logo Crave House"
                class="auth-logo auth-logo--login"
            >

            <h1 class="auth-title">Masuk ke Crave House</h1>

            <p class="auth-description">
                Sistem manajemen pesanan internal untuk Admin
                dan Kasir.
            </p>

            <!-- Pesan berhasil -->
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form Login -->
            <form action="{{ url('/login') }}" method="POST" class="auth-form auth-form--login">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>

                    <div class="input-wrapper">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="auth-input"
                            placeholder="nama@cravehouse.id"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    @error('email')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="auth-input auth-input--toggle"
                            placeholder="Masukkan kata sandi"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                            data-show-label="Tampilkan kata sandi"
                            data-hide-label="Sembunyikan kata sandi"
                            aria-label="Tampilkan kata sandi"
                        >
                            <img src="{{ asset('assets/figma/b854ad3c2471d1e7.svg') }}" alt="">
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    <svg aria-hidden="true" viewBox="0 0 16 16">
                        <path d="M9.5 3.5h3v9h-3M2 8h7.5M6.5 5l3 3-3 3" />
                    </svg>
                    <span>Masuk</span>
                </button>

            </form>

            <hr class="auth-divider">

            <p class="auth-switch">
                Belum memiliki akun kasir?
                <a href="{{ url('/register') }}">Daftar di sini</a>
            </p>

        </div>
    </main>

    <footer class="auth-footer">Crave House — Good Food. Great Mood.</footer>

</div>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(isVisible));
        button.setAttribute('aria-label', isVisible ? button.dataset.hideLabel : button.dataset.showLabel);
    }
</script>
@if (session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        window.Swal?.fire({
            icon: 'success',
            iconColor: '#166534',
            title: 'Berhasil',
            text: @json(session('success')),
            background: '#FFFCF7',
            color: '#26211F',
            confirmButtonColor: '#B50B1A',
            confirmButtonText: 'OK',
        });
    });
</script>
@endif

</body>
</html>
