<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PSBSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insert Data Admin Default
        DB::table('tabel_admin')->insert([
            'username' => 'adminpsb',
            'password' => Hash::make('admin123'), // Menggunakan enkripsi password
            'nama_lengkap' => 'Panitia Utama PSB',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Insert Data Gelombang Pendaftaran
        DB::table('tabel_gelombang')->insert([
            'nama_gelombang' => 'Gelombang 1',
            'tahun_ajaran' => '2026/2027',
            'tanggal_mulai' => '2026-11-01',
            'tanggal_selesai' => '2026-12-31',
            'status' => 'Buka',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}