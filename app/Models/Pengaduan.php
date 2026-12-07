<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id', 'nomor_tiket', 'nama', 'unit', 'tipe',
        'jenis', 'ruang', 'detail', 'bukti', 'status', 'alasan_reject',
    ];
}
