<?php

namespace App\Models;

use Illuminate\Database\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berkas extends Model
{
    use HasFactory;

    protected $table = 'tabel_berkas';
    protected $primaryKey = 'id_berkas';

    protected $fillable = [
        'id_pendaftar',
        'file_kk',
        'file_akta',
        'file_ijazah',
        'status_berkas',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class, 'id_pendaftar', 'id_pendaftar');
    }
}