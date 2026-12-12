
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi - Crave House</title>

    <!-- Menghubungkan CSS Authentication -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="auth-top-pattern"></div>

        <div class="auth-content">

            <!-- Logo Crave House -->
            <img
                src="{{ asset('images/cravehouse_logo.png') }}"
                alt="Logo Crave House"
                class="auth-logo"
            >

            <h1 class="auth-title">Daftar Akun Kasir</h1>

            <p class="auth-description">
                Akun baru otomatis terdaftar sebagai Kasir
                dan memerlukan persetujuan Admin sebelum
                dapat digunakan.
            </p>

            <!-- Form Registrasi -->
            <form action="{{ url('/register') }}" method="POST" class="auth-form">
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <div class="input-wrapper">
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Contoh: Raka Pratama"
                            value="{{ old('name') }}"
                            required
                        >
                    </div>

                    @error('name')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="nama@cravehouse.id"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    @error('email')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Kata Sandi</label>

                    <div class="input-wrapper">
                        <span class="input-icon">♙</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                            aria-label="Tampilkan kata sandi"
                        >◉</button>
                    </div>

                    @error('password')
                        <div class="alert-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label for="password_confirmation">
                        Konfirmasi Kata Sandi
                    </label>

                    <div class="input-wrapper">
                        <span class="input-icon">↻</span>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password_confirmation', this)"
                            aria-label="Tampilkan konfirmasi kata sandi"
                        >◉</button>
                    </div>
                </div>

                <!-- Tombol Registrasi -->
                <button type="submit" class="btn-auth">
                    ♟ &nbsp; Daftar Akun
                </button>

            </form>

            <hr class="auth-divider">

            <p class="auth-switch">
                Sudah memiliki akun?
                <a href="{{ url('/login') }}">Kembali ke Login</a>
            </p>

        </div>
    </div>

    <div class="auth-footer">
        AUTH-02 - Crave House — Good Food. Great Mood.
    </div>

</div>

<!-- Fungsi untuk menampilkan dan menyembunyikan password -->
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = '◎';
        } else {
            input.type = 'password';
            button.textContent = '◉';
        }
    }
</script>

</body>
</html>
