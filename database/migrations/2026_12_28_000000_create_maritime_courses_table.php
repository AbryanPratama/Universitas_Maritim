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
        Schema::create('maritime_courses', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jadwal', 50)->unique();
            $table->string('judul');
            $table->string('kategori', 100);
            $table->enum('status', ['Terjadwal', 'Berlangsung', 'Selesai'])->default('Terjadwal');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('lokasi');
            $table->string('kapal_latih', 150);
            $table->string('instruktur', 150)->nullable();
            $table->unsignedInteger('kuota_maksimal');
            $table->unsignedInteger('peserta_terdaftar')->default(0);
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->timestamps();

            $table->index(['status', 'tanggal_mulai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maritime_courses');
    }
};
