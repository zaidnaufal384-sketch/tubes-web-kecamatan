@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Berita Baru</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
        <li class="breadcrumb-item active">Tambah Baru</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i>
            Formulir Berita
        </div>
        <div class="card-body">
            
            {{-- Menampilkan Error Validasi (Jika ada input kosong/salah) --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM START --}}
            {{-- PENTING: enctype="multipart/form-data" WAJIB ADA untuk upload file --}}
            <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" placeholder="Masukkan judul berita..." required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="isi_berita" class="form-control" rows="5" placeholder="Tulis isi berita di sini..." required>{{ old('isi_berita') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Utama</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Berita</button>
                </div>

            </form>
            {{-- FORM END --}}
        </div>
    </div>
</div>
@endsection