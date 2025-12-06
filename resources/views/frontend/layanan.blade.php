<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan - Kecamatan Pulau Seluan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style_kustom.css?v=1.2') }}" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif !important; background-color: #f4f6f9; }
        .page-header { background: #004d40; color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
        .service-card { border: none; border-radius: 10px; background: white; padding: 30px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; }
        .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .icon-wrapper { width: 60px; height: 60px; line-height: 60px; border-radius: 50%; background: #e0f2f1; color: #004d40; font-size: 1.5rem; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm navbar-utama sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo-placeholder.png') }}" alt="Logo" style="height: 35px;" onerror="this.style.display='none'"> 
                <span class="ms-2">Kecamatan Pulau Seluan</span>
            </a>
            <div class="collapse navbar-collapse" id="navbarNavPublik">
                <ul class="navbar-nav ms-auto">
                    li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('layanan.public') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('potensi.public') }}">Potensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <h1 class="fw-bold">Layanan Publik</h1>
            <p>Daftar layanan administrasi di Kecamatan Pulau Seluan</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            @forelse($layanan as $item)
            <div class="col-md-6 col-lg-4">
                <div class="service-card">
                    <div class="icon-wrapper"><i class="fas fa-file-alt"></i></div>
                    <h5 class="fw-bold text-success">{{ $item->nama_layanan }}</h5>
                    <p class="text-muted small mb-3">{{ $item->deskripsi_singkat }}</p>
                    
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between small mb-2">
                            <span class="text-muted"><i class="fas fa-clock me-1"></i> Waktu:</span>
                            <span class="fw-bold">{{ $item->waktu_layanan }}</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted"><i class="fas fa-tag me-1"></i> Biaya:</span>
                            <span class="fw-bold">{{ $item->biaya_layanan }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">Belum ada data layanan.</div>
            </div>
            @endforelse
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>