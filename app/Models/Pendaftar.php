<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftar extends Model
{
    use HasFactory;

    protected $table = 'tabel_pendaftar';
    protected $primaryKey = 'id_pendaftar';
    public $incrementing = false; // Karena id_pendaftar tidak auto-increment di database
    protected $guarded = [];
}