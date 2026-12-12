<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Crave House</title>
</head>
<body>

    <h1>Halaman Dashboard Admin</h1>

    <!-- Tombol untuk logout dari akun -->
    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
