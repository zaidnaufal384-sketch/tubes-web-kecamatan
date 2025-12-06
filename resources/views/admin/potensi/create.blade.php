@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah potensi Baru</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('potensi.index') }}">potensi</a></li>
        <li class="breadcrumb-item active">Tambah Baru</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i>
            Formulir potensi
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
            <form action="{{ route('potensi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf 

                <div class="mb-3">
                    <label class="form-label">judul potensi</label>
                    <input type="text" name="judul_potensi" class="form-control" value="{{ old('judul_potensi') }}" placeholder="Masukkan judul potensi..." required>
                </div>

            

                <div class="mb-3">
                    <label class="form-label">Isi potensi</label>
                    <textarea name="isi_potensi" class="form-control" rows="5" placeholder="Tulis isi potensi di sini..." required>{{ old('isi_potensi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Utama</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG. Maksimal 2MB.</small>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('potensi.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan potensi</button>
                </div>

            </form>
            {{-- FORM END --}}
        </div>
    </div>
</div>
@endsection