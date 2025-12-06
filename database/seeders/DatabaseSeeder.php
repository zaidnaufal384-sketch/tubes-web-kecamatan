<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator Web',
            'username' => 'admin',       // Username untuk login
            'password' => bcrypt('123'), // Passwordnya: 123
        ]);

        // 2. Buat Kategori Dummy (Agar tidak error saat tambah berita nanti)
        Kategori::create(['nama_kategori' => 'Berita Utama', 'slug' => 'berita-utama']);
        Kategori::create(['nama_kategori' => 'Pengumuman', 'slug' => 'pengumuman']);
    }
}