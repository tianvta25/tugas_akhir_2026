<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilOrganisasi extends Model
{
    protected $table = 'profil_organisasi';

    protected $fillable = [
    'nama_komunitas',
    'sejarah',
    'visi',
    'misi',
    'wilayah_binaan',
    'alamat',
    'telepon',
    'email',
    'website',
    'logo',
    ];
}

