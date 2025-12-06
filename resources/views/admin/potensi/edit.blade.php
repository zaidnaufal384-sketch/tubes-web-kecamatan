@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit potensi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('potensi.index') }}">potensi</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i>
            Edit potensi: {{ $potensi->judul_potensi }}
        </div>
        <div class="card-body">
            
            {{-- Form Edit --}}
            {{-- Perhatikan action mengarah ke update dan butuh ID --}}
            <form action="{{ route('potensi.update', $potensi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT') 
                {{-- @method('PUT') wajib ada untuk proses Update di Laravel --}}

                <div class="mb-3">
                    <label class="form-label">Judul potensi</label>
                    <input type="text" name="judul_potensi" class="form-control" value="{{ old('judul_potensi', $potensi->judul_potensi) }}" required>
                </div>

                

                <div class="mb-3">
                    <label class="form-label">Isi potensi</label>
                    <textarea name="isi_potensi" class="form-control" rows="5" required>{{ old('isi_potensi', $potensi->isi_potensi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                    
                    @if($potensi->gambar_potensi)
                        <br>
                        <img src="{{ asset('uploads/' . $potensi->gambar_potensi) }}" width="150" class="mt-2 border rounded">
                        <small class="d-block">Gambar saat ini</small>
                    @endif
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('potensi.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Update potensi</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection