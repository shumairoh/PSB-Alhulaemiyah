<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tabel_pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->string('id_pendaftar');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_transfer')->nullable();
            $table->enum('status_bayar', ['Menunggu Konfirmasi', 'Valid', 'Ditolak'])->default('Menunggu Konfirmasi');
            $table->timestamps();

            $table->foreign('id_pendaftar')->references('id_pendaftar')->on('tabel_pendaftar')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tabel_pembayaran');
    }
};