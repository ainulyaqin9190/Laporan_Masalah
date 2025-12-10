<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            // Menambahkan foreign key 'kategori_id'
            $table->foreignId('kategori_id')
                  ->nullable() // Membuat kolom ini opsional (laporan bisa tanpa kategori)
                  ->constrained('kategoris') // Menghubungkan ke tabel 'kategoris'
                  ->onDelete('set null') // Jika kategori dihapus, set ID di laporan jadi NULL
                  ->after('mahasiswa_id'); // (Opsional) Menempatkan kolom setelah 'mahasiswa_id'
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            // Menghapus foreign key constraint saat rollback
            $table->dropConstrainedForeignId('kategori_id');
        });
    }
};
