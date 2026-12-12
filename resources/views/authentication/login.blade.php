
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BurgerFlow</title>

    <!-- Memanggil Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Container halaman login -->
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <!-- Judul halaman -->
                        <h3 class="text-center mb-4">Login BurgerFlow</h3>

                        <!-- Menampilkan pesan berhasil -->
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- Menampilkan pesan kesalahan -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <!-- Form login -->
                        <form action="{{ url('/login') }}" method="POST">
                            @csrf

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
                                       placeholder="Masukkan password"
                                       required>
                            </div>

                            <!-- Tombol login -->
                            <button type="submit" class="btn btn-primary w-100">
                                Login
                            </button>
                        </form>

                        <!-- Link menuju registrasi -->
                        <p class="text-center mt-3 mb-0">
                            Belum punya akun?
                            <a href="{{ url('/register') }}">Daftar di sini</a>
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>