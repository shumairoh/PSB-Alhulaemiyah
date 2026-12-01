<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('tabel_pendaftar', function (Blueprint $table) {
        $table->id('id_pendaftar');
        $table->string('nomor_pendaftaran')->unique();
        $table->string('lembaga')->nullable();
        $table->string('tingkatan')->nullable();
        $table->string('nama_lengkap');
        $table->string('jenis_kelamin');
        $table->string('email')->nullable();
        $table->string('no_whatsapp');
        $table->string('no_telp_ibu')->nullable();
        $table->string('username')->unique()->nullable();
        $table->string('password')->nullable();
        $table->string('berkas_kk')->nullable();
        $table->string('berkas_akta')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('tabel_pendaftar');
    }
};