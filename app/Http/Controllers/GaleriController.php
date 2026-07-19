<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\GaleriFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::latest()->paginate(20);
        return view('admin.galeri.index', compact('galeri'));
    }

    public function create()
    {
    $events = \App\Models\Event::orderByDesc('tanggal_mulai')->get();
    return view('admin.galeri.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_album'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'kategori'         => 'required|string|max:100',
            'tanggal_kegiatan' => 'required|date',
            'status'           => 'required|in:draft,published',
            'foto'             => 'required|image|mimes:jpg,jpeg,png,webp|max:51200',
            'thumbnail'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:51200',
            'is_cover'         => 'nullable|boolean',
            'foto_tambahan'    => 'nullable|array',
            'foto_tambahan.*'  => 'image|mimes:jpg,jpeg,png,webp|max:51200',
        ]);

        $fotoPath = $request->file('foto')->store('galeri/foto', 'public');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('galeri/thumbnail', 'public');
        }

        $galeri = Galeri::create([
            'nama_album'       => $request->nama_album,
            'deskripsi'        => $request->deskripsi,
            'kategori'         => $request->kategori,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'status'           => $request->status,
            'foto'             => $fotoPath,
            'thumbnail'        => $thumbnailPath,
            'is_cover'         => $request->boolean('is_cover'),
            'user_id'          => Auth::id(),
        ]);

        if ($request->hasFile('foto_tambahan')) {
            foreach ($request->file('foto_tambahan') as $index => $file) {
                $path = $file->store('galeri/foto', 'public');
                GaleriFoto::create([
                    'galeri_id' => $galeri->id,
                    'foto'      => $path,
                    'urutan'    => $index,
                ]);
            }
        }

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function show(Galeri $galeri)
    {
        return view('admin.galeri.show', compact('galeri'));
    }

    public function edit(Galeri $galeri)
    {
    $events = \App\Models\Event::orderByDesc('tanggal_mulai')->get();
    $galeri->load('events');
    return view('admin.galeri.edit', compact('galeri', 'events'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'nama_album'       => 'required|string|max:255',
            'deskripsi'        => 'nullable|string',
            'kategori'         => 'required|string|max:100',
            'tanggal_kegiatan' => 'required|date',
            'status'           => 'required|in:draft,published',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:51200',
            'thumbnail'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:51200',
            'is_cover'         => 'nullable|boolean',
            'foto_tambahan'    => 'nullable|array',
            'foto_tambahan.*'  => 'image|mimes:jpg,jpeg,png,webp|max:51200',
            'hapus_foto'       => 'nullable|array',
        ]);

        $data = [
            'nama_album'       => $request->nama_album,
            'deskripsi'        => $request->deskripsi,
            'kategori'         => $request->kategori,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
            'status'           => $request->status,
            'is_cover'         => $request->boolean('is_cover'),
        ];

        if ($request->hasFile('foto')) {
            Storage::disk('public')->delete($galeri->foto);
            $data['foto'] = $request->file('foto')->store('galeri/foto', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($galeri->thumbnail) Storage::disk('public')->delete($galeri->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('galeri/thumbnail', 'public');
        }

        $galeri->update($data);

        if ($request->filled('hapus_foto')) {
            $fotosToDelete = GaleriFoto::whereIn('id', $request->hapus_foto)
                                       ->where('galeri_id', $galeri->id)->get();
            foreach ($fotosToDelete as $f) {
                Storage::disk('public')->delete($f->foto);
                $f->delete();
            }
        }

        if ($request->hasFile('foto_tambahan')) {
            $urutanAwal = $galeri->fotos()->max('urutan') + 1;
            foreach ($request->file('foto_tambahan') as $index => $file) {
                $path = $file->store('galeri/foto', 'public');
                GaleriFoto::create([
                    'galeri_id' => $galeri->id,
                    'foto'      => $path,
                    'urutan'    => $urutanAwal + $index,
                ]);
            }
        }

        $galeri->events()->sync($request->input('event_ids', []));

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Galeri berhasil diperbarui!');
    }

    public function destroy(Galeri $galeri)
    {
        Storage::disk('public')->delete($galeri->foto);
        if ($galeri->thumbnail) Storage::disk('public')->delete($galeri->thumbnail);
        foreach ($galeri->fotos as $f) Storage::disk('public')->delete($f->foto);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
                         ->with('success', 'Galeri berhasil dihapus!');
    }
}
