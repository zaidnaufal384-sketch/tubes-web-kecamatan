@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Layanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('layanan.index') }}">Layanan</a></li>
        <li class="breadcrumb-item active">Tambah Baru</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i> Form Layanan
        </div>
        <div class="card-body">
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('layanan.store') }}" method="POST">
                @csrf 

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Pembuatan KTP" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Layanan</label>
                        <input type="text" name="waktu_layanan" class="form-control" placeholder="Contoh: 15 Menit" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Biaya Layanan</label>
                        <input type="text" name="biaya_layanan" class="form-control" placeholder="Contoh: Gratis / Rp 10.000" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat" class="form-control" rows="2" placeholder="Penjelasan singkat layanan..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Persyaratan (Dokumen yg dibawa)</label>
                    <textarea name="persyaratan" class="form-control" rows="4" placeholder="1. Fotokopi KK&#10;2. Surat Pengantar RT/RW" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alur / Prosedur</label>
                    <textarea name="alur_prosedur" class="form-control" rows="4" placeholder="1. Datang ke loket&#10;2. Serahkan berkas..." required></textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('layanan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection