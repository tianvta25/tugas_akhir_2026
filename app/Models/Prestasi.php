<?php
// app/Models/Prestasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Prestasi extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'prestasi';

    protected $fillable = [
        'nama_prestasi',
        'penyelenggara',
        'kategori',
        'tingkat',
        'peringkat',
        'tahun',
        'deskripsi',
        'foto',
        'user_id',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nama_prestasi', 'peringkat', 'tingkat'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => "Prestasi \"{$this->nama_prestasi}\" ditambahkan",
                'updated' => "Prestasi \"{$this->nama_prestasi}\" diperbarui",
                'deleted' => "Prestasi \"{$this->nama_prestasi}\" dihapus",
                default   => "Prestasi \"{$this->nama_prestasi}\" {$eventName}",
            });
    }
}
