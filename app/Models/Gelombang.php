<?php

namespace App\Models;

use Illuminate\Database\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    use HasFactory;

    protected $table = 'tabel_gelombang';
    protected $primaryKey = 'id_gelombang';

    protected $fillable = [
        'nama_gelombang',
        'tahun_ajaran',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    // Relasi: Satu gelombang punya banyak pendaftar
    public function pendaftar()
    {
        return $this->hasMany(Pendaftar::class, 'id_gelombang', 'id_gelombang');
    }
}