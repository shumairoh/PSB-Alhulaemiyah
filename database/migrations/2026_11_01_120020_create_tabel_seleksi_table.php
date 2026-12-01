<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_seleksi', function (Blueprint $table) {
            $table->id('id_seleksi');
            $table->string('id_pendaftar');
            $table->integer('nilai_tpa')->nullable();
            $table->integer('nilai_wawancara')->nullable();
            $table->integer('nilai_quran')->nullable();
            $table->enum('keterangan_lulus', ['Diterima', 'Cadangan', 'Tidak Diterima'])->nullable();
            $table->timestamps();

            $table->foreign('id_pendaftar')->references('id_pendaftar')->on('tabel_pendaftar')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_seleksi');
    }
};