<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pengaduan</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body style="background-color:#f1f5f9;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Sistem Pengaduan</a>

            <div>
                <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-light btn-sm">
                    Dashboard
                </a>
                <!-- Logout Form -->                       
                <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">
                    Logout
                </a>
            </div>
        </div>
    </nav>


    <!-- Content -->
    <div class="container mt-5">
        @yield('content')
    </div>

</body>
</html>
