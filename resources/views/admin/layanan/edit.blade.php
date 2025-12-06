@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Layanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('layanan.index') }}">Layanan</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i> Edit Layanan: {{ $layanan->nama_layanan }}
        </div>
        <div class="card-body">
            
            <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                @csrf 
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control" value="{{ $layanan->nama_layanan }}" required>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Layanan</label>
                        <input type="text" name="waktu_layanan" class="form-control" value="{{ $layanan->waktu_layanan }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Biaya Layanan</label>
                        <input type="text" name="biaya_layanan" class="form-control" value="{{ $layanan->biaya_layanan }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="deskripsi_singkat" class="form-control" rows="2" required>{{ $layanan->deskripsi_singkat }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Persyaratan</label>
                    <textarea name="persyaratan" class="form-control" rows="4" required>{{ $layanan->persyaratan }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alur / Prosedur</label>
                    <textarea name="alur_prosedur" class="form-control" rows="4" required>{{ $layanan->alur_prosedur }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('layanan.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Layanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection