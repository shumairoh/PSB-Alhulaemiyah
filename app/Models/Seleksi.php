<?php

namespace App\Models;

use Illuminate\Database\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seleksi extends Model
{
    use HasFactory;

    protected $table = 'tabel_seleksi';
    protected $primaryKey = 'id_seleksi';

    protected $fillable = [
        'id_pendaftar',
        'nilai_tpa',
        'nilai_wawancara',
        'nilai_quran',
        'keterangan_lulus',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class, 'id_pendaftar', 'id_pendaftar');
    }
}