<?php
// app/Models/MateriEdukasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MateriEdukasi extends Model
{
    // Tambahkan method ini di dalam class MateriEdukasi

public function getVideoEmbedUrlAttribute(): ?string
{
    if (!$this->link_video) return null;

    $url = $this->link_video;

    // YouTube: youtube.com/watch?v=XXXX atau youtu.be/XXXX
    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $url, $match)) {
        return 'https://www.youtube.com/embed/' . $match[1];
    }

    // Google Drive: drive.google.com/file/d/XXXX/view
    if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $match)) {
        return 'https://drive.google.com/file/d/' . $match[1] . '/preview';
    }

    // Kalau format tidak dikenali, kembalikan apa adanya
    return $url;
}
    use LogsActivity;

    protected $table = 'materi_edukasi';

    protected $fillable = [
    'judul', 'slug', 'deskripsi', 'konten', 'kategori', 'tingkat',
    'thumbnail', 'file_materi', 'link_video', 'status', 'views', 'user_id',
    ];

    protected $casts = [
        'views' => 'integer',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['judul', 'status', 'kategori'])
            ->logOnlyDirty()
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => "Materi \"{$this->judul}\" ditambahkan",
                'updated' => "Materi \"{$this->judul}\" diperbarui",
                'deleted' => "Materi \"{$this->judul}\" dihapus",
                default   => "Materi \"{$this->judul}\" {$eventName}",
            });
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->judul);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
