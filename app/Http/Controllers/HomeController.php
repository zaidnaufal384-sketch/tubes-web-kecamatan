<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Layanan;
use App\Models\Potensi;

class HomeController extends Controller
{
    // 1. Halaman Depan (Home)
    public function index()
    {
        // Ambil 3 Berita Terbaru
        $berita_terbaru = Berita::with('user')->latest()->take(3)->get();
        
        // Kirim ke view home
        return view('frontend.home', compact('berita_terbaru'));
    }

    // 2. Halaman Detail Berita (INI YANG TADI HILANG)
    public function detail($id)
    {
        // Cari berita berdasarkan ID
        $berita = Berita::with('user')->findOrFail($id);

        // Kirim ke view detail_berita
        return view('frontend.detail_berita', compact('berita'));
    }

    public function layanan()
    {
        $layanan = Layanan::all(); // Ambil semua data layanan
        return view('frontend.layanan', compact('layanan'));
    }

    public function potensi()
    {
        $potensi = Potensi::all(); // Ambil semua data potensi
        return view('frontend.potensi', compact('potensi'));
    }
}