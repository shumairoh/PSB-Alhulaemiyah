<?php

namespace App\Models;

use Illuminate\Database\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'tabel_pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_pendaftar',
        'jumlah_bayar',
        'bukti_transfer',
        'status_bayar',
    ];

    public function pendaftar()
    {
        return $this->belongsTo(Pendaftar::class, 'id_pendaftar', 'id_pendaftar');
    }
}