<?php

namespace App\Models;
use App\Models\Event;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Galeri extends Model
{
    use LogsActivity;

    protected $table = 'galeri';
    public function fotos()
{
    return $this->hasMany(GaleriFoto::class)->orderBy('urutan');
}

public function events()
{
    return $this->belongsToMany(Event::class, 'event_galeri', 'galeri_id', 'event_id');
}

    protected $fillable = [
        'nama_album',
        'deskripsi',
        'kategori',
        'foto',
        'thumbnail',
        'is_cover',
        'status',
        'tanggal_kegiatan',
        'user_id',
    ];

    protected $casts = [
        'is_cover'         => 'boolean',
        'tanggal_kegiatan' => 'date',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_album', 'kategori'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => "Foto \"{$this->nama_album}\" ditambahkan ke galeri",
                'updated' => "Foto \"{$this->nama_album}\" diperbarui",
                'deleted' => "Foto \"{$this->nama_album}\" dihapus dari galeri",
                default   => "Foto \"{$this->nama_album}\" {$eventName}",
            });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
