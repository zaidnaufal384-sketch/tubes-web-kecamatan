<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;   // Model Berita
use App\Models\Kategori; // PENTING: Tambahkan ini agar bisa ambil data kategori

class BeritaController extends Controller
{
    // 1. Menampilkan Daftar Berita
    public function index()
    {
        $berita = Berita::latest()->get();
        return view('admin.berita.index', compact('berita'));
    }

    // 2. Membuka Halaman Form Tambah Berita (BARU)
    public function create()
    {
        // Kita ambil data kategori untuk ditampilkan di dropdown pilihan
        $kategori = Kategori::all(); 
        
        // Kirim data kategori ke view create
        return view('admin.berita.create', compact('kategori'));
    }

    // 3. Proses Menyimpan Data ke Database (BARU)
    public function store(Request $request)
    {
        // A. Validasi inputan (Wajib diisi)
        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required',
            'isi_berita' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048' // Gambar max 2MB
        ]);

        // B. Proses Upload Gambar (Jika user upload gambar)
        $imageName = null;
        if ($request->hasFile('gambar')) {
            // Nama file kita buat unik pakai waktu (time) agar tidak bentrok
            $imageName = time().'.'.$request->gambar->extension();
            // Pindahkan file ke folder public/uploads
            $request->gambar->move(public_path('uploads'), $imageName);
        }

        // C. Simpan ke Database
        Berita::create([
            'judul' => $request->judul,
            'slug' => \Str::slug($request->judul), // Bikin slug otomatis (judul-berita-anda)
            'kategori_id' => $request->kategori_id,
            'isi_berita' => $request->isi_berita,
            'gambar_berita' => $imageName,
            'user_id' => auth()->id(), // Ambil ID admin yang sedang login
        ]);

        // D. Balik ke halaman index dengan pesan sukses
        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        // Cari berita berdasarkan ID, kalau ga ketemu tampilkan error 404
        $berita = Berita::findOrFail($id);
        $kategori = Kategori::all(); // Tetap butuh kategori buat dropdown

        return view('admin.berita.edit', compact('berita', 'kategori'));
    }

    // 2. Proses Simpan Perubahan
    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        // Validasi (Gambar tidak wajib diisi saat edit)
        $request->validate([
            'judul' => 'required',
            'kategori_id' => 'required',
            'isi_berita' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Logika Gambar: Cek apakah user upload gambar baru?
        if ($request->hasFile('gambar')) {
            // Upload gambar baru
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $imageName);

            // Hapus gambar lama dari folder (Opsional, biar hemat storage)
            if ($berita->gambar_berita) {
                $oldPath = public_path('uploads/' . $berita->gambar_berita);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
        } else {
            // Jika tidak upload, pakai nama file lama
            $imageName = $berita->gambar_berita;
        }

        // Update Database
        $berita->update([
            'judul' => $request->judul,
            'slug' => \Str::slug($request->judul),
            'kategori_id' => $request->kategori_id,
            'isi_berita' => $request->isi_berita,
            'gambar_berita' => $imageName,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    // --- FITUR HAPUS ---
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        
        // Hapus file gambarnya dulu
        if ($berita->gambar_berita) {
            $path = public_path('uploads/' . $berita->gambar_berita);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        // Hapus data dari database
        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}