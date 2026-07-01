<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $fillable = [
        'id_lapangan',
        'gambar',
        'nama_lapangan',
        'jenis',
        'lokasi',
        'kondisi'
    ];
}
