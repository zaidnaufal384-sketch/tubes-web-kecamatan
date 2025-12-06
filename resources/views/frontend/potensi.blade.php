<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Potensi - Kecamatan Pulau Seluan</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style_kustom.css?v=1.2') }}" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif !important; background-color: #f4f6f9; }
        .page-header { background: #004d40; color: white; padding: 60px 0; text-align: center; margin-bottom: 40px; }
        
        .potensi-card { 
            border: none; border-radius: 10px; overflow: hidden; background: white; 
            box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.3s; height: 100%; 
        }
        .potensi-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .potensi-img { height: 200px; width: 100%; object-fit: cover; }
        .potensi-body { padding: 25px; }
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('layanan.public') }}">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="#">Potensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="page-header">
        <div class="container">
            <h1 class="fw-bold">Potensi Kecamatan</h1>
            <p>Menjelajahi kekayaan alam dan sumber daya unggulan daerah</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            @forelse($potensi as $item)
            <div class="col-md-4 mb-4">
                <div class="potensi-card">
                    @if($item->gambar_potensi)
                        <img src="{{ asset('uploads/' . $item->gambar_potensi) }}" class="potensi-img" alt="{{ $item->judul_potensi }}">
                    @else
                        <img src="https://via.placeholder.com/400x200?text=No+Image" class="potensi-img" alt="Default">
                    @endif

                    <div class="potensi-body">
                        <h5 class="fw-bold text-dark mb-3">{{ $item->judul_potensi }}</h5>
                        <p class="text-muted small">
                            {{ Str::limit(strip_tags($item->isi_potensi), 100) }}
                        </p>
                        <button class="btn btn-sm btn-outline-success rounded-pill mt-2">Lihat Detail</button>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">Belum ada data potensi.</div>
            </div>
            @endforelse
        </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>