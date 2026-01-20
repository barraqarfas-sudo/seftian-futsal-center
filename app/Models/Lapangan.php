<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lapangan extends Model
{
    protected $fillable = [
        'nama_lapangan',
        'deskripsi',
        'foto',
        'harga_per_jam', // Tambahkan ini
        'status'
    ];
}
