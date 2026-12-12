
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Crave House</title>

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
            <form action="{{ url('/login') }}" method="POST" class="auth-form">
                @csrf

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
                            placeholder="Masukkan kata sandi"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword('password', this)"
                            aria-label="Tampilkan kata sandi"
                        >◉</button>
                    </div>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn-auth">
                    ↪ &nbsp; Masuk
                </button>

            </form>

            <hr class="auth-divider">

            <p class="auth-switch">
                Belum memiliki akun kasir?
                <a href="{{ url('/register') }}">Daftar di sini</a>
            </p>

            <div class="auth-extra">
                <a href="#" onclick="return false;">Pratinjau pesan error login</a>
            </div>

        </div>
    </div>

    <div class="auth-footer">
        AUTH-01 - Crave House — Good Food. Great Mood.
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
