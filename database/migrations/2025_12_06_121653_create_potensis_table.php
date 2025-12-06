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
       Schema::create('potensis', function (Blueprint $table) {
        $table->id(); // Pengganti id_potensi
        $table->string('judul_potensi');
        $table->text('isi_potensi');
        $table->string('gambar_potensi')->nullable();
        
        // Foreign Key
        $table->foreignId('user_id')->constrained('users'); // Pengganti id_admin_updater
        
        $table->timestamps(); // Pengganti tgl_update
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('potensis');
    }
};
