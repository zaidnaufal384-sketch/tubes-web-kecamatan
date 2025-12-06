<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Potensi; // Pakai Model Potensi

class PotensiController extends Controller
{
    // 1. DAFTAR POTENSI
    public function index()
    {
        $potensi = Potensi::latest()->get();
        return view('admin.potensi.index', compact('potensi'));
    }

    // 2. FORM TAMBAH
    public function create()
    {
        return view('admin.potensi.create'); // Tidak butuh kategori
    }

    // 3. SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'judul_potensi' => 'required',
            'isi_potensi'   => 'required',
            'gambar'        => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $imageName);
        }

        Potensi::create([
            'judul_potensi'  => $request->judul_potensi,
            'isi_potensi'    => $request->isi_potensi,
            'gambar_potensi' => $imageName,
            'user_id'        => auth()->id(),
        ]);

        return redirect()->route('potensi.index')->with('success', 'Potensi berhasil ditambahkan!');
    }

    // 4. FORM EDIT
    public function edit($id)
    {
        $potensi = Potensi::findOrFail($id);
        return view('admin.potensi.edit', compact('potensi'));
    }

    // 5. UPDATE DATA
    public function update(Request $request, $id)
    {
        $potensi = Potensi::findOrFail($id);

        $request->validate([
            'judul_potensi' => 'required',
            'isi_potensi'   => 'required',
            'gambar'        => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Cek Gambar Baru
        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $imageName);
            
            // Hapus gambar lama
            if ($potensi->gambar_potensi) {
                $path = public_path('uploads/' . $potensi->gambar_potensi);
                if (file_exists($path)) unlink($path);
            }
        } else {
            $imageName = $potensi->gambar_potensi;
        }

        $potensi->update([
            'judul_potensi'  => $request->judul_potensi,
            'isi_potensi'    => $request->isi_potensi,
            'gambar_potensi' => $imageName,
        ]);

        return redirect()->route('potensi.index')->with('success', 'Potensi berhasil diupdate!');
    }

    // 6. HAPUS DATA
    public function destroy($id)
    {
        $potensi = Potensi::findOrFail($id);
        if ($potensi->gambar_potensi) {
            $path = public_path('uploads/' . $potensi->gambar_potensi);
            if (file_exists($path)) unlink($path);
        }
        $potensi->delete();

        return redirect()->route('potensi.index')->with('success', 'Potensi berhasil dihapus!');
    }
}