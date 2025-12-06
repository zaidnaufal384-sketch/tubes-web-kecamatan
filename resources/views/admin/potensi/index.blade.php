@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola potensi</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">potensi</li>
    </ol>

    <div class="mb-4">
        <a href="{{ route('potensi.create') }}" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah potensi Baru
        </a>
    </div>

    <div class="card mb-4 shadow">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar potensi
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                          
                            <th>Penulis</th>
                            <th>Tanggal Posting</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($potensi as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($item->gambar_potensi)
                                    <img src="{{ asset('uploads/' . $item->gambar_potensi) }}" alt="Gambar" width="100">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td>{{ $item->judul_potensi }}</td>
                            
                          
                            
                            <td>{{ $item->user->name ?? 'Admin' }}</td>
                            
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                           <td>
    <a href="{{ route('potensi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

    <form action="{{ route('potensi.destroy', $item->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus potensi ini?')">
            Hapus
        </button>
    </form>
</td
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data potensi.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection