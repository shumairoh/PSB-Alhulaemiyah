<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_berkas', function (Blueprint $table) {
            $table->id('id_berkas');
            $table->string('id_pendaftar');
            $table->string('file_kk')->nullable();
            $table->string('file_akta')->nullable();
            $table->string('file_ijazah')->nullable();
            $table->enum('status_berkas', ['Menunggu', 'Valid', 'Ditolak'])->default('Menunggu');
            $table->timestamps();

            $table->foreign('id_pendaftar')->references('id_pendaftar')->on('tabel_pendaftar')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_berkas');
    }
};