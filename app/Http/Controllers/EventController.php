<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->when($request->search, fn($q) => $q->where('judul', 'like', "%{$request->search}%"))
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
    $kategoris = ['Konservasi', 'Edukasi', 'Kreativitas', 'Lainnya'];
    $galeris = \App\Models\Galeri::latest()->get();
    return view('admin.events.create', compact('kategoris', 'galeris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'lokasi'           => 'required|string|max:255',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'      => 'nullable|date_format:H:i',
            'waktu_selesai'    => 'nullable|date_format:H:i',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:draft,published',
            'kategori'         => 'required|in:Konservasi,Edukasi,Kreativitas,Lainnya',
            'kuota'            => 'nullable|integer|min:1',
            'batas_daftar'     => 'nullable|date',
            'link_feedback'    => 'nullable|url|max:500',
            'buka_pendaftaran' => 'nullable|boolean',
            'buka_evaluasi'    => 'nullable|boolean',
            'galeri_ids'   => 'nullable|array',
            'galeri_ids.*' => 'exists:galeri,id',
        ]);

        // Upload gambar
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $baseSlug = Str::slug($validated['judul']);
        $slug = $baseSlug;
        $counter = 1;
        while (Event::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['buka_pendaftaran'] = $request->boolean('buka_pendaftaran');
        $validated['buka_evaluasi'] = $request->boolean('buka_evaluasi');

        $event = Event::create($validated);

        if ($request->filled('galeri_ids')) {
        $event->galeris()->sync($request->galeri_ids);
        }

        return redirect()->route('admin.events.index')
        ->with('success', 'Event berhasil ditambahkan!');
        }

    public function show(Event $event)
    {
        $event->loadCount('registrations');
        return view('admin.events.show', compact('event'));
    }

    public function edit(Event $event)
    {
    $kategoris = ['Konservasi', 'Edukasi', 'Kreativitas', 'Lainnya'];
    $galeris = \App\Models\Galeri::latest()->get();
    $event->load('galeris');
    return view('admin.events.edit', compact('event', 'kategoris', 'galeris'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'judul'            => 'required|string|max:255',
            'deskripsi'        => 'required|string',
            'lokasi'           => 'required|string|max:255',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu_mulai'      => 'nullable|date_format:H:i',
            'waktu_selesai'    => 'nullable|date_format:H:i',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:draft,published',
            'kategori'         => 'required|in:Konservasi,Edukasi,Kreativitas,Lainnya',
            'kuota'            => 'nullable|integer|min:1',
            'batas_daftar'     => 'nullable|date',
            'link_feedback'    => 'nullable|url|max:500',
            'buka_pendaftaran' => 'nullable|boolean',
            'galeri_ids'       => 'nullable|array',
            'galeri_ids.*'     => 'exists:galeri,id',
        ]);

        // Upload gambar baru (hapus yang lama)
        if ($request->hasFile('gambar')) {
            if ($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('events', 'public');
        }

        $baseSlug = Str::slug($validated['judul']);
        $slug = $baseSlug;
        $counter = 1;
        while (Event::where('slug', $slug)->where('id', '!=', $event->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['buka_pendaftaran'] = $request->boolean('buka_pendaftaran');
        $validated['buka_evaluasi'] = $request->boolean('buka_evaluasi');


        $event->galeris()->sync($request->galeri_ids ?? []);

        return redirect()->route('admin.events.index')
        ->with('success', 'Event berhasil diperbarui!');
        }

    public function destroy(Event $event)
    {
        if ($event->gambar) {
            Storage::disk('public')->delete($event->gambar);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus!');
    }
}
