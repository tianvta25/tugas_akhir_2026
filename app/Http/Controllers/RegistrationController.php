<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function store(Request $request, $slug)
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        // Cek apakah pendaftaran masih buka
        if (!$event->is_pendaftaran_buka) {
            return back()->with('error', 'Maaf, pendaftaran untuk kegiatan ini sudah ditutup.');
        }

        // Cek kuota
        if ($event->is_kuota_penuh) {
            return back()->with('error', 'Maaf, kuota pendaftaran untuk kegiatan ini sudah penuh.');
        }

        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:20',
            'usia'  => 'required|integer|min:1|max:120',
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'usia.required'  => 'Usia wajib diisi.',
            'usia.integer'   => 'Usia harus berupa angka.',
            'usia.min'       => 'Usia tidak valid.',
        ]);

        $registration = Registration::create([
            'event_id' => $event->id,
            'nama'     => $validated['nama'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'],
            'usia'     => $validated['usia'],
        ]);

        // Simpan data ke session untuk halaman konfirmasi
        session([
            'konfirmasi_registration' => [
                'id'         => $registration->id,
                'nama'       => $registration->nama,
                'email'      => $registration->email,
                'no_hp'      => $registration->no_hp,
                'usia'       => $registration->usia,
                'event_judul'=> $event->judul,
                'event_slug' => $event->slug,
                'event_tanggal' => $event->tanggal_mulai->translatedFormat('d F Y'),
                'event_lokasi'  => $event->lokasi,
                'event_gambar'  => $event->gambar,
                'terdaftar_ke'  => $event->jumlah_pendaftar,
                'kuota'         => $event->kuota,
            ]
        ]);

        return redirect()->route('events.konfirmasi', $event->slug);
    }

    public function konfirmasi($slug)
    {
        $data = session('konfirmasi_registration');

        // Kalau tidak ada session, redirect ke halaman event
        if (!$data || $data['event_slug'] !== $slug) {
            return redirect()->route('events.show', $slug);
        }

        return view('frontend.events.konfirmasi', compact('data'));
    }
}
