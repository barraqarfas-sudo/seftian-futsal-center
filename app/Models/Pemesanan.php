<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    // Pastikan user_id diganti pelanggan_id di fillable
    protected $fillable = [
        'pelanggan_id',
        'id_lapangan',
        'waktu_mulai',
        'waktu_selesai',
        'total_biaya',
        'status'
    ];

    // Relasi ke Pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function lapangan()
    {
        return $this->belongsTo(Lapangan::class, 'id_lapangan');
    }
}
