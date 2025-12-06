<?php $is_homepage = Route::is('home'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi Kecamatan Pulau Seluan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <link href="{{ asset('assets/css/style_kustom.css?v=1.2') }}" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        body { font-family: 'Poppins', sans-serif !important; }
        .berita-card img { height: 200px; width: 100%; object-fit: cover; }
    </style>
</head>

<body class="{{ $is_homepage ? 'homepage' : '' }}">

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
                <img src="{{ asset('assets/images/logo-placeholder.png') }}" alt="Logo" style="height: 40px;" onerror="this.style.display='none'"> 
                <span class="ms-2">Kecamatan Pulau Seluan</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavPublik">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('layanan.public') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('potensi.public') }}">Potensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="main-content-wrapper">
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('assets/images/slide1.jpg') }}" class="d-block w-100" alt="Slide 1">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Selamat Datang di Kecamatan Pulau Seluan</h5>
                        <p>Pusat informasi dan layanan publik digital.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('assets/images/slide2.jpg') }}" class="d-block w-100" alt="Slide 2">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>Melayani dengan Sepenuh Hati</h5>
                        <p>Transparansi dan kemudahan akses bagi warga.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-4"> 
            <div class="content-box">
                <section class="icon-grid-section" data-aos="fade-up">
                    <div class="row text-center mb-2">
                        <div class="col-md-12"><h2 class="fw-bold">Informasi Publik</h2></div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in" data-aos-delay="100">
                            <a href="#"><div class="icon-box"><i class="fas fa-bullhorn"></i></div><h6>Setiap Saat</h6></a>
                        </div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in" data-aos-delay="200">
                            <a href="#"><div class="icon-box"><i class="fas fa-calendar-alt"></i></div><h6>Berkala</h6></a>
                        </div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in" data-aos-delay="300">
                            <a href="#"><div class="icon-box"><i class="fas fa-info-circle"></i></div><h6>Serta Merta</h6></a>
                        </div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in" data-aos-delay="400">
                            <a href="#"><div class="icon-box"><i class="fas fa-times-circle"></i></div><h6>Dikecualikan</h6></a>
                        </div>
                    </div>
                </section>
                <hr class="my-4">
                <section class="icon-grid-section" data-aos="fade-up">
                    <div class="row text-center mb-4"><div class="col-md-12"><h2 class="fw-bold">Layanan</h2></div></div>
                    <div class="row">
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in"><a href="#"><div class="icon-circle"><i class="fas fa-id-card"></i></div><h6>Kependudukan</h6></a></div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in"><a href="#"><div class="icon-circle"><i class="fas fa-file-alt"></i></div><h6>Perizinan</h6></a></div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in"><a href="#"><div class="icon-circle"><i class="fas fa-users"></i></div><h6>Sosial</h6></a></div>
                        <div class="col-md-3 col-6 icon-grid-item" data-aos="zoom-in"><a href="#"><div class="icon-circle"><i class="fas fa-gavel"></i></div><h6>Pengaduan</h6></a></div>
                    </div>
                </section>
            </div>
        </div>

        <div class="container mt-5 mb-5 berita-section">
            <div class="row mb-4"><div class="col-md-12 text-center"><h2 class="fw-bold border-bottom pb-2 d-inline-block">Berita Terkini</h2></div></div>
            <div class="row" data-aos="fade-up">
                @forelse($berita_terbaru as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card berita-card h-100">
                            <div class="card-body"> 
                                <a href="{{ route('berita.detail', $item->id) }}">
                                    @if($item->gambar_berita)
                                        <img src="{{ asset('uploads/' . $item->gambar_berita) }}" alt="Berita">
                                    @else
                                        <img src="{{ asset('assets/images/default-news.png') }}" alt="Default">
                                    @endif
                                </a>
                                <h5 class="card-title mt-3"> 
                                    <a href="{{ route('berita.detail', $item->id) }}" style="text-decoration: none; color: var(--warna-utama);">{{ $item->judul }}</a>
                                </h5>
                                <p class="card-text text-muted small">{{ Str::limit(strip_tags($item->isi_berita), 100) }}</p>
                            </div>
                            <div class="card-footer bg-white border-0 pt-0 pb-4 px-4">
                                <div class="card-meta d-flex justify-content-between text-muted small">
                                    <span><i class="fas fa-user"></i> {{ $item->user->name ?? 'Admin' }}</span>
                                    <span><i class="fas fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center"><div class="alert alert-info">Belum ada berita.</div></div>
                @endforelse
            </div>
            <div class="row mt-3"><div class="col-12 text-center"><a href="#" class="btn btn-outline-primary px-4 rounded-pill">Berita Lainnya &raquo;</a></div></div>
        </div>
    </main>

    <footer class="footer-utama pt-5 pb-3 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Tentang Kami</h5>
                    <p class="small">Website resmi Kecamatan Pulau Seluan.</p>
                    <img src="{{ asset('assets/images/logo-placeholder.png') }}" alt="Logo Footer" style="height: 40px;" onerror="this.style.display='none'">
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
                    <div class="bg-secondary" style="height: 100px; width: 100%;"></div>
                </div>
            </div>
        </div>
    </footer>
    <div class="footer-bottom text-center py-3 text-white-50 small" style="background: #000;">
        © {{ date('Y') }} Pemerintah Kecamatan Pulau Seluan.
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script> AOS.init({ once: true, duration: 1000 }); </script>
</body>
</html>