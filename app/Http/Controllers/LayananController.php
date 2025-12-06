<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;

class LayananController extends Controller
{
    // 1. DAFTAR LAYANAN
    public function index()
    {
        $layanan = Layanan::latest()->get();
        return view('admin.layanan.index', compact('layanan'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('admin.layanan.create');
    }

    // 3. SIMPAN DATA
    public function store(Request $request)
    {
        // Validasi semua kolom wajib diisi
        $request->validate([
            'nama_layanan'      => 'required',
            'deskripsi_singkat' => 'required',
            'persyaratan'       => 'required',
            'alur_prosedur'     => 'required',
            'waktu_layanan'     => 'required',
            'biaya_layanan'     => 'required',
        ]);

        Layanan::create($request->all()); 
        // Cara cepat simpan data jika nama input form = nama kolom database

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanan.edit', compact('layanan'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'nama_layanan'      => 'required',
            'deskripsi_singkat' => 'required',
            'persyaratan'       => 'required',
            'alur_prosedur'     => 'required',
            'waktu_layanan'     => 'required',
            'biaya_layanan'     => 'required',
        ]);

        $layanan->update($request->all());

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diupdate!');
    }

    // 6. HAPUS DATA
    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus!');
    }
}