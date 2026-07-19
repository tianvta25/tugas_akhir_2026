<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriFoto extends Model
{
    protected $table = 'galeri_foto';

    protected $fillable = [
        'galeri_id',
        'foto',
        'urutan',
    ];

    public function galeri()
    {
        return $this->belongsTo(Galeri::class);
    }
}
