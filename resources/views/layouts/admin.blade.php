<?php
/*
 * File: admin/includes/header.php
 * Deskripsi: Template bagian atas (header) untuk semua halaman admin.
 */

// Panggil penjaga keamanan (auth_check.php)
// Ini adalah baris terpenting untuk mengamankan SEMUA halaman admin


// Ambil nama admin dari session


?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title> 
   <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Admin Kecamatan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            Login sebagai: {{ Auth::user()->name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-danger btn-sm text-white" 
                           href="logout.php" 
                           onclick="return confirm('Anda yakin ingin logout?')">
                           Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">


<?php
/*
 * File: admin/includes/sidebar.php
 * Deskripsi: Template menu navigasi (sidebar) admin.
 */
?>
<nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse" id="sidebarMenu">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('dashboard') }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('berita.index') }}">
                    Kelola Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('layanan.index') }}">
    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
    Kelola Layanan
</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    Kelola Galeri
                </a>
            </li>
            <li class="nav-item">
            <a class="nav-link" href="{{ route('potensi.index') }}">
    <div class="sb-nav-link-icon"><i class="fas fa-fw fa-chart-line"></i></div>
    Kelola Potensi
</a>
            </li>
        </ul>
    </div>
</nav>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">


<div class="main-content">
    @yield('content')
</div>

<?php
/*
 * File: admin/includes/footer.php
 * Deskripsi: Template bagian bawah (footer) untuk semua halaman admin.
 */
?>
        </main> </div> </div> 
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>