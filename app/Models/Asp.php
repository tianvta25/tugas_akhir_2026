<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asp extends Model
{
    use HasFactory;

    protected $table = 'asp';

    protected $fillable = [
        'nama_sekolah',
        'tanggal_kegiatan',
        'jumlah_peserta',
        'deskripsi',
        'dokumentasi',
        'status',
        'user_id',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];
}
