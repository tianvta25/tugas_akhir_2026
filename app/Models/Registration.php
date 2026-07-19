<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
    'event_id',
    'nama',
    'email',
    'no_hp',
    'usia',
    'catatan',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
