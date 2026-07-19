<?php

namespace App\Models;
use App\Models\Galeri;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;


    protected $fillable = [
    'judul',
    'slug',
    'deskripsi',
    'lokasi',
    'tanggal_mulai',
    'tanggal_selesai',
    'waktu_mulai',
    'waktu_selesai',
    'gambar',
    'status',
    'kategori',
    'kuota',
    'batas_daftar',
    'link_feedback',
    'buka_pendaftaran',
    'buka_evaluasi',
];

protected $casts = [
    'tanggal_mulai'    => 'date',
    'tanggal_selesai'  => 'date',
    'batas_daftar'     => 'datetime',
    'buka_pendaftaran' => 'boolean',
    'buka_evaluasi'    => 'boolean',
];

    // Auto-generate slug dari judul
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->judul);
            }
        });

        static::updating(function ($event) {
            if ($event->isDirty('judul')) {
                $event->slug = Str::slug($event->judul);
            }
        });
    }

    // Scope: hanya yang published
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope: events yang akan datang
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai', '>=', now()->toDateString());
    }

    // Scope: events yang sudah lewat
    public function scopePast($query)
    {
        return $query->where('tanggal_mulai', '<', now()->toDateString());
    }

    // Helper: apakah event sudah selesai?
    public function getIsExpiredAttribute(): bool
    {
        $endDate = $this->tanggal_selesai ?? $this->tanggal_mulai;
        return $endDate->isPast();
    }

    // URL gambar dengan fallback
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('storage/' . $this->gambar))) {
            return asset('storage/' . $this->gambar);
        }
        return asset('images/default-event.jpg');
    }

    // Relasi ke pendaftaran
public function registrations()
{
    return $this->hasMany(Registration::class);
}

public function galeris()
{
    return $this->belongsToMany(Galeri::class, 'event_galeri', 'event_id', 'galeri_id');
}

// Jumlah peserta terdaftar
public function getJumlahPendaftarAttribute(): int
{
    return $this->registrations()->count();
}

// Cek apakah pendaftaran masih bisa dilakukan
public function getIsPendaftaranBukaAttribute(): bool
{
    if (!$this->buka_pendaftaran) return false;
    if ($this->batas_daftar && now()->isAfter($this->batas_daftar)) return false;
    if ($this->kuota && $this->jumlah_pendaftar >= $this->kuota) return false;
    return true;
}

// Cek apakah kuota sudah penuh
public function getIsKuotaPenuhAttribute(): bool
{
    if (!$this->kuota) return false;
    return $this->jumlah_pendaftar >= $this->kuota;
}

// Evaluasi event
public function evaluations()
{
    return $this->hasMany(EventEvaluation::class);
}

}
