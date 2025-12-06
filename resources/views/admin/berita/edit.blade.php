@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Berita</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('berita.index') }}">Berita</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-pen me-1"></i>
            Edit Berita: {{ $berita->judul }}
        </div>
        <div class="card-body">
            
            {{-- Form Edit --}}
            {{-- Perhatikan action mengarah ke update dan butuh ID --}}
            <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf 
                @method('PUT') 
                {{-- @method('PUT') wajib ada untuk proses Update di Laravel --}}

                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ $kat->id == $berita->kategori_id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="isi_berita" class="form-control" rows="5" required>{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (Opsional)</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                    
                    @if($berita->gambar_berita)
                        <br>
                        <img src="{{ asset('uploads/' . $berita->gambar_berita) }}" width="150" class="mt-2 border rounded">
                        <small class="d-block">Gambar saat ini</small>
                    @endif
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('berita.index') }}" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-primary">Update Berita</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection