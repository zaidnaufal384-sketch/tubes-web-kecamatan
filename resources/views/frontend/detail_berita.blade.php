<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Kecamatan Pulau Seluan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('assets/css/style_kustom.css?v=1.2') }}" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif !important; background-color: #f4f6f9; }
        
        .berita-header {
            background: white; 
            padding: 40px 0; 
            margin-bottom: 30px; 
            border-bottom: 1px solid #ddd;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }
        
        .berita-img-detail {
            width: 100%; 
            max-height: 500px; 
            object-fit: cover; 
            border-radius: 8px; 
            margin-bottom: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .berita-content { 
            font-size: 1.05rem; 
            line-height: 1.8; 
            color: #333; 
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .meta-info { 
            color: #6c757d; 
            font-size: 0.9rem; 
            margin-bottom: 20px; 
            padding-bottom: 15px; 
            border-bottom: 1px solid #eee;
        }
    </style>
</head>
<body>

    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between">
            <div class="kontak-info">
                <i class="fas fa-phone"></i> (021) 1234 5678
                <i class="fas fa-envelope ms-3"></i> info@kecamatan.go.id
            </div>
            <div class="sosial-media">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm navbar-utama sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo-placeholder.png') }}" alt="Logo" style="height: 35px;" onerror="this.style.display='none'"> 
                <span class="ms-2">Kecamatan Pulau Seluan</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavPublik">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('layanan.public') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('potensi.public') }}">Potensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="berita-header text-center">
        <div class="container">
            <h1 class="fw-bold display-6">{{ $berita->judul }}</h1>
            <p class="text-muted mt-2 mb-0">
                <a href="{{ route('home') }}" class="text-decoration-none">Beranda</a> / Detail Berita
            </p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <div class="berita-content">
                    @if($berita->gambar_berita)
                        <img src="{{ asset('uploads/' . $berita->gambar_berita) }}" class="berita-img-detail" alt="{{ $berita->judul }}">
                    @endif

                    <div class="meta-info d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-user-circle me-2 text-success"></i> {{ $berita->user->name ?? 'Admin' }}</span>
                        <span><i class="fas fa-calendar-alt me-2 text-success"></i> {{ $berita->created_at->format('d F Y, H:i') }} WIB</span>
                    </div>

                    <div class="mt-4 text-justify">
                        {!! nl2br(e($berita->isi_berita)) !!}
                    </div>

                    <div class="mt-5 pt-3 border-top">
                        <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-pill px-4">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer class="footer-utama pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Tentang Kami</h5>
                    <p class="small">Website resmi Kecamatan Pulau Seluan.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h5>Tautan Cepat</h5>
                    <ul class="list-unstyled small">
                        <li><a href="#">Profil</a></li>
                        <li><a href="#">Berita</a></li>
                        <li><a href="#">Layanan</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled small">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jl. Raya No. 123</li>
                        <li><i class="fas fa-envelope me-2"></i> info@kecamatan.go.id</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Lokasi</h5>
                    <div class="bg-secondary" style="height: 100px; width: 100%; border-radius: 5px;"></div>
                </div>
            </div>
        </div>
    </footer>
    <div class="footer-bottom text-center py-3 text-white-50 small" style="background: #000;">
        © {{ date('Y') }} Pemerintah Kecamatan Pulau Seluan.
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>