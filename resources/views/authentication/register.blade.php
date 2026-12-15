
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - Crave House</title>

    @fonts
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-page">

<div class="auth-wrapper">

    <main class="auth-card auth-card--register">

        <div class="auth-top-pattern"></div>

        <div class="auth-content auth-content--register">

            <img
                src="{{ asset('images/cravehouse_logo.png') }}"
                alt="Logo Crave House"
                class="auth-logo auth-logo--compact"
            >

            <h1 class="auth-title">Daftar Akun Kasir</h1>

            <p class="auth-description">
                Akun baru otomatis terdaftar sebagai Kasir
                dan memerlukan persetujuan Admin sebelum
                dapat digunakan.
            </p>

            <form action="{{ url('/register') }}" method="POST" class="auth-form auth-form--register">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="auth-input"
                            placeholder="Contoh: Raka Pratama"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    @error('name')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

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
                            placeholder="Minimal 8 karakter"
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

                    @error('password')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="auth-input auth-input--toggle"
                            placeholder="Ulangi kata sandi"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)"
                            data-show-label="Tampilkan konfirmasi kata sandi"
                            data-hide-label="Sembunyikan konfirmasi kata sandi"
                            aria-label="Tampilkan konfirmasi kata sandi"
                        >
                            <img src="{{ asset('assets/figma/b854ad3c2471d1e7.svg') }}" alt="">
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth">
                    <svg aria-hidden="true" viewBox="0 0 16 16">
                        <path d="M6.5 7.5a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5ZM2.5 13c.3-2.1 1.7-3.25 4-3.25 1.1 0 2 .3 2.65.85M12 8.5v5M9.5 11h5" />
                    </svg>
                    <span>Daftar Akun</span>
                </button>

            </form>

            <hr class="auth-divider">

            <p class="auth-switch">
                Sudah memiliki akun?
                <a href="{{ url('/login') }}">Kembali ke Login</a>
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

</body>
</html>
