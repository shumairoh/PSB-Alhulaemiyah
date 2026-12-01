<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_gelombang', function (Blueprint $table) {
            $table->id('id_gelombang');
            $table->string('nama_gelombang');
            $table->string('tahun_ajaran');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['Buka', 'Tutup']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_gelombang');
    }
};