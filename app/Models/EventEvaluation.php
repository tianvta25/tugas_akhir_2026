<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventEvaluation extends Model
{
    protected $fillable = [
        'event_id',
        'nama_lengkap',
        'penilaian_keseluruhan',
        'rating_materi_mudah_dipahami',
        'rating_narasumber_menguasai',
        'rating_panitia_pelayanan',
        'rating_manfaat_kegiatan',
        'ikut_kegiatan_selanjutnya',
        'manfaat_diperoleh',
        'saran',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
