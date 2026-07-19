<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Dipanggil polling JS tiap beberapa detik
    public function cekPendaftaran(Request $request)
    {
        $user     = $request->user();
        $lastSeen = $user->notif_pendaftaran_last_seen_at;

        $base = Registration::with('event')->latest();

        $count = (clone $base)
            ->when($lastSeen, fn($q) => $q->where('created_at', '>', $lastSeen))
            ->count();

        $terbaru = $base->take(5)->get()->map(function ($r) use ($lastSeen) {
            return [
                'id'      => $r->id,
                'nama'    => $r->nama,
                'event'   => $r->event->judul ?? '-',
                'slug'    => $r->event->slug ?? null,
                'waktu'   => $r->created_at->diffForHumans(),
                'is_baru' => $lastSeen ? $r->created_at->gt($lastSeen) : true,
            ];
        });

        return response()->json([
            'count'   => $count,
            'terbaru' => $terbaru,
        ]);
    }

    // Dipanggil saat admin buka dropdown notifikasi
    public function tandaiDibaca(Request $request)
    {
        $request->user()->update(['notif_pendaftaran_last_seen_at' => now()]);

        return response()->json(['status' => 'ok']);
    }
}
