
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - BurgerFlow</title>

    <!-- Memanggil Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Container halaman registrasi -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <!-- Judul halaman -->
                        <h3 class="text-center mb-4">Daftar Akun BurgerFlow</h3>

                        <!-- Menampilkan pesan kesalahan -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <!-- Form registrasi -->
                        <form action="{{ url('/register') }}" method="POST">
                            @csrf

                            <!-- Input nama -->
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap"
                                       required>
                            </div>

                            <!-- Input email -->
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email') }}"
                                       placeholder="Masukkan email"
                                       required>
                            </div>

                            <!-- Input password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       placeholder="Minimal 8 karakter"
                                       required>
                            </div>

                            <!-- Konfirmasi password -->
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Ulangi password"
                                       required>
                            </div>

                            <!-- Tombol daftar -->
                            <button type="submit" class="btn btn-primary w-100">
                                Daftar
                            </button>
                        </form>

                        <!-- Link menuju login -->
                        <p class="text-center mt-3 mb-0">
                            Sudah punya akun?
                            <a href="{{ url('/login') }}">Login di sini</a>
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>