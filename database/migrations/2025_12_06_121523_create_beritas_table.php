<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
        $table->id(); // Pengganti id_berita
        $table->string('judul');
        $table->string('slug');
        $table->text('isi_berita');
        $table->string('gambar_berita')->nullable();
        
        // Foreign Key (Relasi)
        $table->foreignId('user_id')->constrained('users'); // Pengganti id_penulis
        $table->foreignId('kategori_id')->constrained('kategoris'); // Relasi baru
        
        $table->timestamps(); // Pengganti tgl_posting
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};
